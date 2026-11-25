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

/**
 * Tests for the course cards.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(course_info::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\theme_comfort\output\core\course_renderer::class)]
final class course_info_test extends \advanced_testcase {
    /** @var \stdClass A course with completion: section 1 with two pages, section 2 hidden, section 3 with one page. */
    private $course;

    /** @var \stdClass[] The pages of the course, in order. */
    private $pages = [];

    /** @var \stdClass A learner in the course. */
    private $learner;

    /** @var \stdClass The teacher of the course. */
    private $teacher;

    /**
     * A course with a teacher and a learner.
     */
    protected function setUp(): void {
        global $CFG, $DB;
        parent::setUp();
        require_once($CFG->libdir . '/completionlib.php');
        require_once($CFG->dirroot . '/course/lib.php');
        $this->resetAfterTest();
        $CFG->theme = 'comfort';
        $CFG->enablecompletion = 1;
        set_config('coursecards', 1, 'theme_comfort');

        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Health & Safety']);
        $this->course = $generator->create_course(['fullname' => 'Lifting & carrying', 'category' => $category->id,
            'summary' => '<p>Lift <b>safely</b>.</p>', 'enablecompletion' => 1, 'numsections' => 3]);
        foreach ([1, 1, 2, 3] as $section) {
            $this->pages[] = $generator->create_module('page', ['course' => $this->course->id, 'section' => $section,
                'completion' => COMPLETION_TRACKING_MANUAL]);
        }
        $DB->set_field('course_sections', 'name', 'Basics & habits', ['course' => $this->course->id, 'section' => 1]);
        // Hiding a section hides its activities too.
        $DB->set_field('course_sections', 'visible', 0, ['course' => $this->course->id, 'section' => 2]);
        $DB->set_field('course_modules', 'visible', 0, ['id' => $this->pages[2]->cmid]);
        rebuild_course_cache($this->course->id, true);

        $this->learner = $generator->create_and_enrol($this->course, 'student');
        $this->teacher = $generator->create_and_enrol($this->course, 'editingteacher', ['firstname' => 'Ada',
            'lastname' => 'Lovelace']);
        $CFG->coursecontact = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
    }

    /**
     * The course renderer of the theme, on a page of its own.
     *
     * @return \theme_comfort\output\core\course_renderer
     */
    private function renderer(): \core_course_renderer {
        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/course/index.php');
        $page->force_theme('comfort');
        return $page->get_renderer('core', 'course');
    }

    /**
     * Teachers come with their name and role, and with a picture when a page is given.
     */
    public function test_teachers(): void {
        $teachers = course_info::teachers($this->course);
        $this->assertCount(1, $teachers);
        $this->assertSame('Ada Lovelace', $teachers[0]['name']);
        $this->assertArrayNotHasKey('pictureurl', $teachers[0]);

        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');
        $teachers = course_info::teachers($this->course, $page);
        $this->assertStringContainsString('/u/', $teachers[0]['pictureurl']);
        $this->assertDebuggingNotCalled();
    }

    /**
     * A category page shows its courses as cards in a grid; with the setting off it shows Moodle's own list.
     */
    public function test_course_cards(): void {
        $this->setUser($this->learner);
        $html = $this->renderer()->course_category($this->course->category);
        $this->assertStringContainsString('comfort-coursecards', $html);
        $this->assertStringContainsString('comfort-coursecard coursebox', $html);
        $this->assertStringContainsString('Lifting &amp; carrying', $html);
        $this->assertStringContainsString('Health &amp; Safety</span>', $html);
        $this->assertStringContainsString('Lift safely.', $html);
        $this->assertStringContainsString('Ada Lovelace', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);

        // A category without courses gets no grid.
        $empty = $this->getDataGenerator()->create_category();
        $this->assertStringNotContainsString('comfort-coursecards', $this->renderer()->course_category($empty->id));

        set_config('coursecards', 0, 'theme_comfort');
        $html = $this->renderer()->course_category($this->course->category);
        $this->assertStringNotContainsString('comfort-coursecard', $html);
        $this->assertStringContainsString('coursebox', $html);
    }
}
