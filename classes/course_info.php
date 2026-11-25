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

namespace theme_comfort;

use core_course_list_element;
use stdClass;

/**
 * What the course cards show about a course.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_info {
    /** @var int The most teachers named on a card or page. */
    const MAX_TEACHERS = 3;

    /** @var int Characters of the summary shown on a card. */
    const SUMMARY_LENGTH = 140;

    /**
     * What a course card shows, for the template theme_comfort/course_card.
     *
     * @param core_course_list_element $course
     * @return array id, type, url, name (HTML), imageurl, category, summary (HTML), teachers, enrolicons ('') and hidden.
     */
    public static function card(core_course_list_element $course): array {
        global $CFG;
        require_once($CFG->dirroot . '/course/renderer.php');
        $chelper = new \coursecat_helper();
        $summary = '';
        if ($course->has_summary()) {
            $text = $chelper->get_course_formatted_summary($course, ['overflowdiv' => false, 'noclean' => false, 'para' => false]);
            $summary = shorten_text(trim(preg_replace('/\s+/u', ' ', strip_tags($text))), self::SUMMARY_LENGTH);
        }
        return [
            'id' => $course->id,
            'type' => \core_course_renderer::COURSECAT_TYPE_COURSE,
            'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'name' => $chelper->get_course_formatted_name($course),
            'imageurl' => self::image($course),
            'category' => self::category_name($course),
            'summary' => $summary,
            'teachers' => implode(', ', array_column(self::teachers($course), 'name')),
            'enrolicons' => '',
            'hidden' => !$course->visible,
        ];
    }

    /**
     * The image of a course: its first overview image, or the generated pattern of Moodle.
     *
     * @param stdClass|core_course_list_element $course
     * @return string URL
     */
    public static function image($course): string {
        global $CFG, $OUTPUT;
        require_once($CFG->dirroot . '/course/lib.php');
        $record = $course instanceof core_course_list_element ? get_course($course->id) : $course;
        $image = \core_course\external\course_summary_exporter::get_course_image($record);
        return $image ?: $OUTPUT->get_generated_image_for_id($course->id);
    }

    /**
     * The name of the category of a course, as plain text.
     *
     * @param stdClass|core_course_list_element $course
     * @return string '' when the category is missing or hidden from the user.
     */
    public static function category_name($course): string {
        $category = \core_course_category::get($course->category, IGNORE_MISSING);
        return $category ? $category->get_formatted_name(['escape' => false]) : '';
    }

    /**
     * The course contacts (usually teachers), as chosen in the site setting "Course contacts".
     *
     * @param stdClass|core_course_list_element $course
     * @param \moodle_page|null $page The page the pictures are shown on; null when only names are needed.
     * @return array[] Each with name, role (HTML) and profileurl, and with pictureurl when a page is given.
     */
    public static function teachers($course, ?\moodle_page $page = null): array {
        global $DB;
        if (!$course instanceof core_course_list_element) {
            $course = new core_course_list_element($course);
        }
        $contacts = array_slice($course->get_course_contacts(), 0, self::MAX_TEACHERS, true);
        $users = [];
        if ($page && $contacts) {
            // The contacts come without the fields a picture needs.
            $fields = \core_user\fields::for_userpic()->get_sql('', false, '', '', false)->selects;
            $users = $DB->get_records_list('user', 'id', array_keys($contacts), '', $fields);
        }
        $teachers = [];
        foreach ($contacts as $userid => $contact) {
            $teacher = [
                'name' => $contact['username'],
                'role' => $contact['rolename'],
                'profileurl' => (new \moodle_url('/user/view.php', ['id' => $userid, 'course' => $course->id]))->out(false),
            ];
            if (isset($users[$userid])) {
                $picture = new \user_picture($users[$userid]);
                $picture->size = 100;
                $teacher['pictureurl'] = $picture->get_url($page)->out(false);
            }
            $teachers[] = $teacher;
        }
        return $teachers;
    }
}
