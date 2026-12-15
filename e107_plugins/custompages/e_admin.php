<?php
/*
 * Custom Pages - a tab in the page editor (Admin > Pages) for standalone
 * pages (no chapter) whose template has a definition in this plugin.
 */

if (!defined('e107_INIT')) { exit; }

require_once(e_PLUGIN.'custompages/includes/custompages.php');


class custompages_admin implements e_admin_addon_interface
{
	/**
	 * Values for the list view: none, the tab is only in the edit form.
	 */
	public function load($event, $ids)
	{
		return array();
	}


	/**
	 * Add the tab when an existing standalone page is edited and its template,
	 * as saved, has a definition. A page that changes template, or leaves its
	 * chapter, gets the new tab once it is saved.
	 */
	public function config(e_admin_ui $ui)
	{
		if($ui->getEventName() !== 'page' || $ui->getAction() !== 'edit')
		{
			return array();
		}

		$cat = custompages::pageCategory(custompages::page((int) $ui->getId()));

		if(!$cat)
		{
			return array();
		}

		custompages::lan(true);
		$label = custompages::label(custompages::fields($cat['cp_fields']));

		if($label === '')
		{
			$label = e107::getParser()->toHTML($cat['cp_title'], false, 'TITLE');
		}

		return array(
			'tabs'   => array('custompages' => $label),
			'fields' => array(
				'form' => array('title' => $label, 'type' => 'method', 'tab' => 'custompages', 'nolist' => true, 'writeParms' => array('nolabel' => 2)),
			),
		);
	}


	/**
	 * Save the tab. Only when the form showed it for the template the page is
	 * saved with, and the page is still standalone: a page saved with another
	 * template or put in a chapter keeps its old values, which come back if
	 * the template does.
	 */
	public function process(e_admin_ui $ui, $id = 0)
	{
		$id = (int) $id;

		if($ui->getEventName() !== 'page' || $id < 1 || !in_array($ui->getAction(), array('create', 'edit'), true))
		{
			return;
		}

		$posted = $ui->getPosted();
		$catId = isset($posted['x_custompages_cat']) ? (int) $posted['x_custompages_cat'] : 0;

		if($catId < 1)
		{
			return;
		}

		$cat = custompages::pageCategory(custompages::page($id));

		if(!$cat || (int) $cat['cp_id'] !== $catId)
		{
			return;
		}

		custompages::saveFromPost($id, $cat, $posted);
		custompages::clearCache($id);
	}
}


class custompages_admin_form extends e_form
{
	/**
	 * The tab's content, see {@see custompages_form::render()}.
	 */
	public function x_custompages_form($curval, $mode, $att = null)
	{
		if($mode !== 'write')
		{
			return '';
		}

		require_once(e_PLUGIN.'custompages/includes/custompages_form.php');

		$id = (int) e107::getAdminUI()->getController()->getId();
		$page = custompages::page($id);
		$cat = custompages::pageCategory($page);

		if(!$cat)
		{
			return '';
		}

		custompages::lan(true);

		return "<div style='margin-bottom:1rem'>".custompages_form::viewButton($page).'</div>'
			.custompages_form::render($id, $cat);
	}
}
