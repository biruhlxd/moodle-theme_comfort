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
 * The light/dark switch in the navigation bar: keeps the chosen scheme and goes back to the page.
 *
 * Works for everyone, including visitors who are not logged in and guests, whose choice is kept in a cookie.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- visitors who are not logged in choose a scheme too.
require_once(__DIR__ . '/../../config.php');

use theme_comfort\comfort;

$scheme = required_param('scheme', PARAM_ALPHA);
$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);
require_sesskey();

if (!comfort::switch_enabled() || !in_array($scheme, ['light', 'dark'], true)) {
    throw new \moodle_exception('invalidparameter', 'debug');
}
comfort::set_colour_scheme($scheme);
redirect(new moodle_url($returnurl ?: '/'));
