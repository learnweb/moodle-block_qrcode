# QR Code

![Moodle 5.1–5.3](https://img.shields.io/badge/Moodle-5.1%E2%80%935.3-f98012)
[![Latest release](https://img.shields.io/github/v/release/learnweb/moodle-block_qrcode)](https://github.com/learnweb/moodle-block_qrcode/releases/latest)

**A QR code that leads straight into your course.** Teachers add the block, and the code is there, with nothing to
set up. Put it on the first slide of the lecture, and students scan it instead of searching for the course.

---

## Features

- **QR codes for courses, activities and course categories**: each code leads to the page the block is on
- **Download** as SVG or as PNG (300, 600 or 1200 px), and **copy link**
- **Logo in the center**: the Moodle logo, a logo for the whole site, or a logo per block if the administrator
  allows it, with a preview before saving
- **Reliable scanning**: always dark on white, also in dark mode
- **Backup and restore** include the logo of the block

The QR codes are generated on your server with the QR code library that comes with Moodle.

---

## Settings

Administrators find the settings in _Site administration > Plugins > Blocks > QR code_.

| Setting | What it does | Default |
| --- | --- | --- |
| Use logo | Shows a logo in the QR codes. Teachers can switch it on or off for each block. | On |
| Logo | The logo for the whole site, SVG or PNG. Square logos work best. | Moodle logo |
| Allow custom logos | Lets teachers upload their own logo for a block. | Off |
| Custom wwwroot | A different address at the start of the links in the QR codes | Site address |

Only users with the capability `block/qrcode:download` (teachers by default) can download the QR code.

---

## Installation

Clone this repository into `{your/moodle/dirroot}/blocks/qrcode`. Then complete the installation in
_Site administration > Notifications_, or run `php admin/cli/upgrade.php` on the command line.
Logos and settings of earlier versions are taken over.

Found a bug or have an idea? Open an [issue](https://github.com/learnweb/moodle-block_qrcode/issues).

---

QR Code was initially implemented by Tamara Gunkel. It is developed and maintained by the
[Learnweb development team](https://github.com/learnweb) of the University of Münster, together with
[all contributors](https://github.com/learnweb/moodle-block_qrcode/graphs/contributors).
