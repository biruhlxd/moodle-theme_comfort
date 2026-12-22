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

/**
 * Theme callbacks.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Ready-made palettes. Every colour meets WCAG AA (4.5:1) for white text on it.
 *
 * @return array<string, array{primary: string, secondary: string}>
 */
function theme_comfort_style_kits(): array {
    return [
        'comfort' => ['primary' => '#0f766e', 'secondary' => '#334155'],
        'ocean' => ['primary' => '#0369a1', 'secondary' => '#0f766e'],
        'graphite' => ['primary' => '#334155', 'secondary' => '#64748b'],
    ];
}

/**
 * Sass variables set before Bootstrap is compiled: style kit, then explicit colours and font.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_comfort_get_pre_scss($theme): string {
    $vars = [];

    $kits = theme_comfort_style_kits();
    $kit = $kits[$theme->settings->stylekit ?? 'comfort'] ?? $kits['comfort'];
    $vars['primary'] = $kit['primary'];
    $vars['secondary'] = $kit['secondary'];

    // Explicit colours override the kit.
    foreach (['brandcolor' => 'primary', 'accentcolor' => 'secondary'] as $setting => $target) {
        if (!empty($theme->settings->$setting)) {
            $vars[$target] = $theme->settings->$setting;
        }
    }

    // Manrope, bundled with the theme (fonts/), unless the site sets its own font.
    $vars['font-family-sans-serif'] = !empty($theme->settings->fontfamily) ? $theme->settings->fontfamily
        : '"Manrope", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';

    $scss = '';
    foreach ($vars as $name => $value) {
        $scss .= '$' . $name . ': ' . $value . ";\n";
    }
    return $scss . ($theme->settings->scsspre ?? '');
}

/**
 * Main SCSS: Boost's preset plus this theme's own rules.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_comfort_get_main_scss_content($theme): string {
    global $CFG;
    require_once($CFG->dirroot . '/theme/boost/lib.php');
    $scss = theme_boost_get_main_scss_content(theme_config::load('boost'));
    $files = ['post', 'comfort', 'courses', 'chrome', 'dark'];
    if (!\theme_comfort\comfort::dark_supported()) {
        // Moodle 4.5: Bootstrap 4, so first what the theme uses from Bootstrap 5, and no dark scheme.
        $files = ['compat45', 'post', 'comfort', 'courses', 'chrome'];
    }
    foreach ($files as $file) {
        $scss .= "\n" . file_get_contents(__DIR__ . '/scss/' . $file . '.scss');
    }
    return $scss;
}

/**
 * Admin-entered SCSS appended last.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_comfort_get_extra_scss($theme): string {
    return $theme->settings->scss ?? '';
}

/**
 * User preferences this theme defines, for the core user preference API.
 *
 * @return array
 */
function theme_comfort_user_preferences(): array {
    return \theme_comfort\comfort::preference_definitions();
}

/**
 * Adds "Comfort settings" to the user's Preferences page when this theme is in use.
 *
 * @param navigation_node $navigation
 * @param stdClass $user
 * @param context_user $usercontext
 * @param stdClass $course
 * @param context_course $coursecontext
 */
function theme_comfort_extend_navigation_user_settings(
    navigation_node $navigation,
    $user,
    $usercontext,
    $course,
    $coursecontext
): void {
    global $USER, $PAGE;
    if (isguestuser() || (int) $user->id !== (int) $USER->id || $PAGE->theme->name !== 'comfort') {
        return;
    }
    // With Comfort Mode installed the page holds only the colour scheme, which Moodle 4.5 does not have.
    if (\theme_comfort\comfort::comfortmode_installed() && !\theme_comfort\comfort::dark_supported()) {
        return;
    }
    $navigation->add(
        get_string('comfortsettings', 'theme_comfort'),
        new moodle_url('/theme/comfort/comfort.php'),
        navigation_node::TYPE_SETTING,
        null,
        'theme_comfort_comfort',
        new pix_icon('i/settings', '')
    );
}

/**
 * Light-mode border colours that Moodle and Bootstrap hard-code: $gray-300, $gray-200 and the #ddd used by popovers.
 *
 * @return string[]
 */
function theme_comfort_light_border_colours(): array {
    return ['#dee2e6', '#e9ecef', '#ddd', '#dddddd'];
}

/**
 * Post-processes the compiled CSS: every rule that hard-codes a light border colour gets a matching
 * dark-scheme rule using Bootstrap's dark border colour.
 *
 * Moodle core has dozens of these (course sections, activities, forum posts, grade tables, the login page). Doing it
 * here rather than by hand covers all of them, including ones added in later Moodle releases.
 *
 * @param string $css Compiled CSS.
 * @param theme_config $theme
 * @return string
 */
function theme_comfort_process_css($css, $theme): string {
    if (!\theme_comfort\comfort::dark_supported()) {
        return $css;
    }
    return $css . theme_comfort_dark_border_overrides($css);
}

/**
 * Builds the dark-scheme border overrides for the given CSS.
 *
 * @param string $css
 * @return string Extra CSS, or an empty string.
 */
function theme_comfort_dark_border_overrides(string $css): string {
    $colours = implode('|', array_map('preg_quote', theme_comfort_light_border_colours()));
    $overrides = [];
    // Plain rules only: an at-rule's own "{" is excluded by [^{}], so rules inside @media are matched one by one.
    preg_match_all('/([^{}@]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER);
    foreach ($rules as [, $selectors, $body]) {
        $selectors = trim(preg_replace('#/\*.*?\*/#s', '', $selectors));
        if ($selectors === '' || strpos($selectors, 'data-bs-theme') !== false || strpos($selectors, ':root') !== false) {
            continue;
        }
        $properties = [];
        $pattern = '/(border(?:-(?:top|right|bottom|left))?)(?:-color)?\s*:[^;]*(?:' . $colours . ')(?![0-9a-f])/i';
        if (preg_match_all($pattern, $body, $m)) {
            foreach ($m[1] as $property) {
                $properties[strtolower($property) . '-color'] = true;
            }
        }
        if (!$properties) {
            continue;
        }
        $scoped = [];
        foreach (theme_comfort_split_selectors($selectors) as $selector) {
            $selector = trim($selector);
            if ($selector !== '') {
                $scoped[] = '[data-bs-theme="dark"] ' . $selector;
            }
        }
        $declarations = '';
        foreach (array_keys($properties) as $property) {
            $declarations .= $property . ':var(--bs-border-color);';
        }
        $overrides[] = implode(',', $scoped) . '{' . $declarations . '}';
    }
    return $overrides ? "\n/* theme_comfort: dark-scheme borders */\n" . implode("\n", $overrides) . "\n" : '';
}

/**
 * Splits a selector list on its top-level commas, leaving commas inside :not(), :is() and similar alone.
 *
 * @param string $selectors
 * @return string[]
 */
function theme_comfort_split_selectors(string $selectors): array {
    $parts = [];
    $depth = 0;
    $current = '';
    foreach (str_split($selectors) as $char) {
        if ($char === '(' || $char === '[') {
            $depth++;
        } else if (($char === ')' || $char === ']') && $depth > 0) {
            $depth--;
        } else if ($char === ',' && $depth === 0) {
            $parts[] = $current;
            $current = '';
            continue;
        }
        $current .= $char;
    }
    $parts[] = $current;
    return array_map('trim', $parts);
}
