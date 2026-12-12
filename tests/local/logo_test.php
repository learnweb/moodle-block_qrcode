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

namespace block_qrcode\local;

use core\context;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the logo lookup.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(logo::class)]
final class logo_test extends \advanced_testcase {
    /**
     * Block logo (only if allowed), then admin logo, then the default logo.
     */
    public function test_for_block(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $coursecontext = context\course::instance($course->id);
        $instance = $this->getDataGenerator()->create_block('qrcode', ['parentcontextid' => $coursecontext->id]);
        $blockcontext = context\block::instance($instance->id);

        $this->assertSame('default', logo::for_block($blockcontext)->key());
        $this->assertStringStartsWith('data:image/svg+xml;base64,', logo::for_block($blockcontext)->uri());

        $admin = $this->create_logo(context\system::instance(), 'logo', 'admin.png');
        $this->assertSame($admin->get_contenthash(), logo::for_block($blockcontext)->key());
        $this->assertStringStartsWith('data:image/png;base64,', logo::for_block($blockcontext)->uri());

        $own = $this->create_logo($blockcontext, 'customlogo', 'own.svg');
        $this->assertSame($admin->get_contenthash(), logo::for_block($blockcontext)->key());
        set_config('allow_customlogo', 1, 'block_qrcode');
        $this->assertSame($own->get_contenthash(), logo::for_block($blockcontext)->key());
    }

    /**
     * Uploads a logo.
     *
     * @param context $context
     * @param string $filearea
     * @param string $filename
     * @return \stored_file
     */
    private function create_logo(context $context, string $filearea, string $filename): \stored_file {
        return get_file_storage()->create_file_from_string([
            'contextid' => $context->id,
            'component' => 'block_qrcode',
            'filearea' => $filearea,
            'itemid' => 0,
            'filepath' => '/',
            'filename' => $filename,
        ], $filename);
    }
}
