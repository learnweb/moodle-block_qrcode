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
 * Settings for the qrcode block.
 *
 * @package block_qrcode
 * @copyright 2017 T Gunkel
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use block_qrcode\local\logo;

defined('MOODLE_INTERNAL') || die;

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configcheckbox(
        'block_qrcode/use_logo',
        new lang_string('uselogo', 'block_qrcode'),
        new lang_string('uselogo_desc', 'block_qrcode'),
        '1'
    ));

    $settings->add(new admin_setting_configstoredfile(
        'block_qrcode/logo',
        new lang_string('logo', 'block_qrcode'),
        new lang_string('logo_desc', 'block_qrcode'),
        'logo',
        0,
        logo::UPLOAD_OPTIONS
    ));

    $settings->add(new \block_qrcode\admin\setting_preview());

    $settings->add(new admin_setting_configcheckbox(
        'block_qrcode/allow_customlogo',
        new lang_string('allowcustomlogo', 'block_qrcode'),
        new lang_string('allowcustomlogo_desc', 'block_qrcode'),
        '0'
    ));

    $settings->add(new admin_setting_configtext(
        'block_qrcode/custom_wwwroot',
        new lang_string('customwwwroot', 'block_qrcode'),
        new lang_string('customwwwroot_desc', 'block_qrcode', $CFG->wwwroot),
        '',
        PARAM_URL
    ));
}
