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
 * Export and import of the settings of the theme.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use theme_comfort\settings_transfer;

$export = optional_param('export', 0, PARAM_BOOL);

admin_externalpage_setup('theme_comfort_transfer');
$url = new moodle_url('/theme/comfort/transfer.php');

if ($export) {
    require_sesskey();
    $json = json_encode(settings_transfer::export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    send_file($json, 'theme_comfort-settings-' . date('Y-m-d') . '.json', 0, 0, true, true, 'application/json');
}

$form = new \theme_comfort\form\import_form();
if ($form->get_data()) {
    $data = json_decode((string)$form->get_file_content('settingsfile'), true);
    if (!is_array($data)) {
        redirect($url, get_string('transfer_notanexport', 'theme_comfort'), null, \core\output\notification::NOTIFY_ERROR);
    }
    try {
        $result = settings_transfer::import($data);
    } catch (moodle_exception $e) {
        redirect($url, $e->getMessage(), null, \core\output\notification::NOTIFY_ERROR);
    }
    $message = get_string('transfer_imported', 'theme_comfort', count($result['applied']));
    if ($result['skipped']) {
        $message .= ' ' . get_string('transfer_skipped', 'theme_comfort', s(implode(', ', $result['skipped'])));
    }
    redirect($url, $message, null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('transfer', 'theme_comfort'));
echo html_writer::tag('p', get_string('transfer_intro', 'theme_comfort'));

echo $OUTPUT->heading(get_string('transfer_export', 'theme_comfort'), 3);
echo html_writer::tag('p', get_string('transfer_export_desc', 'theme_comfort'));
echo $OUTPUT->single_button(
    new moodle_url($url, ['export' => 1, 'sesskey' => sesskey()]),
    get_string('transfer_export', 'theme_comfort'),
    'get'
);

echo $OUTPUT->heading(get_string('transfer_import', 'theme_comfort'), 3);
echo html_writer::tag('p', get_string('transfer_import_desc', 'theme_comfort'));
$form->display();
echo $OUTPUT->footer();
