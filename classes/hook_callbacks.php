<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

// Displays the personalised image instead of the generic one on badge pages.

namespace local_badgepersonalizer;

defined('MOODLE_INTERNAL') || die();

/**
 * On pages that show an issued badge, replaces the generic badge image
 * (identical for everyone) with the image showing the participant's name.
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {

    /**
     * @param \core\hook\output\before_footer_html_generation $hook
     */
    public static function before_footer(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;

        // No badge configured: nothing to do.
        $configured = false;
        foreach (generator::SLOTS as $slot) {
            if (get_config('local_badgepersonalizer', 'badge' . $slot)) {
                $configured = true;
                break;
            }
        }
        if (!$configured) {
            return;
        }

        try {
            $path = $PAGE->has_set_url() ? $PAGE->url->get_path() : '';
        } catch (\Throwable $e) {
            return;
        }
        $targets = ['/badges/badge.php', '/badges/mybadges.php', '/user/profile.php', '/badges/external.php'];
        if (!in_array($path, $targets, true)) {
            return;
        }

        $base = (new \moodle_url('/local/badgepersonalizer/image.php'))->out(false);

        // Issued badge page: Moodle 5 embeds the image as "data:image/png;base64"
        // (no /badges/badgeimage/ URL), so we target the badge image block directly.
        $pagehash = '';
        if ($path === '/badges/badge.php') {
            $hash = optional_param('hash', '', PARAM_ALPHANUM);
            if ($hash !== '') {
                global $DB;
                $issued = $DB->get_record('badge_issued', ['uniquehash' => $hash], 'id, badgeid');
                if ($issued && generator::slot_for_badge((int) $issued->badgeid)) {
                    $pagehash = $hash;
                }
            }
        }

        $js = <<<JS
(function () {
    var base = %BASE%;
    var pageHash = %PAGEHASH%;
    function nominative(hash) {
        return base + (base.indexOf('?') < 0 ? '?' : '&') + 'hash=' + encodeURIComponent(hash);
    }
    function swap(img, hash) {
        if (!img || img.dataset.badgepersonalizer) { return; }
        img.dataset.badgepersonalizer = '1';
        var original = img.getAttribute('src');
        img.addEventListener('error', function () {
            if (img.getAttribute('src') !== original) { img.setAttribute('src', original); }
        }, {once: true});
        img.removeAttribute('srcset');
        img.setAttribute('src', nominative(hash));
    }
    function run() {
        // 1. Page badge.php?hash=...: main badge image (data URI in Moodle 5).
        if (pageHash) {
            var main = document.querySelector('#badge-image-col img')
                || document.querySelector('#region-main img[src^="data:image"]');
            swap(main, pageHash);
        }
        // 2. Lists (My badges, profile): images linked to badge.php?hash=...
        document.querySelectorAll('img').forEach(function (img) {
            var src = '';
            try { src = decodeURIComponent(img.getAttribute('src') || ''); } catch (e) { src = img.getAttribute('src') || ''; }
            if (src.indexOf('/badges/badgeimage/') < 0) { return; }
            var link = img.closest('a[href*="badge.php?hash="]');
            if (!link) { return; }
            var hash = new URL(link.href, window.location.href).searchParams.get('hash');
            if (hash) { swap(img, hash); }
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
JS;
        $js = str_replace(['%BASE%', '%PAGEHASH%'], [json_encode($base), json_encode($pagehash)], $js);
        $hook->add_html(\html_writer::tag('script', $js));
    }

    /**
     * Social sharing (Facebook, LinkedIn, X): on the page of an issued badge,
     * declares the personalised image as the preview image (Open Graph tags).
     *
     * These tags are placed at the very start of <head>, before any Open Graph tags
     * added elsewhere: Facebook keeps the first image declared.
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook
     */
    public static function before_head(\core\hook\output\before_standard_head_html_generation $hook): void {
        global $PAGE, $DB;

        try {
            $path = $PAGE->has_set_url() ? $PAGE->url->get_path() : '';
        } catch (\Throwable $e) {
            return;
        }
        if ($path !== '/badges/badge.php') {
            return;
        }
        $hash = optional_param('hash', '', PARAM_ALPHANUM);
        if ($hash === '') {
            return;
        }
        $issued = $DB->get_record('badge_issued', ['uniquehash' => $hash], 'id, badgeid, visible');
        if (!$issued || empty($issued->visible) || !generator::slot_for_badge((int) $issued->badgeid)) {
            return;
        }

        // Landscape image 1200 x 630: Facebook and LinkedIn show it without cropping.
        $image = (new \moodle_url('/local/badgepersonalizer/image.php', ['hash' => $hash, 'format' => 'share']))->out(false);
        $tags = [
            ['property' => 'og:image', 'content' => $image],
            ['property' => 'og:image:secure_url', 'content' => $image],
            ['property' => 'og:image:type', 'content' => 'image/png'],
            ['property' => 'og:image:width', 'content' => '1200'],
            ['property' => 'og:image:height', 'content' => '630'],
            ['name' => 'twitter:image', 'content' => $image],
        ];
        $html = '';
        foreach ($tags as $attrs) {
            $html .= \html_writer::empty_tag('meta', $attrs) . "\n";
        }
        $hook->add_html($html);
    }
}
