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
 * About page settings
 *
 * @package    theme_boosted
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 */

defined('MOODLE_INTERNAL') || die;

// About heading.
$page = new admin_settingpage('theme_boosted_about', get_string('aboutsettings', 'theme_boosted'));

$plugininfo = core_plugin_manager::instance()->get_plugin_info('theme_boosted');
$versionboosted = $plugininfo->release;

// About text.
    $output = '<h5><b>' . get_string('versionmoodle', 'theme_boosted') . '</b> ' . $CFG->release . '</h5>' .
              '<h5><b>' . get_string('versionboosted', 'theme_boosted') . '</b> ' . $versionboosted .
              ' (Build: ' . get_config('theme_boosted', 'version') .
              ')</h5>';

    $output .= '<br><br>';

    $output .= get_string('choosereadme', 'theme_boosted');

    $output .= '<br><br>';

    $output .= get_string('support', 'theme_boosted');
    $output .= get_string('information', 'theme_boosted');

    $output .= '<br><h4>' . get_string('licenses', 'theme_boosted') . '</h4>';

    $output .= '<p><b>' . get_string('licenseboosted', 'theme_boosted') . '</b><br>
                GPL v3 (GNU General Public License) -
                <a href="https://www.gnu.org/licenses/gpl-3.0.html" target="_blank" rel="noopener">
                https://www.gnu.org/licenses/gpl-3.0.html</a></p>';

    $output .= '<p><b>' . get_string('licensefonts', 'theme_boosted') . '</b><br>
                Roboto: Apache License 2.0 - <a href="https://www.apache.org/licenses/LICENSE-2.0" target="_blank" rel="noopener">
                https://www.apache.org/licenses/LICENSE-2.0</a><br>
                ' . get_string('licenseotherfonts', 'theme_boosted') . ' SIL Open Font License v1.1 -
                <a href="https://openfontlicense.org/open-font-license-official-text/" target="_blank" rel="noopener">
                https://openfontlicense.org/open-font-license-official-text/</a><br></p>';

    $output .= '<br><p><span style="font-weight: bolder;">Boosted</span><br>
                &copy; 2022-2025 koditik dev team<br>&copy; 2026-2027 Fernando Acedo</p>';
    $output .= '<p>' . get_string('notaffiliated', 'theme_boosted') . '</p>';

    $page->add(new admin_setting_heading(
        'theme_boosted_about',
        get_string('about', 'theme_boosted'),
        format_text($output, FORMAT_MARKDOWN)
    ));

    $settings->add($page);
