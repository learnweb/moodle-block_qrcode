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
 * Upgrade steps for the QR code block.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrades the QR code block.
 *
 * @param int $oldversion the version installed before
 * @return bool
 */
function xmldb_block_qrcode_upgrade($oldversion) {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/blocks/qrcode/db/upgradelib.php');

    if ($oldversion < 2026061702) {
        // Move the old SVG/PNG logo areas and per-block logo settings to the single logo of the redesigned settings.
        // Admin logo: logo_svg / logo_png → logo.
        $logo = block_qrcode_upgrade_move_logo(context_system::instance(), ['logo_svg', 'logo_png'], 'logo');
        if ($logo) {
            set_config('logo', '/' . $logo->get_filename(), 'block_qrcode');
        }
        unset_config('logofile_svg', 'block_qrcode');
        unset_config('logofile_png', 'block_qrcode');

        // Every block: own logo and settings.
        $blocks = $DB->get_recordset('block_instances', ['blockname' => 'qrcode'], '', 'id, configdata');
        foreach ($blocks as $block) {
            $context = context_block::instance($block->id, IGNORE_MISSING);
            if ($context) {
                block_qrcode_upgrade_move_logo($context, ['customlogosvg', 'customlogopng'], 'customlogo');
            }
            if (empty($block->configdata)) {
                continue;
            }
            $config = unserialize_object(base64_decode($block->configdata));
            // Leave broken settings alone rather than overwrite them.
            if (!is_object($config)) {
                continue;
            }
            // Blocks that used their own setting keep it, the others follow the admin setting from now on.
            if (isset($config->usedefault) && !$config->usedefault) {
                $config->uselogo = (int) !empty($config->instc_uselogo);
            }
            unset($config->usedefault, $config->instc_uselogo, $config->customlogosvg, $config->customlogopng);
            $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $block->id]);
        }
        $blocks->close();

        upgrade_block_savepoint(true, 2026061702, 'qrcode');
    }
    return true;
}
