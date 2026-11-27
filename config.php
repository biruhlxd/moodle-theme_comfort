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
 * Theme configuration: a Boost child theme that adds hero, top and bottom block regions.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/locallib.php');

$THEME->name = 'comfort';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;

$THEME->scss = function ($theme) {
    return theme_comfort_get_main_scss_content($theme);
};
$THEME->prescsscallback = 'theme_comfort_get_pre_scss';
$THEME->extrascsscallback = 'theme_comfort_get_extra_scss';
$THEME->csspostprocess = 'theme_comfort_process_css';

// Layouts that carry the extra regions. They use Boost's own drawers layout file ('theme' => 'boost')
// rather than a copy, so Boost's chrome stays correct across Moodle releases; the regions are added
// by theme_comfort\output\core_renderer. Every other layout is inherited from Boost unchanged.
$regions = theme_comfort_get_layout_regions();
$base = ['theme' => 'boost', 'file' => 'drawers.php', 'regions' => $regions, 'defaultregion' => 'side-pre'];
$THEME->layouts = [
    'standard' => $base,
    'course' => $base + ['options' => ['langmenu' => true]],
    'coursecategory' => $base,
    'incourse' => $base,
    'frontpage' => $base + ['options' => ['nonavbar' => true]],
    'mydashboard' => $base + ['options' => ['nonavbar' => true, 'langmenu' => true]],
    'mycourses' => $base + ['options' => ['nonavbar' => true]],
];
