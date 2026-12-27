# Pooja Vidhi REST API: User Guide

Version 1.1.0 · For site owners and app developers

This plugin adds a clean, **read-only JSON API** to a site that uses the **Pooja Vidhi theme (2.2 or newer)**. Use it to build a mobile app, show your content on another website, or feed a chatbot.

* No WordPress login is needed to read public content (unless you turn on the API key).
* Nothing can be changed through the API: it only answers `GET` requests.
* Responses are cached and the cache clears itself when you edit content.

---

## 1. Install

1. Make sure the **Pooja Vidhi theme** is active.
2. **Plugins → Add New → Upload Plugin**, choose `pooja-vidhi-rest-api.zip`, **Install Now**, **Activate**.
3. Open **Settings → Pooja Vidhi API**. The page shows your base URL, for example:

```
https://your-site.com/wp-json/pooja-vidhi/v1
```

4. Open `https://your-site.com/wp-json/pooja-vidhi/v1/site` in a browser. If you see JSON, the API works.

> If you get a "not found" error, open **Settings → Permalinks** and click **Save Changes**. Sites with "Plain" permalinks can use `https://your-site.com/?rest_route=/pooja-vidhi/v1/site`.

---

## 2. Settings

**Settings → Pooja Vidhi API**

| Setting | What it does |
|---|---|
| **Endpoint groups** | Switch whole groups on or off (vidhis, temples, Ekadashi, festivals, pages, menus, search). *Site info* and *OpenAPI* are always on. |
| **Require an API key** | When on, every request must send your key. Use it to keep the API private. |
| **API key** | Shown on the page. Tick *Generate a new key* and save to replace it. |
| **Allowed origins (CORS)** | `*` lets any website call the API from a browser. Or list your sites: `https://app.example.com, https://example.com`. Mobile apps are not affected by CORS. |
| **Cache (seconds)** | How long responses are kept. `0` turns the cache off. Editing any content clears it automatically. |
| **Items per page** | Default and maximum page size for lists. |
| **Clear cached responses** | Button to empty the cache now. |

### Using the API key

Send the key in a header:

```
X-PV-API-Key: 1266d24769fe06876e8d9630163aef71
```

A query argument `?api_key=...` also works, but headers are safer because URLs end up in logs. A key inside a mobile app can be found by a determined person, so treat it as a spam filter and not as a secret. Requests without a valid key get `401`.

---

## 3. Quick start

```bash
# the next Ekadashi
curl "https://your-site.com/wp-json/pooja-vidhi/v1/ekadashi/next"

# temples within 300 km of Varanasi, nearest first
curl "https://your-site.com/wp-json/pooja-vidhi/v1/temples?near=25.31,83.01&radius=300"

# search everything for "shiva"
curl "https://your-site.com/wp-json/pooja-vidhi/v1/search?q=shiva"
```

JavaScript:

```js
const base = 'https://your-site.com/wp-json/pooja-vidhi/v1';
const res = await fetch(`${base}/temples?type=jyotirlinga`, {
  headers: { 'X-PV-API-Key': 'YOUR_KEY' }          // only if you turned the key on
});
const temples = await res.json();
console.log(res.headers.get('X-WP-Total'), temples[0].title);
```

PHP:

```php
$r = wp_remote_get( 'https://your-site.com/wp-json/pooja-vidhi/v1/ekadashi?upcoming=1' );
$list = json_decode( wp_remote_retrieve_body( $r ), true );
```

---

## 4. Endpoints

All routes are under `/wp-json/pooja-vidhi/v1`. All are `GET`.

### 4.1 Site

| Route | Returns |
|---|---|
| `/site` | Site name, description, URL, logo, theme version, contact details, social links, appearance settings and counts of vidhis, temples and Ekadashis |

### 4.2 Pooja vidhis

| Route | Returns |
|---|---|
| `/vidhis` | List. Parameters below |
| `/vidhis/{id or slug}` | One vidhi: `content` plus `fields` (samagri, steps, mantras, aarti, katha, benefits, prayer, FAQs, muhurat...) |

| Parameter | Meaning |
|---|---|
| `search` | Search words |
| `deity` | Deity slug, e.g. `shiva` |
| `type` | Pooja type slug |
| `category` | Vidhi category slug (if your site uses categories) |
| `featured` | `1` = featured only |
| `badge` | Badge slug, e.g. `popular`, `festival-special` |
| `best_day` | Best-day slug, e.g. `monday`, `ekadashi` |
| `orderby` | `date`, `title` or `festival_date` |
| `order` | `asc` or `desc` |
| `page`, `per_page` | Paging |

