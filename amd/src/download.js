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
 * Download dialog of the QR code block: saves the QR code shown in the block as SVG or PNG, in the browser.
 *
 * @module     block_qrcode/download
 * @copyright  2026 Tamaro Walter
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Modal from 'core/modal';
import Notification from 'core/notification';
import Templates from 'core/templates';
import {getString} from 'core/str';
// Handles the "Copy link" button, through its data-action="copytoclipboard".
import 'core/copy_to_clipboard';

/**
 * Opens the download dialog when the download button of a block is clicked.
 *
 * @param {number} instanceid Id of the block instance.
 */
export const init = (instanceid) => {
    const block = document.querySelector(`[data-region="block_qrcode"][data-instanceid="${instanceid}"]`);
    block.querySelector('[data-action="block_qrcode/download"]').addEventListener('click', () => {
        openDialog(block).catch(Notification.exception);
    });
};

/**
 * Shows the download dialog for one block.
 *
 * @param {HTMLElement} block The block's container, holding the QR code and its data.
 */
const openDialog = async(block) => {
    // The QR code is already on the page, so it is taken from there instead of asking the server again.
    const svg = block.querySelector('svg');
    const {url, filename, instanceid: id} = block.dataset;
    const context = {svg: svg.outerHTML, url, id};

    const modal = await Modal.create({
        title: getString('downloadqrcode', 'block_qrcode'),
        body: Templates.render('block_qrcode/download_modal', context),
        footer: Templates.render('block_qrcode/download_modal_footer', context),
        removeOnClose: true,
    });
    // Sets a narrower width than the core modals have, see styles.css.
    modal.getRoot().addClass('block_qrcode-download');
    modal.show();
    const root = modal.getRoot()[0];

    // An SVG has no fixed size, so the sizes are disabled while SVG is chosen.
    root.addEventListener('change', (e) => {
        if (e.target.name !== 'block_qrcode_format') {
            return;
        }
        const sizes = root.querySelector('[data-region="sizes"]');
        const svgchosen = e.target.value === 'svg';
        sizes.disabled = svgchosen;
    });
    root.addEventListener('click', (e) => {
        if (e.target.closest('[data-action="block_qrcode/save"]')) {
            const format = root.querySelector('[name="block_qrcode_format"]:checked').value;
            const size = Number(root.querySelector('[name="block_qrcode_size"]:checked').value);
            save(svg, format, size, filename).catch(Notification.exception);
        }
    });
};

/**
 * Lets the browser download the QR code as SVG or PNG.
 *
 * @param {SVGElement} svg The QR code.
 * @param {string} format 'svg' or 'png'.
 * @param {number} size Width and height of a PNG, in pixels.
 * @param {string} filename Name of the file, without size and extension.
 */
const save = async(svg, format, size, filename) => {
    const link = document.createElement('a');
    if (format === 'svg') {
        link.href = toDataUrl(svg);
        link.download = `${filename}.svg`;
    } else {
        link.href = await toPng(svg, size);
        link.download = `${filename}_${size}px.png`;
    }
    link.click();
};

/**
 * Draws the QR code as PNG. The logo is embedded in the SVG, so it is drawn as well.
 *
 * @param {SVGElement} svg The QR code.
 * @param {number} size Width and height, in pixels.
 * @returns {Promise<string>} The PNG as data URL.
 */
const toPng = (svg, size) => new Promise((resolve, reject) => {
    const image = new Image();
    image.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = size;
        canvas.height = size;
        canvas.getContext('2d').drawImage(image, 0, 0);
        resolve(canvas.toDataURL('image/png'));
    };
    image.onerror = reject;
    image.src = toDataUrl(svg, size);
});

/**
 * Returns the QR code as SVG data URL.
 *
 * @param {SVGElement} svg The QR code.
 * @param {number|null} size Width and height to set (Firefox only draws SVG images that have them), null to keep it scalable.
 * @returns {string}
 */
const toDataUrl = (svg, size = null) => {
    const copy = svg.cloneNode(true);
    if (size) {
        copy.setAttribute('width', size);
        copy.setAttribute('height', size);
    }
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(copy));
};
