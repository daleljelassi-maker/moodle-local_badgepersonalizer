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
 * Post-install steps.
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Takes over the settings of the former "local_badgenom" plugin (the earlier name of
 * Badge Personalizer), when it is installed on the same site.
 *
 * Nothing is overwritten: only settings that do not exist yet are copied.
 * Uninstall the former plugin afterwards, otherwise both would act on every badge.
 *
 * @return bool
 */
function xmldb_local_badgepersonalizer_install() {
    $old = get_config('local_badgenom');
    if (!empty($old)) {
        foreach ((array) $old as $name => $value) {
            if ($name !== 'version' && get_config('local_badgepersonalizer', $name) === false) {
                set_config($name, $value, 'local_badgepersonalizer');
            }
        }
    }
    return true;
}
