<?php
/*
 * Custom Pages - administration.
 *
 * Pages: the standalone pages (no chapter), whatever their template, with a
 * link to view each and a form for the fields of its template.
 * Page templates: which page templates have fields, and what fields.
 */

require_once(__DIR__.'/../../class2.php');

if(!getperms('P') || !e107::isInstalled('custompages'))
{
	e107::redirect('admin');
	exit;
}

require_once(e_PLUGIN.'custompages/includes/custompages.php');
custompages::lan(true);


class custompages_dispatcher extends e_admin_dispatcher
{
	protected $modes = array(
		'pages' => array(
			'controller' => 'custompages_pages_ui',
			'path'       => null,
			'ui'         => 'custompages_pages_form_ui',
			'uipath'     => null,
		),
		'main' => array(
			'controller' => 'custompages_main_ui',
			'path'       => null,
			'ui'         => 'custompages_main_form_ui',
			'uipath'     => null,
		),
	);

	protected $defaultMode = 'pages';

	protected $adminMenu = array(
		'pages/list'  => array('caption' => LAN_CUSTOMPAGES_PAGES, 'perm' => 'P'),
		'main/list'   => array('caption' => LAN_CUSTOMPAGES_TEMPLATES, 'perm' => 'P'),
		'main/create' => array('caption' => LAN_CUSTOMPAGES_TEMPLATE_CREATE, 'perm' => 'P'),
		'pages/prefs' => array('caption' => LAN_PREFS, 'perm' => 'P'),
	);

	protected $adminMenuAliases = array(
		'main/edit'    => 'main/list',
		'pages/fields' => 'pages/list',
	);

	protected $menuTitle = LAN_PLUGIN_CUSTOMPAGES_NAME;
}


/**
 * Standalone pages: a read-only list (title, address, template) with a View
 * button and, when the template has a definition, a Fields button. The
 * fields form is the action "fields"; nothing of the page itself is changed.
 */
class custompages_pages_ui extends e_admin_ui
{
	protected $pluginTitle = LAN_PLUGIN_CUSTOMPAGES_NAME;
	protected $pluginName  = 'custompages';
	protected $table       = 'page';
	protected $pid         = 'page_id';
	protected $perPage     = 30;
	protected $listQry     = 'SELECT * FROM `#page` WHERE page_chapter = 0';
	protected $listOrder   = 'page_title ASC';
	protected $batchDelete = false;

	protected $fields = array(
		'page_id'       => array('title' => LAN_ID, 'type' => 'number', 'data' => false, 'width' => '5%', 'forced' => true, 'readonly' => true),
		'page_title'    => array('title' => LAN_TITLE, 'type' => 'text', 'data' => false, 'width' => 'auto', 'forced' => true, 'readonly' => true),
		'page_sef'      => array('title' => LAN_SEFURL, 'type' => 'text', 'data' => false, 'width' => 'auto', 'readonly' => true),
		'page_template' => array('title' => LAN_CUSTOMPAGES_TEMPLATE, 'type' => 'dropdown', 'data' => false, 'width' => 'auto', 'filter' => true, 'readonly' => true, 'writeParms' => array()),
		'x_actions'     => array('title' => LAN_OPTIONS, 'type' => 'method', 'data' => false, 'width' => '20%', 'forced' => true, 'nosort' => true, 'thclass' => 'right last', 'class' => 'right'),
	);

	protected $fieldpref = array('page_id', 'page_title', 'page_sef', 'page_template');

	protected $prefs = array(
		'holders' => array('title' => LAN_CUSTOMPAGES_HOLDERS, 'type' => 'textarea', 'data' => 'str', 'help' => LAN_CUSTOMPAGES_HOLDERS_HELP, 'writeParms' => array('rows' => 4)),
	);


	public function init()
	{
		$templates = e107::getLayouts('', 'page', 'front', '', true, false);
		$this->fields['page_template']['writeParms'] = is_array($templates) ? $templates : array();
	}


	/**
	 * The page and its definition, from the id in the address; null when the
	 * page is not standalone or its template has no definition.
	 *
	 * @return array|null array(page row, definition)
	 */
	private function fieldsTarget()
	{
		$page = custompages::page((int) $this->getId());
		$cat = custompages::pageCategory($page);

		return $cat ? array($page, $cat) : null;
	}


	/**
	 * Save the fields form.
	 */
	public function FieldsObserver()
	{
		if(empty($_POST['custompages_save']))
		{
			return;
		}

		$target = $this->fieldsTarget();

		if(!$target || (int) varset($_POST['x_custompages_cat']) !== (int) $target[1]['cp_id'])
		{
			return;
		}

		custompages::saveFromPost($target[0]['page_id'], $target[1], $_POST);
		custompages::clearCache($target[0]['page_id']);
		e107::getMessage()->addSuccess(LAN_UPDATED);
	}


	/**
	 * The fields form of one page.
	 */
	public function FieldsPage()
	{
		$target = $this->fieldsTarget();

		if(!$target)
		{
			return "<div class='alert alert-warning'>".LAN_CUSTOMPAGES_NO_DEFINITION.'</div>';
		}

		require_once(e_PLUGIN.'custompages/includes/custompages_form.php');

		list($page, $cat) = $target;
		$tp = e107::getParser();
		$frm = e107::getForm();

		$this->addTitle($tp->toHTML($page['page_title'], false, 'TITLE'));

		return "<div class='custompages-page-head' style='display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:1rem'>"
			.custompages_form::viewButton($page)
			.custompages_form::cpageButton($page)
			.'</div>'
			.$frm->open('custompages-fields', 'post', e_REQUEST_URI)
			.custompages_form::render((int) $page['page_id'], $cat)
			."<div class='buttons-bar center'>".$frm->admin_button('custompages_save', LAN_UPDATE, 'update').'</div>'
			.$frm->close();
	}
}


