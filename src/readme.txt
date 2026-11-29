=== Turn Da Page ===

Contributors: joelpage
Requires at least: 6.5
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 1.2.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, portfolio, two-columns, custom-menu, custom-logo, custom-header, custom-background, featured-images, translation-ready, full-width-template, block-styles, editor-style

A clean, modern theme for an independent video game studio.

== Description ==

Turn Da Page is a studio site theme with frosted glass surfaces, bold orange call-to-action
buttons, and a front-page hero that shows your game's key art. It is a fork of
Silver Liquid Dev by Pierre Jochem, with the terminal and code-styled decoration removed.

Light and dark modes follow the operating system by default and can be toggled in the
header; the choice is remembered.

Features:

* Light & dark mode (system-aware, with header toggle)
* Liquid-glass surfaces with a reduced-transparency fallback
* Front-page hero with studio name, tagline, orange call-to-action, and key art (custom header image)
* Topics row and latest news on the front page
* Sticky sidebar on news/archive/search listings
* Custom logo, custom background, primary and footer menus (with dropdown submenus)
* Theme Options in the Customizer: accent color and default color scheme
* WooCommerce-compatible
* Responsive, keyboard-accessible, and respects prefers-reduced-motion

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New > Upload Theme.
2. Choose turn-da-page.zip and click Install Now, then Activate.
3. Go to Appearance > Menus, create a menu and assign it to the Primary Menu location.
4. Go to Appearance > Customize > Header Image to set key art for the front-page hero.
5. Optional: Settings > Reading to set a static front page. The front-page template works
   either way.

== Frequently Asked Questions ==

= How do I show art in the front-page hero? =

Set a header image under Appearance > Customize > Header Image. It appears beside the studio
name on the front page. Without one, the hero is a single column.

= How do I change the social links in the hero and footer? =

Go to Appearance > Customize > Theme Options and fill in the GitHub and/or NuGet URLs. Each icon
is shown only when its URL is set; the RSS link points at your site's own feed automatically.
Developers can also use the turn_da_page_social_links filter to add or change links.

= How do I change the accent or button color? =

Set the link/highlight accent color under Appearance > Customize > Theme Options. The orange
button color is the --btn-primary custom property at the top of style.css.

= Does the theme require any plugins? =

No. The theme has no required or bundled plugins.

== Changelog ==

= 1.2.0 =
* New front-page hero: full-width gradient banner (the header image is no longer shown on the front page) with the site logo, a heading with an optional gold highlighted line, intro text, and two buttons (scroll to posts, and the call-to-action). Customize > Front Page Hero.
* Header: dark or light style, a short line under the site name, and a call-to-action button in the top right (text, page or custom link, icon). Customize > Header.
* Menu item icons: pick an icon for each item under Appearance > Menus.
* Bundled the Cinzel font for the hero heading (optional).

= 1.1.0 =
* Header shows the custom logo or Site Icon next to the site name.
* Theme Options: choose the category and heading for the front-page posts section.
* Post Cards options: featured image (fills the card height), category, date, reading time, and link text.
* Theme Options: Page width and Post width (narrow or wide).
* Stylesheet and script URLs now change whenever the files change, so browsers don't keep an old cached copy after an update.

= 1.0.0 =
* Forked from Silver Liquid Dev 1.2.2 and renamed to Turn Da Page.
* Removed the fake terminal hero; the hero now shows the custom header image as key art.
* Removed code-style decoration: shell-command labels, "$", "#", "//" and "~$" prefixes, and the blinking caret.
* Switched interface text (buttons, labels, meta, footer) from the monospace font to the body font. Real code blocks still use monospace.
* Replaced the silver primary buttons and brand mark with a standard orange.
* Removed the "Terminal" quote block style and the "Terminal note" pattern.
* Brand mark initials are now derived from the site name.

== Resources ==

Fonts are bundled locally in assets/fonts/ (woff2, latin and latin-ext subsets) and self-hosted;
the theme makes no external font requests. Each is licensed under the SIL Open Font License 1.1,
a copy of which is included at assets/fonts/LICENSE.txt.

* Space Grotesk — Copyright Florian Karsten, SIL Open Font License 1.1, https://fonts.google.com/specimen/Space+Grotesk
* IBM Plex Sans — Copyright IBM Corp., SIL Open Font License 1.1, https://fonts.google.com/specimen/IBM+Plex+Sans
* JetBrains Mono — Copyright JetBrains s.r.o., SIL Open Font License 1.1, https://fonts.google.com/specimen/JetBrains+Mono
* Cinzel — Copyright The Cinzel Project Authors (Natanael Gama), SIL Open Font License 1.1, https://fonts.google.com/specimen/Cinzel

SIL Open Font License 1.1: https://opensource.org/licenses/OFL-1.1

All icons are original inline SVG from Silver Liquid Dev (GPLv2 or later).
screenshot.png is a screenshot of the theme (GPLv2 or later).

== Copyright ==

Turn Da Page WordPress Theme, (C) 2026 Joel Page.
Turn Da Page is distributed under the terms of the GNU GPL version 2 or later.

Turn Da Page is a derivative of Silver Liquid Dev, (C) 2026 Pierre Jochem,
https://github.com/pierrejochem/SilverLiquidDev, licensed under the GNU GPL version 2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of
the GNU General Public License as published by the Free Software Foundation, either version 2
of the License, or (at your option) any later version.
