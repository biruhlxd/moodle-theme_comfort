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

namespace theme_comfort\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form to import the settings of the theme from a file.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class import_form extends \moodleform {
    /**
     * Defines the form fields.
     */
    protected function definition(): void {
        $mform = $this->_form;
        $mform->addElement(
            'filepicker',
            'settingsfile',
            get_string('transfer_file', 'theme_comfort'),
            null,
            ['accepted_types' => ['.json'], 'maxbytes' => 1024 * 1024]
        );
        $mform->addRule('settingsfile', null, 'required', null, 'client');
        $this->add_action_buttons(false, get_string('transfer_import', 'theme_comfort'));
    }
}