class custompages_pages_form_ui extends e_admin_form_ui
{
	public function x_actions($curVal, $mode, $parm)
	{
		if($mode !== 'read')
		{
			return '';
		}

		require_once(e_PLUGIN.'custompages/includes/custompages_form.php');

		$page = $this->getController()->getListModel()->getData();
		// Edit next to View: a holder page redirects away from the front end,
		// so its View button never reaches the page's own edit link.
		$text = custompages_form::viewButton($page).' '.custompages_form::cpageButton($page);

		if(custompages::pageCategory($page))
		{
			$url = e_SELF.'?mode=pages&amp;action=fields&amp;id='.(int) $page['page_id'];
			$text .= " <a class='btn btn-primary btn-sm' href='".$url."'>".e107::getParser()->toGlyph('fa-list').' '.LAN_CUSTOMPAGES_FIELDS.'</a>';
		}

		// Holder pages (preference): mark them so nobody deletes them as empty.
		if(in_array((string) $page['page_sef'], custompages::holders(), true))
		{
			$text = "<span class='badge bg-info text-dark me-2' title='".LAN_CUSTOMPAGES_HOLDERS."'>".LAN_CUSTOMPAGES_HOLDER.'</span>'.$text;
		}

		return "<div class='btn-group-inline' style='white-space:nowrap'>".$text.'</div>';
	}
}


/**
 * Page templates that have fields: one row per template key.
 */
class custompages_main_ui extends e_admin_ui
{
	protected $pluginTitle = LAN_PLUGIN_CUSTOMPAGES_NAME;
	protected $pluginName  = 'custompages';
	protected $table       = 'custompages';
	protected $pid         = 'cp_id';
	protected $perPage     = 0;
	protected $listOrder   = 'cp_template ASC';
	protected $tabs        = array(LAN_GENERAL, LAN_CUSTOMPAGES_FIELDS);

	protected $fields = array(
		'checkboxes'  => array('title' => '', 'type' => null, 'width' => '5%', 'forced' => true, 'thclass' => 'center', 'class' => 'center'),
		'cp_id'       => array('title' => LAN_ID, 'type' => 'number', 'data' => 'int', 'width' => '5%', 'forced' => true, 'readonly' => true),
		'cp_title'    => array('title' => LAN_TITLE, 'type' => 'text', 'data' => 'str', 'inline' => true, 'width' => 'auto', 'writeParms' => array('size' => 'xlarge', 'required' => 1)),
		'cp_template' => array('title' => LAN_CUSTOMPAGES_TEMPLATE, 'type' => 'dropdown', 'data' => 'str', 'width' => 'auto', 'help' => LAN_CUSTOMPAGES_TEMPLATE_HELP, 'writeParms' => array()),
		'cp_fields'   => array('title' => LAN_CUSTOMPAGES_FIELDS, 'type' => 'method', 'data' => 'json', 'tab' => 1, 'nolist' => true, 'help' => LAN_CUSTOMPAGES_FIELDS_HELP, 'writeParms' => array('nolabel' => 2)),
		'options'     => array('title' => LAN_OPTIONS, 'type' => null, 'width' => '10%', 'forced' => true, 'thclass' => 'center last', 'class' => 'center'),
	);

	protected $fieldpref = array('cp_id', 'cp_title', 'cp_template');


	public function init()
	{
		// The page templates of the front-end theme, as the page editor lists them.
		$templates = e107::getLayouts('', 'page', 'front', '', true, false);
		unset($templates['panel'], $templates['nav']);
		$this->fields['cp_template']['writeParms'] = is_array($templates) ? $templates : array();
	}


	public function beforeCreate($new_data, $old_data)
	{
		return $this->beforeSave($new_data, array(), 0);
	}


	public function beforeUpdate($new_data, $old_data, $id)
	{
		return $this->beforeSave($new_data, (array) $old_data, (int) $id);
	}


	/**
	 * @param array $new_data
	 * @param array $old_data
	 * @param int $id
	 * @return array|false
	 */
	protected function beforeSave($new_data, $old_data, $id)
	{
		$new_data = e107::getCustomFields()->loadConfig(varset($old_data['cp_fields']))->processConfigPost('cp_fields', $new_data);

		if(!array_key_exists('cp_template', $new_data))
		{
			return $new_data; // inline edit of the title
		}

		$template = (string) $new_data['cp_template'];

		if(!custompages::isKey($template))
		{
			e107::getMessage()->addError(LAN_CUSTOMPAGES_TEMPLATE_EMPTY);

			return false;
		}

		$taken = custompages::query()->select('cp_id')->from('custompages')->where('cp_template', $template)->fetchOne();

		if($taken && (int) $taken !== $id)
		{
			e107::getMessage()->addError(LAN_CUSTOMPAGES_TEMPLATE_TAKEN);

			return false;
		}

		return $new_data;
	}
}


class custompages_main_form_ui extends e_admin_form_ui
{
	public function cp_fields($curVal, $mode, $parm)
	{
		if($mode !== 'write')
		{
			return null;
		}

		return e107::getCustomFields()->loadConfig($curVal)->renderConfigForm('cp_fields');
	}
}




new custompages_dispatcher();

require_once(e_ADMIN.'auth.php');
e107::getAdminUI()->runPage();
require_once(e_ADMIN.'footer.php');
