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
 * This file contains a class to edit a QR code block instance.
 *
 * @package block_qrcode
 * @copyright 2017 T Gunkel
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Form for editing a QR code block: logo on or off and, if the admin allows it, an own logo.
 *
 * @package block_qrcode
 * @copyright 2017 T Gunkel
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_qrcode_edit_form extends block_edit_form {
    /**
     * Adds the fields of the QR code block.
     *
     * @param MoodleQuickForm $mform
     */
    protected function specific_definition($mform) {
        $mform->addElement('header', 'configheader', get_string('editblock', 'block_qrcode'));

        $mform->addElement('advcheckbox', 'config_uselogo', get_string('uselogo', 'block_qrcode'), '', [
            'parentclass' => 'form-switch',
        ]);
        $mform->setDefault('config_uselogo', (bool) get_config('block_qrcode', 'use_logo'));
        $mform->setType('config_uselogo', PARAM_BOOL);

        if (get_config('block_qrcode', 'allow_customlogo')) {
            $mform->addElement(
                'filemanager',
                'config_logo',
                get_string('customlogo', 'block_qrcode'),
                null,
                \block_qrcode\local\logo::UPLOAD_OPTIONS
            );
            $mform->addElement('static', 'customlogo_desc', '', get_string('customlogo_desc', 'block_qrcode'));
            $mform->hideIf('config_logo', 'config_uselogo');
            $mform->hideIf('customlogo_desc', 'config_uselogo');

            // Filled in by display().
            $mform->addElement('static', 'preview', '', '');
            $mform->hideIf('preview', 'config_uselogo');
        }
    }

    /**
     * Fills in the logo preview. Rendered here and not in specific_definition(): a dynamic form drops the JavaScript
     * required before it is displayed.
     */
    public function display() {
        global $OUTPUT;
        if ($this->_form->elementExists('preview')) {
            $this->_form->getElement('preview')->setText($OUTPUT->render_from_template('block_qrcode/preview', [
                'url' => $this->block->get_target_url()->out(false),
                'logofield' => 'config_logo',
            ]));
        }
        parent::display();
    }

    /**
     * Copies the block's own logo into a draft area, so the file manager shows it.
     *
     * @param stdClass $defaults
     * @return stdClass
     */
    protected function prepare_defaults(stdClass $defaults): stdClass {
        $defaults = parent::prepare_defaults($defaults);
        if (get_config('block_qrcode', 'allow_customlogo')) {
            $draftitemid = file_get_submitted_draft_itemid('config_logo');
            // A new block has no context yet, so it has no logo either.
            $contextid = $this->block->context->id ?? null;
            file_prepare_draft_area($draftitemid, $contextid, 'block_qrcode', 'customlogo', $contextid ? 0 : null);
            $defaults->config_logo = $draftitemid;
        }
        return $defaults;
    }
}
