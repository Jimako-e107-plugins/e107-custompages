# Custom Pages (e107 plugin)

Custom fields for standalone pages (cpage pages without a chapter), chosen by
the page template. Pages stay ordinary e107 pages: URL, SEO, access and the
page editor do not change.

Also: holder pages, a "Latest articles" menu and a chapter contents menu.

## Requirements

- e107 2.4 or newer (the plugin uses the query builder and the userclass
  Membership API).
- PHP 8.

## Installation

Copy the folder `custompages` to `e107_plugins/` and install it in
Admin > Plugins.

## How it works

Admin files are in `admin/`: `admin_menu.php` holds the one dispatcher and the
menu of all admin pages, `admin_config.php` the pages, page templates and holder
pages, `admin_latest_articles.php` the defaults of the Latest Articles Menu.

- **Pages** (plugin admin, the first screen): every standalone page, whatever
  its template, with a *View page* button. A page whose template has a
  definition also gets a *Fields* button: the form of its fields, without the
  rest of the page editor.
- **Page Templates** (plugin admin): one definition per page template key,
  e.g. `knowledge-base`. It holds the fields, defined the same way as chapter
  or featurebox custom fields. The *Tab label* of the fields is the name of
  the tab in the page editor.
- **Page editor** (Admin > Pages): a standalone page whose template has a
  definition gets the same fields in one more tab, with a *View page* button
  (after the page is saved with that template).
- **Page template** (theme): prints the values with the shortcodes below.

Values are stored in the plugin's own table, keyed by page id, never in
`page_fields`: that column belongs to the chapter custom fields, so a page put
in a chapter cannot overwrite them. A page in a chapter shows no plugin fields;
its values stay and come back if it leaves the chapter. The same goes for a
page saved with another template, and for a template whose definition is
deleted and created again. Deleting a page deletes its values (`e_event.php`).

Lists (a repeatable group of fields) are not part of the plugin yet; they are
planned as a field of type `method`, without tables of their own.

## Language files

`languages/English/English_global.php` (plugin name), `English_front.php`
(menus), `English_admin.php` (admin area and Menu Manager options).

## Tables

| Table | Holds |
|---|---|
| `custompages` | one row per page template: the field definitions (`cp_fields`, JSON) |
| `custompages_value` | one row per page: the values (`cpv_fields`, JSON) |

## Shortcodes

In the page template (`templates/page_template.php` of the theme):

| Shortcode | Prints |
|---|---|
| `{CUSTOMPAGES_FIELD: name=intro}` | value of a field |
| `{CUSTOMPAGES_FIELD: name=photo&w=800&h=600}` | image field as an image |
| `{CUSTOMPAGES_FIELD: name=link&mode=raw}` | bare value, e.g. for `href` |
| `{CUSTOMPAGES_FIELDTITLE: name=intro}` | title of the field |
| `{CUSTOMPAGES_FIELDS}` | every field with a value (for a first look) |

All of them read the page being viewed; `page=ID` or `sef=NAME` reads another
page, e.g. `{CUSTOMPAGES_FIELD: sef=download&name=eyebrow}` in a download template.

## Holder pages

A holder page is a standalone page that only keeps custom fields for another
part of the site with the same address: the page `download` for the download
plugin at `/download/`. The plugin's route wins, so the page itself is never
shown at that address; templates read its fields with `sef=download`.

- Preference: Custom Pages > Holder Pages, one SEF name per line.
- `e_module.php`: `page.php?id=N` or `page.php?N` of a holder page sends the
  visitor to `/name/` (301). After an update, rescan the plugin addons
  (Admin > Plugins > Scan plugin directories) so e107 loads `e_module.php`.
- The Pages list marks holder pages with a "holder" badge.
- "Show holder pages in page lists" (same screen, off by default): on, the Latest Articles
  Menu lists holder pages like any other page.

## Menu: Latest articles (`cpagemenu_menu`)

The newest pages the visitor may see: standalone pages and pages of books and chapters the
visitor may see, without holder pages (see Holder pages). A list group with the title and the date as a badge.

- Settings: caption, number of pages (default 10) and one book (with its chapters) or one
  chapter. Defaults in Custom Pages > Latest Articles Menu; Menu Manager can override each of
  them for one placement, an empty option keeps the default. Removing the menu from Menu
  Manager loses only its overrides.
- Markup: `templates/pagelist_menu_template.php`, key `default`. A theme overrides it in
  `templates/custompages/pagelist_menu_template.php`.
- Item shortcodes come from the core page batch: `{CPAGEURL}`, `{CPAGETITLE}`, `{CPAGEDATE=short}`...
- The file name must not contain `pagelist_menu`: Menu Manager keys menus by file name only and
  keeps a stale row while any menu file name *contains* its name. An old
  `e107_plugins/page/pagelist_menu.php` (not part of e107 core) would never leave Menu Manager.

## Menu: chapter contents (`chapter_sections_menu`)

On a page that belongs to a chapter: the chapter link, then the chapter's pages grouped by the
chapter's dropdown custom field (default `section`), the viewed page highlighted and only its
section open. Prints nothing on any other page. Menu Manager options: caption, section field.

- Grouping: `includes/chapter_sections.php` (`custompages_chapter_sections::tree()` / `render()`).
  A theme can print the same tree on the chapter page with
  `custompages_chapter_sections::render($chapterId, 'section', 0, 'default')`.
- Markup: `templates/chapter_sections_template.php`, keys `default` (chapter page) and `menu`.
  A theme overrides it in `templates/custompages/chapter_sections_template.php`.
- Video marker: add a `boolean` custom field named `video` to the chapter and switch it on
  for pages that contain a video. In the key `default` those pages get `icon_video` instead
  of `icon` (`{ICON}`) and the key `video` (`{VIDEO}`); the plugin's markup shows a "video" badge.

## Upgrade to 0.5.0

The admin moved to `admin/`. Delete the old `e107_plugins/custompages/admin_config.php` on
the server, then update the plugin in Admin > Plugins (adds the Latest articles prefs).
