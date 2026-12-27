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

// Resends the personalised badge of ONE participant by email (and refreshes the badge file).

require_once(__DIR__ . '/../../config.php');

use local_badgepersonalizer\generator;
use local_badgepersonalizer\notifier;

require_login(null, false);
$context = context_system::instance();
require_capability('moodle/site:config', $context);

$badgeid = required_param('badgeid', PARAM_INT);
$userid = required_param('userid', PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

$url = new moodle_url('/local/badgepersonalizer/resend.php', ['badgeid' => $badgeid, 'userid' => $userid]);
$PAGE->set_context($context);
$PAGE->set_url($url);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('resend_title', 'local_badgepersonalizer'));
$PAGE->set_heading(get_string('resend_title', 'local_badgepersonalizer'));

$user = core_user::get_user($userid, '*', MUST_EXIST);
$issued = $DB->get_record('badge_issued', ['badgeid' => $badgeid, 'userid' => $userid]);
if (!$issued || !generator::slot_for_badge($badgeid)) {
    throw new moodle_exception('badgenotearned', 'local_badgepersonalizer');
}
$badge = new \core_badges\badge($badgeid);
$a = (object) ['user' => fullname($user) . ' (' . s($user->email) . ')', 'badge' => format_string($badge->name)];

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('resend_title', 'local_badgepersonalizer'));

if ($confirm && confirm_sesskey()) {
    $ok = generator::bake_for_user($badgeid, $userid, $issued->uniquehash, true)
        && notifier::send($badgeid, $userid, $issued->uniquehash);
    echo $OUTPUT->notification(get_string($ok ? 'resend_done' : 'resend_failed', 'local_badgepersonalizer', $a),
        $ok ? 'success' : 'error');
} else {
    echo html_writer::tag('p', get_string('resend_help', 'local_badgepersonalizer', $a));
    $url->params(['confirm' => 1, 'sesskey' => sesskey()]);
    echo $OUTPUT->single_button($url, get_string('resend_button', 'local_badgepersonalizer'), 'post');
}

echo $OUTPUT->footer();
