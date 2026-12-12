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

namespace block_qrcode\admin;

/**
 * Shows in the admin settings how a newly uploaded logo looks in a QR code.
 *
 * @package   block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_preview extends \admin_setting_description {
    /** @var string Example link of typical length, on a domain reserved for documentation. */
    private const EXAMPLE_URL = 'https://moodle.example.org/course/view.php?id=12345&utm_source=block_qrcode';

    /**
     * Creates the setting.
     */
    public function __construct() {
        parent::__construct('block_qrcode/preview', '', '');
    }

    /**
     * Renders the preview only when the page is shown: settings.php also runs on install, upgrade and admin search.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    #[\Override]
    public function output_html($data, $query = '') {
        global $OUTPUT;
        $this->description = $OUTPUT->render_from_template('block_qrcode/preview', [
            'url' => self::EXAMPLE_URL,
            'logofield' => 's_block_qrcode_logo',
        ]);
        return parent::output_html($data, $query);
    }
}
