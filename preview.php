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

// Administrator preview: ?slot=1..4 (&name=Test text).

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

use local_badgepersonalizer\generator;

require_login(null, false);
require_capability('moodle/site:config', context_system::instance());

$slot = required_param('slot', PARAM_INT);
$name = optional_param('name', '', PARAM_TEXT);
if (!in_array($slot, generator::SLOTS, true)) {
    throw new moodle_exception('nobaseimage', 'local_badgepersonalizer');
}
if (trim($name) === '') {
    $name = generator::display_name($USER);
}

send_file(generator::render($slot, $name), 'preview.png', 0, 0, true, false, 'image/png');
