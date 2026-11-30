# Changelog

## 1.0.0 — 2026-11-30
First release.
- **Three butterfly styles:** Line, Filled and Realistic (monarch, swallowtail, blue morpho, red admiral). The butterflies flutter in bursts, rest on the edges of the login form and flee from the mouse or a finger; a click or tap scatters the ones nearby.
- **Colors:** three ready-made palettes (Meadow, Night, Sage) and a Custom one, with a warning when the colors are hard to read.
- **Page:** logo from the Media Library (falls back to the theme logo), title, welcome line, closing line, plain / gradient / image background with an adjustable veil.
- **Friendly error message:** one generic message for wrong usernames, emails and passwords, so the page does not reveal whether an account exists.
- **Live preview** in Settings > Glade Login.
- Plain JavaScript and inline SVG: no libraries, no external fonts, no external requests. Respects `prefers-reduced-motion`; fewer butterflies on small screens.
- Applies to the login, lost password and reset password screens.
- Strings in English with an Italian translation kept in `languages/` (not part of the plugin zip; translations come from translate.wordpress.org).
