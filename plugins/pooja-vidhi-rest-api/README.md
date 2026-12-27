# Pooja Vidhi REST API

A read-only, cached REST API for the **Pooja Vidhi** WordPress theme (2.2+).

* `GET /wp-json/pooja-vidhi/v1/site`, `/vidhis`, `/temples`, `/temple-types`, `/temple-states`, `/ekadashi`, `/ekadashi/next`, `/ekadashi/guide`, `/festivals`, `/pages`, `/menus`, `/search`, `/openapi`
* Filters, paging, "temples near me" (`near=lat,lng&radius=km`), OpenAPI 3 description
* Optional API key, CORS origin list, response cache that clears itself on content changes
* Settings under **Settings → Pooja Vidhi API**

Install like any plugin (Plugins → Add New → Upload). Full documentation: [docs/USER-GUIDE.md](docs/USER-GUIDE.md).

Requires WordPress 6.0+, PHP 7.4+. License: GPL-2.0-or-later.
