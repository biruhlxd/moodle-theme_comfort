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
 * Page where the current user sets their own comfort settings.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use theme_comfort\comfort;

require_login(null, false);
if (isguestuser()) {
    throw new \moodle_exception('noguest');
}

$url = new moodle_url('/theme/comfort/comfort.php');
$returnurl = new moodle_url('/user/preferences.php');
$PAGE->set_url($url);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('comfortsettings', 'theme_comfort'));
$PAGE->set_heading(fullname($USER));

// With Comfort Mode installed, only the colour scheme is set here.
$schemeonly = comfort::comfortmode_installed();
$toggles = $schemeonly ? [] : array_keys(comfort::toggles());

$form = new \theme_comfort\form\comfort_form($url, ['schemeonly' => $schemeonly]);
$current = [
    comfort::PREF_TEXTSIZE => (int) get_user_preferences(comfort::PREF_TEXTSIZE, 100),
    comfort::PREF_COLOURSCHEME => get_user_preferences(comfort::PREF_COLOURSCHEME, 'default'),
];
foreach ($toggles as $name) {
    $current[$name] = (int) get_user_preferences($name, 0);
}
$form->set_data($current);

if ($form->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $form->get_data()) {
    if (comfort::dark_supported()) {
        $scheme = (string) $data->{comfort::PREF_COLOURSCHEME};
        set_user_preference(comfort::PREF_COLOURSCHEME, in_array($scheme, comfort::SCHEMES, true) ? $scheme : 'default');
    }
    if (!$schemeonly) {
        $size = (int) $data->{comfort::PREF_TEXTSIZE};
        set_user_preference(comfort::PREF_TEXTSIZE, in_array($size, comfort::TEXTSIZES, true) ? $size : 100);
    }
    foreach ($toggles as $name) {
        set_user_preference($name, empty($data->$name) ? 0 : 1);
    }
    redirect($url, get_string('comfortsaved', 'theme_comfort'), null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('comfortsettings', 'theme_comfort'));
echo html_writer::tag('p', get_string('comfortsettings_desc', 'theme_comfort'));
if ($schemeonly) {
    $comfortmodeurl = new moodle_url('/local/comfortmode/index.php');
    echo html_writer::tag('p', get_string('comfortmodeinstalled', 'theme_comfort', $comfortmodeurl->out()));
}
$form->display();
echo $OUTPUT->footer();
