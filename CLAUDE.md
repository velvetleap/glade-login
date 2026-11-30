# Velvet Leap Glade Login: working notes

WordPress plugin that restyles the login screens (`wp-login.php`) with a minimalist page and animated vector butterflies that flutter, rest on the form and flee from the mouse or a finger. Public name **Velvet Leap Glade Login**, slug and text domain `velvet-leap-glade-login` (the name starts with the author's brand so it is distinctive; the slug cannot change after WordPress.org approval). GitHub repository `velvetleap/glade-login` (the repository name is shorter than the slug). Author/organisation: Velvet Leap. Copyright holder: Mattia Scudellaro. Sister project: `velvetleap/page-turn-feedback`, which uses the same workflow.

The maintainer is not a developer. Talk to him in Italian, in plain words, short. Say what changed and what he has to decide; never ask him to run commands.

## How to work

- Never push to `main` (the very first commit was the only exception, because the repository was empty). Work on a branch `claude/<topic>` and push it: `auto-pr.yml` opens the pull request by itself and `ci.yml` runs on the push. (This needs one setting, switched on once by the maintainer: Settings > Actions > General > Workflow permissions > "Allow GitHub Actions to create and approve pull requests", in the organisation and in this repository.) Read the result without any login: `https://api.github.com/repos/velvetleap/glade-login/pulls?head=velvetleap:claude/<topic>` for the pull request number and `.../commits/<sha>/check-runs` for the checks; tell the maintainer the result in Italian.
- The maintainer only answers yes or no in the chat. On a clear yes, merge by pushing a branch `claude/approve-pr-<number>` that points at the exact head commit of the pull request (`git push origin <sha>:refs/heads/claude/approve-pr-<number>`). `approve.yml` merges it (merge commit) only if that commit is still the head, the pull request targets `main` and every check is green, then deletes the pull request branch and the approve branch. Never push it without his explicit yes, and never while a check is red or running.
- Releases: after the merge, on a clear yes, push `main` to a branch `claude/release-X.Y.Z` (`git fetch origin main && git push origin origin/main:refs/heads/claude/release-X.Y.Z`). `release-on-approval.yml` checks the version everywhere, builds the zip, publishes the release `vX.Y.Z` with the zip and the notes from `CHANGELOG.md`, and deletes the branch. Publishing a release by hand on GitHub also works (`release.yml` attaches the zip).
- WordPress.org upload is a separate step, never automatic: the maintainer starts `deploy-wporg.yml` himself in GitHub (Actions > Deploy to WordPress.org > Run workflow, with the version of an existing GitHub release) and the job waits for his approval in the environment `wordpress-org` (required reviewer = him). It needs `SVN_USERNAME` and `SVN_PASSWORD` as secrets of that environment, typed by him directly into GitHub: never ask for, store or print any password or token. The plugin is not yet submitted to WordPress.org (the first submission is made by hand, with the zip of the release, from his WordPress.org account `matthewskud`); until it is approved there is no Subversion repository and this workflow cannot be used.
- Branches cannot be deleted from an AI session (the connection answers 403): the workflows above delete what they merge or release. Any other leftover branch: ask the maintainer to delete it, or leave it.
- Before pushing run: `php -l` on every PHP file, `node --check assets/js/*.js`, `vendor/bin/phpcs` (after `composer install`), `shellcheck bin/*.sh` and `bash bin/check-versions.sh`. There is no automatic browser test yet: after a change to the login page, the butterflies or the settings page, try it on a throw-away WordPress (SQLite) with Playwright (real `wp-login.php` in the three styles, the settings page and its preview, a wrong password with the friendly error on, a phone-size screen, reduced motion).

## Rules for this project

- Copyright line stays "Mattia Scudellaro"; author in the header stays "Velvet Leap"; license GPL-2.0-or-later.
- No contact details for reporting problems in the README or readme.txt for now.
- Prefix everything with `vlgl` (functions, classes `VLGL_*`, options, hooks, constants), CSS classes `vlgl-*`, CSS variables `--vlgl-*`. Settings live in the option `vlgl_settings`.
- Strings are written in English with the text domain `velvet-leap-glade-login` (always equal to the slug and to the main file name), and the Italian translation is kept in step: after any string change put the Italian text of the new strings in a JSON file and run `python3 bin/i18n.py --new file.json` (needs `pip install polib`): it rebuilds `languages/velvet-leap-glade-login.pot`, `-it_IT.po` and `-it_IT.mo` from the PHP files.
- Translation files are NOT in the plugin zip (`/languages` is in `.distignore`) and there is no `load_plugin_textdomain()`: the WordPress.org review of the sister plugin asked for both. Do not add them back.
- `Requires at least` must be a stable major version (6.0), identical in the header and in `readme.txt` (`bin/check-versions.sh` checks the format). Raise it only if a newer WordPress function is used. `Tested up to` follows the WordPress version the maintainer's site runs.
- Escape late: output is escaped where it is printed. No remote requests (no web fonts, no CDN), no cookies, no tracking, no AJAX or REST endpoints. Fonts are the system font stack.
- Keep it light: nothing runs on the front end of the site; the hooks only act on the login screens. The admin class is loaded only in the dashboard. The butterflies script is not loaded when the butterflies are switched off.
- The color maths exists twice and must stay identical: `VLGL_Settings::derive()` (PHP, what visitors see) and `derive()` in `assets/js/admin.js` (the live preview). Change both together; compare them on a few palettes (the test used `window.vlglDerive` in the settings page against `VLGL_Settings::derive`).
- The butterflies never take focus or clicks (`pointer-events: none`, `aria-hidden`), stand still with `prefers-reduced-motion`, and are limited to 12 on screens narrower than 640 px.
- Keep names of the maintainer's clients, sites and private matters out of this public repository.
- Version 2 (not started, only after the plugin is approved and published on WordPress.org): other kinds of animation (fireflies, petals, leaves).

## Version bump checklist

Plugin header `Version`, `VLGL_VERSION` in `velvet-leap-glade-login.php`, `Stable tag` and a new `= X.Y.Z =` changelog entry in `readme.txt`, a new `## X.Y.Z` entry in `CHANGELOG.md`, `Project-Id-Version` in the `.pot` and `.po` (`python3 bin/i18n.py` rewrites it and recompiles the `.mo`). `bash bin/check-versions.sh` verifies all of them.

## Layout

- `velvet-leap-glade-login.php`, `uninstall.php`, `includes/`, `assets/`, `readme.txt`: the plugin (what ends up in the zip). `includes/class-vlgl-settings.php` (defaults, sanitizing, colors), `class-vlgl-login.php` (the login screens), `class-vlgl-admin.php` (settings page and the preview page `admin-post.php?action=vlgl_preview`). `assets/js/login.js` is the butterflies (one engine for the three styles, art as inline SVG strings), `assets/js/admin.js` the settings page and live preview (the preview iframe is same-origin and calls `window.vlglEngine.update()`).
- `bin/`: `build.sh` (builds `build/velvet-leap-glade-login.zip` honoring `.distignore`), `check-versions.sh`, `i18n.py`, `deploy-wporg.sh`.
- `languages/`: `.pot`, `it_IT` `.po`/`.mo` (repository only).
- `.github/workflows/`: `ci.yml`, `auto-pr.yml`, `approve.yml`, `release-on-approval.yml`, `release.yml`, `deploy-wporg.yml`.
- Everything else at the root (README, CHANGELOG, LICENSE, composer.json, phpcs.xml.dist, CLAUDE.md) stays out of the zip.
- Not yet made: the WordPress.org page images (`.wordpress-org/`: icon, banner, screenshots), which can be made like in the sister plugin (`design/` scripts there).
