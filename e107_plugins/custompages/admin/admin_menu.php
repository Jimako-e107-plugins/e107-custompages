<?php
/*
 * Custom Pages - the one admin dispatcher of the plugin: every mode and every
 * menu item.
 *
 * Each admin file is the entry point of its modes. It loads this file,
 * declares the controller (and form ui) classes of its modes and starts the
 * dispatcher with its mode:
 *
 *   require_once(__DIR__.'/admin_menu.php');
 *   class custompages_latest_ui extends e_admin_ui { ... }
 *   new custompages_admin_dispatcher('latest');
 *
 * Only the controller of the requested mode is created, so the classes of the
 * other modes do not have to exist in that file. Menu items point to the file
 * of their mode with 'url'.
 */

if (!defined('e107_INIT')) { exit; }


class custompages_admin_dispatcher extends e_admin_dispatcher
{
	/** 'index' is the default action of the mode. */
	protected $modes = array(
		'pages' => array(
			'controller' => 'custompages_pages_ui',
			'path'       => null,
			'ui'         => 'custompages_pages_form_ui',
			'uipath'     => null,
			'index'      => 'list',
		),
		'main' => array(
			'controller' => 'custompages_main_ui',
			'path'       => null,
			'ui'         => 'custompages_main_form_ui',
			'uipath'     => null,
			'index'      => 'list',
		),
		'latest' => array(
			'controller' => 'custompages_latest_ui',
			'path'       => null,
			'ui'         => 'e_admin_form_ui',
			'uipath'     => null,
			'index'      => 'prefs',
		),
	);

	protected $adminMenu = array(
		'pages/list'   => array('caption' => LAN_CUSTOMPAGES_PAGES, 'perm' => 'P', 'url' => '{e_PLUGIN}custompages/admin/admin_config.php'),
		'main/list'    => array('caption' => LAN_CUSTOMPAGES_TEMPLATES, 'perm' => 'P', 'url' => '{e_PLUGIN}custompages/admin/admin_config.php'),
		'main/create'  => array('caption' => LAN_CUSTOMPAGES_TEMPLATE_CREATE, 'perm' => 'P', 'url' => '{e_PLUGIN}custompages/admin/admin_config.php'),
		'pages/prefs'  => array('caption' => LAN_CUSTOMPAGES_HOLDERS, 'perm' => 'P', 'url' => '{e_PLUGIN}custompages/admin/admin_config.php'),
		'latest/prefs' => array('caption' => LAN_CUSTOMPAGES_LATEST_MENU, 'perm' => 'P', 'url' => '{e_PLUGIN}custompages/admin/admin_latest_articles.php'),
	);

	protected $adminMenuAliases = array(
		'main/edit'    => 'main/list',
		'pages/fields' => 'pages/list',
	);

	protected $menuTitle = LAN_PLUGIN_CUSTOMPAGES_NAME;


	/**
	 * @param string $mode mode of the calling file, used when the request
	 *                     names none (file opened without ?mode=...)
	 */
	public function __construct($mode = 'pages')
	{
		if(!isset($this->modes[$mode]))
		{
			$mode = 'pages';
		}

		$this->defaultMode   = $mode;
		$this->defaultAction = $this->modes[$mode]['index'];

		parent::__construct();
	}
}
