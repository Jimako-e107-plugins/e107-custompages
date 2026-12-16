<?php
/*
 * Custom Pages - English language file: admin area and Menu Manager options.
 */

if (!defined('e107_INIT')) { exit; }

define('LAN_CUSTOMPAGES_PAGES', 'Pages');
define('LAN_CUSTOMPAGES_SECTION_FIELD', 'Section field');
define('LAN_CUSTOMPAGES_SECTION_FIELD_HELP', 'Name of the chapter\'s dropdown custom field that groups its pages (default: section).');
define('LAN_CUSTOMPAGES_TEMPLATES', 'Page Templates');
define('LAN_CUSTOMPAGES_TEMPLATE_CREATE', 'Add a Page Template');
define('LAN_CUSTOMPAGES_TEMPLATE', 'Page template');
define('LAN_CUSTOMPAGES_TEMPLATE_HELP', 'Standalone pages (no chapter) with this template get the fields defined here. One definition per template.');
define('LAN_CUSTOMPAGES_FIELDS', 'Fields');
define('LAN_CUSTOMPAGES_FIELDS_HELP', 'Fields of the page. The tab label is the name of the tab in the page editor.');
define('LAN_CUSTOMPAGES_TEMPLATE_TAKEN', 'This page template already has a definition.');
define('LAN_CUSTOMPAGES_TEMPLATE_EMPTY', 'Choose a page template.');
define('LAN_CUSTOMPAGES_NO_FIELDS', 'This page template has no fields yet. Define them in Custom Pages > Page Templates.');
define('LAN_CUSTOMPAGES_NO_DEFINITION', 'This page is in a chapter, or its template has no fields in Custom Pages.');
define('LAN_CUSTOMPAGES_VIEW_PAGE', 'View page');
define('LAN_CUSTOMPAGES_EDIT_PAGE', 'Edit page');
define('LAN_CUSTOMPAGES_HOLDERS', 'Holder Pages');
define('LAN_CUSTOMPAGES_HOLDERS_HELP', 'SEF names of standalone pages that only keep custom fields for another part of the site with the same address, one per line (e.g. download). Visitors who open such a page through page.php are sent to /name/.');
define('LAN_CUSTOMPAGES_HOLDER', 'holder');
define('LAN_CUSTOMPAGES_LATEST_MENU', 'Latest Articles Menu');
define('LAN_CUSTOMPAGES_LATEST_CHAPTER', 'Book or chapter');
define('LAN_CUSTOMPAGES_LATEST_CHAPTER_HELP', 'Only pages of this book (with its chapters) or of this chapter. (All): every page the visitor may see.');
define('LAN_CUSTOMPAGES_MENU_DEFAULT', 'Empty: the value in Custom Pages > Latest Articles Menu.');
define('LAN_CUSTOMPAGES_PLUGIN_DEFAULT', '(Plugin default)');
define('LAN_CUSTOMPAGES_HOLDERS_LISTED', 'Show holder pages in page lists');
define('LAN_CUSTOMPAGES_HOLDERS_LISTED_HELP', 'On: page lists of the plugin (Latest Articles Menu) show holder pages like any other page. The redirect from page.php stays.');
