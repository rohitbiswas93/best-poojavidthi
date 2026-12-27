# Pooja Vidhi theme 2.3

Bootstrap 5 + modern ES-module front end for a pooja vidhi website.
**One post type** (`pooja_vidhi`), **core WordPress meta fields** (no ACF), demo
content installed on activation, Contact Form 7 contact page, child-theme friendly.

Requires WordPress 6.3+, PHP 7.4+. Recommended plugin: **Contact Form 7**.


## What's new in 2.3
* **Dark mode is the default** for visitors who have not chosen (set in Theme Settings; light and follow-device are still available).
* Pooja Vidhi Details: **Short subtitle** is now a compact editor; **Badges** is a multi-select dropdown (**Select2**, bundled, tags allowed); **Best muhurat** and **Best day(s)** are separate fields; the **Reading time** field is gone and is **calculated automatically** from all the text on the screen (reading speed and on/off in Theme Settings).
* Front end: coloured badge chips, hero facts (reading time, "Auspicious today"), best-day chips, `timeRequired` in the schema.
* Admin: Badges and Reading time columns plus a badge filter in the vidhi list.
* Existing sites are upgraded automatically (single badge to list, old reading-time values removed).
* PHPDoc on every field definition.

## What's new in 2.2
* **Temple post type** (Temples menu): full guide per temple (overview, history, aarti schedule, poojas, how to reach, gallery, FAQs), temple types and states, filterable listing page, single temple page, home "Featured Temples" strip, schema.org data.
* **Ekadashi Guide** page template: all 24 Ekadashis with katha pop-ups, next-Ekadashi countdown, fasting types, do and don't, vrat vidhi, FAQs (all admin-managed).
* Your own empty pages (for example an empty "Temple" page) are reused automatically; the theme tops up demo content after an update without overwriting anything.
* Companion plugin **Pooja Vidhi REST API** (separate zip) for apps and other sites.
* Complete PHPDoc on every file, class and function; unused legacy files removed.
* User guide: `docs/USER-GUIDE.html` (also `.md`).

## What's new in 2.1
* **Dark / light mode**: header switch (circular reveal animation), remembers the visitor's choice, no flash on load.
  Default (light / dark / follow device) and the three dark colours are set in the admin.
* **Themed scrollbar**: gradient, rounded thumb; the colour travels from a start to an end colour while the visitor scrolls
  (switch off in settings). Separate track colours for light and dark.
* **Font Awesome 6 Free** (self-hosted, no CDN) replaces most inline SVG icons; unmapped icons still fall back to SVG
  (`pv_icon_fa_map` filter, or `add_filter( 'pv_use_fontawesome', '__return_false' )` to go back to pure SVG).
* **Modern / premium styling** (`assets/css/modern.css`, `templates.css`, `dark.css`): glass header, gradient accents, card hover glow, shimmer buttons.
* **New page templates**, each with its own tabbed content box on the page edit screen:
  About, Temples (filter, search, detail pop-ups), Services / Book a Pandit, Gallery (filter + lightbox), FAQ (search + filter),
  Festival Calendar (auto-lists vidhis that have a festival date), Full Width. Contact keeps Contact Form 7.
* **Pooja Vidhi > Theme Settings** (admin menu): all options on one tabbed screen (same options as the Customizer), reset per tab,
  overview with an "Edit content" button for every page.
* **Dummy content + photos** are installed on activation (and topped up when you update the theme): pages, 12 temples, services,
  FAQ, gallery, team, timeline and a featured image for every vidhi. The photos in `assets/img/demo/` are illustrated placeholders
  generated for this theme (not real photographs); swap them in the Media Library or the page editor.

### Page templates and where they are edited
| Template | Edit in | Sections |
|---|---|---|
| Home (front page) | "Home Page Sections" box | hero, categories, panchang, steps, festivals, mantras, samagri, kathas, booking |
| About Us | "About Page Content" | banner, numbers, story, values, team, journey, call to action |
| Temples | "Temples Page Content" | banner, intro, temples (category filter), visiting guide, call to action |
| Services | "Services Page Content" | banner, services + prices, how it works, why us, reviews, call to action |
| Gallery | "Gallery Page Content" | banner, photos (category filter + lightbox), call to action |
| FAQ | "FAQ Page Content" | banner, questions (search + filter), side card, call to action |
| Festival Calendar | "Festival Calendar Content" | banner, extra festivals, call to action |
| Contact Us | page editor + Customizer contact details | Contact Form 7 form |

