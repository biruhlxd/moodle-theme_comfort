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
 * Admin settings.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Pages beside the settings: quick setup, and export and import of the settings. Hidden from the menu,
// since the General tab links to them.
foreach (['setup', 'transfer'] as $themepage) {
    $ADMIN->add('themes', new admin_externalpage(
        'theme_comfort_' . $themepage,
        new lang_string($themepage, 'theme_comfort'),
        new moodle_url('/theme/comfort/' . $themepage . '.php'),
        'moodle/site:config',
        true
    ));
}

if ($ADMIN->fulltree) {
    require_once(__DIR__ . '/lib.php');

    $settings = new theme_boost_admin_settingspage_tabs('themesettingcomfort', get_string('configtitle', 'theme_comfort'));

    $page = new admin_settingpage('theme_comfort_general', get_string('generalsettings', 'theme_comfort'));

    $page->add(new admin_setting_heading(
        'theme_comfort/setuplinks',
        get_string('setup_links', 'theme_comfort'),
        get_string('setup_links_desc', 'theme_comfort', [
            'setup' => (new moodle_url('/theme/comfort/setup.php'))->out(),
            'transfer' => (new moodle_url('/theme/comfort/transfer.php'))->out(),
        ])
    ));

    $kits = [];
    foreach (array_keys(theme_comfort_style_kits()) as $kit) {
        $kits[$kit] = get_string('stylekit_' . $kit, 'theme_comfort');
    }
    $setting = new admin_setting_configselect(
        'theme_comfort/stylekit',
        get_string('stylekit', 'theme_comfort'),
        get_string('stylekit_desc', 'theme_comfort'),
        'comfort',
        $kits
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Moodle 4.5 has no dark scheme, so nothing to choose there.
    if (\theme_comfort\comfort::dark_supported()) {
        $schemes = [];
        foreach (\theme_comfort\comfort::SCHEMES as $scheme) {
            $schemes[$scheme] = get_string('colourscheme_' . $scheme, 'theme_comfort');
        }
        $page->add(new admin_setting_configselect(
            'theme_comfort/colourscheme',
            get_string('colourscheme', 'theme_comfort'),
            get_string('colourscheme_desc', 'theme_comfort'),
            'light',
            $schemes
        ));
        $page->add(new admin_setting_configcheckbox(
            'theme_comfort/colourschemeswitch',
            get_string('colourschemeswitch', 'theme_comfort'),
            get_string('colourschemeswitch_desc', 'theme_comfort'),
            1
        ));
    }

    $setting = new admin_setting_configcolourpicker(
        'theme_comfort/brandcolor',
        get_string('brandcolor', 'theme_comfort'),
        get_string('brandcolor_desc', 'theme_comfort'),
        ''
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_configcolourpicker(
        'theme_comfort/accentcolor',
        get_string('accentcolor', 'theme_comfort'),
        get_string('accentcolor_desc', 'theme_comfort'),
        ''
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_configtext(
        'theme_comfort/fontfamily',
        get_string('fontfamily', 'theme_comfort'),
        get_string('fontfamily_desc', 'theme_comfort'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);

    $page = new admin_settingpage('theme_comfort_frontpage', get_string('frontpagesettings', 'theme_comfort'));

    $page->add(new admin_setting_configcheckbox(
        'theme_comfort/frontpagehero',
        get_string('frontpagehero', 'theme_comfort'),
        get_string('frontpagehero_desc', 'theme_comfort'),
        1
    ));

    $page->add(new admin_setting_configtext(
        'theme_comfort/frontpageheading',
        get_string('frontpageheading', 'theme_comfort'),
        get_string('frontpageheading_desc', 'theme_comfort'),
        '',
        PARAM_TEXT
    ));

    $page->add(new admin_setting_confightmleditor(
        'theme_comfort/frontpagetext',
        get_string('frontpagetext', 'theme_comfort'),
        get_string('frontpagetext_desc', 'theme_comfort'),
        ''
    ));

    $page->add(new admin_setting_heading(
        'theme_comfort/homesections',
        get_string('homesections', 'theme_comfort'),
        get_string('homesections_desc', 'theme_comfort')
    ));

    $page->add(new admin_setting_configselect(
        'theme_comfort/homefeatured',
        get_string('homefeatured', 'theme_comfort'),
        get_string('homefeatured_desc', 'theme_comfort'),
        \theme_comfort\frontpage::FEATURED_OFF,
        [
            \theme_comfort\frontpage::FEATURED_OFF => get_string('homefeatured_off', 'theme_comfort'),
            \theme_comfort\frontpage::FEATURED_NEWEST => get_string('homefeatured_newest', 'theme_comfort'),
            \theme_comfort\frontpage::FEATURED_CHOSEN => get_string('homefeatured_chosen', 'theme_comfort'),
        ]
    ));

    $page->add(new admin_setting_configtextarea(
        'theme_comfort/homefeaturedcourses',
        get_string('homefeaturedcourses', 'theme_comfort'),
        get_string('homefeaturedcourses_desc', 'theme_comfort'),
        '',
        PARAM_TEXT,
        60,
        4
    ));

    $page->add(new admin_setting_configtext(
        'theme_comfort/homefeaturedheading',
        get_string('homefeaturedheading', 'theme_comfort'),
        get_string('homeheading_desc', 'theme_comfort', get_string('homefeaturedheading_default', 'theme_comfort')),
        '',
        PARAM_TEXT
    ));

    $page->add(new admin_setting_configcheckbox(
        'theme_comfort/homecategories',
        get_string('homecategories', 'theme_comfort'),
        get_string('homecategories_desc', 'theme_comfort'),
        0
    ));

    $page->add(new admin_setting_configtext(
        'theme_comfort/homecategoriesheading',
        get_string('homecategoriesheading', 'theme_comfort'),
        get_string('homeheading_desc', 'theme_comfort', get_string('homecategoriesheading_default', 'theme_comfort')),
        '',
        PARAM_TEXT
    ));

    $settings->add($page);

    $page = new admin_settingpage('theme_comfort_chrome', get_string('chromesettings', 'theme_comfort'));

    $page->add(new admin_setting_heading(
        'theme_comfort/footerheading',
        get_string('footer', 'theme_comfort'),
        get_string('footer_desc', 'theme_comfort')
    ));

    $page->add(new admin_setting_configtextarea(
        'theme_comfort/footertext',
        get_string('footertext', 'theme_comfort'),
        get_string('footertext_desc', 'theme_comfort'),
        '',
        PARAM_TEXT,
        60,
        3
    ));

    $page->add(new admin_setting_configtextarea(
        'theme_comfort/footerlinks',
        get_string('footerlinks', 'theme_comfort'),
        get_string('footerlinks_desc', 'theme_comfort'),
        '',
        PARAM_TEXT,
        60,
        8
    ));

    $page->add(new admin_setting_configtext(
        'theme_comfort/footercopyright',
        get_string('footercopyright', 'theme_comfort'),
        get_string('footercopyright_desc', 'theme_comfort'),
        '',
        PARAM_TEXT
    ));

    $settings->add($page);

    $page = new admin_settingpage('theme_comfort_courses', get_string('coursesettings', 'theme_comfort'));

    $page->add(new admin_setting_configcheckbox(
        'theme_comfort/coursecards',
        get_string('coursecards', 'theme_comfort'),
        get_string('coursecards_desc', 'theme_comfort'),
        1
    ));

    $settings->add($page);

    $page = new admin_settingpage('theme_comfort_advanced', get_string('advancedsettings', 'theme_comfort'));

    $setting = new admin_setting_scsscode(
        'theme_comfort/scsspre',
        get_string('rawscsspre', 'theme_comfort'),
        get_string('rawscsspre_desc', 'theme_comfort'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_comfort/scss',
        get_string('rawscss', 'theme_comfort'),
        get_string('rawscss_desc', 'theme_comfort'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}
