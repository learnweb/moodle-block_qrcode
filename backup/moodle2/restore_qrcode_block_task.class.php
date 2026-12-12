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
 * Restore task for the QR code block.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_qrcode_block_task extends restore_block_task {
    /**
     * No settings of its own.
     */
    protected function define_my_settings() {
    }

    /**
     * No steps of its own, the block settings are restored by core.
     */
    protected function define_my_steps() {
    }

    /**
     * The teacher's own logo.
     *
     * @return string[]
     */
    public function get_fileareas() {
        return ['customlogo'];
    }

    /**
     * No settings contain links or file references.
     *
     * @return string[]
     */
    public function get_configdata_encoded_attributes() {
        return [];
    }

    /**
     * No content to decode.
     *
     * @return restore_decode_content[]
     */
    public static function define_decode_contents() {
        return [];
    }

    /**
     * No links to decode.
     *
     * @return restore_decode_rule[]
     */
    public static function define_decode_rules() {
        return [];
    }
}
