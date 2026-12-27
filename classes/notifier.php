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

// Sends the "Your badge with your name" email.

namespace local_badgepersonalizer;

defined('MOODLE_INTERNAL') || die();

/**
 * Sends the participant their personalised badge as an attachment.
 *
 * @package    local_badgepersonalizer
 * @copyright  2026 Badge Personalizer contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class notifier {

    /**
     * @param int $badgeid
     * @param int $userid
     * @param string $hash badge_issued.uniquehash
     * @return bool
     */
    public static function send(int $badgeid, int $userid, string $hash): bool {
        global $CFG, $DB;
        require_once($CFG->libdir . '/badgeslib.php');

        $userto = \core_user::get_user($userid);
        if (!$userto || !empty($userto->deleted) || !empty($userto->suspended)) {
            return false;
        }
        $badge = new \core_badges\badge($badgeid);

        $a = (object) [
            'firstname' => format_string($userto->firstname),
            'badgename' => format_string($badge->name),
            'badgelink' => (new \moodle_url('/badges/badge.php', ['hash' => $hash]))->out(false),
            'mybadges' => (new \moodle_url('/local/badgepersonalizer/index.php'))->out(false),
        ];
        $html = get_string('mail_body', 'local_badgepersonalizer', $a);

        $message = new \core\message\message();
        $message->courseid = empty($badge->courseid) ? SITEID : $badge->courseid;
        $message->component = 'local_badgepersonalizer';
        $message->name = 'personalizedbadge';
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $userto;
        $message->notification = 1;
        $message->subject = get_string('mail_subject', 'local_badgepersonalizer', $a);
        $message->fullmessage = html_to_text($html);
        $message->fullmessageformat = FORMAT_HTML;
        $message->fullmessagehtml = $html;
        $message->smallmessage = get_string('mail_subject', 'local_badgepersonalizer', $a);
        $message->contexturl = $a->badgelink;
        $message->contexturlname = $a->badgename;

        if (!empty($CFG->allowattachments)) {
            $file = get_file_storage()->get_file(\context_user::instance($userid)->id, 'badges', 'userbadge',
                $badgeid, '/', $hash . '.png');
            if ($file) {
                $message->attachment = $file;
                $message->attachname = clean_filename(str_replace(' ', '_', $badge->name)) . '.png';
            }
        }
        return (bool) message_send($message);
    }
}
