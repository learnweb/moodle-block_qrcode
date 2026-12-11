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

/**
 * Creates QR codes as SVG and keeps them in the cache.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generator {
    /**
     * Returns the QR code for a URL as SVG, from the cache if possible.
     *
     * @param string $url the URL to encode
     * @param bool $uselogo whether to show a logo in the center
     * @return string
     */
    public static function svg(string $url, bool $uselogo = false): string {
        $logo = $uselogo ? self::get_logo_file() : null;

        // The key covers everything the image depends on, so the cache never needs to be purged.
        $logokey = match (true) {
            !$uselogo => 'none',
            $logo !== null => $logo->get_contenthash(),
            default => 'moodle',
        };
        $key = sha1($url . '|' . $logokey);

        $cache = \cache::make('block_qrcode', 'qrcodes');
        $svg = $cache->get($key);
        if ($svg === false) {
            $logouri = $uselogo ? self::get_logo_uri($logo) : null;
            $matrix = encoder::encode($url, withlogo: $logouri !== null);
            $svg = svg_writer::write($matrix, $logouri);
            $cache->set($key, $svg);
        }
        return $svg;
    }

    /**
     * Returns the logo uploaded by the administrator, if there is one.
     *
     * @return \stored_file|null
     */
    private static function get_logo_file(): ?\stored_file {
        $files = get_file_storage()->get_area_files(context\system::instance()->id, 'block_qrcode', 'logo', 0, 'itemid', false);
        return reset($files) ?: null;
    }

    /**
     * Returns the logo as data URI: the uploaded one, or the Moodle logo.
     *
     * @param \stored_file|null $file the logo uploaded by the administrator
     * @return string
     */
    private static function get_logo_uri(?\stored_file $file): string {
        global $CFG;
        if ($file !== null) {
            return 'data:' . $file->get_mimetype() . ';base64,' . base64_encode($file->get_content());
        }
        return 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($CFG->dirroot . '/blocks/qrcode/pix/moodlelogo.svg'));
    }
}
