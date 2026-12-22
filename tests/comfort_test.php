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
 * Tests for the comfort settings and dark mode.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(comfort::class)]
final class comfort_test extends \advanced_testcase {
    /**
     * Runs each test as if Comfort Mode were not installed, whatever the test site has.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        unset_config('version', 'local_comfortmode');
    }

    /**
     * A user with no preferences gets no classes; chosen ones map to their classes.
     */
    public function test_body_classes(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->assertSame([], comfort::body_classes($user));

        set_user_preference(comfort::PREF_TEXTSIZE, 130, $user);
        set_user_preference(comfort::PREF_FOCUS, 1, $user);
        set_user_preference(comfort::PREF_CONTRAST, 0, $user);
        $this->assertSame(['comfort-text-130', 'comfort-focus'], comfort::body_classes($user));
    }

    /**
     * A text size that is not offered is ignored rather than turned into a class.
     */
    public function test_invalid_text_size_is_ignored(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        set_user_preference(comfort::PREF_TEXTSIZE, 999, $user);
        $this->assertSame([], comfort::body_classes($user));
    }

    /**
     * Guests never get comfort classes.
     */
    public function test_guest_gets_nothing(): void {
        $this->resetAfterTest();
        $this->assertSame([], comfort::body_classes(guest_user()));
    }

    /**
     * Every preference is registered with the core user preference API.
     */
    public function test_preferences_are_registered(): void {
        foreach (array_merge([comfort::PREF_TEXTSIZE], array_keys(comfort::toggles())) as $name) {
            $this->assertNotEmpty(\core_user::get_preference_definition($name), $name);
        }
    }

    /**
     * With Comfort Mode installed, the theme leaves text size and the other options to it.
     */
    public function test_comfortmode_installed(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        set_user_preference(comfort::PREF_FOCUS, 1, $user);
        $this->assertSame(['comfort-focus'], comfort::body_classes($user));

        set_config('version', 2026112600, 'local_comfortmode');
        $this->assertTrue(comfort::comfortmode_installed());
        $this->assertSame([], comfort::body_classes($user));
    }

    /**
     * The user's own scheme wins; otherwise the site default; invalid values fall back safely.
     */
    public function test_colour_scheme(): void {
        if (!comfort::dark_supported()) {
            $this->markTestSkipped('Moodle 4.5 has no dark scheme.');
        }
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();

        $this->assertSame('light', comfort::colour_scheme($user));

        set_config('colourscheme', 'auto', 'theme_comfort');
        $this->assertSame('auto', comfort::colour_scheme($user));

        set_user_preference(comfort::PREF_COLOURSCHEME, 'dark', $user);
        $this->assertSame('dark', comfort::colour_scheme($user));

        set_user_preference(comfort::PREF_COLOURSCHEME, 'default', $user);
        $this->assertSame('auto', comfort::colour_scheme($user));

        set_user_preference(comfort::PREF_COLOURSCHEME, 'purple', $user);
        $this->assertSame('auto', comfort::colour_scheme($user));

        set_config('colourscheme', 'nonsense', 'theme_comfort');
        $this->assertSame('light', comfort::colour_scheme($user));
    }

    /**
     * Guests always get the site default.
     */
    public function test_colour_scheme_guest(): void {
        if (!comfort::dark_supported()) {
            $this->markTestSkipped('Moodle 4.5 has no dark scheme.');
        }
        $this->resetAfterTest();
        unset($_COOKIE[comfort::COOKIE]);
        set_config('colourscheme', 'dark', 'theme_comfort');
        $this->setGuestUser();
        $this->assertSame('dark', comfort::colour_scheme());

        comfort::set_colour_scheme('light');
        $this->assertSame('light', comfort::colour_scheme());
        $this->assertNull(get_user_preferences(comfort::PREF_COLOURSCHEME));

        // Another visitor's request does not read this cookie for a different user.
        $user = $this->getDataGenerator()->create_user();
        $this->assertSame('dark', comfort::colour_scheme($user));
        unset($_COOKIE[comfort::COOKIE]);
    }

    /**
     * Logged-in users who use the switch keep the choice in their preferences.
     */
    public function test_set_colour_scheme_user(): void {
        if (!comfort::dark_supported()) {
            $this->markTestSkipped('Moodle 4.5 has no dark scheme.');
        }
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        comfort::set_colour_scheme('dark');
        $this->assertSame('dark', get_user_preferences(comfort::PREF_COLOURSCHEME));
        $this->assertArrayNotHasKey(comfort::COOKIE, $_COOKIE);
        $this->assertSame('dark', comfort::colour_scheme());
    }

    /**
     * Moodle 4.5 is always light, whatever the site or the user chose, has no switch and no dark-scheme CSS.
     */
    public function test_light_only_on_moodle_45(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/comfort/lib.php');
        if (comfort::dark_supported()) {
            $this->markTestSkipped('Moodle 5.0 and later have the dark scheme.');
        }
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        set_config('colourscheme', 'auto', 'theme_comfort');
        set_user_preference(comfort::PREF_COLOURSCHEME, 'dark', $user);
        $this->assertSame('light', comfort::colour_scheme($user));
        $this->assertFalse(comfort::switch_enabled());
        $this->assertSame('.a{border:1px solid #dee2e6}', theme_comfort_process_css('.a{border:1px solid #dee2e6}', null));
    }

    /**
     * Light borders get dark-scheme overrides; commas inside :not() are not treated as selector separators.
     */
    public function test_dark_border_overrides(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/comfort/lib.php');

        $css = '.a,.b:not(.c,.d){border-bottom:1px solid #dee2e6;color:red}'
            . '@media (min-width:576px){.e{border-color:#e9ecef}}'
            . '.f{border:1px solid #000}'
            . '[data-bs-theme="dark"] .g{border-color:#dee2e6}';
        $out = theme_comfort_dark_border_overrides($css);

        $this->assertStringContainsString(
            '[data-bs-theme="dark"] .a,[data-bs-theme="dark"] .b:not(.c,.d){border-bottom-color:var(--bs-border-color);}',
            $out
        );
        $this->assertStringContainsString('[data-bs-theme="dark"] .e{border-color:var(--bs-border-color);}', $out);
        $this->assertStringNotContainsString('.f', $out);
        $this->assertStringNotContainsString('.g', $out);
        $this->assertSame('', theme_comfort_dark_border_overrides('.x{border:0}'));
        // A longer colour that merely starts with #ddd is not a light grey.
        $this->assertSame('', theme_comfort_dark_border_overrides('.y{border:1px solid #ddd123}'));
    }

    /**
     * Selector lists split only on top-level commas.
     */
    public function test_split_selectors(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/comfort/lib.php');
        $this->assertSame(
            ['.a', '.b:not(.c,.d)', '[x="1,2"] .e'],
            theme_comfort_split_selectors('.a, .b:not(.c,.d), [x="1,2"] .e')
        );
    }
}
