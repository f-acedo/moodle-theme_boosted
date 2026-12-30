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
 * A maintenance layout for the boosted theme.
 *
 * @package   theme_boosted
 * @copyright 2016 Damyon Wiese
 * @copyright 2022-2025 koditik dev team
 * @copyright 2026-2027 Fernando Acedo
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// In this layout $OUTPUT is Moodle's maintenance renderer, which does not have the theme's methods.
$boostedrenderer = new \theme_boosted\output\core_renderer($PAGE, RENDERER_TARGET_GENERAL);

$templatecontext = [
    // We cannot pass the context to format_string, this layout can be used during
    // installation. At that stage database tables do not exist yet.
    'sitename' => format_string($SITE->shortname, true, ["escape" => false]),
    'output' => $OUTPUT,
    // Only settings that are already loaded: no queries or cache here (see the note in config.php).
    'footernote' => $PAGE->theme->settings->footnote ?? '',
    'footerblocks' => theme_boosted_footer_blocks($PAGE->theme),
    'socialicons' => $boostedrenderer->social_icons($PAGE->theme->settings->socialiconslist ?? ''),
];

echo $OUTPUT->render_from_template('theme_boosted/maintenance', $templatecontext);
