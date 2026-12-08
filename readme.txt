=== WalletUp Beacon ===
Contributors: walletup
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: one-column, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-site-editing, block-patterns, block-styles, wide-blocks, style-variations, translation-ready, rtl-language-support

A cinematic block theme for nonprofits and mission-driven organizations.

== Description ==

Beacon gives nonprofits, community response teams and mission-driven organizations a website that feels as serious as their work. A full-height cinematic hero, a donation section with campaign thermometer and giving tiers, count-up impact stats, a masonry gallery with lightbox, and a complete library of block patterns: built from core blocks, with the richer marketing sections using embedded HTML where the layout needs it. Beacon ships with a dark scheme by default, a one-click light mode for visitors, four style variations (Evergreen, Crimson, Signal and Stage), locally bundled open-source fonts, and respects reduced-motion preferences throughout.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and Choose File, then select the theme's .zip file. Click Install Now.
3. Click Activate to use your new theme right away.
4. Go to Appearance > Editor to customize templates, colors and patterns.

== Frequently Asked Questions ==

= Does the theme work without any plugins? =

Yes. Every template and pattern the theme ships is built from WordPress core blocks, and nothing in the theme requires a plugin. Companion plugins can add extras such as live donation totals, a mega menu or an artwork collection, and the theme styles them when they are present.

= How do visitors switch between dark and light mode? =

The header includes a toggle button. The visitor's choice is remembered in their browser, and the site follows their system preference on first visit.

= How do I change the colors? =

Open Appearance > Editor > Styles. Pick the Evergreen or Crimson variation, or edit the palette: every section of the theme follows the palette automatically.

= Where do the placeholder images come from? =

All artwork bundled with the theme was created for Beacon (abstract SVG illustrations and icons) and is licensed GPL-2.0-or-later, the same as the theme.

== Changelog ==

= 2.3.0 =
* Changed: the theme's PHP lives in the `WalletUp\BeaconTheme` namespace. Script and style handles, filters, JavaScript globals and the saved colour-scheme key use the `walletup-beacon-theme` prefix, so nothing the theme names can clash with another theme or plugin.
* Changed: pattern names are now `walletup-beacon/...` and the pattern categories `walletup-beacon` and `walletup-beacon-business`. Templates or reusable blocks saved with the older `beacon/...` names are rewritten once, and older names met anywhere else still render.
* Changed: a visitor's light or dark choice carries over from the old key the first time they come back.
* Changed: in the block editor the colour scheme is set on the editing canvas only, leaving the rest of the admin screen alone.
* Changed: a site still running a Beacon Toolkit older than 1.6.0 keeps its design colours and its own header and footer. While such a Toolkit is active, the theme also answers to the older style handle, header flag and colour-scheme key it looks for.
* Security: the icons in the Services, Capabilities and Category rail patterns are escaped with `wp_kses()` and a list of the SVG shapes they use.

= 2.2.16 =
* Improved: the header stays in view as the page scrolls, at every screen size.
* Improved: the Donate button keeps its full label however narrow the screen.
* Improved: card sections step down to two columns on a tablet and one on a phone.
* Improved: the menu opens as a full-screen overlay on tablets as well as phones.
* Improved: on a phone the header and the status banner line up with the WordPress toolbar, and stay together as the page scrolls.
* Improved: the status banner pattern sits flush under the header wherever it is placed.
* Improved: right-to-left languages mirror the whole layout, including the header, lists, quotes and the menu overlay.
* Improved: pages built on the Stage template carry the full set of theme styles, so banners, statistics, sliders and galleries look the same there as anywhere else.

= 2.2.15 =
* Improved: the header measures itself, so page content and plugin screens start below it at every screen width.
* Improved: over a hero image the header reads in light text in both colour schemes.
* Improved: the mobile menu fills the screen and follows the colour scheme in use.
* Improved: with a status banner on the page, the header sits below it.
* Improved: the editor previews patterns in the colour scheme the site is showing.

