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
 * Tests for the export and import of the settings of the theme.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(settings_transfer::class)]
final class settings_transfer_test extends \advanced_testcase {
    /**
     * Every setting of the settings page is exported.
     */
    public function test_covers_the_settings_page(): void {
        global $CFG;
        $source = file_get_contents($CFG->dirroot . '/theme/comfort/settings.php');
        preg_match_all("~new admin_setting_(?:config[a-z]+|scsscode)\(\s*'theme_comfort/([a-z]+)'~", $source, $matches);
        $onpage = $matches[1];
        sort($onpage);
        $exported = array_keys(settings_transfer::settings());
        sort($exported);
        $this->assertSame($onpage, $exported);
    }

    /**
     * The export has the saved settings.
     */
    public function test_export(): void {
        $this->resetAfterTest();
        set_config('stylekit', 'ocean', 'theme_comfort');
        set_config('footertext', 'Courses & more.', 'theme_comfort');
        $export = settings_transfer::export();
        $this->assertSame('theme_comfort', $export['plugin']);
        $this->assertSame('ocean', $export['settings']['stylekit']);
        $this->assertSame('Courses & more.', $export['settings']['footertext']);
    }

    /**
     * Values are checked by what their setting holds.
     */
    public function test_clean(): void {
        $this->assertSame('ocean', settings_transfer::clean('stylekit', 'ocean'));
        $this->assertNull(settings_transfer::clean('stylekit', 'nosuchkit'));
        $this->assertSame('1', settings_transfer::clean('coursecards', 1));
        $this->assertSame('0', settings_transfer::clean('coursecards', ''));
        $this->assertNull(settings_transfer::clean('coursecards', 'yes'));
        $this->assertSame('#0f766e', settings_transfer::clean('brandcolor', '#0f766e'));
        $this->assertSame('', settings_transfer::clean('brandcolor', ''));
        $this->assertNull(settings_transfer::clean('brandcolor', 'red; } body { display: none'));
        $this->assertSame('Hello alert(1)', settings_transfer::clean('footertext', 'Hello <script>alert(1)</script>'));
        $this->assertStringNotContainsString('<script', settings_transfer::clean('frontpagetext', '<p>Hi</p><script>x()</script>'));
        $this->assertSame('$a: 1;', settings_transfer::clean('scss', ' $a: 1; '));
        $this->assertNull(settings_transfer::clean('stylekit', ['ocean']));
        $this->assertNull(settings_transfer::clean('scss', str_repeat('a', settings_transfer::MAX_LENGTH + 1)));
    }

    /**
     * An import saves what is acceptable, skips the rest and leaves other settings alone.
     */
    public function test_import(): void {
        $this->resetAfterTest();
        set_config('footertext', 'Ours', 'theme_comfort');
        $result = settings_transfer::import(['plugin' => 'theme_comfort', 'settings' => [
            'stylekit' => 'graphite',
            'homecategories' => '1',
            'homefeatured' => 'sideways',
            'nosuchsetting' => 'x',
        ]]);
        $this->assertSame(['stylekit', 'homecategories'], $result['applied']);
        $this->assertSame(['homefeatured', 'nosuchsetting'], $result['skipped']);
        $this->assertSame('graphite', get_config('theme_comfort', 'stylekit'));
        $this->assertSame('1', get_config('theme_comfort', 'homecategories'));
        $this->assertSame('Ours', get_config('theme_comfort', 'footertext'));
        $this->assertFalse(get_config('theme_comfort', 'nosuchsetting'));

        // What was exported can be imported.
        $result = settings_transfer::import(json_decode(json_encode(settings_transfer::export()), true));
        $this->assertSame([], $result['skipped']);
    }

    /**
     * A file that is not an export of this theme is refused.
     */
    public function test_import_refuses_other_files(): void {
        $this->resetAfterTest();
        $this->expectException(\moodle_exception::class);
        settings_transfer::import(['plugin' => 'theme_other', 'settings' => ['stylekit' => 'ocean']]);
    }
}
