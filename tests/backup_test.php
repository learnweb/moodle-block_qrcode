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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

/**
 * Tests for backup and restore of the QR code block.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\backup_qrcode_block_task::class)]
#[CoversClass(\restore_qrcode_block_task::class)]
final class backup_test extends \advanced_testcase {
    /**
     * The block's own logo and settings arrive in the restored course.
     */
    public function test_backup_restore(): void {
        global $DB, $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $instance = $this->getDataGenerator()->create_block('qrcode', [
            'parentcontextid' => context\course::instance($course->id)->id,
            'pagetypepattern' => 'course-view-*',
            'configdata' => base64_encode(serialize((object) ['uselogo' => 0])),
        ]);
        $fs = get_file_storage();
        $fs->create_file_from_string(['contextid' => context\block::instance($instance->id)->id, 'component' => 'block_qrcode',
            'filearea' => 'customlogo', 'itemid' => 0, 'filepath' => '/', 'filename' => 'logo.svg'], '<svg/>');

        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id
        );
        $bc->execute_plan();
        $bc->destroy();
        $newcourseid = \restore_dbops::create_new_course('Restored', 'R1', $course->category);
        $rc = new \restore_controller(
            $bc->get_backupid(),
            $newcourseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        $rc->execute_precheck();
        $rc->execute_plan();
        $rc->destroy();

        $restored = $DB->get_record(
            'block_instances',
            ['blockname' => 'qrcode', 'parentcontextid' => context\course::instance($newcourseid)->id],
            '*',
            MUST_EXIST
        );
        $this->assertSame(0, unserialize_object(base64_decode($restored->configdata))->uselogo);
        $this->assertFalse($fs->is_area_empty(context\block::instance($restored->id)->id, 'block_qrcode', 'customlogo', 0));
    }
}
