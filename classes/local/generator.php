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
     * @param logo|null $logo the logo in the center, null for none
     * @return string
     */
    public static function svg(string $url, ?logo $logo = null): string {
        // The key covers everything the image depends on, so the cache never needs to be purged.
        $key = sha1($url . '|' . ($logo?->key() ?? 'none'));

        $cache = \cache::make('block_qrcode', 'qrcodes');
        $svg = $cache->get($key);
        if ($svg === false) {
            $matrix = encoder::encode($url, withlogo: $logo !== null);
            $svg = svg_writer::write($matrix, $logo?->uri());
            $cache->set($key, $svg);
        }
        return $svg;
    }
}
