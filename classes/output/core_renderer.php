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

namespace theme_comfort\output;

/**
 * Core renderer that places the theme's block regions around Boost's own page chrome.
 *
 * The layouts in config.php use Boost's drawers.php and template unchanged, so the theme keeps
 * working when Boost's layout changes between Moodle releases (it did between 5.1 and 5.2). The
 * regions are injected through three renderer methods that Boost's template already calls.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * HTML attributes, plus Bootstrap's colour mode when the dark scheme is chosen.
     *
     * Setting it on the server means the page is dark from the first paint, with no flash of light content.
     *
     * @return string
     */
    public function htmlattributes() {
        $attributes = parent::htmlattributes();
        if (\theme_comfort\comfort::colour_scheme() === 'dark') {
            $attributes .= ' data-bs-theme="dark"';
        }
        return $attributes;
    }

    /**
     * Head HTML. For the "follow the device" scheme, a two-line script switches to dark before the page paints.
     *
     * @return string
     */
    public function standard_head_html() {
        $output = parent::standard_head_html();
        if (\theme_comfort\comfort::colour_scheme() === 'auto') {
            $output .= '<meta name="color-scheme" content="light dark">' .
                '<script>if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {' .
                'document.documentElement.setAttribute("data-bs-theme", "dark");}</script>';
        }
        return $output;
    }

    /**
     * The navigation bar: the light/dark switch before what plugins add.
     *
     * @return string
     */
    public function navbar_plugin_output() {
        return $this->colour_scheme_switch() . parent::navbar_plugin_output();
    }

    /**
     * The light/dark switch, for everyone including visitors. Both links are output and the stylesheet shows the
     * one that fits the page, so it is right when the scheme follows the device too.
     *
     * @return string
     */
    protected function colour_scheme_switch(): string {
        if (!\theme_comfort\comfort::switch_enabled() || during_initial_install()) {
            return '';
        }
        $html = '';
        foreach (['dark' => 'moon', 'light' => 'sun'] as $scheme => $icon) {
            $url = new \moodle_url('/theme/comfort/colourscheme.php', [
                'scheme' => $scheme,
                'sesskey' => sesskey(),
                'returnurl' => $this->page->url->out_as_local_url(false),
            ]);
            $label = get_string('switchto' . $scheme, 'theme_comfort');
            $html .= \html_writer::link(
                $url,
                \html_writer::tag('i', '', ['class' => 'icon fa fa-' . $icon . ' fa-fw', 'aria-hidden' => 'true']) .
                    \html_writer::span($label, 'visually-hidden'),
                ['class' => 'nav-link comfort-schemeswitch comfort-schemeswitch-' . $scheme, 'title' => $label]
            );
        }
        return \html_writer::div($html, 'popover-region comfort-schemeswitches');
    }

    /**
     * Body attributes, plus the classes for the current user's comfort settings.
     *
     * @param string|array $additionalclasses
     * @return string
     */
    public function body_attributes($additionalclasses = []) {
        if (!is_array($additionalclasses)) {
            $additionalclasses = explode(' ', $additionalclasses);
        }
        return parent::body_attributes(array_merge($additionalclasses, \theme_comfort\comfort::body_classes()));
    }

    /**
     * The site footer, after the page.
     *
     * @return string
     */
    public function standard_after_main_region_html() {
        $html = parent::standard_after_main_region_html();
        if (in_array($this->page->pagelayout, \theme_comfort\chrome::NO_FOOTER_LAYOUTS, true)) {
            return $html;
        }
        $footer = \theme_comfort\chrome::footer();
        return $footer ? $this->render_from_template('theme_comfort/site_footer', $footer) . $html : $html;
    }

    /**
     * Page header, followed by the hero region.
     *
     * @return string
     */
    public function full_header() {
        $hero = $this->extra_region('comfort-hero');
        if ($hero === '' && $this->page->pagelayout === 'frontpage') {
            $hero = $this->frontpage_hero();
        }
        return $this->course_banner() . parent::full_header() . $hero . $this->frontpage_sections();
    }

    /**
     * Sections of the site home, from the theme settings: featured courses and categories, before its content.
     *
     * @return string
     */
    public function frontpage_sections(): string {
        if ($this->page->pagelayout !== 'frontpage' || $this->page->pagetype !== 'site-index') {
            return '';
        }
        $frontpage = \theme_comfort\frontpage::class;
        $featured = array_map([\theme_comfort\course_info::class, 'card'], $frontpage::featured_courses());
        $categories = $frontpage::categories();
        $context = [
            'hasfeatured' => !empty($featured),
            'featured' => $featured,
            'featuredheading' => $frontpage::heading('homefeaturedheading'),
            'allcoursesurl' => (new \moodle_url('/course/index.php'))->out(false),
            'hascategories' => !empty($categories),
            'categories' => $categories,
            'categoriesheading' => $frontpage::heading('homecategoriesheading'),
        ];
        return trim($this->render_from_template('theme_comfort/frontpage_sections', $context));
    }

    /**
     * The course image as a banner above the title, on the main page of a course.
     *
     * @return string
     */
    public function course_banner(): string {
        global $CFG;
        $course = $this->page->course;
        if ($course->id == SITEID || strpos($this->page->pagetype, 'course-view') !== 0) {
            return '';
        }
        require_once($CFG->dirroot . '/course/lib.php');
        $image = \core_course\external\course_summary_exporter::get_course_image($course);
        if (!$image) {
            $image = $this->get_generated_image_for_id($course->id);
        }
        $category = \core_course_category::get($course->category, IGNORE_MISSING);
        return $this->render_from_template('theme_comfort/course_banner', [
            'imageurl' => $image,
            'category' => $category ? $category->get_formatted_name(['escape' => false]) : '',
        ]);
    }

    /**
     * The site home welcome hero, unless an administrator turned it off.
     *
     * Shown only when the hero region has no blocks, so a site that designs its own hero with blocks keeps it.
     *
     * @return string
     */
    public function frontpage_hero(): string {
        global $SITE;
        if (!get_config('theme_comfort', 'frontpagehero')) {
            return '';
        }
        $context = \context_system::instance();

        $heading = trim((string) get_config('theme_comfort', 'frontpageheading'));
        if ($heading === '') {
            $heading = get_string(
                'frontpageheading_default',
                'theme_comfort',
                format_string($SITE->fullname, true, ['context' => $context, 'escape' => false])
            );
        } else {
            $heading = format_string($heading, true, ['context' => $context, 'escape' => false]);
        }

        $text = trim((string) get_config('theme_comfort', 'frontpagetext'));
        $text = $text === '' ? '' : format_text($text, FORMAT_HTML, ['context' => $context]);

        if (isloggedin() && !isguestuser()) {
            $url = new \moodle_url('/my/courses.php');
            $buttontext = get_string('mycourses');
        } else {
            $url = get_login_url();
            $buttontext = get_string('login');
        }

        return $this->render_from_template('theme_comfort/frontpage_hero', [
            'heading' => $heading,
            'text' => $text,
            'buttonurl' => (new \moodle_url($url))->out(false),
            'buttontext' => $buttontext,
            'label' => get_string('region-comfort-hero', 'theme_comfort'),
        ]);
    }

    /**
     * Content header, preceded by the top region.
     *
     * @param bool $onlyifnotcalledbefore
     * @return string
     */
    public function course_content_header($onlyifnotcalledbefore = false) {
        $header = parent::course_content_header($onlyifnotcalledbefore);
        if ($header === '') {
            return $header;
        }
        return $this->extra_region('comfort-top') . $header;
    }

    /**
     * Content footer, followed by the bottom region.
     *
     * @param bool $onlyifnotcalledbefore
     * @return string
     */
    public function course_content_footer($onlyifnotcalledbefore = false) {
        $footer = parent::course_content_footer($onlyifnotcalledbefore);
        if ($footer === '' && $onlyifnotcalledbefore) {
            return $footer;
        }
        return $footer . $this->extra_region('comfort-bottom');
    }

    /**
     * Renders one of the theme's regions, or nothing if this page layout does not have it.
     *
     * A region is shown only when it holds a block, or when an editing user needs somewhere to
     * drop one. Empty regions render no markup at all.
     *
     * @param string $region Moodle region name.
     * @return string
     */
    protected function extra_region(string $region): string {
        if (!$this->page->blocks->is_known_region($region)) {
            return '';
        }
        $html = $this->blocks($region);
        $addbutton = $this->addblockbutton($region);
        $hasblocks = strpos($html, 'data-block=') !== false || !empty($addbutton);
        if (!$hasblocks) {
            return '';
        }
        return $this->render_from_template('theme_comfort/region', [
            'hasblocks' => true,
            'html' => $html,
            'addblockbutton' => $addbutton,
            'name' => $region,
            'label' => get_string('region-' . $region, 'theme_comfort'),
        ]);
    }
}
