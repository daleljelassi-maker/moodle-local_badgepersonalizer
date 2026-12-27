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

// Generates and sends the personalised badge of a participant.

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

use local_badgepersonalizer\generator;

require_login(null, false);
if (isguestuser()) {
    throw new moodle_exception('noguest');
}

$badgeid = required_param('badgeid', PARAM_INT);
$view = optional_param('view', 0, PARAM_BOOL);
$userid = optional_param('userid', 0, PARAM_INT);

// An administrator can generate the badge of a participant (certificate, verification).
if ($userid && $userid != $USER->id) {
    require_capability('moodle/site:config', context_system::instance());
    $user = core_user::get_user($userid, '*', MUST_EXIST);
} else {
    $user = $USER;
}

$slot = generator::slot_for_badge($badgeid);
if (!$slot) {
    throw new moodle_exception('badgenotconfigured', 'local_badgepersonalizer');
}

$issued = $DB->get_record('badge_issued', ['badgeid' => $badgeid, 'userid' => $user->id]);
if (!$issued || (!empty($issued->dateexpire) && $issued->dateexpire < time())) {
    throw new moodle_exception('badgenotearned', 'local_badgepersonalizer');
}

$png = generator::render($slot, generator::display_name($user));
$filename = clean_filename('badge_lab' . $slot . '_' . $user->lastname . '_' . $user->firstname . '.png');

send_file($png, $filename, 0, 0, true, !$view, 'image/png');
