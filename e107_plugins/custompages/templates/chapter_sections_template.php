<?php
/*
 * Custom Pages - a chapter's pages grouped by section (includes/chapter_sections.php).
 * "default": the chapter page, every section open.
 * "menu":    chapter_sections_menu.php on a page, only the viewed page's section open.
 *
 * Placeholders (simpleParse):
 *   start/end: {ID} {CHAPTER_NAME} {CHAPTER_URL}
 *   loose:     {LINKS}  (pages without a section)
 *   section:   {PANEL} {LABEL} {COUNT} {LINKS} {SHOW} {COLLAPSED} {EXPANDED}
 *   item:      {URL} {TITLE} {ACTIVE} {CURRENT}
 *              {ICON}  the key "icon", or "icon_video" when the page's boolean
 *                      custom field "video" is on (both optional)
 *              {VIDEO} the key "video" when it is on, {LABEL} = "video" (optional)
 *
 * Plain Bootstrap 5. Override in the theme: templates/custompages/chapter_sections_template.php
 */

if (!defined('e107_INIT')) { exit; }

$CHAPTER_SECTIONS_TEMPLATE['default']['start']   = '<div class="accordion custompages-sections" id="{ID}">';
$CHAPTER_SECTIONS_TEMPLATE['default']['loose']   = '<div class="list-group list-group-flush mb-3">{LINKS}</div>';
$CHAPTER_SECTIONS_TEMPLATE['default']['section'] = '
	<div class="accordion-item">
		<h3 class="accordion-header">
			<button class="accordion-button{COLLAPSED}" type="button" data-bs-toggle="collapse" data-bs-target="#{PANEL}" aria-expanded="{EXPANDED}" aria-controls="{PANEL}">
				{LABEL}<span class="badge text-bg-light ms-2">{COUNT}</span>
			</button>
		</h3>
		<div id="{PANEL}" class="accordion-collapse collapse{SHOW}"><div class="list-group list-group-flush">{LINKS}</div></div>
	</div>';
$CHAPTER_SECTIONS_TEMPLATE['default']['item']       = '<a href="{URL}" class="list-group-item list-group-item-action{ACTIVE}"{CURRENT}>{ICON}{TITLE}{VIDEO}</a>';
$CHAPTER_SECTIONS_TEMPLATE['default']['icon']       = '';
$CHAPTER_SECTIONS_TEMPLATE['default']['icon_video'] = '';
$CHAPTER_SECTIONS_TEMPLATE['default']['video']      = ' <span class="badge text-bg-danger">{LABEL}</span>';
$CHAPTER_SECTIONS_TEMPLATE['default']['end']        = '</div>';

// Side panel: no .accordion classes, a theme may style its menu panels as
// accordions and those rules would reach a nested one.
$CHAPTER_SECTIONS_TEMPLATE['menu']['start']   = '<div class="custompages-menu" id="{ID}"><a class="d-block fw-bold mb-2" href="{CHAPTER_URL}">{CHAPTER_NAME}</a>';
$CHAPTER_SECTIONS_TEMPLATE['menu']['loose']   = '<div class="list-group mb-2">{LINKS}</div>';
$CHAPTER_SECTIONS_TEMPLATE['menu']['section'] = '
	<div class="mb-2">
		<button class="btn btn-link w-100 text-start px-0{COLLAPSED}" type="button" data-bs-toggle="collapse" data-bs-target="#{PANEL}" aria-expanded="{EXPANDED}" aria-controls="{PANEL}">
			{LABEL} <span class="badge text-bg-light">{COUNT}</span>
		</button>
		<div id="{PANEL}" class="collapse{SHOW}"><div class="list-group">{LINKS}</div></div>
	</div>';
$CHAPTER_SECTIONS_TEMPLATE['menu']['item']    = '<a href="{URL}" class="list-group-item list-group-item-action{ACTIVE}"{CURRENT}>{TITLE}</a>';
$CHAPTER_SECTIONS_TEMPLATE['menu']['end']     = '</div>';
