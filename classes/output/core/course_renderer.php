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

namespace theme_comfort\output\core;

use core_course_list_element;
use coursecat_helper;
use stdClass;
use theme_comfort\course_info;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/course/renderer.php');

/**
 * Course renderer: courses as cards in the course lists.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /**
     * A course in a list of courses (category pages, site home, search results), as a card.
     *
     * @param coursecat_helper $chelper
     * @param core_course_list_element|stdClass $course
     * @param string $additionalclasses
     * @return string
     */
    protected function coursecat_coursebox(coursecat_helper $chelper, $course, $additionalclasses = '') {
        if (!get_config('theme_comfort', 'coursecards')) {
            return parent::coursecat_coursebox($chelper, $course, $additionalclasses);
        }
        if ($chelper->get_show_courses() <= self::COURSECAT_SHOW_COURSES_COUNT) {
            return '';
        }
        if ($course instanceof stdClass) {
            $course = new core_course_list_element($course);
        }
        return $this->render_from_template('theme_comfort/course_card', [
            // The search results highlight the words searched for in the name.
            'name' => $chelper->get_course_formatted_name($course),
            'enrolicons' => $this->course_enrolment_icons($course),
        ] + course_info::card($course));
    }

    /**
     * The list of courses: the cards are laid out as a grid.
     *
     * @param coursecat_helper $chelper
     * @param array $courses
     * @param int|null $totalcount
     * @return string
     */
    protected function coursecat_courses(coursecat_helper $chelper, $courses, $totalcount = null) {
        $cards = get_config('theme_comfort', 'coursecards') && $chelper->get_show_courses() > self::COURSECAT_SHOW_COURSES_COUNT;
        $content = parent::coursecat_courses($chelper, $courses, $totalcount);
        if (!$cards || $content === '') {
            return $content;
        }
        // The class goes on the list itself. The attributes of the helper are not used for it: they belong to
        // whichever element is rendered next, which is not this list when there are no courses.
        return preg_replace('/^(<div\b[^>]*\bclass=")/', '$1comfort-coursecards ', $content, 1);
    }
}
