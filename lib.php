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

// Fonctions de rappel du plugin Badges nominatifs.

defined('MOODLE_INTERNAL') || die();

/**
 * Adds a "My personalised badges" link to the profile page of the logged-in user.
 *
 * @param \core_user\output\myprofile\tree $tree
 * @param stdClass $user
 * @param bool $iscurrentuser
 * @param stdClass|null $course
 */
function local_badgepersonalizer_myprofile_navigation(\core_user\output\myprofile\tree $tree, $user, $iscurrentuser, $course) {
    if (!$iscurrentuser || isguestuser()) {
        return;
    }
    $configured = false;
    foreach (\local_badgepersonalizer\generator::SLOTS as $slot) {
        if (get_config('local_badgepersonalizer', 'badge' . $slot)) {
            $configured = true;
            break;
        }
    }
    if (!$configured) {
        return;
    }
    $url = new moodle_url('/local/badgepersonalizer/index.php');
    $tree->add_node(new \core_user\output\myprofile\node(
        'miscellaneous',
        'local_badgepersonalizer',
        get_string('mybadges', 'local_badgepersonalizer'),
        null,
        $url
    ));
}
