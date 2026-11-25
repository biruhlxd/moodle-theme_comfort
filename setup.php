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
 * Quick setup of the theme: one page with the few choices that make a new site look finished.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use theme_comfort\settings_transfer;

admin_externalpage_setup('theme_comfort_setup');

// Moodle 5.3 can switch the site home off; then nobody sees what is set up here.
$homeoff = property_exists($CFG, 'enablemyhome') && empty($CFG->enablemyhome);
$settingsurl = new moodle_url('/admin/settings.php', ['section' => 'themesettingcomfort']);
$form = new \theme_comfort\form\setup_form(null, ['homeoff' => $homeoff]);
$names = ['stylekit', 'frontpageheading', 'homefeatured', 'homecategories', 'footertext'];
$current = [];
foreach ($names as $name) {
    $value = get_config('theme_comfort', $name);
    if ($value !== false) {
        $current[$name] = $value;
    }
}
// The form offers the newest courses or none; courses chosen by hand are kept unless this is changed.
if (($current['homefeatured'] ?? '') === \theme_comfort\frontpage::FEATURED_CHOSEN) {
    unset($current['homefeatured']);
    $names = array_diff($names, ['homefeatured']);
}
$form->set_data($current + ['standardlinks' => trim((string)get_config('theme_comfort', 'footerlinks')) === '' ? 1 : 0]);

if ($form->is_cancelled()) {
    redirect($settingsurl);
} else if ($data = $form->get_data()) {
    $settings = [];
    foreach ($names as $name) {
        if (isset($data->$name)) {
            $settings[$name] = $data->$name;
        }
    }
    if (!empty($data->standardlinks) && trim((string)get_config('theme_comfort', 'footerlinks')) === '') {
        $settings['footerlinks'] = get_string('setup_standardlinks_heading', 'theme_comfort') . "\n"
            . get_string('homeallcourses', 'theme_comfort') . " | /course/index.php\n"
            . get_string('mycourses') . " | /my/courses.php\n"
            . get_string('myhome') . ' | /my/';
    }
    settings_transfer::import(['plugin' => 'theme_comfort', 'settings' => $settings]);
    if ($homeoff && !empty($data->enablehome)) {
        set_config('enablemyhome', 1);
    }
    redirect(
        new moodle_url('/', ['redirect' => 0]),
        get_string('setup_done', 'theme_comfort'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('setup', 'theme_comfort'));
echo html_writer::tag('p', get_string('setup_intro', 'theme_comfort', $settingsurl->out()));
$form->display();
echo $OUTPUT->footer();
