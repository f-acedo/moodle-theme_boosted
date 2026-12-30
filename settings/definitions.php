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
 * Lists of options shared by the settings pages
 *
 * @package    theme_boosted
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 */

defined('MOODLE_INTERNAL') || die;

// Fonts Regular list.
$mfonts = [
    'lato-v23-latin-regular.woff2' => 'Lato',
    'lexend-deca-v17-latin-regular.woff2' => 'Lexend Deca',
    'montserrat-v25-latin-regular.woff2' => 'Montserrat',
    'noto-sans-v27-latin-regular.woff2' => 'Noto Sans',
    'open-sans-v29-latin-regular.woff2' => 'Open Sans',
    'oswald-v49-latin-regular.woff2' => 'Oswald',
    'pt-sans-v17-latin-regular.woff2' => 'PT Sans',
    'poppins-v20-latin-regular.woff2' => 'Poppins',
    'raleway-v28-latin-regular.woff2' => 'Raleway',
    'roboto-v30-latin-regular.woff2' => 'Roboto',
    'source-sans-pro-v21-latin-regular.woff2' => 'Source Sans Pro',
];

// Fonts Bold list.
$hfonts = [
    'lato-v23-latin-700.woff2' => 'Lato',
    'lexend-deca-v17-latin-700.woff2' => 'Lexend Deca',
    'montserrat-v25-latin-700.woff2' => 'Montserrat',
    'noto-sans-v27-latin-700.woff2' => 'Noto Sans',
    'open-sans-v29-latin-700.woff2' => 'Open Sans',
    'oswald-v49-latin-700.woff2' => 'Oswald',
    'pt-sans-v17-latin-700.woff2' => 'PT Sans',
    'poppins-v20-latin-700.woff2' => 'Poppins',
    'raleway-v28-latin-700.woff2' => 'Raleway',
    'roboto-v30-latin-700.woff2' => 'Roboto',
    'source-sans-pro-v21-latin-700.woff2' => 'Source Sans Pro',
];

// Fonts.
$standardfontsize = [
    '0.5rem' => '0.5rem',
    '0.6rem' => '0.6rem',
    '0.7rem' => '0.7rem',
    '0.8rem' => '0.8rem',
    '0.9rem' => '0.9rem',
    '1rem'   => '1rem',
    '1.1rem' => '1.1rem',
    '1.2rem' => '1.2rem',
    '1.3rem' => '1.3rem',
    '1.4rem' => '1.4rem',
    '1.5rem' => '1.5rem',
];

$from100to900  = [];
for ($i = 100; $i < 901; $i += 100) {
    $from100to900[$i] = $i;
}

// Number of blocks (footer and information blocks).
$numberofblocks = [
    0 => get_string('noblocks', 'theme_boosted'),
    1 => get_string('oneblock', 'theme_boosted'),
    2 => get_string('twoblocks', 'theme_boosted'),
    3 => get_string('threeblocks', 'theme_boosted'),
    4 => get_string('fourblocks', 'theme_boosted'),
];

// Percentages.
$from50to100percent = [];
for ($i = 50; $i < 101; $i += 10) {
    $from50to100percent[$i . '%'] = $i . '%';
}

// Text Horizontal Alignment.
$halignment = [
    'left'   => get_string('left', 'theme_boosted'),
    'center' => get_string('centre', 'theme_boosted'),
    'right'  => get_string('right', 'theme_boosted'),
];

// Text Vertical Alignment.
$valignment = [
    'start'   => get_string('top', 'theme_boosted'),
    'center' => get_string('centre', 'theme_boosted'),
    'end'  => get_string('bottom', 'theme_boosted'),
];
