# Velvet Leap Glade Login

A calm, minimalist WordPress login page with animated vector butterflies that flutter, rest on the form and flee from your mouse or finger.

Part of the [Velvet Leap](https://github.com/velvetleap) plugins.

## Features

- Three butterfly styles: **Line**, **Filled** and **Realistic** (monarch, swallowtail, blue morpho, red admiral).
- Three palettes (Meadow, Night, Sage) plus a **Custom** one, with a contrast warning.
- Butterflies on/off, number and liveliness.
- Your own logo from the Media Library (falls back to the theme logo).
- Title, welcome line and closing line.
- Background: plain, soft gradient or image with a veil.
- One friendly error message for wrong usernames and passwords (avoids username enumeration).
- Applies to the login, lost password and reset password screens.
- Live preview in **Settings > Glade Login**.

## Light and private

- Vanilla JavaScript and inline SVG. No libraries, no external fonts, no external requests.
- No data collected.
- Respects `prefers-reduced-motion` (butterflies stay still).
- Butterflies are `aria-hidden` and never block clicks or taps.
- Fewer butterflies on small screens.

## Requirements

WordPress 6.0 or later, PHP 7.4 or later. Tested up to WordPress 7.1.

## Installation

1. Copy the `velvet-leap-glade-login` folder to `wp-content/plugins/` (or upload the zip from **Plugins > Add New > Upload Plugin**).
2. Activate **Velvet Leap Glade Login**.
3. Open **Settings > Glade Login**.

## Translations

English (source) and Italian (`it_IT`) are included in `languages/`. The template is `languages/velvet-leap-glade-login.pot`.

## How it works

- `includes/class-vlgl-settings.php`: defaults, sanitizing and color maths.
- `includes/class-vlgl-login.php`: restyles `wp-login.php` (CSS variables, title, footer line, friendly error).
- `includes/class-vlgl-admin.php`: settings page and the preview page.
- `assets/js/login.js`: the butterflies (flight, resting on the form, fleeing).
- `assets/js/admin.js`: media pickers, color pickers, contrast notice and live preview. The color maths mirrors the PHP version.

## License

GPL-2.0-or-later. Copyright (C) 2026 Mattia Scudellaro. See [LICENSE](LICENSE).
