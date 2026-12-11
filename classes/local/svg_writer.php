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
 * Draws the module matrix of a QR code as SVG, optionally with a logo in its center.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class svg_writer {
    /** @var int Light border around the code, in modules. ISO/IEC 18004 asks for 4. */
    private const QUIET_ZONE = 4;

    /** @var float Share of the code's width the logo covers, about. Error correction level H restores up to 30 %. */
    private const LOGO_SHARE = 0.3;

    /**
     * Returns the QR code as SVG document.
     *
     * The SVG has no fixed size and scales to its container. Colors are fixed to black on white,
     * because many scanners cannot read inverted codes (e.g. in dark mode).
     *
     * @param int[][] $matrix modules row by row, 1 = dark, 0 = light, as returned by encoder::encode()
     * @param string|null $logouri the logo as data URI, e.g. data:image/png;base64,…, or null for none
     * @return string
     */
    public static function write(array $matrix, ?string $logouri = null): string {
        $count = count($matrix);
        $size = $count + 2 * self::QUIET_ZONE;

        $svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$size} {$size}\" shape-rendering=\"crispEdges\">";
        $svg .= "<rect width=\"{$size}\" height=\"{$size}\" fill=\"#fff\"/>";
        $svg .= '<path fill="#000" d="' . self::path($matrix) . '"/>';
        if ($logouri !== null) {
            $svg .= self::logo($count, $logouri);
        }
        return $svg . '</svg>';
    }

    /**
     * Returns the path data for all dark modules.
     *
     * Neighboring dark modules of a row are merged into one rectangle, which keeps the SVG small.
     *
     * @param int[][] $matrix modules row by row
     * @return string
     */
    private static function path(array $matrix): string {
        $path = '';
        foreach ($matrix as $y => $row) {
            $run = 0;
            // The extra light module at the end closes a run that reaches the right edge.
            foreach ([...$row, 0] as $x => $dark) {
                if ($dark) {
                    $run++;
                } else if ($run > 0) {
                    $left = $x - $run + self::QUIET_ZONE;
                    $top = $y + self::QUIET_ZONE;
                    $path .= "M{$left} {$top}h{$run}v1h-{$run}z";
                    $run = 0;
                }
            }
        }
        return $path;
    }

    /**
     * Returns a white square in the center with the logo on top.
     *
     * The square covers whole modules, an odd number of them, so it sits exactly in the middle and cuts no module in half.
     * SVG fits the logo into the square without distorting it, so logos that are not square leave some white space.
     *
     * @param int $count number of modules per side, without quiet zone
     * @param string $logouri the logo as data URI
     * @return string
     */
    private static function logo(int $count, string $logouri): string {
        // The code itself always has an odd number of modules per side, so the square needs one as well.
        $box = (int) round($count * self::LOGO_SHARE);
        if ($box % 2 === 0) {
            $box--;
        }
        $start = self::QUIET_ZONE + ($count - $box) / 2;

        return "<rect x=\"{$start}\" y=\"{$start}\" width=\"{$box}\" height=\"{$box}\" fill=\"#fff\"/>" .
            "<image x=\"{$start}\" y=\"{$start}\" width=\"{$box}\" height=\"{$box}\" href=\"{$logouri}\"/>";
    }
}
