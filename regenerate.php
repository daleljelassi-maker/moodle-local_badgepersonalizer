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

// Replaces the badges already issued with their personalised version (without sending any email again).

require_once(__DIR__ . '/../../config.php');

use local_badgepersonalizer\generator;

require_login(null, false);
$context = context_system::instance();
require_capability('moodle/site:config', $context);

$confirm = optional_param('confirm', 0, PARAM_BOOL);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/badgepersonalizer/regenerate.php'));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('regenerate_title', 'local_badgepersonalizer'));
$PAGE->set_heading(get_string('regenerate_title', 'local_badgepersonalizer'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('regenerate_title', 'local_badgepersonalizer'));

if ($confirm && confirm_sesskey()) {
    core_php_time_limit::raise();
    $done = 0;
    $failed = 0;
    $firsterror = '';
    foreach (generator::SLOTS as $slot) {
        $badgeid = (int) get_config('local_badgepersonalizer', 'badge' . $slot);
        if (!$badgeid) {
            continue;
        }
        $rs = $DB->get_recordset('badge_issued', ['badgeid' => $badgeid]);
        foreach ($rs as $issued) {
            try {
                if (generator::bake_for_user($badgeid, (int) $issued->userid, $issued->uniquehash, true)) {
                    $done++;
                } else {
                    $failed++;
                }
            } catch (\Throwable $e) {
                $failed++;
                if ($firsterror === '') {
                    $firsterror = $e->getMessage();
                }
            }
        }
        $rs->close();
    }
    echo $OUTPUT->notification(get_string('regenerate_done', 'local_badgepersonalizer', $done), 'success');
    if ($failed) {
        echo $OUTPUT->notification(get_string('regenerate_failed', 'local_badgepersonalizer', $failed) .
            ($firsterror !== '' ? ' (' . s($firsterror) . ')' : ''), 'warning');
    }
} else {
    echo html_writer::tag('p', get_string('regenerate_help', 'local_badgepersonalizer'));
    echo $OUTPUT->single_button(
        new moodle_url('/local/badgepersonalizer/regenerate.php', ['confirm' => 1, 'sesskey' => sesskey()]),
        get_string('regenerate_button', 'local_badgepersonalizer'),
        'post'
    );
}

echo $OUTPUT->footer();
