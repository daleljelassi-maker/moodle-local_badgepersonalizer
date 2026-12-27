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

// Generation of the personalised badge image.

namespace local_badgepersonalizer;

use core_badges\png_metadata_handler;

defined('MOODLE_INTERNAL') || die();

/**
 * Takes the base image of a badge template and writes the participant's name
 * in place of the original label.
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generator {

    /** @var int[] Badge template numbers (one Moodle badge per template). */
    public const SLOTS = [1, 2, 3, 4];

    /**
     * Reads a setting with a default value.
     *
     * @param string $name
     * @param mixed $default
     * @return mixed
     */
    private static function cfg(string $name, $default) {
        $value = get_config('local_badgepersonalizer', $name);
        return ($value === false || $value === null || $value === '') ? $default : $value;
    }

    /**
     * Returns the template number linked to a Moodle badge (0 if none).
     *
     * @param int $badgeid
     * @return int
     */
    public static function slot_for_badge(int $badgeid): int {
        if ($badgeid <= 0) {
            return 0;
        }
        foreach (self::SLOTS as $slot) {
            if ((int) get_config('local_badgepersonalizer', 'badge' . $slot) === $badgeid) {
                return $slot;
            }
        }
        return 0;
    }

    /**
     * Name to write on the badge.
     *
     * @param \stdClass $user
     * @return string
     */
    public static function display_name(\stdClass $user): string {
        $first = trim((string) $user->firstname);
        $last = trim((string) $user->lastname);
        if ((int) self::cfg('namecase', 1) === 1) {
            $last = \core_text::strtoupper($last);
        }
        return trim($first . ' ' . $last);
    }

    /**
     * Width of a text for a given size.
     *
     * @param float $size
     * @param string $font
     * @param string $text
     * @return array [largeur, bbox]
     */
    private static function measure(float $size, string $font, string $text): array {
        $box = imagettfbbox($size, 0, $font, $text);
        return [$box[2] - $box[0], $box];
    }

    /**
     * Splits the name into 1 or 2 lines and picks the largest size that fits.
     *
     * @param string $text
     * @param string $font
     * @param float $max
     * @param float $min
     * @param int $maxwidth
     * @param int $maxlines
     * @param float|null $size Taille retenue (sortie).
     * @return string[]
     */
    private static function fit_lines(string $text, string $font, float $max, float $min, int $maxwidth,
            int $maxlines, ?float &$size = null): array {
        $width = function (float $sz, array $lines) use ($font): float {
            $m = 0;
            foreach ($lines as $l) {
                $m = max($m, self::measure($sz, $font, $l)[0]);
            }
            return $m;
        };
        // Candidats : une ligne, puis toutes les coupures possibles en deux lignes.
        $candidates = [[$text]];
        $words = preg_split('/\s+/u', $text);
        if ($maxlines > 1 && count($words) > 1) {
            for ($i = 1; $i < count($words); $i++) {
                $candidates[] = [implode(' ', array_slice($words, 0, $i)), implode(' ', array_slice($words, $i))];
            }
        }
        // A single line as long as it stays readable; otherwise the best split into two lines.
        $onelinemin = $maxlines > 1 ? max($min, $max * 0.7) : $min;
        for ($sz = $max; $sz >= $onelinemin; $sz -= 0.5) {
            if ($width($sz, [$text]) <= $maxwidth) {
                $size = $sz;
                return [$text];
            }
        }
        if (count($candidates) > 1) {
            $twolines = array_slice($candidates, 1);
            for ($sz = $max * 0.85; $sz >= $min; $sz -= 0.5) {
                $best = null;
                $bestw = PHP_INT_MAX;
                foreach ($twolines as $c) {
                    $cw = $width($sz, $c);
                    if ($cw <= $maxwidth && $cw < $bestw) {
                        $best = $c;
                        $bestw = $cw;
                    }
                }
                if ($best) {
                    $size = $sz;
                    return $best;
                }
            }
        }
        // Still too long: minimum size and truncation with an ellipsis on each line.
        $size = $min;
        $lines = count($candidates) > 1 ? $candidates[(int) ceil((count($candidates) - 1) / 2)] : [$text];
        foreach ($lines as &$l) {
            while (self::measure($size, $font, $l)[0] > $maxwidth && \core_text::strlen($l) > 3) {
                $l = rtrim(\core_text::substr($l, 0, -2)) . '…';
            }
        }
        return $lines;
    }

    /**
     * Generates the personalised PNG.
     *
     * @param int $slot Template number (1 to 4).
     * @param string $text Name to write.
     * @return string Contenu binaire du PNG.
     */
    public static function render(int $slot, string $text): string {
        global $CFG;

        if (!function_exists('imagettftext')) {
            throw new \moodle_exception('nofreetype', 'local_badgepersonalizer');
        }
        $base = $CFG->dirroot . '/local/badgepersonalizer/pix/base/lab' . $slot . '.png';
        $font = $CFG->dirroot . '/local/badgepersonalizer/fonts/OpenSans-Bold.ttf';
        if (!in_array($slot, self::SLOTS, true) || !is_readable($base) || !is_readable($font)) {
            throw new \moodle_exception('nobaseimage', 'local_badgepersonalizer');
        }

        $img = imagecreatefrompng($base);
        $w = imagesx($img);
        $h = imagesy($img);

        // Name position: "inside" = in the circle (replaces the small "placeholder" text),
        // "below" = under the badge (replaces the grey label).
        $inside = (self::cfg('position', 'inside') === 'inside');
        $p = $inside ? 'in_' : '';
        $defaults = $inside
            ? ['erasex1' => 140, 'erasey1' => 300, 'erasex2' => 360, 'erasey2' => 366,
               'fontsizemax' => 19, 'fontsizemin' => 10, 'maxwidth' => 200, 'textycenter' => 344,
               'fontcolor' => '#2F3B52']
            : ['erasex1' => 90, 'erasey1' => 444, 'erasex2' => 410, 'erasey2' => 476,
               'fontsizemax' => 24, 'fontsizemin' => 11, 'maxwidth' => 330, 'textycenter' => 458,
               'fontcolor' => '#2F3B52'];
        $get = function (string $key) use ($p, $defaults) {
            return self::cfg($p . $key, $defaults[$key]);
        };

        // Area to erase.
        $x1 = max(0, (int) $get('erasex1'));
        $y1 = max(0, (int) $get('erasey1'));
        $x2 = min($w - 1, (int) $get('erasex2'));
        $y2 = min($h - 1, (int) $get('erasey2'));

        imagealphablending($img, false);
        imagesavealpha($img, true);
        if ($inside) {
            // Inside the circle: only the grey/black text (neutral pixels) is erased,
            // so the red title letters and the curved dark red text are not damaged.
            $white = imagecolorallocatealpha($img, 255, 255, 255, 0);
            for ($yy = $y1; $yy <= $y2; $yy++) {
                for ($xx = $x1; $xx <= $x2; $xx++) {
                    $c = imagecolorsforindex($img, imagecolorat($img, $xx, $yy));
                    $neutral = abs($c['red'] - $c['green']) < 40 && abs($c['green'] - $c['blue']) < 40;
                    if ($neutral && $c['red'] < 250 && $c['alpha'] < 100) {
                        imagesetpixel($img, $xx, $yy, $white);
                    }
                }
            }
        } else {
            // Sous le badge : rectangle de la couleur du fond (souvent transparent).
            $bg = imagecolorat($img, intdiv($w, 2), min($h - 1, $y2 + 4));
            imagefilledrectangle($img, $x1, $y1, $x2, $y2, $bg);
        }
        imagealphablending($img, true);

        $max = (float) $get('fontsizemax');
        $min = (float) $get('fontsizemin');
        if ($min > $max) {
            $min = $max;
        }
        $maxwidth = (int) $get('maxwidth');

        // Line splitting: one line if possible, otherwise two (inside the circle only).
        $lines = self::fit_lines($text, $font, $max, $min, $maxwidth, $inside ? 2 : 1, $size);

        $hex = (string) $get('fontcolor');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            $hex = $defaults['fontcolor'];
        }
        $color = imagecolorallocate($img, hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2)));

        $hbox = imagettfbbox($size, 0, $font, 'H');
        $cap = $hbox[1] - $hbox[7];
        $lineh = (int) round($cap * 1.55);
        $n = count($lines);
        $centre = (int) $get('textycenter');
        // Baseline ordinate of the first line.
        $first = (int) round($centre - (($n - 1) * $lineh) / 2 + $cap / 2);

        // Small caption above the name ("inside the badge" mode only).
        $caption = trim((string) self::cfg('caption', get_string('caption_default', 'local_badgepersonalizer')));
        if ($inside && $caption !== '') {
            if ($n > 1) {
                $first += 5;
            }
            $csize = 10;
            $cbox = imagettfbbox($csize, 0, $font, $caption);
            $cx = (int) round(($w - ($cbox[2] - $cbox[0])) / 2 - $cbox[0]);
            $cy = (int) round($first - $cap - 8);
            $ccolor = imagecolorallocate($img, 0x6B, 0x6B, 0x6B);
            imagettftext($img, $csize, 0, $cx, $cy, $ccolor, $font, $caption);
        }

        foreach ($lines as $i => $line) {
            [$tw, $box] = self::measure($size, $font, $line);
            $x = (int) round(($w - $tw) / 2 - $box[0]);
            imagettftext($img, $size, 0, $x, $first + $i * $lineh, $color, $font, $line);
        }

        ob_start();
        imagepng($img);
        return (string) ob_get_clean();
    }

    /**
     * "Share" version (1200 x 630, the landscape format expected by Facebook / LinkedIn):
     * the whole personalised badge, centred on a white background, to avoid any cropping.
     *
     * @param int $slot
     * @param string $text
     * @return string Contenu binaire du PNG.
     */
    public static function render_share(int $slot, string $text): string {
        $badge = imagecreatefromstring(self::render($slot, $text));
        $bw = imagesx($badge);
        $bh = imagesy($badge);

        $w = 1200;
        $h = 630;
        $canvas = imagecreatetruecolor($w, $h);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagealphablending($canvas, true);

        $size = 590; // Marge de 20 px en haut et en bas.
        $x = intdiv($w - $size, 2);
        $y = intdiv($h - $size, 2);
        imagecopyresampled($canvas, $badge, $x, $y, 0, 0, $size, $size, $bw, $bh);

        ob_start();
        imagepng($canvas);
        return (string) ob_get_clean();
    }

    /**
     * Creates (or replaces) the baked (Open Badges) badge of a participant with their name on the image.
     *
     * Moodle reuses this file as is for the award email attachment,
     * for the "Download" button of the "My badges" page and for the backpack export.
     * The baking logic follows badges_bake() (lib/badgeslib.php).
     *
     * @param int $badgeid Identifiant du badge Moodle.
     * @param int $userid Identifiant du participant.
     * @param string $hash Hash unique du badge remis (badge_issued.uniquehash).
     * @param bool $replace Replace an existing file.
     * @return bool True if the personalised file was created.
     */
    public static function bake_for_user(int $badgeid, int $userid, string $hash, bool $replace = false): bool {
        global $CFG;
        require_once($CFG->libdir . '/badgeslib.php');

        $slot = self::slot_for_badge($badgeid);
        if (!$slot || $hash === '') {
            return false;
        }
        $user = \core_user::get_user($userid, 'id, firstname, lastname');
        if (!$user) {
            return false;
        }

        $usercontext = \context_user::instance($userid);
        $fs = get_file_storage();
        $existing = $fs->get_file($usercontext->id, 'badges', 'userbadge', $badgeid, '/', $hash . '.png');
        if ($existing && !$replace) {
            return false;
        }

        // The new file is prepared first: the old one is deleted only if everything succeeded.
        $png = self::render($slot, self::display_name($user));
        $handler = new png_metadata_handler($png);
        if (!$handler->check_chunks('iTXt', 'openbadges')) {
            return false;
        }
        $baked = $handler->add_chunks('iTXt', 'openbadges', self::assertion_json($hash, $userid));

        if ($existing) {
            $existing->delete();
        }
        $fs->create_file_from_string([
            'contextid' => $usercontext->id,
            'component' => 'badges',
            'filearea' => 'userbadge',
            'itemid' => $badgeid,
            'filepath' => '/',
            'filename' => $hash . '.png',
        ], $baked);
        return true;
    }

    /**
     * Assertion Open Badges (JSON) du badge remis, comme dans badges_bake().
     *
     * Moodle 5.0 / 5.1: core_badges_assertion. Newer versions: ob_factory when available.
     *
     * @param string $hash
     * @param int $userid
     * @return string
     */
    private static function assertion_json(string $hash, int $userid): string {
        if (class_exists('\\core_badges_assertion')) {
            $assertion = new \core_badges_assertion($hash, badges_open_badges_backpack_api());
            return json_encode($assertion->get_badge_assertion());
        }
        $factory = '\\core_badges\\local\\backpack\\ob_factory';
        $helper = '\\core_badges\\local\\backpack\\helper';
        $backpack = badges_get_user_backpack($userid);
        $obversion = $backpack ? $backpack->apiversion : badges_open_badges_backpack_api();
        $exporter = $factory::create_assertion_exporter_from_hash($hash, $helper::convert_apiversion($obversion));
        return $exporter->get_json();
    }
}
