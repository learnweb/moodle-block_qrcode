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

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the QR code encoder.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(encoder::class)]
final class encoder_test extends \basic_testcase {
    /**
     * The matrix is square with 21 + 4k modules, and a logo needs at least as many modules (level H instead of M).
     */
    public function test_encode(): void {
        $url = 'https://moodle.example.org/course/view.php?id=12345';
        $plain = encoder::encode($url);
        $withlogo = encoder::encode($url, withlogo: true);

        foreach ([$plain, $withlogo] as $matrix) {
            $this->assertCount(count($matrix), $matrix[0]);
            $this->assertSame(0, (count($matrix) - 21) % 4);
        }
        $this->assertGreaterThanOrEqual(count($plain), count($withlogo));
    }
}
