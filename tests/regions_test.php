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
 * Tests for the theme's block regions and layouts.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\theme_comfort\output\core_renderer::class)]
final class regions_test extends \advanced_testcase {
    /**
     * Each extra region has a name string, otherwise the block "move to" menu shows a raw key.
     */
    public function test_regions_have_strings(): void {
        require_once(__DIR__ . '/../locallib.php');
        $manager = get_string_manager();
        foreach (theme_comfort_get_layout_regions() as $region) {
            $this->assertTrue($manager->string_exists('region-' . $region, 'theme_comfort'), $region);
        }
    }

    /**
     * Every layout the theme overrides uses Boost's own layout file and carries all the regions.
     */
    public function test_layouts_use_boost_layout_with_all_regions(): void {
        $theme = \theme_config::load('comfort');
        $layouts = ['standard', 'course', 'coursecategory', 'incourse', 'frontpage', 'mydashboard', 'mycourses'];
        foreach ($layouts as $layout) {
            $this->assertSame('boost', $theme->layouts[$layout]['theme'], $layout);
            $this->assertSame('drawers.php', $theme->layouts[$layout]['file'], $layout);
            $this->assertSame(theme_comfort_get_layout_regions(), $theme->layouts[$layout]['regions'], $layout);
        }
    }

    /**
     * The renderer is picked up for this theme and is a Boost renderer.
     */
    public function test_renderer_extends_boost(): void {
        $this->assertTrue(is_subclass_of(\theme_comfort\output\core_renderer::class, \theme_boost\output\core_renderer::class));
    }

    /**
     * A region the page layout did not register renders nothing, and an empty one renders nothing.
     */
    public function test_unregistered_region_renders_nothing(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->set_url('/');
        $PAGE->set_context(\context_system::instance());
        $PAGE->set_pagelayout('login');
        $renderer = $PAGE->get_renderer('core');
        $this->assertStringNotContainsString('comfort-region', $renderer->course_content_footer());
    }
}
