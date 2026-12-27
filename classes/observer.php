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

// Observateur : personnalise le badge au moment de sa remise.

namespace local_badgepersonalizer;

defined('MOODLE_INTERNAL') || die();

/**
 * Two cases depending on how the badge is awarded:
 *
 * 1. Manual award or scheduled task: the badge_awarded event is handled immediately,
 *    before Moodle creates the baked badge and sends the email.
 *    Le fichier nominatif est donc en place et Moodle l'utilise directement.
 *
 * 2. Automatic award on activity or course completion (the usual case):
 *    Moodle awards the badge inside its own observer. Events triggered while another
 *    event is being processed are queued (core\event\manager::dispatch), so this
 *    observer only runs AFTER badges_bake() and after the email has been sent.
 *    The generic file already exists: it is replaced with the personalised version
 *    and a complementary email is sent with the personalised badge attached.
 *
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {

    /**
     * @param \core\event\badge_awarded $event
     */
    public static function badge_awarded(\core\event\badge_awarded $event): void {
        global $DB;

        $badgeid = (int) $event->objectid;
        $userid = (int) $event->relateduserid;
        if (!generator::slot_for_badge($badgeid)) {
            return;
        }

        try {
            $issued = null;
            if (!empty($event->other['badgeissuedid'])) {
                $issued = $DB->get_record('badge_issued', ['id' => $event->other['badgeissuedid']]);
            }
            if (!$issued) {
                $issued = $DB->get_record('badge_issued', ['badgeid' => $badgeid, 'userid' => $userid]);
            }
            if (!$issued) {
                return;
            }

            // Has the generic badge already been created (and its email already sent)?
            $usercontext = \context_user::instance($userid);
            $alreadybaked = get_file_storage()->file_exists($usercontext->id, 'badges', 'userbadge',
                $badgeid, '/', $issued->uniquehash . '.png');

            // Always replace: otherwise downloads and exports would keep the generic image.
            $done = generator::bake_for_user($badgeid, $userid, $issued->uniquehash, true);

            if ($done && $alreadybaked && get_config('local_badgepersonalizer', 'sendmail') !== '0') {
                notifier::send($badgeid, $userid, $issued->uniquehash);
            }
        } catch (\Throwable $e) {
            // An image problem must never prevent the badge from being awarded: Moodle will use the standard image.
            debugging('local_badgepersonalizer: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }
}
