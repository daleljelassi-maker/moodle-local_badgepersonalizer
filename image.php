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

// Personalised image of an issued badge, identified by its hash (same identifier as badges/badge.php?hash=).

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

use local_badgepersonalizer\generator;

$hash = required_param('hash', PARAM_ALPHANUM);

$issued = $DB->get_record('badge_issued', ['uniquehash' => $hash]);
if (!$issued) {
    send_file_not_found();
}
$slot = generator::slot_for_badge((int) $issued->badgeid);
if (!$slot) {
    send_file_not_found();
}

// Badge hidden by its owner: only the owner and administrators can see it.
if (empty($issued->visible)) {
    if (!isloggedin() || isguestuser()
            || ($USER->id != $issued->userid && !has_capability('moodle/site:config', context_system::instance()))) {
        send_file_not_found();
    }
}

$user = core_user::get_user($issued->userid, 'id, firstname, lastname');
if (!$user) {
    send_file_not_found();
}

$format = optional_param('format', '', PARAM_ALPHA);
$png = ($format === 'share')
    ? generator::render_share($slot, generator::display_name($user))
    : generator::render($slot, generator::display_name($user));
send_file($png, 'badge.png', 0, 0, true, false, 'image/png');
