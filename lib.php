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
    return $scss . "\n" . file_get_contents(__DIR__ . '/scss/post.scss') . "\n"
        . file_get_contents(__DIR__ . '/scss/comfort.scss') . "\n"
        . file_get_contents(__DIR__ . '/scss/courses.scss') . "\n"
        . file_get_contents(__DIR__ . '/scss/chrome.scss');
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
