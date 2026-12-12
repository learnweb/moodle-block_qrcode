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
 * The logo in the center of a QR code: an uploaded file, or the Moodle logo.
 *
 * @package block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class logo {
    /** @var array Upload rules for the admin's and the teachers' logo. */
    public const UPLOAD_OPTIONS = [
        'subdirs' => 0,
        'maxfiles' => 1,
        'maxbytes' => 100 * 1024,
        'accepted_types' => ['.svg', '.png'],
    ];

    /** @var string Shown if neither the block nor the admin has uploaded a logo. */
    private const DEFAULT_LOGO = '/blocks/qrcode/pix/moodlelogo.svg';

    /**
     * Creates a logo.
     *
     * @param \stored_file|null $file the uploaded logo, or null for the default logo
     */
    public function __construct(
        /** @var \stored_file|null the uploaded logo, or null for the default logo */
        private readonly ?\stored_file $file
    ) {
    }

    /**
     * Returns the logo for a block: its own one if the admin allows that, else the admin's one, else the default logo.
     *
     * @param context $blockcontext
     * @return self
     */
    public static function for_block(context $blockcontext): self {
        $file = null;
        if (get_config('block_qrcode', 'allow_customlogo')) {
            $file = self::find_file($blockcontext, 'customlogo');
        }
        return new self($file ?? self::find_file(context\system::instance(), 'logo'));
    }

    /**
     * Identifies the image without reading it, for the cache key.
     *
     * @return string
     */
    public function key(): string {
        return $this->file?->get_contenthash() ?? 'default';
    }

    /**
     * Returns the image as data URI, to embed it in the SVG.
     *
     * @return string
     */
    public function uri(): string {
        global $CFG;
        if ($this->file === null) {
            return 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($CFG->dirroot . self::DEFAULT_LOGO));
        }
        return 'data:' . $this->file->get_mimetype() . ';base64,' . base64_encode($this->file->get_content());
    }

    /**
     * Returns the file in a file area of this plugin, if there is one.
     *
     * @param context $context
     * @param string $filearea
     * @return \stored_file|null
     */
    private static function find_file(context $context, string $filearea): ?\stored_file {
        $files = get_file_storage()->get_area_files($context->id, 'block_qrcode', $filearea, 0, 'itemid', false);
        return reset($files) ?: null;
    }
}
