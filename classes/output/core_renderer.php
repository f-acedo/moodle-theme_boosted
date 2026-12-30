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
 * Core renderer for the Boosted theme.
 *
 * @package   theme_boosted
 * @copyright 2012 Bas Brands, www.basbrands.nl
 * @copyright 2022-2025 koditik dev team
 * @copyright 2026-2027 Fernando Acedo
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boosted\output;

/**
 * Core renderer: Boost's, plus the social icons of the footer and the favicon.
 *
 * @package    theme_boosted
 * @copyright  2012 Bas Brands, www.basbrands.nl
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * Returns html to render socialicons in footer.
     *
     * Each line of the list is "url|title|icon", e.g. "https://facebook.com/|Facebook|fa-facebook-square".
     * Lines without an http(s) URL are skipped.
     *
     * @param string $list The socialiconslist setting.
     * @return string
     */
    public function social_icons($list) {
        if (empty($list)) {
            return '';
        }

        $icons = '';
        foreach (explode("\n", $list) as $line) {
            $fields = array_map('trim', explode('|', $line));
            if (count($fields) < 3) {
                continue;
            }
            $url = clean_param($fields[0], PARAM_URL);
            if (!preg_match('#^https?://#i', $url)) {
                continue;
            }
            $iconclass = preg_replace('/[^a-zA-Z0-9 _-]/', '', $fields[2]);
            $icon = \html_writer::tag('i', '', ['class' => 'fa fa-2x fa-fw ' . $iconclass]);
            $icons .= \html_writer::link(
                $url,
                $icon,
                ['target' => '_blank', 'rel' => 'noopener noreferrer', 'title' => $fields[1]]
            );
        }

        return \html_writer::div($icons, 'socialbox');
    }

    /**
     * Returns the favicon URL: the one uploaded in the Boosted settings, else the site's (Appearance > Logos),
     * else the theme's pix/favicon.ico (Boosted icon).
     *
     * @return \moodle_url|string
     */
    public function favicon() {
        $favicon = $this->page->theme->setting_file_url('favicon', 'favicon');
        if (!empty($favicon)) {
            return $favicon;
        }
        return parent::favicon();
    }

    // End.
}
