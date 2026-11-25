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
 * What surrounds every page: the site footer.
 *
 * @package    theme_comfort
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class chrome {
    /** @var int The most columns of links in the footer. */
    const MAX_COLUMNS = 3;

    /** @var int The most links in a column of the footer. */
    const MAX_LINKS = 8;

    /** @var string[] Page layouts that get no site footer. */
    const NO_FOOTER_LAYOUTS = ['embedded', 'popup', 'frametop', 'maintenance', 'print', 'redirect', 'secure', 'login', 'base'];

    /**
     * A web address from the settings, made safe to link to.
     *
     * @param string $url An address starting with https://, http:// or mailto:, or a path on this site starting with /.
     * @return string The address to use, or '' when it is none of these.
     */
    public static function clean_url(string $url): string {
        $url = trim($url);
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return (new \moodle_url($url))->out(false);
        }
        if (preg_match('~^mailto:(.+)$~i', $url, $matches)) {
            return validate_email($matches[1]) ? 'mailto:' . $matches[1] : '';
        }
        if (preg_match('~^https?://~i', $url)) {
            return clean_param($url, PARAM_URL);
        }
        return '';
    }

    /**
     * The columns of links of the footer.
     *
     * The setting has a line without a vertical bar for the heading of each column, followed by its links,
     * one per line, written as: text | address.
     *
     * @return array[] Each with heading and links (list of text and url).
     */
    public static function footer_columns(): array {
        $context = \context_system::instance();
        $columns = [];
        $current = -1;
        foreach (preg_split('/\R/u', (string)get_config('theme_comfort', 'footerlinks')) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (!str_contains($line, '|')) {
                if (count($columns) >= self::MAX_COLUMNS) {
                    break;
                }
                $columns[++$current] = [
                    'heading' => format_string($line, true, ['context' => $context, 'escape' => false]),
                    'links' => [],
                ];
                continue;
            }
            [$text, $url] = array_map('trim', explode('|', $line, 2));
            $url = self::clean_url($url);
            if ($current < 0 || $text === '' || $url === '' || count($columns[$current]['links']) >= self::MAX_LINKS) {
                continue;
            }
            $columns[$current]['links'][] = [
                'text' => format_string($text, true, ['context' => $context, 'escape' => false]),
                'url' => $url,
            ];
        }
        return array_values(array_filter($columns, fn($column) => $column['links']));
    }

    /**
     * The site footer, for the template theme_comfort/site_footer.
     *
     * @return array|null Null when the footer has no text and no links: then it is not shown.
     */
    public static function footer(): ?array {
        global $SITE;
        $context = \context_system::instance();
        $text = trim((string)get_config('theme_comfort', 'footertext'));
        $columns = self::footer_columns();
        if ($text === '' && !$columns) {
            return null;
        }
        $sitename = format_string($SITE->fullname, true, ['context' => $context, 'escape' => false]);
        $copyright = trim((string)get_config('theme_comfort', 'footercopyright'));
        $copyright = $copyright === '' ? '© {year} ' . $sitename
            : format_string($copyright, true, ['context' => $context, 'escape' => false]);
        return [
            'sitename' => $sitename,
            'text' => $text === '' ? '' : format_string($text, true, ['context' => $context, 'escape' => false]),
            'columns' => $columns,
            'copyright' => str_replace('{year}', date('Y'), $copyright),
        ];
    }
}
