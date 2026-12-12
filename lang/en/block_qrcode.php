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
 * This file contains language strings used in the qrcode block
 *
 * @package block_qrcode
 * @copyright 2017 T Gunkel
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['allow_customlogo'] = 'Allow Customlogo';
$string['allow_customlogo_help'] = 'If the checkbox is checked, it allows teachers to upload a custom logo to be shown in the QR code';
$string['button'] = 'Download';
$string['cachedef_qrcodes'] = 'Cache for the QR codes';
$string['customlogo'] = 'Custom logo';
$string['customlogo_desc'] = 'Upload an image here to use your own logo in the QR code. A square SVG or PNG works best.';
$string['customwwwroot'] = 'Custom Moodle base URL for course link';
$string['customwwwroot_desc'] = 'This defines the Moodle base URL that is used for the generation of the course link URL in the QR code. In other words, this value becomes the prefix for /course/view.php?id=12345 in the QR code URL. If this setting is empty, the current value of $CFG->wwwroot is used instead. Current value of $CFG->wwwroot: {$a}';
$string['editblock'] = 'Edit QR code block';
$string['filename'] = 'course';
$string['formats'] = 'Format';
$string['img_tag_alt'] = 'QR code';
$string['logo'] = 'Logo';
$string['logo_desc'] = 'Shown in the center of the QR codes. A square SVG works best. Without an uploaded logo, the Moodle logo is used.';
$string['logofile_png'] = 'Choose .png logo';
$string['logofile_svg'] = 'Choose .svg logo';
$string['pluginname'] = 'QR code';
$string['privacy:metadata'] = 'The qrcode block only displays information about a course, but does not effect or store any personal data.';
$string['qrcode:addinstance'] = 'Add a new QR code block';
$string['qrcode:download'] = 'Show Download button';
$string['settings'] = 'QR code settings';
$string['sizes'] = 'Size';
$string['submit'] = 'Save changes';
$string['use_logo'] = 'Use logo';
$string['use_logo_help'] = 'If the checkbox is checked, a logo is shown in the QR code. By default the moodle logo is shown but you can upload a custom logo.';
$string['uselogo'] = 'Show logo';
