<?php
/*
 * Custom Pages - "Latest articles" menu (cpagemenu_menu.php).
 * Item shortcodes come from the core page batch ({CPAGEURL}, {CPAGETITLE}, {CPAGEDATE=...}).
 * Override in the theme: templates/custompages/pagelist_menu_template.php
 */

if (!defined('e107_INIT')) { exit; }

$PAGELIST_MENU_TEMPLATE['default']['start'] = '<ul class="list-group">';
$PAGELIST_MENU_TEMPLATE['default']['item']  = '
	<li class="list-group-item d-flex justify-content-between align-items-center">
		<a class="e-menu-link" href="{CPAGEURL}">{CPAGETITLE}</a>
		<span class="badge bg-primary rounded-pill">{CPAGEDATE=%d.%m.%Y}</span>
	</li>';
$PAGELIST_MENU_TEMPLATE['default']['end']   = '</ul>';
