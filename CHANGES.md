CHANGELOG
=========

[v5.3-r1 (2026-12-13)](https://github.com/learnweb/moodle-block_qrcode/releases/tag/v5.3-r1)
---------------------
The block was rebuilt from scratch: it now uses the QR code library that comes with Moodle
and needs no third-party libraries anymore.

**New features and improvements:**

- New download dialog: SVG or PNG in three sizes, and a button to copy the link ([#70](https://github.com/learnweb/moodle-block_qrcode/pull/70))
- QR codes on course category pages ([#46](https://github.com/learnweb/moodle-block_qrcode/issues/46))
- Logos: one site logo, a switch per block and optionally a logo per block ([#70](https://github.com/learnweb/moodle-block_qrcode/pull/70))
- Preview of a new logo before saving ([#25](https://github.com/learnweb/moodle-block_qrcode/issues/25))
- Logos of blocks are included in course backups

**For administrators:**

- Logos and settings of earlier versions are migrated on the upgrade
- The old logo settings for SVG and PNG are replaced by one setting

---

v5.2-r1 (2026-06-17)
------------------

- support for Moodle 5.2
- Bug fix: Bug that appeared when uploading an SVG file with a format that was not supported was fixed. This threw an uncaught DivisionByZero error on PHP 8+.

v5.0.0 (2025-11-06)
------------------

- new admin setting custom_wwwroot
- maintenance work for Moodle 5.0
