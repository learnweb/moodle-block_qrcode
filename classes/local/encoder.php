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
 * Turns a URL into the module matrix of a QR code.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class encoder {
    /**
     * Encodes a URL as QR code, using the encoder that ships with Moodle core (TCPDF).
     *
     * @param string $url
     * @param bool $withlogo If a logo will cover the center
     * @return int[][] modules row by row, 1 = dark, 0 = light, without quiet zone
     */
    public static function encode(string $url, bool $withlogo = false): array {
        global $CFG;
        require_once($CFG->libdir . '/tcpdf/tcpdf_barcodes_2d.php');

        // QR code with logo needs a higher error tolerance, as it covers part of the code.
        $errortolerance = $withlogo ? 'QRCODE,H' : 'QRCODE,M';

        $encoder = new \TCPDF2DBarcode($url, $errortolerance);
        $matrix = $encoder->getBarcodeArray()['bcode'] ?? null;
        if (empty($matrix)) {
            throw new \coding_exception('Text could not be encoded as QR code.');
        }

        return $matrix;
    }
}
