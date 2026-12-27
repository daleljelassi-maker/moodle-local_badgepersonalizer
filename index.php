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

// "My personalised badges" page: learners download their badges showing their name.

require_once(__DIR__ . '/../../config.php');

use local_badgepersonalizer\generator;

require_login(null, false);
if (isguestuser()) {
    throw new moodle_exception('noguest');
}

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/badgepersonalizer/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('pagetitle', 'local_badgepersonalizer'));
$PAGE->set_heading(get_string('pagetitle', 'local_badgepersonalizer'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pagetitle', 'local_badgepersonalizer'));
echo html_writer::tag('p', get_string('intro', 'local_badgepersonalizer'));

$cards = '';
foreach (generator::SLOTS as $slot) {
    $badgeid = (int) get_config('local_badgepersonalizer', 'badge' . $slot);
    if (!$badgeid) {
        continue;
    }
    $badge = $DB->get_record('badge', ['id' => $badgeid], 'id, name');
    if (!$badge) {
        continue;
    }
    $issued = $DB->get_record('badge_issued', ['badgeid' => $badgeid, 'userid' => $USER->id]);
    $valid = $issued && (empty($issued->dateexpire) || $issued->dateexpire > time());

    $body = html_writer::tag('h5', format_string($badge->name, true, ['context' => $context]), ['class' => 'card-title']);
    if ($valid) {
        $viewurl = new moodle_url('/local/badgepersonalizer/download.php', ['badgeid' => $badgeid, 'view' => 1]);
        $dlurl = new moodle_url('/local/badgepersonalizer/download.php', ['badgeid' => $badgeid]);
        $img = html_writer::empty_tag('img', [
            'src' => $viewurl->out(false),
            'alt' => format_string($badge->name, true, ['context' => $context]),
            'class' => 'card-img-top p-2',
        ]);
        $date = userdate($issued->dateissued, get_string('strftimedatefullshort', 'langconfig'));
        $body .= html_writer::tag('p', get_string('earnedon', 'local_badgepersonalizer', $date), ['class' => 'text-muted']);
        $body .= html_writer::link($dlurl, get_string('download', 'local_badgepersonalizer'), ['class' => 'btn btn-primary']);
    } else {
        $baseurl = $OUTPUT->image_url('base/lab' . $slot, 'local_badgepersonalizer');
        $img = html_writer::empty_tag('img', [
            'src' => $baseurl->out(false),
            'alt' => '',
            'class' => 'card-img-top p-2',
            'style' => 'filter:grayscale(1);opacity:.35;',
        ]);
        $body .= html_writer::tag('p', get_string('notearned', 'local_badgepersonalizer'), ['class' => 'text-muted']);
    }
    $cards .= html_writer::div(
        html_writer::div($img . html_writer::div($body, 'card-body'), 'card h-100 text-center'),
        'col-12 col-md-6 col-xl-3'
    );
}

if ($cards === '') {
    echo $OUTPUT->notification(get_string('nobadges', 'local_badgepersonalizer'), 'info');
} else {
    echo html_writer::div($cards, 'row g-3');
    echo html_writer::tag('p', get_string('note', 'local_badgepersonalizer'), ['class' => 'text-muted mt-4 small']);
}

echo $OUTPUT->footer();
