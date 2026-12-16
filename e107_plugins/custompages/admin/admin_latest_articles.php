<?php
/*
 * Custom Pages - defaults of the "Latest articles" menu (cpagemenu_menu.php):
 * caption, number of pages, book or chapter. Mode "latest" of
 * custompages_admin_dispatcher (admin_menu.php).
 *
 * Menu Manager can override each of them for one placement of the menu; an
 * empty option there uses the value set here.
 */

require_once(__DIR__.'/../../../class2.php');

if(!getperms('P') || !e107::isInstalled('custompages'))
{
	e107::redirect('admin');
	exit;
}

require_once(e_PLUGIN.'custompages/includes/custompages.php');
custompages::lan(true);
require_once(__DIR__.'/admin_menu.php');


class custompages_latest_ui extends e_admin_ui
{
	protected $pluginTitle = LAN_PLUGIN_CUSTOMPAGES_NAME;
	protected $pluginName  = 'custompages';

	protected $prefs = array(
		'latest_caption' => array('title' => LAN_CAPTION, 'type' => 'text', 'data' => 'str', 'multilan' => true, 'writeParms' => array('size' => 'xxlarge')),
		'latest_limit'   => array('title' => LAN_LIMIT, 'type' => 'number', 'data' => 'int', 'writeParms' => array('default' => 10, 'min' => 1, 'max' => 50)),
		'latest_chapter' => array('title' => LAN_CUSTOMPAGES_LATEST_CHAPTER, 'type' => 'dropdown', 'data' => 'int', 'help' => LAN_CUSTOMPAGES_LATEST_CHAPTER_HELP, 'writeParms' => array()),
	);


	public function init()
	{
		$this->prefs['latest_chapter']['writeParms'] = array(
			'optArray' => array(0 => '('.LAN_ALL.')') + custompages::chapterOptions(),
		);
	}
}


new custompages_admin_dispatcher('latest');

require_once(e_ADMIN.'auth.php');
e107::getAdminUI()->runPage();
require_once(e_ADMIN.'footer.php');
exit;