List items contain: `id, slug, title, url, excerpt, image, date, modified, deities, types, badge, badges, subtitle, subtitle_html, duration, difficulty, muhurat, best_day, reading_time, festival_date, featured`.

New in 1.1:

* `badges` and `best_day` are lists of `{ "value": "festival-special", "label": "Festival Special" }`. `badge` (a single label, the first badge) is kept for older apps.
* `subtitle` is plain text; `subtitle_html` keeps bold, italic and links.
* `muhurat` is the time of day; the best days are in `best_day` (the two are separate fields).
* `reading_time` is calculated automatically by the theme: `{ "minutes": 6, "words": 1101, "label": "6 min read" }`.

### 4.3 Temples

| Route | Returns |
|---|---|
| `/temples` | List of temples |
| `/temples/{id or slug}` | Full temple: `fields` (history, significance, legend, schedule, poojas, how to reach, nearby, gallery, FAQs...) and `sections` |
| `/temple-types` | Types (Jyotirlinga, Char Dham...) with counts |
| `/temple-states` | States with counts |

| Parameter | Meaning |
|---|---|
| `search` | Name, place or deity words |
| `type` | Type slug, e.g. `char-dham` |
| `state` | State slug, e.g. `gujarat` |
| `deity` | Partial match, e.g. `shiva` |
| `featured` | `1` = featured only |
| `near` | `latitude,longitude`. Adds `distance_km` and sorts nearest first |
| `radius` | With `near`: kilometres (default 500) |
| `orderby` | `title`, `date` or `distance` |
| `page`, `per_page` | Paging |

Example item (shortened):

```json
{
  "id": 61, "slug": "kedarnath", "title": "Kedarnath Temple",
  "tagline": "A Himalayan Jyotirlinga ringed by snow peaks and reached on foot",
  "deity": "Lord Shiva (Kedareshwar)", "city": "Kedarnath", "state": "Uttarakhand",
  "types": [{ "slug": "jyotirlinga", "name": "Jyotirlinga" }],
  "location": { "latitude": 30.7352, "longitude": 79.0669 },
  "distance_km": 412.3,
  "image": { "url": "https://.../temple-03.jpg", "sizes": { "medium": { "url": "..." } } }
}
```

### 4.4 Ekadashi

| Route | Returns |
|---|---|
| `/ekadashi` | All 24 Ekadashis |
| `/ekadashi/next` | The next upcoming Ekadashi (not cached) |
| `/ekadashi/{slug or 1-24}` | One Ekadashi, e.g. `/ekadashi/nirjala-ekadashi` or `/ekadashi/6` |
| `/ekadashi/guide` | Introduction, fasting types, do and don't, vrat steps, FAQs |

| Parameter (list) | Meaning |
|---|---|
| `paksha` | `shukla` or `krishna` |
| `month` | Hindu month, e.g. `Kartik` |
| `search` | Words in name, month or summary |
| `upcoming` | `1` = only dates from today on, soonest first |

Item:

```json
{
  "index": 6, "slug": "nirjala-ekadashi", "name": "Nirjala Ekadashi",
  "also_known_as": "Bhimseni Ekadashi", "month": "Jyeshtha",
  "paksha": "shukla", "paksha_label": "Shukla Paksha", "deity": "Lord Vishnu",
  "next_date": "2027-01-26", "days_until": 81,
  "summary": "The strictest fast...", "katha": "...", "benefit": "Merit of all Ekadashis"
}
```

`next_date` and `days_until` come from the dates the editor typed in **Pages → Ekadashi Guide**. Keep them current each year.

### 4.5 Festivals

`/festivals` merges vidhis that have a festival date, events from the Festival Calendar page and the Ekadashi dates into one list sorted by date.

| Parameter | Meaning |
|---|---|
| `from` | `YYYY-MM-DD` (default today) |
| `to` | `YYYY-MM-DD` |
| `include` | `vidhis,events,ekadashi` (any combination) |
| `limit` | Maximum items (1-200, default 50) |

Each entry: `date, title, text, type (vidhi | event | ekadashi), id, url`.

### 4.6 Pages

