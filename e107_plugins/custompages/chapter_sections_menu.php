<?php
/*
 * Custom Pages - chapter contents menu.
 * On a page that belongs to a chapter: the chapter's pages grouped by section,
 * the viewed page highlighted and only its section open. Prints nothing on
 * any other page. Menu Manager options (e_menu.php): caption, field.
 */

if (!defined('e107_INIT')) { exit; }

require_once(e_PLUGIN.'custompages/includes/custompages.php');
require_once(e_PLUGIN.'custompages/includes/chapter_sections.php');

$request = e107::getRegistry('core/page/request');

if(varset($request['action']) !== 'showPage' || empty($request['id']))
{
	return null;
}

$page = custompages::page((int) $request['id']);

if(empty($page['page_chapter']))
{
	return null;
}

custompages::lan();

$menuParms = is_array($parm) ? $parm : array();
$field     = !empty($menuParms['field']) ? $menuParms['field'] : 'section';
$text      = custompages_chapter_sections::render((int) $page['page_chapter'], $field, (int) $page['page_id'], 'menu');

if($text === '')
{
	return null;
}

$caption = !empty($menuParms['caption'][e_LANGUAGE]) ? $menuParms['caption'][e_LANGUAGE]
	: (!empty($menuParms['caption']) && is_string($menuParms['caption']) ? $menuParms['caption'] : LAN_CUSTOMPAGES_CONTENTS);

e107::getRender()->tablerender(e107::getParser()->toHTML($caption, false, 'TITLE'), $text, 'chapter-sections-menu');
