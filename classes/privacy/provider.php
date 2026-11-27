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

namespace theme_comfort\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\transform;
use core_privacy\local\request\writer;
use theme_comfort\comfort;

/**
 * Privacy provider: the theme stores each user's comfort settings as user preferences.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\user_preference_provider {
    /**
     * Describes the stored preferences.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference(comfort::PREF_TEXTSIZE, 'privacy:metadata:preference:textsize');
        $collection->add_user_preference(comfort::PREF_COLOURSCHEME, 'privacy:metadata:preference:colourscheme');
        foreach (array_keys(comfort::toggles()) as $name) {
            $collection->add_user_preference($name, 'privacy:metadata:preference:' . self::short_name($name));
        }
        return $collection;
    }

    /**
     * Exports the user's comfort settings.
     *
     * @param int $userid
     */
    public static function export_user_preferences(int $userid): void {
        $size = get_user_preferences(comfort::PREF_TEXTSIZE, null, $userid);
        if ($size !== null) {
            writer::export_user_preference(
                'theme_comfort',
                comfort::PREF_TEXTSIZE,
                $size,
                get_string('privacy:metadata:preference:textsize', 'theme_comfort')
            );
        }
        $scheme = get_user_preferences(comfort::PREF_COLOURSCHEME, null, $userid);
        if ($scheme !== null) {
            writer::export_user_preference(
                'theme_comfort',
                comfort::PREF_COLOURSCHEME,
                $scheme,
                get_string('privacy:metadata:preference:colourscheme', 'theme_comfort')
            );
        }
        foreach (array_keys(comfort::toggles()) as $name) {
            $value = get_user_preferences($name, null, $userid);
            if ($value !== null) {
                writer::export_user_preference(
                    'theme_comfort',
                    $name,
                    transform::yesno($value),
                    get_string('privacy:metadata:preference:' . self::short_name($name), 'theme_comfort')
                );
            }
        }
    }

    /**
     * The preference name without the theme prefix, used for string keys.
     *
     * @param string $name
     * @return string
     */
    private static function short_name(string $name): string {
        return substr($name, strlen('theme_comfort_'));
    }
}
