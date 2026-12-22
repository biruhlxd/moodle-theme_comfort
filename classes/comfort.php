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
 * Comfort settings each user can choose for themselves: text size, easier reading, contrast,
 * motion, focus mode and colour scheme. They are stored as user preferences and applied as body classes.
 *
 * When the Comfort Mode plugin (local_comfortmode) is installed it offers these settings for every theme, so this
 * theme leaves them to it and keeps only the colour scheme, which Comfort Mode does not have.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class comfort {
    /** @var string Preference holding the text size in percent. */
    const PREF_TEXTSIZE = 'theme_comfort_textsize';
    /** @var string Preference for easier-reading text. */
    const PREF_EASYREAD = 'theme_comfort_easyread';
    /** @var string Preference for high contrast. */
    const PREF_CONTRAST = 'theme_comfort_contrast';
    /** @var string Preference for reduced motion. */
    const PREF_REDUCEMOTION = 'theme_comfort_reducemotion';
    /** @var string Preference for focus mode. */
    const PREF_FOCUS = 'theme_comfort_focus';
    /** @var string Preference holding the colour scheme: default, light, dark or auto. */
    const PREF_COLOURSCHEME = 'theme_comfort_colourscheme';

    /** @var string The cookie that holds the colour scheme of visitors who are not logged in and guests. */
    const COOKIE = 'MoodleComfortScheme';

    /** @var string[] Colour schemes a site can default to. */
    const SCHEMES = ['light', 'dark', 'auto'];

    /** @var int[] Allowed text sizes in percent. */
    const TEXTSIZES = [100, 115, 130];

    /**
     * The on/off preferences and the body class each one adds.
     *
     * @return array<string, string>
     */
    public static function toggles(): array {
        return [
            self::PREF_EASYREAD => 'comfort-easyread',
            self::PREF_CONTRAST => 'comfort-contrast',
            self::PREF_REDUCEMOTION => 'comfort-reducemotion',
            self::PREF_FOCUS => 'comfort-focus',
        ];
    }

    /**
     * Whether the Comfort Mode plugin is installed, in which case it handles text size and the other options.
     *
     * @return bool
     */
    public static function comfortmode_installed(): bool {
        return !empty(get_config('local_comfortmode', 'version'));
    }

    /**
     * Definitions for the core user preference API (see theme_comfort_user_preferences()).
     *
     * @return array
     */
    public static function preference_definitions(): array {
        $definitions = [
            self::PREF_TEXTSIZE => [
                'type' => PARAM_INT,
                'null' => NULL_NOT_ALLOWED,
                'default' => 100,
                'choices' => self::TEXTSIZES,
                'permissioncallback' => [\core_user::class, 'is_current_user'],
            ],
            self::PREF_COLOURSCHEME => [
                'type' => PARAM_ALPHA,
                'null' => NULL_NOT_ALLOWED,
                'default' => 'default',
                'choices' => array_merge(['default'], self::SCHEMES),
                'permissioncallback' => [\core_user::class, 'is_current_user'],
            ],
        ];
        foreach (array_keys(self::toggles()) as $name) {
            $definitions[$name] = [
                'type' => PARAM_BOOL,
                'null' => NULL_NOT_ALLOWED,
                'default' => 0,
                'permissioncallback' => [\core_user::class, 'is_current_user'],
            ];
        }
        return $definitions;
    }

    /**
     * Body classes for the given user's comfort settings. Guests and logged-out visitors get none, and neither does
     * anyone when Comfort Mode is installed.
     *
     * @param \stdClass|null $user Defaults to the current user.
     * @return string[]
     */
    public static function body_classes(?\stdClass $user = null): array {
        global $USER;
        $user = $user ?? $USER;
        if (empty($user->id) || isguestuser($user) || self::comfortmode_installed()) {
            return [];
        }

        $classes = [];
        $size = (int) get_user_preferences(self::PREF_TEXTSIZE, 100, $user);
        if ($size !== 100 && in_array($size, self::TEXTSIZES, true)) {
            $classes[] = 'comfort-text-' . $size;
        }
        foreach (self::toggles() as $name => $class) {
            if (get_user_preferences($name, 0, $user)) {
                $classes[] = $class;
            }
        }
        return $classes;
    }

    /**
     * Whether this Moodle can show the dark scheme. It needs Bootstrap 5.3's colour modes, which Moodle has from 5.0;
     * on Moodle 4.5 (Bootstrap 4) the theme is light only.
     *
     * The code on disk decides, not the database, so the stylesheet is right during an upgrade from 4.5 too.
     *
     * @return bool
     */
    public static function dark_supported(): bool {
        static $supported = null;
        if ($supported === null) {
            $supported = version_compare((string) moodle_major_version(true), '5.0', '>=');
        }
        return $supported;
    }

    /**
     * The colour scheme to use: the user's own choice, or the site default. Always light on Moodle 4.5.
     *
     * @param \stdClass|null $user Defaults to the current user.
     * @return string light, dark or auto
     */
    public static function colour_scheme(?\stdClass $user = null): string {
        global $USER;
        if (!self::dark_supported()) {
            return 'light';
        }
        $user = $user ?? $USER;
        if (!empty($user->id) && !isguestuser($user)) {
            $choice = get_user_preferences(self::PREF_COLOURSCHEME, 'default', $user);
        } else if ((int) ($user->id ?? 0) === (int) ($USER->id ?? 0)) {
            // Only the visitor making this request has their choice here.
            $choice = $_COOKIE[self::COOKIE] ?? '';
        }
        if (isset($choice) && in_array($choice, self::SCHEMES, true)) {
            return $choice;
        }
        $site = get_config('theme_comfort', 'colourscheme');
        return in_array($site, self::SCHEMES, true) ? $site : 'light';
    }

    /**
     * Keep a colour scheme for the current user: in their preferences, or in a cookie for a year for visitors who are
     * not logged in and guests.
     *
     * @param string $scheme light, dark or auto
     */
    public static function set_colour_scheme(string $scheme): void {
        global $CFG;
        if (!in_array($scheme, self::SCHEMES, true)) {
            throw new \coding_exception('Unknown colour scheme: ' . $scheme);
        }
        if (isloggedin() && !isguestuser()) {
            set_user_preference(self::PREF_COLOURSCHEME, $scheme);
            return;
        }
        $_COOKIE[self::COOKIE] = $scheme;
        if ((defined('PHPUNIT_TEST') && PHPUNIT_TEST) || headers_sent()) {
            return;
        }
        setcookie(self::COOKIE, $scheme, [
            'expires' => time() + YEARSECS,
            'path' => empty($CFG->sessioncookiepath) ? '/' : $CFG->sessioncookiepath,
            'domain' => $CFG->sessioncookiedomain ?? '',
            'secure' => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Whether the light/dark switch is shown in the navigation bar.
     *
     * @return bool
     */
    public static function switch_enabled(): bool {
        if (!self::dark_supported()) {
            return false;
        }
        $enabled = get_config('theme_comfort', 'colourschemeswitch');
        return $enabled === false || !empty($enabled);
    }
}
