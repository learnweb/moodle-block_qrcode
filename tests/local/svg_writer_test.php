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
 * Tests for the SVG writer.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(svg_writer::class)]
final class svg_writer_test extends \basic_testcase {
    /** @var int[][] A matrix of 21 × 21 dark modules, the smallest QR code size. */
    private array $matrix;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->matrix = array_fill(0, 21, array_fill(0, 21, 1));
    }

    /**
     * Without a logo: valid SVG with quiet zone and white background, no image.
     */
    public function test_write_without_logo(): void {
        $svg = simplexml_load_string(svg_writer::write($this->matrix));

        $this->assertSame('0 0 29 29', (string) $svg['viewBox']);
        $this->assertSame('#fff', (string) $svg->rect['fill']);
        $this->assertCount(0, $svg->image);
    }

    /**
     * With a logo: the image is centered on an odd number of modules.
     */
    public function test_write_with_logo(): void {
        $svg = simplexml_load_string(svg_writer::write($this->matrix, 'data:image/png;base64,AAAA'));
        $size = (float) $svg->image['width'];

        $this->assertSame('data:image/png;base64,AAAA', (string) $svg->image['href']);
        $this->assertSame(1, (int) $size % 2);
        $this->assertEquals(29 / 2, (float) $svg->image['x'] + $size / 2);
    }
}
