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

require_once($CFG->libdir . '/formslib.php');

use theme_comfort\comfort;

/**
 * Form for a user's own comfort settings. With the custom data schemeonly set, only the colour scheme is offered.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class comfort_form extends \moodleform {
    /**
     * Defines the form fields.
     */
    protected function definition(): void {
        $mform = $this->_form;
        $schemeonly = !empty($this->_customdata['schemeonly']);

        if (!$schemeonly) {
            $sizes = [];
            foreach (comfort::TEXTSIZES as $size) {
                $sizes[$size] = get_string('textsize' . $size, 'theme_comfort');
            }
            $mform->addElement('select', comfort::PREF_TEXTSIZE, get_string('textsize', 'theme_comfort'), $sizes);
            $mform->setType(comfort::PREF_TEXTSIZE, PARAM_INT);
        }

        if (comfort::dark_supported()) {
            $schemes = ['default' => get_string('colourscheme_default', 'theme_comfort')];
            foreach (comfort::SCHEMES as $scheme) {
                $schemes[$scheme] = get_string('colourscheme_' . $scheme, 'theme_comfort');
            }
            $mform->addElement('select', comfort::PREF_COLOURSCHEME, get_string('colourscheme', 'theme_comfort'), $schemes);
            $mform->setType(comfort::PREF_COLOURSCHEME, PARAM_ALPHA);
        }

        $labels = $schemeonly ? [] : [
            comfort::PREF_EASYREAD => 'easyread',
            comfort::PREF_CONTRAST => 'contrast',
            comfort::PREF_REDUCEMOTION => 'reducemotion',
            comfort::PREF_FOCUS => 'focusmode',
        ];
        foreach ($labels as $name => $string) {
            $mform->addElement(
                'advcheckbox',
                $name,
                get_string($string, 'theme_comfort'),
                get_string($string . '_desc', 'theme_comfort')
            );
            $mform->setType($name, PARAM_BOOL);
        }

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}