= 2.2.14 =
* Improved: colours resolve from the theme's own tokens, so a palette change carries everywhere.

= 2.2.13 =
* Improved: the footer credit reads the theme name and address from the theme itself.

= 2.2.12 =
* New: the theme is now WalletUp Beacon, and its text domain matches.

= 2.2.11 =
* New: the theme is now called WalletUp Beacon.

= 2.2.10 =
* Improved: French and Spanish now cover every pattern, style and editor label.
* Improved: the author link in the Themes list goes straight to support.
* Improved: packaging metadata tidied for the WordPress.org directory.

= 2.2.7 =
* Improved: French and Spanish now cover every pattern, style and editor label.

= 2.2.6 =
* Improved: the artwork collection views now live in the companion plugin that supplies their block, so the theme needs no plugin for anything it ships.
* New: a Stage page style for showcase pages, with scroll-driven sections and a sticky media area. Choose it from the page template list, then build the page with your own blocks.
* New: pages built on the Stage style can preload their own fonts and payment script, so the first screen paints sooner.
* Improved: French and Spanish wording lines up across the theme and Beacon Toolkit, so a translated site reads consistently.

= 2.2.5 =
* Improved: every page keeps clear of the header, so a page title never sits beneath the menu.

= 2.2.4 =
* Improved: the space reserved below the header now applies only to showcase pages that open with a full-bleed section, so posts and pages keep their natural spacing.

= 2.2.2 =
* New: Collection views. Archive, medium, subject and single-piece templates so a catalog looks designed the moment you switch the module on.

= 2.2.1 =
* Improved: clearer wording across the interface and the documentation.
* Improved: French and Spanish translations rebuilt so every screen is covered.

= 2.2.0 =
* New: Business and Commerce pattern set, 20 patterns including three one-click page starters.
* New: Signal style variation.
* New: Scroll choreography: staggered reveals, depth on scroll and a pinned step sequence that works on phones as well as desktops.
* New: Product grid with visible pricing, a pinned-column comparison table and a sticky purchase bar.
* Improved: French and Spanish cover every string in the new patterns.

= 2.1.0 =
* New: Designed search, archive, blog and 404 layouts.
* New: Ridgeline section divider motif.
* Improved: Typography, spacing rhythm and motion timing across the theme.
* Improved: Keyboard focus styles, mobile menu focus handling and reduced-motion support.
* Improved: Tablet and small-screen layouts; images reserve their space while loading.
* New: Print styles for content pages.

= 2.0.0 =
* Initial public release.
* Full Site Editing with seven templates, header and footer parts.
* Fifteen block patterns: cinematic hero, donation section, stats band, gallery, team grid, FAQ and more.
* Dark and light color schemes with a visitor-facing toggle.
* Evergreen and Crimson style variations.
* Bundled Bricolage Grotesque and Public Sans fonts (no external requests).

== Copyright ==

Beacon WordPress Theme, (C) 2026 WalletUp
Beacon is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

=== Fonts ===

Bricolage Grotesque
Copyright 2022 The Bricolage Grotesque Project Authors (https://github.com/ateliertriay/bricolage)
Licensed under the SIL Open Font License, Version 1.1 (see assets/fonts/bricolage-grotesque/OFL.txt)

Public Sans
Copyright 2015 The Public Sans Project Authors (https://github.com/uswds/public-sans)
Licensed under the SIL Open Font License, Version 1.1 (see assets/fonts/public-sans/OFL.txt)

=== Images ===

All images bundled with this theme were created for the Beacon theme by WalletUp:
* assets/img/art-*.svg: original abstract SVG illustrations, (C) 2026 WalletUp, GPL-2.0-or-later.
* assets/img/icons/icon-*.svg: original SVG icons, (C) 2026 WalletUp, GPL-2.0-or-later.
No photographs are bundled with this theme.
