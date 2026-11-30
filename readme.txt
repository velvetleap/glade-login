=== Velvet Leap Glade Login ===
Contributors: matthewskud
Tags: login, login page, custom login, butterflies, animation
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A calm, minimalist login page with animated butterflies that flutter, rest on the form and flee from your mouse or finger.

== Description ==

Velvet Leap Glade Login replaces the default WordPress login screen with a quiet, minimalist page. Animated vector butterflies drift across the screen, land on the edges of the login form to rest for a few seconds, and scatter when a mouse pointer or a finger comes close. A click or a tap sends nearby butterflies flying.

Everything is set from one page: **Settings > Glade Login**. A live preview shows each change as you make it.

**Three butterfly styles**

* **Line**: light outlines, very minimal.
* **Filled**: solid shapes in two colors of your choice.
* **Realistic**: four species with natural colors (monarch, swallowtail, blue morpho and red admiral).

**Colors**

* Three ready-made palettes: Meadow, Night and Sage.
* A fourth, Custom palette where you pick the colors yourself.
* A warning appears if your colors are hard to read.

**Other options**

* Turn the butterflies on or off, and choose how many appear and how lively they are.
* Your own logo from the Media Library. If you do not choose one, the logo set in your theme is used.
* A title, a welcome line and a closing line at the bottom of the page.
* Background: plain color, soft gradient, or an image with an adjustable veil that keeps the form readable.
* One friendly error message for wrong usernames and passwords, so the login page does not reveal whether an account exists.
* The new look applies to all the login screens: login, lost password and reset password.

**Light and respectful**

* Plain JavaScript, no libraries, no external fonts, no external requests.
* No data is collected or sent anywhere.
* Visitors who ask their device for reduced motion see still butterflies.
* The butterflies are hidden from screen readers and never block clicks or taps.
* Fewer butterflies are shown on small screens.
* Ready for translation, with the source strings in English.

== Installation ==

1. Upload the `velvet-leap-glade-login` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
2. Activate the plugin through the Plugins screen.
3. Go to **Settings > Glade Login**, choose a style and colors, and save.
4. Open your login page to see the result.

== Frequently Asked Questions ==

= Does the plugin load anything from other websites? =

No. Fonts, scripts and images are all local. Nothing is sent to any other service.

= Can I switch the butterflies off? =

Yes. Untick "Show animated butterflies" in the settings. The page keeps the new look without the animation.

= Where does the logo come from? =

From the logo you choose in the settings. If you do not choose one, the logo set in your theme is used. If there is none, no logo is shown.

= What does the friendly error message do? =

By default WordPress tells a visitor when a username does not exist or when the password is wrong for an existing user. With this option on, both cases show the same message, which you can edit.

= Does it work with plugins that change the login URL? =

It restyles the standard WordPress login screens. Plugins that only rename the login address usually work. Plugins that replace the login form with their own page may not be styled.

= Why are the butterflies not moving for some visitors? =

Visitors whose device is set to "reduce motion" see the butterflies standing still, on purpose.

== Changelog ==

= 1.0.0 =
* First release: three butterfly styles, three palettes plus a custom one, logo, texts, background options, friendly error message and a live preview.