Add or change fields from a child theme with the `pv_page_fields` filter; register more templates with `pv_page_templates`.

## Install
1. Upload `pooja-vidhi.zip` (Appearance > Themes > Add New) and activate it.
2. On activation the theme creates: 9 demo Pooja Vidhis (Durga Puja Vidhi uses
   your samagri, 12 steps, mantra, aarti, katha and prayer), 6 deities, 4 pooja
   types, pages (Home, About Us, Contact Us, Privacy Policy, Terms & Conditions),
   Primary (mega menu) + Footer menus, pretty permalinks, the static front page,
   placeholder contact details and, if Contact Form 7 is active, the contact form.
3. Install/activate Contact Form 7. The form is created automatically (also when
   the plugin is activated later). Re-run anything missing at
   **Tools > Pooja Vidhi Setup** (never overwrites or duplicates).

> Demo festival dates are relative to the install day. Edit them to real dates.

## Content model (single post type)
`pooja_vidhi` + taxonomies `deity` and `pooja_type`.
Meta box **Pooja Vidhi Details** (all `register_post_meta`, REST-enabled, sanitised):

| Tab | Meta keys (`_pv_` prefix) |
|---|---|
| Overview | subtitle, badge, duration, difficulty, muhurat, festival_date, reading_time, video_url, featured |
| Samagri | samagri (one per line) |
| Vidhi & Benefits | steps (repeater: title, details), benefits |
| Mantras | mantras (repeater: title, sanskrit, transliteration, meaning, audio) |
| Aarti | aarti_title, aarti, aarti_audio |
| Katha & Prayer | katha_title, katha, prayer |
| FAQs | faqs (repeater: question, answer) |

* Front page: **Home Page Sections** box (`_pv_home_*`): toggles, headings, hero options, panchang, steps, mantras, booking banner.
* Menu items: icon, badge, description, mega-menu options (`pv_menu_*`, `pv_mega_*`).
* Site settings: **Appearance > Customize > Pooja Vidhi: ...** (colours, header, footer, contact, social).
* Term icon for pooja types (`pv_icon` term meta).

Hero slides = vidhis marked **Featured**. Festivals = vidhis with a future date.
Samagri and Katha home sections are built from the vidhis themselves.

## Security
Nonces + capability checks on every save, `wp_unslash` + per-field sanitisation
(`sanitize_text_field`, `wp_kses_post`, `esc_url_raw`, whitelist for selects/icons,
real-calendar date validation), late escaping in all templates, prepared SQL in
search, newsletter (nonce, honeypot, per-IP rate limit), CF7 honeypot + server-side
message validation, security headers, author/user enumeration blocked, XML-RPC off,
generic login error, generator tag removed. All filterable (see child theme).

## Front end
Bootstrap 5.3 (grid, navbar/offcanvas, carousel, modal, accordion, scrollspy,
collapse), GSAP + ScrollTrigger, Lenis. **No jQuery anywhere.** One pattern:
`assets/js/main.js` registers `Module` subclasses (`assets/js/modules/*`) on an
`App` (`window.PoojaVidhi`). Add/replace modules from a child theme.

## Child theme
Use `pooja-vidhi-child.zip` as a starter. Overrides without touching the parent:
templates and template-parts (same path), `inc/class-pv-*.php` classes, assets with
the same relative path, and filters (`pv_vidhi_fields`, `pv_home_sections`,
`pv_defaults`, `pv_modules`, `pv_styles`, `pv_hide_default_posts`, ...).

## Structure
```
functions.php            autoloader + module list (filter pv_modules)
inc/class-pv-*.php       one class per feature (static init())
inc/data/                defaults + demo content
template-parts/{home,single,content,header}
page-templates/template-contact.php
assets/{css,js,admin,vendor,fonts}
```
Existing ACF data from the old theme is not migrated (the old post types are gone).
