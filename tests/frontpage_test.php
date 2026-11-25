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
 * Tests for the sections of the site home.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(frontpage::class)]
final class frontpage_test extends \advanced_testcase {
    /**
     * Each test starts from a fresh site.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Headings use the setting, or the default when it is empty.
     */
    public function test_heading(): void {
        $this->assertSame(get_string('homefeaturedheading_default', 'theme_comfort'), frontpage::heading('homefeaturedheading'));
        set_config('homefeaturedheading', 'Start & learn', 'theme_comfort');
        $this->assertSame('Start & learn', frontpage::heading('homefeaturedheading'));
    }

    /**
     * Featured courses: the newest or the chosen ones, and only those the user may see.
     */
    public function test_featured_courses(): void {
        $generator = $this->getDataGenerator();
        $old = $generator->create_course(['shortname' => 'OLD', 'timecreated' => time() - WEEKSECS]);
        $new = $generator->create_course(['shortname' => 'NEW', 'timecreated' => time() - DAYSECS]);
        $hidden = $generator->create_course(['shortname' => 'HIDDEN', 'visible' => 0, 'timecreated' => time()]);
        $this->setUser($generator->create_user());
        $ids = fn() => array_map(fn($course) => (int)$course->id, frontpage::featured_courses());

        $this->assertSame([], $ids(), 'Off by default');

        set_config('homefeatured', frontpage::FEATURED_NEWEST, 'theme_comfort');
        $this->assertSame([(int)$new->id, (int)$old->id], $ids());

        // By short name or id, in the order written; unknown names and hidden courses are left out.
        set_config('homefeatured', frontpage::FEATURED_CHOSEN, 'theme_comfort');
        set_config('homefeaturedcourses', "OLD\nNOSUCH\nHIDDEN\n{$new->id}\n", 'theme_comfort');
        $this->assertSame([(int)$old->id, (int)$new->id], $ids());

        // Someone who may see hidden courses gets the hidden one too.
        $this->setAdminUser();
        $this->assertSame([(int)$old->id, (int)$hidden->id, (int)$new->id], $ids());
    }

    /**
     * Categories: the top categories with courses, with their number of courses.
     */
    public function test_categories(): void {
        $generator = $this->getDataGenerator();
        $safety = $generator->create_category(['name' => 'Health & Safety']);
        $sub = $generator->create_category(['name' => 'Fire', 'parent' => $safety->id]);
        $generator->create_category(['name' => 'Empty']);
        $generator->create_course(['category' => $safety->id]);
        $generator->create_course(['category' => $sub->id]);
        $this->setUser($generator->create_user());

        $this->assertSame([], frontpage::categories(), 'Off by default');

        set_config('homecategories', 1, 'theme_comfort');
        $categories = frontpage::categories();
        $this->assertSame(['Health & Safety'], array_column($categories, 'name'));
        $this->assertSame(2, $categories[0]['courses']);
        $this->assertStringContainsString('categoryid=' . $safety->id, $categories[0]['url']);
    }

    /**
     * The sections are rendered on the site home only, escaped once, and nothing is rendered when all are empty.
     */
    public function test_rendering(): void {
        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Health & Safety']);
        $generator->create_course(['fullname' => 'Lifting & carrying', 'category' => $category->id]);
        $this->setUser($generator->create_user());
        $render = function (string $pagetype = 'site-index'): string {
            $page = new \moodle_page();
            $page->set_context(\context_system::instance());
            $page->set_url('/');
            $page->set_pagelayout('frontpage');
            $page->set_pagetype($pagetype);
            $page->force_theme('comfort');
            return (new \theme_comfort\output\core_renderer($page, RENDERER_TARGET_GENERAL))->frontpage_sections();
        };

        $this->assertSame('', $render());

        set_config('homefeatured', frontpage::FEATURED_NEWEST, 'theme_comfort');
        set_config('homecategories', 1, 'theme_comfort');
        $top = $render();
        $this->assertStringContainsString('Lifting &amp; carrying', $top);
        $this->assertStringContainsString('comfort-home--categories', $top);
        $this->assertStringNotContainsString('&amp;amp;', $top);

        // Not on other pages that use the layout of the site home.
        $this->assertSame('', $render('admin-index'));
    }
}
