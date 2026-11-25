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
 * Tests for the site footer.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(chrome::class)]
final class chrome_test extends \advanced_testcase {
    /**
     * Each test starts from a fresh site.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Only web addresses, email addresses and paths of this site are linked to.
     */
    public function test_clean_url(): void {
        global $CFG;
        $this->assertSame('https://example.com/a?b=1', chrome::clean_url(' https://example.com/a?b=1 '));
        $this->assertSame($CFG->wwwroot . '/course/index.php', chrome::clean_url('/course/index.php'));
        $this->assertSame('mailto:team@example.com', chrome::clean_url('mailto:team@example.com'));
        $this->assertSame('', chrome::clean_url('javascript:alert(1)'));
        $this->assertSame('', chrome::clean_url('//evil.example.com'));
        $this->assertSame('', chrome::clean_url('mailto:not an address'));
        $this->assertSame('', chrome::clean_url('course/index.php'));
        $this->assertSame('', chrome::clean_url(''));
    }

    /**
     * The footer has columns of links under headings; bad links, links before a heading and empty columns are left out.
     */
    public function test_footer_columns(): void {
        set_config('footerlinks', "Orphan | /a\nLearn & grow\nAll courses | /course/index.php\nBad | javascript:x\n\n"
            . "Empty column\nAbout\nContact | mailto:team@example.com\nFourth\nMore | /b\nFifth\nNo | /c", 'theme_comfort');
        $columns = chrome::footer_columns();
        $this->assertSame(['Learn & grow', 'About'], array_column($columns, 'heading'));
        $this->assertSame(['All courses'], array_column($columns[0]['links'], 'text'));
        $this->assertSame('mailto:team@example.com', $columns[1]['links'][0]['url']);
    }

    /**
     * There is no footer until it has a text or links.
     */
    public function test_footer(): void {
        global $SITE;
        $this->assertNull(chrome::footer());

        set_config('footertext', 'Courses & more.', 'theme_comfort');
        $footer = chrome::footer();
        $this->assertSame('Courses & more.', $footer['text']);
        $this->assertSame('© ' . date('Y') . ' ' . $SITE->fullname, $footer['copyright']);

        set_config('footercopyright', '© 2019-{year} Example Ltd', 'theme_comfort');
        $this->assertSame('© 2019-' . date('Y') . ' Example Ltd', chrome::footer()['copyright']);
    }

    /**
     * The renderer shows the footer after normal pages only, escaped once.
     */
    public function test_rendering(): void {
        set_config('footertext', 'Courses & more.', 'theme_comfort');
        set_config('footerlinks', "Learn\nAll <b>courses</b> | /course/index.php", 'theme_comfort');
        $renderer = function (string $layout): \theme_comfort\output\core_renderer {
            $page = new \moodle_page();
            $page->set_context(\context_system::instance());
            $page->set_url('/');
            $page->set_pagelayout($layout);
            $page->force_theme('comfort');
            return new \theme_comfort\output\core_renderer($page, RENDERER_TARGET_GENERAL);
        };

        $html = $renderer('standard')->standard_after_main_region_html();
        $this->assertStringContainsString('comfort-footer', $html);
        $this->assertStringContainsString('Courses &amp; more.', $html);
        $this->assertStringNotContainsString('<b>', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertStringNotContainsString('comfort-footer', $renderer('login')->standard_after_main_region_html());
        $this->assertStringNotContainsString('comfort-footer', $renderer('embedded')->standard_after_main_region_html());
    }
}
