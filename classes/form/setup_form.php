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

use theme_comfort\frontpage;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/theme/comfort/lib.php');

/**
 * Quick setup: the few choices that make a new site look finished.
 *
 * Custom data: homeoff (bool) - whether the site home is switched off in Moodle.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setup_form extends \moodleform {
    /**
     * Defines the form fields.
     */
    protected function definition(): void {
        $mform = $this->_form;

        $mform->addElement('header', 'lookheader', get_string('setup_look', 'theme_comfort'));
        $kits = [];
        foreach (array_keys(theme_comfort_style_kits()) as $kit) {
            $kits[$kit] = get_string('stylekit_' . $kit, 'theme_comfort');
        }
        $mform->addElement('select', 'stylekit', get_string('stylekit', 'theme_comfort'), $kits);
        $mform->setType('stylekit', PARAM_ALPHA);

        $mform->addElement('header', 'homeheader', get_string('frontpagesettings', 'theme_comfort'));
        $mform->setExpanded('homeheader');
        if (!empty($this->_customdata['homeoff'])) {
            $mform->addElement('advcheckbox', 'enablehome', get_string('setup_enablehome', 'theme_comfort'));
            $mform->addHelpButton('enablehome', 'setup_enablehome', 'theme_comfort');
            $mform->setDefault('enablehome', 1);
        }
        $mform->addElement('text', 'frontpageheading', get_string('frontpageheading', 'theme_comfort'), ['size' => 50]);
        $mform->setType('frontpageheading', PARAM_TEXT);
        $mform->addElement('select', 'homefeatured', get_string('homefeatured', 'theme_comfort'), [
            frontpage::FEATURED_OFF => get_string('homefeatured_off', 'theme_comfort'),
            frontpage::FEATURED_NEWEST => get_string('homefeatured_newest', 'theme_comfort'),
        ]);
        $mform->setType('homefeatured', PARAM_ALPHA);
        $mform->addElement('advcheckbox', 'homecategories', get_string('setup_categories', 'theme_comfort'));

        $mform->addElement('header', 'footerheader', get_string('footer', 'theme_comfort'));
        $mform->setExpanded('footerheader');
        $mform->addElement('textarea', 'footertext', get_string('footertext', 'theme_comfort'), ['rows' => 2, 'cols' => 60]);
        $mform->setType('footertext', PARAM_TEXT);
        $mform->addElement('advcheckbox', 'standardlinks', get_string('setup_standardlinks', 'theme_comfort'));

        $this->add_action_buttons(true, get_string('setup_apply', 'theme_comfort'));
    }
}
