<?php
/*
 * Custom Pages - English language file (admin and front end).
 */

if (!defined('e107_INIT')) { exit; }

define('LAN_PLUGIN_CUSTOMPAGES_NAME', 'Custom Pages');
define('LAN_PLUGIN_CUSTOMPAGES_SUMMARY', 'Custom fields for standalone pages, chosen by the page template.');
define('LAN_PLUGIN_CUSTOMPAGES_DESCRIPTION', 'Lists the standalone pages (no chapter) and adds custom fields to them by their template.');

define('LAN_CUSTOMPAGES_PAGES', 'Pages');
define('LAN_CUSTOMPAGES_LATEST', 'Latest articles');
define('LAN_CUSTOMPAGES_CONTENTS', 'Contents');
define('LAN_CUSTOMPAGES_SECTION_FIELD', 'Section field');
define('LAN_CUSTOMPAGES_SECTION_FIELD_HELP', 'Name of the chapter\'s dropdown custom field that groups its pages (default: section).');
define('LAN_CUSTOMPAGES_TEMPLATES', 'Page templates');
define('LAN_CUSTOMPAGES_TEMPLATE_CREATE', 'Add a page template');
define('LAN_CUSTOMPAGES_TEMPLATE', 'Page template');
define('LAN_CUSTOMPAGES_TEMPLATE_HELP', 'Standalone pages (no chapter) with this template get the fields defined here. One definition per template.');
define('LAN_CUSTOMPAGES_FIELDS', 'Fields');
define('LAN_CUSTOMPAGES_FIELDS_HELP', 'Fields of the page. The tab label is the name of the tab in the page editor.');
define('LAN_CUSTOMPAGES_TEMPLATE_TAKEN', 'This page template already has a definition.');
define('LAN_CUSTOMPAGES_TEMPLATE_EMPTY', 'Choose a page template.');
define('LAN_CUSTOMPAGES_NO_FIELDS', 'This page template has no fields yet. Define them in Custom Pages > Page templates.');
define('LAN_CUSTOMPAGES_NO_DEFINITION', 'This page is in a chapter, or its template has no fields in Custom Pages.');
define('LAN_CUSTOMPAGES_VIEW_PAGE', 'View page');
define('LAN_CUSTOMPAGES_EDIT_PAGE', 'Edit page');
define('LAN_CUSTOMPAGES_VIDEO', 'video');
define('LAN_CUSTOMPAGES_HOLDERS', 'Holder pages');
define('LAN_CUSTOMPAGES_HOLDERS_HELP', 'SEF names of standalone pages that only keep custom fields for another part of the site with the same address, one per line (e.g. download). Visitors who open such a page through page.php are sent to /name/.');
define('LAN_CUSTOMPAGES_HOLDER', 'holder');
