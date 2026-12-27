# Pooja Vidhi Theme: User Guide

Version 2.3.0 · For site owners, editors and developers

This guide explains how to install the theme, where every part of the site is edited in the WordPress admin, and how to extend it. You never need to touch code to manage content.

---

## 1. Contents

1. [Install and update](#2-install-and-update)
2. [What activation creates](#3-what-activation-creates)
3. [Where do I edit what?](#4-where-do-i-edit-what)
4. [Temples](#5-temples)
5. [Ekadashi guide](#6-ekadashi-guide)
6. [Pooja vidhis](#7-pooja-vidhis)
7. [Other pages: About, Services, Gallery, FAQ, Calendar, Contact](#8-other-pages)
8. [Dark / light mode, colours and scrollbar](#9-dark--light-mode-colours-and-scrollbar)
9. [Menus](#10-menus)
10. [Photos and the demo images](#11-photos-and-the-demo-images)
11. [REST API plugin](#12-rest-api-plugin)
12. [Troubleshooting](#13-troubleshooting)
13. [For developers](#14-for-developers)

---

## 2. Install and update

**Requirements:** WordPress 6.0 or newer, PHP 7.4 or newer. Contact Form 7 is recommended for the Contact page.

**New site**

1. Go to **Appearance → Themes → Add New → Upload Theme**, choose `pooja-vidhi.zip` and click **Install Now**, then **Activate**.
2. Demo pages, temples, menus and photos are created automatically. This takes a few seconds because the demo photos are copied into the Media Library.
3. Go to **Settings → Permalinks** and click **Save Changes** once (this makes the new temple addresses work).

**Updating from an older version**

1. Upload the new zip the same way and choose **Replace current with uploaded**.
2. The first time an administrator opens the admin, the theme adds anything that is missing (new pages, the temples, the Ekadashi guide) and shows a notice. It **never overwrites** anything you have edited.
3. Save **Settings → Permalinks** once.

**Your own empty pages are reused.** If you already created an empty page called *Temple*, *Gallery*, *FAQ* or similar (no text, no template), the theme turns that page into the matching template page instead of creating a duplicate. A page that already has your own text is left alone and the theme creates a separate page next to it.

---

## 3. What activation creates

| Item | Address (example) | Notes |
|---|---|---|
| Home page | `/` | Set as the front page |
| About Us | `/about-us/` | About template |
| **Temples** | `/temples/` (or your `/temple/` page) | Temples template + 12 temple guides |
| **Ekadashi Guide** | `/ekadashi-guide/` | All 24 Ekadashis with katha |
| Services | `/services/` | Book a pandit |
| Gallery | `/gallery/` | Photo gallery with lightbox |
| FAQ | `/faq/` | Searchable questions |
| Festival Calendar | `/festival-calendar/` | Built from festival dates |
| Contact Us | `/contact-us/` | Contact Form 7 form |
| Privacy, Terms | | Standard text pages |
| 9 pooja vidhis | `/pooja-vidhi/...` | Each with a featured photo |
| 12 temples | `/temple/kashi-vishwanath/` ... | Types, states, gallery, FAQs |
| Menus | | Primary (mega menu) and Footer, with an **Explore** dropdown |

All of this is ordinary WordPress content. Edit it, replace it or delete it.

---

## 4. Where do I edit what?

Everything is managed from the admin. Start at **Pooja Vidhi → Theme Settings → Overview**: it lists every page with an **Edit content** button.

| I want to change... | Go to |
|---|---|
| Logo, site title | Appearance → Customize → Site Identity |
| Brand colours, dark mode default, scrollbar | Pooja Vidhi → Theme Settings → *Dark / Light Mode & Scrollbar* and *Colours* |
| Header button, search, footer text, contact details, social links | Pooja Vidhi → Theme Settings (tabs) |
| Home page sections (slider, panchang, steps, mantras, booking banner) | Pages → Home → "Home Page Sections" box |
| A page's banner, sections, photos, questions, prices | Pages → (the page) → "... Page Content" box |
| Temples | **Temples** menu |
| Pooja vidhis | **Vidhi** menu |
| Menus | Appearance → Menus |

The same options are also in **Appearance → Customize** with a live preview. Both screens save to the same place.

**Tip:** each page template has its own tabbed box under the editor. If you do not see it, make sure the page uses that template (right-hand panel → Template) and click **Update**, then reload the page.

---

## 5. Temples

Temples are their own content type, with a full guide for each: overview, history, daily aarti schedule, poojas, how to reach, gallery and FAQs.

### 5.1 Add a temple

1. **Temples → Add New**.
2. Type the temple name as the title. Write an introduction in the editor (optional).
3. Set the **Featured image**. Use a wide photo (at least 1600 × 900 px): it becomes the banner and the card photo.
4. Write a short **Excerpt** (used by search engines and some lists).
5. Fill in the **Temple Details** box. It has six tabs:

| Tab | What to enter |
|---|---|
| **Overview** | Tagline, main deity, city, state, country, built/era, architecture, highlights (one per line), *Featured temple* switch |
| **History & significance** | History, religious significance, legend (formatted text) |
| **Darshan & visit** | Darshan timings, daily aarti and ritual schedule (add rows), best time, time needed, festivals, entry fee, dress code, photography, facilities |
| **How to reach** | Address, latitude and longitude, map link, website, phone, by air / rail / road, nearby places |
| **Gallery & poojas** | Photo gallery (add rows), video link (YouTube or Vimeo), poojas and sevas offered |
| **FAQs** | Questions and answers |

6. In the right column choose a **Temple Type** (for example *Jyotirlinga*). Types become the filter buttons on the temples page. The **State** is filled automatically from the State field.
7. Click **Publish**.

Sections with no data are hidden, so a short temple page is fine.

### 5.2 Where temples appear

* **Temples page** (`/temples/`): search box, type filter buttons and a card grid.
* **Single temple** (`/temple/<name>/`): banner, quick-fact strip, scroll-spy navigation, all sections, related temples and search-engine data.
* **Temple type / state pages**: `/temple-type/jyotirlinga/`, `/temple-state/gujarat/`.
* **Home page**: a *Featured Temples* strip shows temples that have *Featured temple* switched on (latest three if none).

### 5.3 Temple types and states

**Temples → Temple Types** lets you add, rename or describe types. A type description is shown in the banner of its page. You can add a type to a menu under **Appearance → Menus → Temple Types**.

### 5.4 Edit the Temples page itself

**Pages → Temples → Temples Page Content**: banner, intro text, whether to show search and filters, how many temples to show, the visiting guide cards and the call-to-action banner.

---

## 6. Ekadashi guide

**Pages → Ekadashi Guide → Ekadashi Guide Content** (tabs):

* **Banner**, **Introduction** (what Ekadashi is, link to the pooja vidhi).
* **All 24 Ekadashis**: a row for each Ekadashi with name, also-known-as, Hindu month, paksha (Shukla or Krishna), next date, short significance, katha summary and main benefit.
* **Types of fast**, **Do & don't**, **Vrat vidhi** (six steps), **FAQs**, **Call to action**.

On the page visitors see a *Next Ekadashi* highlight with a days-to-go counter, search and Shukla/Krishna filters, and a pop-up katha for each Ekadashi.

> **Important: update the dates.** The demo dates are placeholders counted from the day the theme was installed. Every year copy the real dates from your panchang into the **Next date** column. The *Next Ekadashi* highlight and the REST API use these dates. Months follow the purnimanta (North Indian) calendar; the page says dates vary by region.

The katha texts are short summaries of traditional stories. Review them with your pandit before publishing.

---

## 7. Pooja vidhis

**Vidhi → Add New.** Each vidhi has tabs for samagri, steps, mantras (with audio), aarti, katha, benefits, prayer, FAQs and more. Give it a **Deity** and a **Pooja Type**, and set a **Festival date** to make it appear on the Festival Calendar. A featured photo is shown on cards and as the banner.

### 7.1 The Overview tab of "Pooja Vidhi Details"

| Field | How it works | Where visitors see it |
|---|---|---|
| **Short subtitle** | A small editor (bold, italic, link). Other formatting is removed when you save. | Under the title in the banner and the home slider with formatting; as plain text on cards, in search results and in the API |
| **Badges** | A **multi-select dropdown (Select2)**: type to search, click to add, or type your own badge and press Enter. Up to five. Ready-made badges: Featured, Popular, Upcoming, New, Trending, Festival Special, Beginner Friendly, Must Do, For the Family | Coloured chips on cards (first two) and above the title in the banner |
| **Best muhurat (time)** | The time of day, for example *Brahma Muhurat, before sunrise* | "Best muhurat" in Quick facts |
| **Best day(s)** | A **separate** multi-select: weekdays plus Purnima, Amavasya, Ekadashi, Pradosh, Chaturthi, Ashtami, Navami, or your own | "Best day" chips in Quick facts. When today's weekday is listed, the page shows an **Auspicious today** highlight |
| Duration, Difficulty, Festival date, Video URL, Featured | As before | Quick facts, calendar, home slider |

There is **no Reading time field** any more: it is worked out automatically (next section).

On the **Vidhi** list you can see a **Badges** and a **Reading time** column and filter the list by badge.

### 7.2 Automatic reading time

When you save a vidhi, the theme gathers **all the text** of the Pooja Vidhi Details box (subtitle, badges, samagri, steps, mantras, aarti, katha, prayer, FAQs ...) together with the editor text, counts the words and stores the number. Visitors see, for example, **6 min read** in the banner, in Quick facts and on cards, and search engines receive it as the time required.

* Reading speed is **200 words per minute** by default. Change it (100 to 400) or hide the reading time under **Pooja Vidhi → Theme Settings → General**. The new speed applies at once; you do not need to re-save vidhis.
* Sanskrit mantra text counts double because it is read more slowly. Audio, video and links are not counted.
* The estimate is at least 1 minute, and nothing is shown for a vidhi without text.

---

## 8. Other pages

| Page | Box on the edit screen | What you manage |
|---|---|---|
| About Us | About Page Content | Banner, numbers (count-up), story with image and badge, values, team, journey/timeline |
| Services | Services Page Content | Service cards with prices and "most popular", how booking works, why us, reviews |
| Gallery | Gallery Page Content | Photos with captions and categories (filter buttons + lightbox) |
| FAQ | FAQ Page Content | Questions with categories, side card |
| Festival Calendar | Festival Calendar Content | Extra festivals. Vidhis with a festival date are added automatically |
| Contact Us | Page editor + Contact Form 7 | Your form. Phone, email and address are in Theme Settings |
| Full Width (template) | none | A plain wide page for any content |

Every box has a **Call to action** tab for the banner at the bottom of the page.

---

## 9. Dark / light mode, colours and scrollbar

**Pooja Vidhi → Theme Settings → Dark / Light Mode & Scrollbar**

* **Show the switch in the header**: the sun/moon button.
* **Default mode**: **dark** (default for new installs), light, or follow the visitor's device. A visitor's own choice, made with the sun/moon button, is remembered in their browser. If you saved a different default earlier, your choice is kept: change it here.
* **Dark colours**: page background, card colour and text colour used in dark mode.
* **Scrollbar**: start and end colour of the thumb, track colour for light and dark, width, and *shift colour while scrolling* (the thumb slowly changes from the start colour to the end colour as the page is scrolled).

Brand colours (saffron, gold, background) are in the **Colours** tab. Colour pickers show the chosen value next to them. Use **Reset this tab to defaults** to go back.

---

## 10. Menus

The theme has two menu locations: **Primary** (mega menu and mobile drawer) and **Footer**. On a new install both menus are created for you, including an **Explore** dropdown with Temples, Ekadashi, Festival Calendar, Gallery, Services and FAQ.

To add a temple type, a state or a single temple to a menu use **Appearance → Menus** (open *Screen Options* at the top to show *Temple Types*, *Temple States* and *Temples*).

If you have your own menu already, the theme does not change it.

---

## 11. Photos and the demo images

The bundled photos are **illustrations generated for the theme** (temple silhouettes, altars, avatars), not real photographs. They are copied to the Media Library on activation so you can replace them:

* **Temples**: change the Featured image and the gallery photos.
* **Pages**: change the images in the page's content box.
* **Pooja vidhis**: change the Featured image.

For temple photos please use pictures you own or have permission to use.

---

## 12. REST API plugin

The separate plugin **Pooja Vidhi REST API** (`pooja-vidhi-rest-api.zip`) gives mobile apps and other websites read-only JSON access to vidhis, temples, all 24 Ekadashis, festivals, pages, menus and site information, with search, "temples near me", an API key option, CORS and caching.

Install it under **Plugins → Add New → Upload Plugin**, then open **Settings → Pooja Vidhi API**. See the plugin's own user guide for every endpoint.

---

## 13. Troubleshooting

| Problem | Fix |
|---|---|
| Temple addresses show "Page not found" | **Settings → Permalinks → Save Changes** (once). |
| `/temple/` shows an empty page | The page has no template. Edit it, choose the **Temples** template and click Update. (A truly empty page is converted automatically on update.) |
| A page box (e.g. "Temples Page Content") is missing | Choose the template in the page's right panel, click Update, reload. |
| Dark mode button does nothing / flickers | Clear any caching plugin and your browser cache; make sure the theme's JavaScript is not combined or delayed by an optimisation plugin. |
| Scrollbar does not change colour | Colour-changing needs a recent Chrome, Edge or Safari. Firefox shows the plain themed scrollbar. |
| Demo photos missing | The Media Library import needs write access to `wp-content/uploads`. Check permissions, then **Pooja Vidhi → Demo Content Setup** (also under Tools → Pooja Vidhi Setup) again (it only adds what is missing). |
| Badges show as one text after updating | Open the admin once as an administrator: the theme converts old single badges to the new list automatically. |
| I deleted demo content and want it back | **Pooja Vidhi → Demo Content Setup** and run it: only missing items are created. |
| I changed a text on a page but it is the old one on the site | Clear your cache plugin. The theme itself does not cache pages. |

---

## 14. For developers

### 14.1 File map

```
pooja-vidhi/
├─ functions.php                  bootstrap, constants, module loader
├─ header.php / footer.php        site chrome (dark-mode switch, menus, footer)
├─ front-page.php                 home: loads template-parts/home/*.php in order
├─ single-pooja_vidhi.php         single vidhi        (parts: template-parts/single/)
├─ single-pv_temple.php           single temple       (parts: template-parts/temple/)
├─ taxonomy-temple_type.php       temple type archive
├─ taxonomy-temple_state.php      temple state archive
├─ page-templates/                About, Temples, Services, Gallery, FAQ, Calendar,
│                                 Ekadashi, Contact, Full Width
├─ template-parts/
│  ├─ home/                       home sections (incl. temples.php)
│  ├─ temple/                     card, listing, aside, section-*, related, schema
│  └─ content/                    page-hero, cards
├─ inc/
│  ├─ class-pv-temples.php        Temple post type, taxonomies, fields, helpers
│  ├─ class-pv-pages.php          page-template fields (About ... Ekadashi), pv_pg_* helpers
│  ├─ class-pv-reading-time.php   automatic reading time (collect text, count words)
│  ├─ class-pv-vidhi-admin.php    Badges column and badge filter in the vidhi list
│  ├─ class-pv-post-type.php      Vidhi post type + taxonomies
│  ├─ class-pv-meta.php           meta boxes, saving, REST meta registration
│  ├─ class-pv-fields.php         field engine (types, sanitising, repeaters)
│  ├─ class-pv-installer.php      demo content, page adoption, menus, upgrades
│  ├─ class-pv-admin.php          Theme Settings screen, notices, assets
│  ├─ class-pv-customizer.php     Customizer sections (also drive Theme Settings)
│  ├─ class-pv-assets.php         CSS/JS enqueue, dark-mode head script
│  ├─ icons.php                   Font Awesome map + SVG fallbacks
│  ├─ template-functions.php      pv_option(), pv_btn(), pv_icon() ... helpers
│  └─ data/                       defaults.php, demo-content.php, demo-pages.php, demo-temples.php
├─ assets/
│  ├─ css/                        theme, modern, templates, temples, dark
│  ├─ js/main.js + modules/       ThemeToggle, Scrollbar, Filters, Lightbox, Counters ...
│  ├─ vendor/                     Bootstrap, Font Awesome, Select2 (self-hosted)
│  └─ img/demo/                   generated placeholder images
└─ docs/                          this guide
```

Every PHP file starts with a file-level docblock (`@package PoojaVidhi`) and every class, method and function has a PHPDoc block describing its purpose, `@param` and `@return`.

### 14.2 Child theme

Create a child theme and copy any template or template part into it with the same path to override it (for example `template-parts/temple/section-darshan.php`). Data files in `inc/data/` are also loaded from the child theme first.

### 14.3 Hooks

| Filter | Purpose |
|---|---|
| `pv_temple_fields` | Add or change temple fields |
| `pv_temple_sections` | Add, remove or reorder single-temple sections (add a `template-parts/temple/section-{slug}.php`) |
| `pv_page_fields` | Add or change fields of a page template box |
| `pv_page_templates` | Register more page templates for the content-box system |
| `pv_badge_options` | Change the list of ready-made badges |
| `pv_best_day_options` | Change the list of best days / tithis |
| `pv_reading_time_segments` | Add or remove text that counts towards the reading time |
| `pv_reading_time_text` | Adjust the combined text |
| `pv_reading_speed` | Change the words-per-minute value |
| `pv_icon_fa_map` | Map icon keys to Font Awesome icons |
| `pv_use_fontawesome` | Return `false` to use inline SVG icons only |

### 14.4 Template helpers

```php
$d = pv_temple_data( $post_id );   // all temple fields (repeaters are arrays)
pv_temple_sections( $post_id );    // sections that have data
pv_pg( 'ek_about' );               // a page-template field of the current page
pv_pg_rows( 'ek_list' );           // repeater rows
pv_pg_on( 'cta_show' );            // toggle
pv_page_url( 'temples' );          // permalink of a theme page by key
pv_option( 'color_saffron' );      // a Theme Settings value
pv_icon( 'temple', 'my-class', 24 );
pv_badges( $post_id, 2 );          // [ ['slug'=>'featured','label'=>'Featured'], ... ]
pv_subtitle( $post_id, 'text' );   // 'html' keeps bold / italic / links
pv_best_days( $post_id );          // [ ['key'=>'monday','label'=>'Monday','today'=>true], ... ]
pv_reading_time( $post_id );       // ['minutes'=>6,'words'=>1101,'label'=>'6 min read']
```

### 14.5 Field types

The field engine (`PV_Fields`) supports: `text`, `textarea`, `html` (optionally `editor` true or `"inline"`, `allowed_html` `"inline"`), `number`, `select`, **`multiselect`** (`options`, `tags`, `limit`; Select2), `toggle`, `date`, `url`, `media`, `attachment`, `repeater`. Every field definition in `PV_Meta::vidhi_fields()` has a PHPDoc block describing its meta key, type and where it is used.

### 14.6 Data storage

| Content | Meta prefix |
|---|---|
| Vidhi fields | `_pv_` (badges and best days are arrays; `_pv_reading_words` is the stored word count) |
| Temple fields | `_pv_t_` |
| Page-template fields | `_pv_pg_` |
| Theme Settings | theme mods (`get_theme_mod()`) |

### 14.7 Security

Every save is nonce- and capability-checked and sanitised by the field type (text, URL, number range, HTML with `wp_kses_post`, attachment IDs checked). All output is escaped. Settings and API keys are never printed on the public site.

---

## 15. Credits

Font Awesome Free 6 (icons CC BY 4.0, fonts SIL OFL 1.1, code MIT), Bootstrap 5, Lenis, GSAP. Demo illustrations were generated for this theme and are free to use with it.
