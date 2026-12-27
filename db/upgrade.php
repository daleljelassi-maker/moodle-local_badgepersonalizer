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

/**
 * Plugin upgrade steps.
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_badgepersonalizer_upgrade($oldversion) {
    if ($oldversion < 2026111502) {
        // Name in dark blue and slightly lower: only values still at the old default are touched.
        if (strtoupper((string) get_config('local_badgepersonalizer', 'in_fontcolor')) === '#1F3B4D') {
            set_config('in_fontcolor', '#2F3B52', 'local_badgepersonalizer');
        }
        if ((string) get_config('local_badgepersonalizer', 'in_textycenter') === '339') {
            set_config('in_textycenter', '344', 'local_badgepersonalizer');
        }
        upgrade_plugin_savepoint(true, 2026111502, 'local', 'badgepersonalizer');
    }
    return true;
}
