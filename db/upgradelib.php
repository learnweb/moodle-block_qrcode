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
 * Helper functions for the upgrade steps of the QR code block.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Moves a logo from the old file areas (SVG first, as the block showed it) to the new one.
 *
 * @param context $context
 * @param string[] $oldareas in order of preference
 * @param string $newarea
 * @return stored_file|null the moved logo
 */
function block_qrcode_upgrade_move_logo(context $context, array $oldareas, string $newarea): ?stored_file {
    $fs = get_file_storage();
    $logo = null;
    // A second run after an aborted upgrade must not copy the logo again.
    $copy = $fs->is_area_empty($context->id, 'block_qrcode', $newarea, 0);
    foreach ($oldareas as $area) {
        $files = $fs->get_area_files($context->id, 'block_qrcode', $area, 0, 'itemid', false);
        if ($copy && $files && !$logo) {
            $logo = $fs->create_file_from_storedfile(['filearea' => $newarea], reset($files));
        }
        $fs->delete_area_files($context->id, 'block_qrcode', $area, 0);
    }
    return $logo;
}
