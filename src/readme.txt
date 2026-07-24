=== Silver Liquid Dev ===

Contributors: pierrejochem
Requires at least: 6.5
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 1.2.2
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, portfolio, two-columns, custom-menu, custom-logo, custom-header, custom-background, featured-images, translation-ready, full-width-template, block-styles, editor-style

A modern developer blog and portfolio theme with a brushed-silver, liquid-glass aesthetic.

== Description ==

Silver Liquid Dev is a minimal theme for a developer's blog and portfolio. It pairs a brushed-silver,
liquid-glass surface treatment (frosted translucent cards, iridescent accents) with a
terminal-inspired hero, editor-style code blocks with one-click copy buttons, and typography
tuned for technical writing. Light and dark modes follow the operating system by default and
can be toggled in the header; the choice is remembered.

Features:

* Light & dark mode (system-aware, with header toggle)
* Liquid-glass surfaces with a reduced-transparency fallback
* Terminal-style front-page hero, topics row, and latest posts
* Sticky sidebar on blog/archive/search listings
* Dark code blocks with copy-to-clipboard buttons
* Custom logo, custom background, primary and footer menus (with dropdown submenus)
* Theme Options in the Customizer: accent color and default color scheme
* WooCommerce-compatible
* Responsive, keyboard-accessible, and respects prefers-reduced-motion

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New > Upload Theme.
2. Choose silver-liquid-dev.zip and click Install Now, then Activate.
3. Go to Appearance > Menus, create a menu and assign it to the Primary Menu location.
4. Optional: Settings > Reading to set a static front page. The front-page template works
   either way.

== Frequently Asked Questions ==

= How do I change the social links in the hero and footer? =

Go to Appearance > Customize > Theme Options and fill in the GitHub and/or NuGet URLs. Each icon
is shown only when its URL is set; the RSS link points at your site's own feed automatically.
Developers can also use the silver_liquid_dev_social_links filter to add or change links.

= How do I change the accent color or fonts? =

Set the accent color under Appearance > Customize > Theme Options. For deeper changes,
edit the CSS custom properties at the top of style.css (for example --accent and the
--font-* variables).

= Does the theme require any plugins? =

No. The theme has no required or bundled plugins.

== Changelog ==

= 1.2.2 =
* Added a Theme URI header.
* Added editor styles (add_editor_style) so the block editor matches the front end.
* Added custom block styles: Group "Glass panel", Quote "Terminal", Button "Ghost".
* Added starter block patterns (Call to action, Terminal note) in a "Silver Liquid Dev" category.
* Added custom header image support, shown as a front-page banner when set.
* Added the standard WordPress alignment, caption, gallery, sticky, and by-post-author CSS classes.
* Added the custom-header, custom-background, and editor-style feature tags.

= 1.2.1 =
* Removed the non-standard "dark-mode" tag from the theme headers.
* Offset the focused "Skip to content" link below the WordPress admin bar.
* Moved social profile links (GitHub, NuGet) to the Customizer; no author links ship by default.
* Fixed the header keyboard focus order so the dark-mode toggle is reachable in mobile view.
* Front page now respects the Settings > Reading option (static page vs. latest posts).
* Bundled the Space Grotesk, IBM Plex Sans, and JetBrains Mono fonts locally instead of loading them from Google Fonts.
* Updated "Tested up to" to WordPress 6.9.

= 1.2.0 =
* Raised requirements to WordPress 6.5+ and PHP 8.0+.
* Added theme.json for block editor integration (palette, fonts, layout sizes).
* Added Theme Options in the Customizer: accent color and default color scheme.
* Added dropdown submenu support (hover and keyboard) in the primary navigation.
* Added WooCommerce support and product-gallery features.
* Fixed long, unbreakable titles overflowing the content area and sidebar.
* Fixed block-based widgets stretching and overlapping the content column.
* Added a bundled translation template (languages/silver-liquid-dev.pot).
* Skip link now targets the standard #wp--skip-link--target main region.

= 1.1.0 =
* New brushed-silver, liquid-glass visual design (frosted surfaces, iridescent accents).
* Added a reduced-transparency fallback for browsers without backdrop-filter.
* Updated screenshot.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.2 =
Editor styles, block styles/patterns, and custom header support. No breaking changes.

= 1.2.1 =
Accessibility and theme-review fixes; fonts are now bundled locally. No breaking changes.

= 1.2.0 =
Now requires WordPress 6.5+ and PHP 8.0+. Adds theme.json, Customizer options, submenus, and WooCommerce support.

= 1.1.0 =
Refreshed visual design (silver / liquid glass). No breaking changes.

== Resources ==

Fonts are bundled locally in assets/fonts/ (woff2, latin and latin-ext subsets) and self-hosted;
the theme makes no external font requests. Each is licensed under the SIL Open Font License 1.1,
a copy of which is included at assets/fonts/LICENSE.txt.

* Space Grotesk — Copyright Florian Karsten, SIL Open Font License 1.1, https://fonts.google.com/specimen/Space+Grotesk
* IBM Plex Sans — Copyright IBM Corp., SIL Open Font License 1.1, https://fonts.google.com/specimen/IBM+Plex+Sans
* JetBrains Mono — Copyright JetBrains s.r.o., SIL Open Font License 1.1, https://fonts.google.com/specimen/JetBrains+Mono

SIL Open Font License 1.1: https://opensource.org/licenses/OFL-1.1

All icons are original inline SVG created for this theme (GPLv2 or later).
screenshot.png is an original screenshot of the theme, created by the theme author (GPLv2 or later).

== Copyright ==

Silver Liquid Dev WordPress Theme, (C) 2026 Pierre Jochem.
Silver Liquid Dev is distributed under the terms of the GNU GPL version 2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of
the GNU General Public License as published by the Free Software Foundation, either version 2
of the License, or (at your option) any later version.
