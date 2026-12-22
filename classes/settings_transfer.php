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
 * The settings of the theme as a file: to copy them to another site, or to keep a copy before changing them.
 *
 * Uploaded images are not part of the file.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settings_transfer {
    /** @var string What a setting holds: one of a list of values. */
    const TYPE_CHOICE = 'choice';

    /** @var string What a setting holds: on or off. */
    const TYPE_BOOL = 'bool';

    /** @var string What a setting holds: a colour, or nothing. */
    const TYPE_COLOUR = 'colour';

    /** @var string What a setting holds: plain text. */
    const TYPE_TEXT = 'text';

    /** @var string What a setting holds: HTML. */
    const TYPE_HTML = 'html';

    /** @var string What a setting holds: text kept as it is (SCSS, a font list, an address). */
    const TYPE_RAW = 'raw';

    /** @var int The longest value accepted, in bytes. */
    const MAX_LENGTH = 200000;

    /**
     * The settings that are exported and imported, with what each holds.
     *
     * @return array[] Setting name => [type, list of values for a choice].
     */
    public static function settings(): array {
        global $CFG;
        require_once($CFG->dirroot . '/theme/comfort/lib.php');
        $text = [self::TYPE_TEXT];
        $bool = [self::TYPE_BOOL];
        return [
            'stylekit' => [self::TYPE_CHOICE, array_keys(theme_comfort_style_kits())],
            'colourscheme' => [self::TYPE_CHOICE, comfort::SCHEMES],
            'colourschemeswitch' => $bool,
            'brandcolor' => [self::TYPE_COLOUR],
            'accentcolor' => [self::TYPE_COLOUR],
            'fontfamily' => [self::TYPE_RAW],
            'frontpagehero' => $bool,
            'frontpageheading' => $text,
            'frontpagetext' => [self::TYPE_HTML],
            'homefeatured' => [self::TYPE_CHOICE,
                [frontpage::FEATURED_OFF, frontpage::FEATURED_NEWEST, frontpage::FEATURED_CHOSEN]],
            'homefeaturedcourses' => $text,
            'homefeaturedheading' => $text,
            'homecategories' => $bool,
            'homecategoriesheading' => $text,
            'footertext' => $text,
            'footerlinks' => $text,
            'footercopyright' => $text,
            'coursecards' => $bool,
            'scsspre' => [self::TYPE_RAW],
            'scss' => [self::TYPE_RAW],
        ];
    }

    /**
     * The current settings.
     *
     * @return array plugin, release, exported (time) and settings (name => value; settings never saved are left out).
     */
    public static function export(): array {
        $values = [];
        foreach (array_keys(self::settings()) as $name) {
            $value = get_config('theme_comfort', $name);
            if ($value !== false) {
                $values[$name] = (string)$value;
            }
        }
        $plugin = \core_plugin_manager::instance()->get_plugin_info('theme_comfort');
        return [
            'plugin' => 'theme_comfort',
            'release' => (string)($plugin->release ?? ''),
            'exported' => time(),
            'settings' => $values,
        ];
    }

    /**
     * Checks one value, and tidies it.
     *
     * @param string $name The setting.
     * @param mixed $value
     * @return string|null The value to save, or null when it is not acceptable.
     */
    public static function clean(string $name, $value): ?string {
        $definition = self::settings()[$name] ?? null;
        if (!$definition || !is_scalar($value) || strlen((string)$value) > self::MAX_LENGTH) {
            return null;
        }
        $value = (string)$value;
        switch ($definition[0]) {
            case self::TYPE_CHOICE:
                return in_array($value, $definition[1], true) ? $value : null;
            case self::TYPE_BOOL:
                return in_array($value, ['0', '1', ''], true) ? (string)(int)$value : null;
            case self::TYPE_COLOUR:
                return $value === '' || preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value) ? $value : null;
            case self::TYPE_TEXT:
                return clean_param($value, PARAM_TEXT);
            case self::TYPE_HTML:
                return clean_param($value, PARAM_CLEANHTML);
            default:
                return trim($value);
        }
    }

    /**
     * Saves settings from an export.
     *
     * Settings that are not in the file keep their value. Values that are not acceptable, and names that are
     * not settings of this theme, are skipped.
     *
     * @param array $data As returned by {@see export()}.
     * @return array applied (names) and skipped (names).
     * @throws \moodle_exception When the data is not an export of this theme.
     */
    public static function import(array $data): array {
        if (($data['plugin'] ?? '') !== 'theme_comfort' || !isset($data['settings']) || !is_array($data['settings'])) {
            throw new \moodle_exception('transfer_notanexport', 'theme_comfort');
        }
        $applied = [];
        $skipped = [];
        foreach ($data['settings'] as $name => $value) {
            $clean = self::clean((string)$name, $value);
            if ($clean === null) {
                $skipped[] = (string)$name;
                continue;
            }
            set_config($name, $clean, 'theme_comfort');
            $applied[] = (string)$name;
        }
        if ($applied) {
            theme_reset_all_caches();
        }
        return ['applied' => $applied, 'skipped' => $skipped];
    }
}
