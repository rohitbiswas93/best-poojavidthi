POOJA VIDHI WORDPRESS THEME  v1.0.0
===================================

Vedic rituals, panchang, mantra and vrat katha theme.
- 100% self-hosted: GSAP, ScrollTrigger, Lenis and fonts are bundled. No CDN links, no Bootstrap, no Font Awesome, no jQuery, no Three.js.
- ACF Pro field groups are hard-coded in PHP (inc/acf/*.php). No JSON import needed.
- Professional mega menu (desktop) and a single-menu accordion drawer (mobile): same markup, one menu.
- Lenis smooth scrolling + GSAP animations (reveals, hero slider, parallax, drawn connector line, preloader).
- Fully accessible: skip link, keyboard-operable menus, focus trap, aria-expanded, reduced-motion support.


REQUIREMENTS
------------
- WordPress 6.2+, PHP 7.4+
- ACF Pro 6.x (commercial plugin, install it yourself: Plugins > Add New > Upload).
  The theme still renders with default demo content if ACF is missing.


INSTALL
-------
1. Appearance > Themes > Add New > Upload Theme > pooja-vidhi.zip > Activate.
2. Install + activate ACF Pro.
3. Settings > Reading: set "Your homepage displays" to "A static page" and pick a page as Homepage.
4. Edit that page: the "Home Page Sections" field group appears (tabs for each section).
5. Open "Theme Settings" in the admin sidebar for brand, colours, header button, footer, newsletter, social links.
6. Settings > Permalinks > Save (once) so Pooja Vidhi, Vrat Katha, Festival and Mantra URLs work.

On activation the theme creates a demo "Primary Menu" (with a ready mega menu) if no primary menu exists.


MEGA MENU - HOW TO USE
----------------------
Appearance > Menus. Every menu item has the "Menu Item Options" box:
  Top-level item  -> switch on "Enable mega menu", choose 2/3/4 columns, container or full width,
                     optionally add a featured card (image, title, text, button).
  Level 2 items   -> become the column HEADINGS (use "#" as URL for a plain heading).
  Level 3 items   -> become the links in each column.
  Any level       -> optional Icon, Badge (e.g. "New") and Short description.
Top-level items WITHOUT mega menu turn on get a normal dropdown (with flyouts for deeper levels).
Without ACF you can still create a mega menu: add the CSS class  mega-menu  to the top-level item
(Screen Options > enable "CSS Classes").

MOBILE: below 1024px the same menu becomes an off-canvas drawer; items with children get an
accordion toggle button (GSAP animated height). The header button and contact details move into the drawer.


FILE STRUCTURE  (every file is included/enqueued one by one)
--------------------------------------------------------
functions.php                  loads the modules below, in order
inc/helpers.php                helper functions (work with or without ACF)
inc/icons.php                  inline SVG icon set
inc/defaults.php               default demo content (the original design copy)
inc/setup.php                  theme supports, menus, image sizes, colour output
inc/enqueue.php                local CSS + JS, one file at a time
inc/post-types.php             Vidhi, Vrat Katha, Festival, Mantra + Deity / Pooja Type taxonomies
inc/class-pv-mega-walker.php   mega menu / dropdown walker
inc/template-tags.php          brand, section head, pagination
inc/newsletter.php             built-in newsletter handler (emails signups to you)
inc/demo-menu.php              demo menu created on activation
inc/acf/requirements.php       ACF Pro admin notice
inc/acf/helpers.php            field builder helpers
inc/acf/options-page.php       "Theme Settings" options page
inc/acf/fields-global.php      Theme Settings fields
inc/acf/fields-mega-menu.php   Menu item fields
inc/acf/fields-home.php        Front page section fields
inc/acf/fields-post-types.php  CPT fields

header.php / footer.php / front-page.php / index.php / page.php / single.php / archive.php /
search.php / 404.php / comments.php / searchform.php

template-parts/header/         preloader, search-overlay
template-parts/home/           hero, categories, panchang, steps, festivals, mantras, samagri, kathas, booking
template-parts/content/        page-hero, card, content-none
template-parts/single/         content (default), content-vidhi, content-vrat_katha, content-festival, content-mantra

assets/css/                    fonts, lenis, base, header, mega-menu, mobile-menu, hero, sections, pages, footer
assets/js/vendor/              gsap.min.js, ScrollTrigger.min.js, lenis.min.js (+ licences)
assets/js/                     core, preloader, header, mega-menu, mobile-menu, search, hero-slider,
                               audio, particles, animations, app
assets/fonts/                  Poppins + Rozha One (woff2, OFL licence)


HOME SECTIONS
-------------
Each section (Hero slider, Categories, Panchang, Pooja Steps, Festivals, Mantras, Samagri, Vrat Kathas,
Booking banner) has an On/Off switch and editable repeaters. Festivals and Kathas can also pull
automatically from their custom post types. Mantra cards get a working play button when you upload audio.
Hero slides use a built-in saffron + mandala background; add a background image per slide if you like.


PERFORMANCE NOTES
-----------------
- Scripts load with "defer". Fonts are preloaded (2 files) with font-display: swap.
- For production you may concatenate the CSS/JS files with your build tool; they are split here for clarity.
- The newsletter form uses a nonce; if you use full-page caching, exclude the footer form or use a form-plugin shortcode in Theme Settings.


LICENCES
--------
Theme: GPL v2 or later.
GSAP 3.15.0 (GreenSock standard licence, free for most uses, see assets/js/vendor/GSAP-LICENSE.txt).
Lenis 1.3.26 (MIT).  Poppins and Rozha One fonts (SIL OFL 1.1).
ACF Pro is NOT included. It is a commercial plugin by WP Engine.