| Route | Returns |
|---|---|
| `/pages` | Index of the template pages with their endpoints |
| `/pages/{key, slug or id}` | The page and its content `fields`. Keys: `about`, `temples`, `services`, `gallery`, `faq`, `calendar`, `ekadashi` |

Images in fields are returned as objects with `id`, `alt`, `url` and `sizes`. Multi-line fields (such as highlights or features) are arrays of lines. Formatted text (history, story) is HTML.

### 4.7 Menus

| Route | Returns |
|---|---|
| `/menus` | Menu locations and which menu is assigned |
| `/menus/{location, slug or id}` | The menu as a nested tree (`children`), e.g. `/menus/primary` |

### 4.8 Search

`/search?q=shiva` searches vidhis, temples and Ekadashis.

| Parameter | Meaning |
|---|---|
| `q` | Required, at least 2 characters |
| `types` | `vidhis,temples,ekadashi` |
| `limit` | Per type, 1-20 (default 5) |

### 4.9 OpenAPI

`/openapi` returns an OpenAPI 3.0 description. Import it into **Postman**, **Insomnia** or **Swagger UI**, or generate a client library from it.

---

## 5. Paging, headers and errors

* Lists return a JSON array. Use the headers `X-WP-Total` (total items) and `X-WP-TotalPages`.
* `X-PVAPI-Cache: HIT` or `MISS` shows whether the answer came from the cache.
* Errors have this shape:

```json
{ "code": "pvapi_not_found", "message": "Temple was not found.", "data": { "status": 404 } }
```

| Status | Meaning |
|---|---|
| 200 | OK |
| 400 | A parameter is invalid (for example `near=abc`, a bad date or a missing `q`) |
| 401 | API key required or wrong |
| 404 | Item not found |

---

## 6. Images

Images are objects:

```json
{ "id": 17, "alt": "Kedarnath Temple", "url": ".../temple-03.jpg",
  "sizes": { "thumbnail": {"url":"...","width":150,"height":150}, "medium": {...}, "large": {...}, "full": {...} } }
```

Use `sizes.medium` for lists and `sizes.large` for detail screens.

---

## 7. Caching

The cache is automatic. It is emptied when you publish, update or delete content, edit menus, change theme settings or switch the theme. If you use a page-cache plugin or CDN in front of the site, allow `/wp-json/pooja-vidhi/` to be cached for the same time or exclude it.

---

## 8. Troubleshooting

| Problem | Fix |
|---|---|
| Lists are empty | The Pooja Vidhi theme must be active, and content must be published. |
| `/ekadashi` is empty | A page using the **Ekadashi Guide** template must exist and have its 24 rows. |
| 404 on every route | **Settings → Permalinks → Save Changes**. |
| 401 | Turn the key requirement off, or send the header `X-PV-API-Key`. |
| Browser says "blocked by CORS" | Add your site's address to **Allowed origins**. |
| Old data after an edit | Click **Clear cached responses**. |
| A security plugin blocks `/wp-json` | Allow the `pooja-vidhi/v1` namespace. |

---

## 9. For developers

### Structure

```
pooja-vidhi-rest-api/
├─ pooja-vidhi-rest-api.php        plugin header (version 1.1.0), constants, autoloader
├─ uninstall.php                   removes settings and cache
├─ includes/
│  ├─ class-pvapi-plugin.php       bootstrap, route registration
│  ├─ class-pvapi-settings.php     settings screen and storage
│  ├─ class-pvapi-security.php     API key check, CORS headers
│  ├─ class-pvapi-cache.php        transient cache with versioned keys
│  ├─ class-pvapi-formatter.php    posts/terms/images/meta -> clean arrays
│  └─ controllers/                 one class per endpoint group
└─ docs/                           this guide
```

Every file, class and function has PHPDoc. To add an endpoint create `class-pvapi-yourgroup-controller.php` extending `PVAPI_Controller`, implement `register_routes()` and add it to `PVAPI_Plugin::controllers()`.

### Data sources

The plugin reads the theme's post meta directly: vidhis `_pv_*`, temples `_pv_t_*`, page templates `_pv_pg_*`. It does not need the theme's PHP, only its post types (`pooja_vidhi`, `pv_temple`) and data.

### Security notes

Read-only; all parameters are validated and sanitised; no user data is exposed; CORS replaces WordPress's default "echo any origin" behaviour with your list; keys are compared in constant time.
