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

namespace theme_boosted\output\core;

/**
 * Tests for the Boosted course renderer.
 *
 * @package    theme_boosted
 * @category   test
 * @copyright  2022-2025 koditik dev team
 * @copyright  2026-2027 Fernando Acedo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_boosted\output\core\course_renderer
 */
final class course_renderer_test extends \advanced_testcase {
    /**
     * A course name cannot break out of the card attributes.
     */
    public function test_view_available_courses_escapes_course_name(): void {
        global $CFG;
        // The renderer factory loads this file in a normal page; here the class is created directly.
        require_once($CFG->dirroot . '/course/renderer.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Evil " onmouseover="alert(1) & <b>bold</b>',
        ]);

        $page = new \moodle_page();
        $page->set_url('/course/index.php');
        $page->set_context(\context_system::instance());
        $renderer = new course_renderer($page, RENDERER_TARGET_GENERAL);
        $html = $renderer->view_available_courses(1, [$course->id => $course], 1);

        $this->assertStringContainsString('class="card-img-top course-image h80"', $html);
        $this->assertStringContainsString('alt="Evil &quot; onmouseover=&quot;alert(1)', $html);
        // Quotes are harmless in the title text: what matters is that no element gets the attribute.
        $dom = new \DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR);
        $this->assertCount(0, (new \DOMXPath($dom))->query('//*[@onmouseover]'));
        $this->assertStringContainsString('class="card-title course-title"', $html);
        $this->assertStringContainsString('/course/view.php?id=' . $course->id, $html);
    }

    /**
     * Cutting a long name does not leave a tag open when Moodle keeps the HTML of the names.
     */
    public function test_view_available_courses_cuts_text_without_tags(): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/renderer.php');

        $this->resetAfterTest();
        set_config('formatstringstriptags', 0);
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Name <img src="http://example.com/a.png" alt="' . str_repeat('b', 80) . '">',
        ]);

        $page = new \moodle_page();
        $page->set_url('/course/index.php');
        $page->set_context(\context_system::instance());
        $renderer = new course_renderer($page, RENDERER_TARGET_GENERAL);
        $html = $renderer->view_available_courses(1, [$course->id => $course], 1);

        $this->assertMatchesRegularExpression('#<h3 class="card-title course-title">Name\s*</h3>#', $html);
    }

    /**
     * Every div is closed, with and without courses: otherwise the page footer ends up inside the content.
     */
    public function test_view_available_courses_closes_its_tags(): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/renderer.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $page = new \moodle_page();
        $page->set_url('/course/index.php');
        $page->set_context(\context_system::instance());
        $renderer = new course_renderer($page, RENDERER_TARGET_GENERAL);

        foreach ([[], [$course->id => $course]] as $courses) {
            $html = $renderer->view_available_courses(0, $courses, count($courses));
            $this->assertSame(substr_count($html, '<div'), substr_count($html, '</div>'));
        }
    }

    /**
     * The summary that a remote Moodle (MNet) sends cannot run scripts here.
     */
    public function test_frontpage_remote_course_cleans_summary(): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/renderer.php');

        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_url('/');
        $page->set_context(\context_system::instance());
        $renderer = new course_renderer($page, RENDERER_TARGET_GENERAL);
        $method = new \ReflectionMethod($renderer, 'frontpage_remote_course');

        $course = (object) [
            'hostid' => 2,
            'remoteid' => 5,
            'fullname' => 'Remote course',
            'shortname' => 'remote',
            'hostname' => 'Remote site',
            'cat_name' => 'Category',
        ];
        $summaries = [
            FORMAT_HTML => '<p>Good <strong>text</strong></p><script>alert(1)</script><img src="x" onerror="alert(1)">',
            FORMAT_MOODLE => 'Good <strong>text</strong><script>alert(1)</script><img src="x" onerror="alert(1)">',
            FORMAT_MARKDOWN => 'Good **text** [link](javascript:alert(1)) <img src="x" onerror="alert(1)">',
        ];
        foreach ($summaries as $format => $summary) {
            $course->summary = $summary;
            $course->summaryformat = $format;
            $html = $method->invoke($renderer, $course);

            $this->assertStringContainsString('Good <strong>text</strong>', $html);
            $this->assertStringNotContainsString('<script', $html);
            $this->assertStringNotContainsString('onerror', $html);
            $this->assertStringNotContainsString('javascript:', $html);
        }
    }
}
