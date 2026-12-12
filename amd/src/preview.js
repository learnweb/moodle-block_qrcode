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
 * Preview of the QR code with a newly uploaded logo: asks the server for the QR code whenever the file manager changes.
 *
 * @module     block_qrcode/preview
 * @copyright  2026 Tamaro Walter
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import Pending from 'core/pending';

/**
 * Updates the preview after each upload or deletion in the file manager.
 *
 * @param {string} logofield Name of the file manager field holding the draft item id.
 */
export const init = (logofield) => {
    const preview = document.querySelector('[data-region="block_qrcode-preview"]');
    const form = preview.closest('form');
    // Fired by the file manager after each upload or deletion.
    form.addEventListener('core_form/uploadChanged', () => {
        const draftitemid = form.querySelector(`input[name="${logofield}"]`).value;
        update(preview, draftitemid).catch(Notification.exception);
    });
};

/**
 * Shows the QR code with the logo in the draft area, or hides the preview if the draft area is empty.
 *
 * @param {HTMLElement} preview The preview element.
 * @param {string} draftitemid Id of the draft area with the logo.
 */
const update = async(preview, draftitemid) => {
    const params = new URLSearchParams({url: preview.dataset.url, draftitemid, sesskey: M.cfg.sesskey});
    const pending = new Pending('block_qrcode/preview');
    try {
        const response = await fetch(`${M.cfg.apibase}/rest/v2/block_qrcode/preview?${params}`, {
            headers: {'Accept': 'application/json'},
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message ?? response.statusText);
        }
        preview.querySelector('[data-region="code"]').innerHTML = result.svg ?? '';
        preview.classList.toggle('d-none', !result.svg);
    } finally {
        pending.resolve();
    }
};
