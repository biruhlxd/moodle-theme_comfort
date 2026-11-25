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

/**
 * The sections of the site home: figures, featured courses, categories, what people say and questions.
 *
 * Each section is filled from the theme settings and is left out when it is switched off or has nothing to show.
 * The texts are written one item per line, with the parts of an item separated by a vertical bar.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class frontpage {
    /** @var string Featured courses: none. */
    const FEATURED_OFF = 'off';

    /** @var string Featured courses: the newest courses. */
    const FEATURED_NEWEST = 'newest';

    /** @var string Featured courses: the courses listed in the setting. */
    const FEATURED_CHOSEN = 'chosen';

    /** @var int The most featured courses. */
    const MAX_FEATURED = 6;

    /** @var int The most categories. */
    const MAX_CATEGORIES = 8;

    /**
     * A heading from the settings, or the default when the setting is empty.
     *
     * @param string $setting The name of the setting.
     * @return string Plain text.
     */
    public static function heading(string $setting): string {
        $heading = trim((string)get_config('theme_comfort', $setting));
        if ($heading === '') {
            return get_string($setting . '_default', 'theme_comfort');
        }
        return format_string($heading, true, ['context' => \context_system::instance(), 'escape' => false]);
    }

    /**
     * The featured courses the current user may see.
     *
     * @return core_course_list_element[]
     */
    public static function featured_courses(): array {
        global $DB;
        $mode = get_config('theme_comfort', 'homefeatured');
        $courses = [];
        if ($mode === self::FEATURED_NEWEST) {
            // More than needed, since the user may not be allowed to see some of them.
            $records = $DB->get_records_select(
                'course',
                'id <> :site AND visible = 1',
                ['site' => SITEID],
                'timecreated DESC, id DESC',
                '*',
                0,
                self::MAX_FEATURED * 3
            );
        } else if ($mode === self::FEATURED_CHOSEN) {
            // Short names or ids, one per line, shown in the order they are written.
            $setting = (string)get_config('theme_comfort', 'homefeaturedcourses');
            $wanted = array_filter(array_map('trim', preg_split('/\R/u', $setting)));
            $records = [];
            foreach ($wanted as $name) {
                $record = $DB->get_record('course', ['shortname' => $name])
                    ?: (ctype_digit($name) ? $DB->get_record('course', ['id' => (int)$name]) : false);
                if ($record && $record->id != SITEID) {
                    $records[$record->id] = $record;
                }
            }
        } else {
            return [];
        }
        foreach ($records as $record) {
            if (\core_course_category::can_view_course_info($record)) {
                $courses[] = new core_course_list_element($record);
            }
            if (count($courses) >= self::MAX_FEATURED) {
                break;
            }
        }
        return $courses;
    }

    /**
     * The top categories the current user may see, with the number of courses in each.
     *
     * @return array[] Each with name, url and courses.
     */
    public static function categories(): array {
        if (!get_config('theme_comfort', 'homecategories')) {
            return [];
        }
        $categories = [];
        foreach (\core_course_category::top()->get_children() as $category) {
            $count = $category->get_courses_count(['recursive' => true]);
            if (!$count) {
                continue;
            }
            $categories[] = [
                'name' => $category->get_formatted_name(['escape' => false]),
                'url' => (new \moodle_url('/course/index.php', ['categoryid' => $category->id]))->out(false),
                'courses' => $count,
            ];
            if (count($categories) >= self::MAX_CATEGORIES) {
                break;
            }
        }
        return $categories;
    }
}
