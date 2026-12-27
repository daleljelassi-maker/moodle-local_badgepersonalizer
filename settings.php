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

// Settings of the Badge Personalizer plugin.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_badgepersonalizer', get_string('pluginname', 'local_badgepersonalizer'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        // Warning if the former plugin (local_badgenom) is still installed: both would act on every badge.
        if (core_plugin_manager::instance()->get_plugin_info('local_badgenom')) {
            $settings->add(new admin_setting_heading(
                'local_badgepersonalizer/formerplugin',
                get_string('formerplugin', 'local_badgepersonalizer'),
                $OUTPUT->notification(get_string('formerplugin_desc', 'local_badgepersonalizer'), 'warning')
            ));
        }

        // Preview (with the name of the logged-in administrator).
        $previews = '';
        foreach (\local_badgepersonalizer\generator::SLOTS as $slot) {
            $url = new moodle_url('/local/badgepersonalizer/preview.php', ['slot' => $slot, 'ts' => time()]);
            $previews .= html_writer::empty_tag('img', [
                'src' => $url->out(false),
                'alt' => get_string('labn', 'local_badgepersonalizer', $slot),
                'style' => 'width:220px;max-width:100%;margin:0 12px 12px 0;',
            ]);
        }
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/preview',
            get_string('preview', 'local_badgepersonalizer'),
            get_string('preview_help', 'local_badgepersonalizer') . html_writer::div($previews)
        ));

        // Template to Moodle badge mapping.
        $choices = [0 => get_string('notset', 'local_badgepersonalizer')];
        $badges = $DB->get_records('badge', null, 'name ASC', 'id, name');
        foreach ($badges as $badge) {
            $choices[$badge->id] = format_string($badge->name) . ' (#' . $badge->id . ')';
        }
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/badgesheading',
            get_string('settings_badges', 'local_badgepersonalizer'),
            ''
        ));
        foreach (\local_badgepersonalizer\generator::SLOTS as $slot) {
            $settings->add(new admin_setting_configselect(
                'local_badgepersonalizer/badge' . $slot,
                get_string('badgeslot', 'local_badgepersonalizer', $slot),
                get_string('badgeslot_desc', 'local_badgepersonalizer', $slot),
                0,
                $choices
            ));
        }

        // Badges already issued.
        // Complementary email with the personalised badge.
        $settings->add(new admin_setting_configcheckbox(
            'local_badgepersonalizer/sendmail',
            get_string('sendmail', 'local_badgepersonalizer'),
            get_string('sendmail_desc', 'local_badgepersonalizer'),
            1
        ));

        $regenurl = new moodle_url('/local/badgepersonalizer/regenerate.php');
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/regenheading',
            get_string('settings_regen', 'local_badgepersonalizer'),
            get_string('settings_regen_desc', 'local_badgepersonalizer') . ' ' .
                html_writer::link($regenurl, get_string('regenerate_title', 'local_badgepersonalizer'))
        ));

        // Position du nom.
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/positionheading',
            get_string('settings_position', 'local_badgepersonalizer'),
            ''
        ));
        $settings->add(new admin_setting_configselect(
            'local_badgepersonalizer/position',
            get_string('position', 'local_badgepersonalizer'),
            get_string('position_desc', 'local_badgepersonalizer'),
            'inside',
            [
                'inside' => get_string('position_inside', 'local_badgepersonalizer'),
                'below' => get_string('position_below', 'local_badgepersonalizer'),
            ]
        ));
        $settings->add(new admin_setting_configtext(
            'local_badgepersonalizer/caption',
            get_string('caption', 'local_badgepersonalizer'),
            get_string('caption_desc', 'local_badgepersonalizer'),
            get_string('caption_default', 'local_badgepersonalizer'),
            PARAM_TEXT,
            20
        ));

        // Fine tuning of the "inside the badge" mode.
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/insideheading',
            get_string('settings_inside', 'local_badgepersonalizer'),
            get_string('settings_inside_desc', 'local_badgepersonalizer')
        ));
        $settings->add(new admin_setting_configcolourpicker(
            'local_badgepersonalizer/in_fontcolor',
            get_string('fontcolor', 'local_badgepersonalizer'),
            '',
            '#2F3B52'
        ));
        $inside = [
            'in_fontsizemax' => ['fontsizemax', 19], 'in_fontsizemin' => ['fontsizemin', 10],
            'in_maxwidth' => ['maxwidth', 200], 'in_textycenter' => ['textycenter', 344],
            'in_erasex1' => ['erasex1', 140], 'in_erasey1' => ['erasey1', 300],
            'in_erasex2' => ['erasex2', 360], 'in_erasey2' => ['erasey2', 366],
        ];
        foreach ($inside as $key => [$label, $default]) {
            $settings->add(new admin_setting_configtext(
                'local_badgepersonalizer/' . $key,
                get_string($label, 'local_badgepersonalizer'),
                '',
                $default,
                PARAM_INT,
                4
            ));
        }

        // Texte du nom.
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/textheading',
            get_string('settings_text', 'local_badgepersonalizer'),
            get_string('settings_text_desc', 'local_badgepersonalizer')
        ));
        $settings->add(new admin_setting_configselect(
            'local_badgepersonalizer/namecase',
            get_string('namecase', 'local_badgepersonalizer'),
            '',
            1,
            [
                1 => get_string('namecase_upper', 'local_badgepersonalizer'),
                0 => get_string('namecase_asis', 'local_badgepersonalizer'),
            ]
        ));
        $settings->add(new admin_setting_configcolourpicker(
            'local_badgepersonalizer/fontcolor',
            get_string('fontcolor', 'local_badgepersonalizer'),
            '',
            '#2F3B52'
        ));
        $settings->add(new admin_setting_configtext(
            'local_badgepersonalizer/fontsizemax',
            get_string('fontsizemax', 'local_badgepersonalizer'),
            get_string('fontsizemax_desc', 'local_badgepersonalizer'),
            24,
            PARAM_INT,
            4
        ));
        $settings->add(new admin_setting_configtext(
            'local_badgepersonalizer/fontsizemin',
            get_string('fontsizemin', 'local_badgepersonalizer'),
            '',
            11,
            PARAM_INT,
            4
        ));
        $settings->add(new admin_setting_configtext(
            'local_badgepersonalizer/maxwidth',
            get_string('maxwidth', 'local_badgepersonalizer'),
            get_string('maxwidth_desc', 'local_badgepersonalizer'),
            330,
            PARAM_INT,
            4
        ));
        $settings->add(new admin_setting_configtext(
            'local_badgepersonalizer/textycenter',
            get_string('textycenter', 'local_badgepersonalizer'),
            get_string('textycenter_desc', 'local_badgepersonalizer'),
            458,
            PARAM_INT,
            4
        ));

        // Area of the original label to replace.
        $settings->add(new admin_setting_heading(
            'local_badgepersonalizer/zoneheading',
            get_string('settings_zone', 'local_badgepersonalizer'),
            get_string('settings_zone_desc', 'local_badgepersonalizer')
        ));
        $zone = ['erasex1' => 90, 'erasey1' => 444, 'erasex2' => 410, 'erasey2' => 476];
        foreach ($zone as $key => $default) {
            $settings->add(new admin_setting_configtext(
                'local_badgepersonalizer/' . $key,
                get_string($key, 'local_badgepersonalizer'),
                '',
                $default,
                PARAM_INT,
                4
            ));
        }
    }
}
