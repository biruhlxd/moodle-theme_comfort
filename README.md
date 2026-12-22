# theme_comfort

Comfort, a Boost child theme for Moodle 4.5 to 5.3. Plugin folder name: `theme/comfort`.

To install, put the theme in `theme/comfort` or upload its zip through Site administration > Plugins > Install
plugins. A zip with the single top-level folder Moodle expects can be built with
`git archive --prefix=comfort/ -o theme_comfort.zip HEAD`.

## What it does
- **A designed look, not just colours.** Manrope type, an ink hero with soft glows in the brand colour, a branded
  login page instead of Moodle's own, course banners from the course image, and rounded cards throughout.
- **Style kits.** Three ready-made palettes (Comfort, Ocean and Graphite), all WCAG AA with white text. Brand and
  accent colours override the kit when set.
- **A finished first impression.** A welcome section on the site home (heading, text and a Log in or My courses
  button) and a login page on the style kit's gradient.
- **Site home sections.** Featured courses (the newest, or the ones you list) and categories with their number of
  courses, set up on the Site home tab without any blocks.
- **Course cards.** Category pages, the site home and search results show courses as cards with their image,
  category, summary and teachers.
- **Site footer.** The name of the site with an about text, up to three columns of links and a copyright line.
- **Extra block regions.** Hero, top and bottom regions on the front page, dashboard, My courses, course and
  category pages, added without copying Boost's layout, so Boost updates keep working.
- **Dark mode.** Light, dark or follow the device, as a site default that each person can change. Dark is set on
  the server, so pages do not flash light first. Dark mode needs Moodle 5.0 or later (Bootstrap 5.3); on Moodle 4.5
  the theme is light only.
- **Comfort settings.** Each person can choose larger text, easier reading, high contrast, reduced motion and a
  focus mode, from Preferences > Comfort settings. When the Comfort Mode plugin (`local_comfortmode`) is installed,
  the theme leaves these to it and keeps only the colour scheme, so people see one set of options.
- **Quick setup, export and import.** One page that asks a few questions and sets up the site home and the footer;
  the settings of the theme as a file, to keep a copy or to use them on another site.

By Biruh Alemnew (Biruh Edtech), biruh@biruh.org.

## Notes for Moodle 5.2 and later
New Moodle 5.2 sites turn the Home page off and force login. To show the site home welcome to visitors, turn on
Site administration > Appearance > Navigation > Enable Home, and turn off Force users to log in.

## Structure
- `config.php`, `locallib.php`: layouts and region definitions. `locallib.php` is separate because config.php loads it early.
- `classes/output/core_renderer.php`: injects the regions through `full_header()`, `course_content_header()` and
  `course_content_footer()`. The layouts use Boost's own `drawers.php`, so nothing is copied from Boost.
- `classes/output/core/course_renderer.php`, `classes/course_info.php`: the course cards.
- `classes/frontpage.php`, `classes/chrome.php`: the site home sections and the site footer.
- `scss/`, `settings.php`, `lib.php`: styling, style kits and admin settings.
- `templates/`: markup for a region, the site home welcome and sections, course cards and banners, and the footer.

## Licence
GNU General Public License v3 or later (`LICENSE`).
