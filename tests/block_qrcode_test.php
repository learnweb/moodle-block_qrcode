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

namespace block_qrcode;

use core\context;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the QR code block.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\block_qrcode::class)]
final class block_qrcode_test extends \advanced_testcase {
    /**
     * The QR code leads to the activity, course or course category the block is shown on.
     */
    public function test_target_url(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        $category = $this->getDataGenerator()->create_category();
        $course = $this->getDataGenerator()->create_course(['category' => $category->id]);
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $cm = get_fast_modinfo($course)->get_cm($page->cmid);
        $coursecontext = context\course::instance($course->id);
        $utm = 'utm_source=block_qrcode';

        $this->assertSame("{$CFG->wwwroot}/mod/page/view.php?id={$cm->id}&{$utm}", $this->get_url($cm->context, $cm));
        $this->assertSame("{$CFG->wwwroot}/course/view.php?id={$course->id}&{$utm}", $this->get_url($coursecontext));
        $categoryurl = "{$CFG->wwwroot}/course/index.php?categoryid={$category->id}&{$utm}";
        $this->assertSame($categoryurl, $this->get_url(context\coursecat::instance($category->id)));
        $this->assertSame("{$CFG->wwwroot}/course/index.php?{$utm}", $this->get_url(context\system::instance()));

        set_config('custom_wwwroot', 'https://qr.example.org', 'block_qrcode');
        $this->assertSame("https://qr.example.org/course/view.php?id={$course->id}&{$utm}", $this->get_url($coursecontext));
    }

    /**
     * Only users with block/qrcode:download see the download button.
     */
    public function test_download_button(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $context = context\course::instance($course->id);

        $this->setAdminUser();
        $this->assertStringContainsString('block_qrcode/download', $this->get_block($context)->get_content()->text);
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'student'));
        $this->assertStringNotContainsString('block_qrcode/download', $this->get_block($context)->get_content()->text);
    }

    /**
     * Returns the URL in the QR code of a block on a page in the given context.
     *
     * @param context $context
     * @param \cm_info|null $cm the activity, if the page belongs to one
     * @return string
     */
    private function get_url(context $context, ?\cm_info $cm = null): string {
        preg_match('/data-url="([^"]*)"/', $this->get_block($context, $cm)->get_content()->text, $matches);
        return html_entity_decode($matches[1]);
    }

    /**
     * Adds a QR code block to a page in the given context.
     *
     * @param context $context
     * @param \cm_info|null $cm the activity, if the page belongs to one
     * @return \block_base|false
     */
    private function get_block(context $context, ?\cm_info $cm = null): \block_base|false {
        $page = new \moodle_page();
        $page->set_context($context);
        if ($cm) {
            $page->set_cm($cm);
        }
        $instance = $this->getDataGenerator()->create_block('qrcode', ['parentcontextid' => $context->id]);
        return block_instance('qrcode', $instance, $page);
    }
}
