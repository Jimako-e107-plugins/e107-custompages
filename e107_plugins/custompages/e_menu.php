<?php
/*
 * Custom Pages - Menu Manager options for cpagemenu_menu.php and
 * chapter_sections_menu.php ($menu is the file name without "_menu").
 */

if (!defined('e107_INIT')) { exit; }

require_once(e_PLUGIN.'custompages/includes/custompages.php');

class custompages_menu
{
	public function config($menu = '')
	{
		custompages::lan(true);

		$fields = array();
		$fields['caption'] = array('title' => LAN_CAPTION, 'type' => 'text', 'multilan' => true, 'writeParms' => array('size' => 'xxlarge'));

		if($menu === 'chapter_sections')
		{
			$fields['field'] = array('title' => LAN_CUSTOMPAGES_SECTION_FIELD, 'type' => 'text', 'help' => LAN_CUSTOMPAGES_SECTION_FIELD_HELP, 'writeParms' => array('default' => 'section'));

			return $fields;
		}

		// cpagemenu: an empty option uses the plugin's default
		// (Custom Pages > Latest Articles Menu).
		$fields['caption']['help'] = LAN_CUSTOMPAGES_MENU_DEFAULT;
		$fields['limit']   = array('title' => LAN_LIMIT, 'type' => 'number', 'help' => LAN_CUSTOMPAGES_MENU_DEFAULT);
		$fields['chapter'] = array('title' => LAN_CUSTOMPAGES_LATEST_CHAPTER, 'type' => 'dropdown', 'help' => LAN_CUSTOMPAGES_LATEST_CHAPTER_HELP,
			'writeParms' => array('optArray' => array('' => LAN_CUSTOMPAGES_PLUGIN_DEFAULT, 0 => '('.LAN_ALL.')') + custompages::chapterOptions()));

		return $fields;
	}
}
