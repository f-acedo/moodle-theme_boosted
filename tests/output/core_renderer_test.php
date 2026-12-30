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

namespace theme_boosted\output;

/**
 * Tests for the Boosted core renderer.
 *
 * @package    theme_boosted
 * @category   test
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_boosted\output\core_renderer
 */
final class core_renderer_test extends \advanced_testcase {
    /**
     * Get a Boosted core renderer.
     *
     * @return core_renderer
     */
    private function get_renderer(): core_renderer {
        $page = new \moodle_page();
        $page->set_url('/');
        $page->set_context(\context_system::instance());
        return new core_renderer($page, RENDERER_TARGET_GENERAL);
    }

    /**
     * The renderer is built on top of Boost's.
     */
    public function test_extends_boost(): void {
        $this->assertInstanceOf(\theme_boost\output\core_renderer::class, $this->get_renderer());
    }

    /**
     * Valid lines become escaped links; anything else is skipped.
     */
    public function test_social_icons(): void {
        $renderer = $this->get_renderer();
        $this->assertSame('', $renderer->social_icons(''));

        $list = "https://facebook.com/|Facebook|fa-facebook-square\r\n"
            . "https://example.com/a?b=1&c=2|Tom & \"Jerry\"|fa-globe\n"
            . "javascript:alert(1)|Bad|fa-x\n"
            . "https://evil.example/\"onmouseover=\"alert(1)|<script>x</script>|fa-x\" onclick=\"alert(2)\n"
            . "no pipes here\n";
        $html = $renderer->social_icons($list);

        $this->assertSame(2, substr_count($html, '<a '));
        $this->assertStringContainsString('class="socialbox"', $html);
        $this->assertStringContainsString('title="Facebook" href="https://facebook.com/"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
        $this->assertStringContainsString('class="fa fa-2x fa-fw fa-facebook-square"', $html);
        $this->assertStringContainsString('title="Tom &amp; &quot;Jerry&quot;"', $html);
        $this->assertStringContainsString('href="https://example.com/a?b=1&amp;c=2"', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('onmouseover', $html);
        $this->assertStringNotContainsString('onclick', $html);
    }

    /**
     * Characters that could leave the class attribute are removed from the icon class.
     */
    public function test_social_icons_icon_class(): void {
        $html = $this->get_renderer()->social_icons('https://example.com/|Example|fa-globe" onclick="alert(1)');
        $this->assertStringContainsString('class="fa fa-2x fa-fw fa-globe onclickalert1"', $html);
    }
}
