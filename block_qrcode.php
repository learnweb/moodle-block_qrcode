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

use block_qrcode\local\generator;
use block_qrcode\local\logo;
use core\url;

/**
 * Displays a QR code that leads to the current course, activity or course category.
 *
 * @package block_qrcode
 * @copyright 2017 T Gunkel
 * @copyright 2026 Tamaro Walter
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_qrcode extends block_base {
    /**
     * Initializes the block.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_qrcode');
    }

    /**
     * Returns the block content: the QR code of the page the block is shown on.
     *
     * @return stdClass
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        // Setting of this block instance. Unedited blocks follow use_logo.
        $uselogo = (bool) ($this->config->uselogo ?? get_config('block_qrcode', 'use_logo'));
        $logo = $uselogo ? logo::for_block($this->context) : null;
        $url = $this->get_target_url()->out(false);
        // File name from the course short name or activity/category name: decode entities, keep only letters and digits.
        $name = html_entity_decode($this->page->context->get_context_name(false, true, false), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $name = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', $name), '-');

        $mustachedata = [
            'svg' => generator::svg($url, $logo),
            'url' => $url,
            'filename' => clean_filename('QrCode_' . $name),
            'instanceid' => $this->instance->id,
            'candownload' => has_capability('block/qrcode:download', $this->context),
        ];
        $this->content = (object) [
            'text' => $OUTPUT->render_from_template('block_qrcode/qrcode', $mustachedata),
        ];
        return $this->content;
    }

    /**
     * Returns the URL the QR code leads to, depending on where the block is shown.
     *
     * @return url
     */
    public function get_target_url(): url {
        $context = $this->page->context;
        [$path, $params] = match ($context->contextlevel) {
            CONTEXT_MODULE => ["/mod/{$this->page->cm->modname}/view.php", ['id' => $this->page->cm->id]],
            CONTEXT_COURSE => ['/course/view.php', ['id' => $context->instanceid]],
            CONTEXT_COURSECAT => ['/course/index.php', ['categoryid' => $context->instanceid]],
            default => ['/course/index.php', []],
        };
        $wwwroot = get_config('block_qrcode', 'custom_wwwroot');
        return new url($wwwroot . $path, $params + ['utm_source' => 'block_qrcode']);
    }

    /**
     * Saves the block settings, and the uploaded logo in the block's own context.
     *
     * @param stdClass $data
     * @param bool $nolongerused
     */
    public function instance_config_save($data, $nolongerused = false) {
        $config = clone($data);
        // Teacher's own logo (if the admin allows it): a draft area id, so move the file to the block context, drop the id.
        if (isset($config->logo)) {
            file_save_draft_area_files($config->logo, $this->context->id, 'block_qrcode', 'customlogo', 0, logo::UPLOAD_OPTIONS);
            unset($config->logo);
        }
        parent::instance_config_save($config, $nolongerused);
    }

    /**
     * The block is available on course, activity and course category pages.
     *
     * @return array
     */
    public function applicable_formats() {
        return ['course-view' => true, 'mod' => true, 'course-index-category' => true, 'my' => false];
    }

    /**
     * The block has admin settings.
     *
     * @return bool
     */
    public function has_config() {
        return true;
    }
}
