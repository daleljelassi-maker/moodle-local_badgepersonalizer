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

// Language strings of the Badge Personalizer plugin.

defined('MOODLE_INTERNAL') || die();

$string['badgenotconfigured'] = 'This badge is not linked to a personalised version.';
$string['badgenotearned'] = 'This badge has not been earned, or it has expired.';
$string['badgeslot'] = 'Badge for template {$a}';
$string['badgeslot_desc'] = 'Moodle badge that unlocks the personalised image of template {$a}.';
$string['caption'] = 'Caption above the name';
$string['caption_default'] = 'Awarded to';
$string['caption_desc'] = 'Small text shown above the name inside the badge. Leave empty to hide it.';
$string['download'] = 'Download my badge';
$string['earnedon'] = 'Earned on {$a}';
$string['erasex1'] = 'Left edge (x1)';
$string['erasex2'] = 'Right edge (x2)';
$string['erasey1'] = 'Top edge (y1)';
$string['erasey2'] = 'Bottom edge (y2)';
$string['fontcolor'] = 'Text colour';
$string['fontsizemax'] = 'Maximum font size (px)';
$string['fontsizemax_desc'] = 'The size shrinks automatically for long names.';
$string['fontsizemin'] = 'Minimum font size (px)';
$string['intro'] = 'Download the version of your badges that shows your first and last name. Each badge appears here as soon as you have earned it.';
$string['labn'] = 'Template {$a}';
$string['maxwidth'] = 'Maximum name width (px)';
$string['maxwidth_desc'] = 'Beyond this, the text is shrunk, then truncated with “…”.';
$string['mybadges'] = 'My personalised badges';
$string['namecase'] = 'Name format';
$string['namecase_asis'] = 'As entered in the profile';
$string['namecase_upper'] = 'First name + LAST NAME in capitals';
$string['nobadges'] = 'No personalised badge is configured yet.';
$string['nobaseimage'] = 'Base image or font not found for this badge.';
$string['nofreetype'] = 'The PHP GD extension with FreeType is required to generate personalised badges.';
$string['note'] = 'Your official (verifiable) Moodle badge is still available in “My badges”. The image above is the personalised version with your name.';
$string['notearned'] = 'Not earned yet';
$string['notset'] = '— Not set —';
$string['pagetitle'] = 'My personalised badges';
$string['pluginname'] = 'Badge Personalizer';
$string['position'] = 'Name position';
$string['position_below'] = 'Below the badge (replaces the grey label)';
$string['position_desc'] = '"Inside the badge" replaces the original small text in the centre of the circle with the participant\'s name. Long names wrap onto two lines.';
$string['position_inside'] = 'Inside the badge (centre of the circle)';
$string['preview'] = 'Preview';
$string['preview_help'] = 'Preview using your own name. To test a long name, add <code>&amp;name=First LAST</code> to the address of <code>/local/badgepersonalizer/preview.php?slot=1</code>.';
$string['privacy:metadata'] = 'The Badge Personalizer plugin does not store any personal data. The name is added to the image when it is displayed or downloaded.';
$string['regenerate_button'] = 'Regenerate now';
$string['regenerate_done'] = '{$a} badge(s) regenerated.';
$string['regenerate_failed'] = '{$a} badge(s) could not be regenerated.';
$string['regenerate_help'] = 'Replaces, for everyone who already earned one of the configured badges, the badge image (e-mail attachment, download, export) with the version showing their name. No e-mail is sent again.';
$string['regenerate_title'] = 'Regenerate badges already issued';
$string['settings_badges'] = 'Badge mapping';
$string['settings_inside'] = 'Fine tuning — name inside the badge';
$string['settings_inside_desc'] = 'Used when the position is "Inside the badge". Only grey/black text is erased in the zone; red letters and the curved text are kept.';
$string['settings_position'] = 'Name position';
$string['settings_regen'] = 'Badges already issued';
$string['settings_regen_desc'] = 'New badges are personalised automatically when they are awarded. For those already issued:';
$string['settings_text'] = 'Name text';
$string['settings_text_desc'] = 'Settings used when the position is "Below the badge" (except the name format, shared by both).';
$string['settings_zone'] = 'Label area to replace';
$string['settings_zone_desc'] = 'Rectangle (in pixels) wiped below the badge before the name is written. It covers the original grey label.';
$string['textycenter'] = 'Vertical position of the name (px)';
$string['textycenter_desc'] = 'Y coordinate of the text centre, measured from the top of the image (500 px high).';
$string['mail_body'] = '<p>Hello {$a->firstname},</p><p>Congratulations! Attached is your badge "{$a->badgename}" showing your name.</p><p>You can also view it here: <a href="{$a->badgelink}">{$a->badgelink}</a><br>and find all your personalised badges on the <a href="{$a->mybadges}">My personalised badges</a> page.</p>';
$string['mail_subject'] = 'Your badge "{$a->badgename}" with your name';
$string['messageprovider:personalizedbadge'] = 'Personalised badge (email with your name)';
$string['sendmail'] = 'Email the personalised badge';
$string['sendmail_desc'] = 'When a badge is awarded automatically (activity or course completion), Moodle sends its email before the name is added. If checked, the participant then receives a second email with the personalised badge attached.';
$string['resend_button'] = 'Send email';
$string['resend_done'] = 'Email sent to {$a->user} with the personalised badge "{$a->badge}".';
$string['resend_failed'] = 'The email could not be sent to {$a->user}.';
$string['resend_help'] = 'Send {$a->user} an email with the personalised badge "{$a->badge}" attached? No other participant is affected.';
$string['resend_title'] = 'Resend personalised badge';
$string['formerplugin'] = 'Former plugin detected';
$string['formerplugin_desc'] = 'The former plugin "local_badgenom" is still installed. Uninstall it (Site administration > Plugins > Plugins overview), otherwise both plugins act on every badge and participants receive duplicate emails.';
