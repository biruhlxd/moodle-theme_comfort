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
 * English strings for theme_comfort.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accentcolor'] = 'Accent colour';
$string['accentcolor_desc'] = 'Secondary colour used for muted buttons and badges. Leave empty to use the style kit.';
$string['advancedsettings'] = 'Advanced';
$string['brandcolor'] = 'Brand colour';
$string['brandcolor_desc'] = 'Main colour for buttons, links and highlights. Leave empty to use the style kit.';
$string['choosereadme'] = 'Comfort is a Boost child theme with style kits, extra block regions, course cards, a designed site home and login page, a site footer, dark mode and comfort settings each person can set for themselves.';
$string['chromesettings'] = 'Footer';
$string['colourscheme'] = 'Colour scheme';
$string['colourscheme_auto'] = 'Follow device setting';
$string['colourscheme_dark'] = 'Dark';
$string['colourscheme_default'] = 'Site default';
$string['colourscheme_desc'] = 'The colour scheme for everyone who has not chosen their own in Comfort settings. "Follow device setting" uses dark when the visitor\'s device is set to dark.';
$string['colourscheme_light'] = 'Light';
$string['colourschemeswitch'] = 'Light/dark switch';
$string['colourschemeswitch_desc'] = 'A moon or sun button in the navigation bar that switches between light and dark in one click. Everyone can use it, including guests and visitors who are not logged in (their choice is kept in a cookie).';
$string['comfortmodeinstalled'] = 'Text size, easier reading, contrast, motion and focus mode are set in <a href="{$a}">Comfort Mode</a>. Choose your colour scheme here.';
$string['comfortsaved'] = 'Your comfort settings have been saved.';
$string['comfortsettings'] = 'Comfort settings';
$string['comfortsettings_desc'] = 'Change how pages look for you. These settings only affect your own account.';
$string['configtitle'] = 'Comfort';
$string['contrast'] = 'High contrast';
$string['contrast_desc'] = 'Darker text, stronger borders, underlined links and a clear focus outline.';
$string['coursecards'] = 'Course cards';
$string['coursecards_desc'] = 'Show courses as cards with their image, category, summary and teachers on category pages, the site home and in search results.';
$string['coursesettings'] = 'Courses';
$string['easyread'] = 'Easier reading';
$string['easyread_desc'] = 'A plainer font with more space between letters, words and lines.';
$string['focusmode'] = 'Focus mode';
$string['focusmode_desc'] = 'Hide the side drawers and footer and keep the page content in a narrower column.';
$string['fontfamily'] = 'Font family';
$string['fontfamily_desc'] = 'A CSS font stack, for example "Inter", sans-serif. Leave empty to use Manrope, which comes with the theme.';
$string['footer'] = 'Footer';
$string['footer_desc'] = 'A footer at the bottom of every page. It is shown as soon as it has a text or links; leave everything empty for no footer. The texts can use the multi-language filter.';
$string['footer_label'] = 'Site footer';
$string['footercopyright'] = 'Copyright line';
$string['footercopyright_desc'] = 'Leave empty for "© year and the name of the site". Write {year} where the current year should be.';
$string['footerlinks'] = 'Columns of links';
$string['footerlinks_desc'] = 'Up to three columns. Write the heading of a column on a line of its own, then its links, one per line, as: text | address. An address starts with https:// or mailto:, or with / for a page of this site, such as /course/index.php.';
$string['footertext'] = 'About text';
$string['footertext_desc'] = 'A sentence or two about your organisation, shown under the name of the site.';
$string['frontpageheading'] = 'Welcome heading';
$string['frontpageheading_default'] = 'Welcome to {$a}';
$string['frontpageheading_desc'] = 'Leave empty for "Welcome to" followed by the site name.';
$string['frontpagehero'] = 'Show a welcome on the site home';
$string['frontpagehero_desc'] = 'A welcome section at the top of the site home with a heading, text and a button: Log in for visitors, My courses for people who are logged in. It is hidden when you put blocks in the Hero region of the site home. On Moodle 5.2 and later, the Home page must be on (Site administration > Appearance > Navigation > Enable Home), and visitors only see it when Force users to log in is off.';
$string['frontpagesettings'] = 'Site home';
$string['frontpagetext'] = 'Welcome text';
$string['frontpagetext_desc'] = 'Optional text under the heading.';
$string['generalsettings'] = 'General';
$string['homeallcourses'] = 'All courses';
$string['homecategories'] = 'Categories';
$string['homecategories_desc'] = 'Show the top course categories that have courses, each with its number of courses, as tiles that lead to the category.';
$string['homecategoriesheading'] = 'Heading of the categories';
$string['homecategoriesheading_default'] = 'Browse by category';
$string['homecourses'] = '{$a} courses';
$string['homefeatured'] = 'Featured courses';
$string['homefeatured_chosen'] = 'The courses listed below';
$string['homefeatured_desc'] = 'Show up to six courses as cards on the site home. People only see the courses they are allowed to see.';
$string['homefeatured_newest'] = 'The newest courses';
$string['homefeatured_off'] = 'None';
$string['homefeaturedcourses'] = 'Courses to feature';
$string['homefeaturedcourses_desc'] = 'One course per line: its short name or its id. They are shown in this order. Used when "The courses listed below" is chosen above.';
$string['homefeaturedheading'] = 'Heading of the featured courses';
$string['homefeaturedheading_default'] = 'Featured courses';
$string['homeheading_desc'] = 'Leave empty to use "{$a}".';
$string['homesections'] = 'Sections';
$string['homesections_desc'] = 'Sections for the site home, before its content: featured courses and categories. A section with nothing in it is not shown. The texts can use the multi-language filter.';
$string['loginpanel_heading'] = 'Welcome to {$a}';
$string['loginpanel_point1'] = 'Your courses and progress in one place';
$string['loginpanel_point2'] = 'Pick up where you left off';
$string['loginpanel_point3'] = 'Works on your phone, tablet and computer';
$string['loginpanel_text'] = 'Log in to continue your learning.';
$string['pluginname'] = 'Comfort';
$string['privacy:metadata:preference:colourscheme'] = 'The colour scheme the user chose.';
$string['privacy:metadata:preference:contrast'] = 'Whether the user turned on high contrast.';
$string['privacy:metadata:preference:easyread'] = 'Whether the user turned on easier reading.';
$string['privacy:metadata:preference:focus'] = 'Whether the user turned on focus mode.';
$string['privacy:metadata:preference:reducemotion'] = 'Whether the user turned on reduced motion.';
$string['privacy:metadata:preference:textsize'] = 'The text size the user chose.';
$string['rawscss'] = 'Raw SCSS';
$string['rawscss_desc'] = 'SCSS added after all other styles.';
$string['rawscsspre'] = 'Raw initial SCSS';
$string['rawscsspre_desc'] = 'SCSS added before Bootstrap is compiled, for example variable overrides.';
$string['reducemotion'] = 'Reduce motion';
$string['reducemotion_desc'] = 'Turn off animations and smooth scrolling.';
$string['region-comfort-bottom'] = 'Bottom';
$string['region-comfort-hero'] = 'Hero';
$string['region-comfort-top'] = 'Top';
$string['region-side-pre'] = 'Right';
$string['setup'] = 'Quick setup';
$string['setup_apply'] = 'Apply and see the site home';
$string['setup_categories'] = 'Show the course categories on the site home';
$string['setup_done'] = 'The theme is set up. This is your site home; everything can be changed in the theme settings.';
$string['setup_enablehome'] = 'Switch on the site home';
$string['setup_enablehome_help'] = 'The site home is switched off on this site, so everyone is sent to their dashboard, and the welcome and the sections of the site home are not seen by anyone. This switches it on (Site administration > Appearance > Navigation > Enable Home).';
$string['setup_intro'] = 'A few choices that make a new site look finished. Everything here, and much more, is in the <a href="{$a}">theme settings</a>, where you can change it later.';
$string['setup_links'] = 'Quick setup and settings file';
$string['setup_links_desc'] = '<a href="{$a->setup}">Quick setup</a> asks a few questions and sets up the site home and the footer. <a href="{$a->transfer}">Export and import settings</a> saves the settings of the theme as a file, to keep a copy or to use them on another site.';
$string['setup_look'] = 'Look';
$string['setup_standardlinks'] = 'Add footer links to all courses, My courses and the dashboard';
$string['setup_standardlinks_heading'] = 'Learn';
$string['stylekit'] = 'Style kit';
$string['stylekit_comfort'] = 'Comfort';
$string['stylekit_desc'] = 'A ready-made colour palette. The brand and accent colours below override it when set.';
$string['stylekit_graphite'] = 'Graphite';
$string['stylekit_ocean'] = 'Ocean';
$string['switchtodark'] = 'Switch to dark mode';
$string['switchtolight'] = 'Switch to light mode';
$string['textsize'] = 'Text size';
$string['textsize100'] = 'Standard';
$string['textsize115'] = 'Large';
$string['textsize130'] = 'Extra large';
$string['transfer'] = 'Export and import settings';
$string['transfer_export'] = 'Export settings';
$string['transfer_export_desc'] = 'Download the settings of the theme as a file. Uploaded images are not part of it.';
$string['transfer_file'] = 'Settings file';
$string['transfer_import'] = 'Import settings';
$string['transfer_import_desc'] = 'Choose a file exported from this theme, on this or another site. Its settings replace the current ones; settings that are not in the file keep their value. Export the current settings first if you may want them back.';
$string['transfer_imported'] = '{$a} settings were imported.';
$string['transfer_intro'] = 'Keep a copy of the settings of the theme before you change them, or use the same settings on another site.';
$string['transfer_notanexport'] = 'That file is not a settings file of the Comfort theme.';
$string['transfer_skipped'] = 'Skipped, because the value is not valid or the theme has no such setting: {$a}.';
