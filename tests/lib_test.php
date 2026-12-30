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

namespace theme_boosted;

/**
 * Tests for the Boosted lib.php functions.
 *
 * @package    theme_boosted
 * @category   test
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::theme_boosted_footer_blocks
 * @covers     ::theme_boosted_get_pre_scss
 */
final class lib_test extends \basic_testcase {
    /**
     * The footer shows as many blocks as the "Number of blocks" setting, from 0 to 4.
     */
    public function test_footer_blocks(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/boosted/lib.php');

        $theme = (object) ['settings' => (object) [
            'footerlayout' => '2',
            'footerblocktitle1' => 'About',
            'footerblockcontent2' => '<p>Contact</p>',
            'footerblocktitle3' => 'Not shown',
        ]];
        $blocks = \theme_boosted_footer_blocks($theme);
        $this->assertSame([
            ['index' => 1, 'title' => 'About', 'content' => ''],
            ['index' => 2, 'title' => '', 'content' => '<p>Contact</p>'],
        ], $blocks);

        $theme->settings->footerlayout = '0';
        $this->assertSame([], \theme_boosted_footer_blocks($theme));
        $theme->settings->footerlayout = '9';
        $this->assertCount(4, \theme_boosted_footer_blocks($theme));
        unset($theme->settings->footerlayout);
        $this->assertCount(4, \theme_boosted_footer_blocks($theme));
    }

    /**
     * The SCSS to prepend has, in this order, the variables of the settings, pre.scss and the raw initial SCSS.
     */
    public function test_get_pre_scss(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/boosted/lib.php');

        $theme = (object) ['settings' => (object) ['brandcolor' => '#123456', 'scsspre' => '$mine: 1;']];
        $prescss = file_get_contents($CFG->dirroot . '/theme/boosted/scss/boosted/pre.scss');
        $this->assertSame("\$brandcolor: #123456;\n" . $prescss . '$mine: 1;', \theme_boosted_get_pre_scss($theme));
    }
}
