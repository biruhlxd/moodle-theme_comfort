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
 * Block region definitions. Kept out of lib.php because config.php loads this file very early.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The block regions this theme adds on top of Boost's side-pre drawer.
 *
 * Key is the template-safe name, value is the Moodle region name.
 *
 * @return array<string, string>
 */
function theme_comfort_get_extra_regions(): array {
    return [
        'hero' => 'comfort-hero',
        'top' => 'comfort-top',
        'bottom' => 'comfort-bottom',
    ];
}

/**
 * Regions for a page layout: Boost's drawer plus the theme's own.
 *
 * @return string[] Moodle region names.
 */
function theme_comfort_get_layout_regions(): array {
    return array_merge(['side-pre'], array_values(theme_comfort_get_extra_regions()));
}
