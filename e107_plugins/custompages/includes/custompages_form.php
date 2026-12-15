<?php
/*
 * Custom Pages - the tab in the page editor (admin only).
 *
 * The form elements come from the core custom fields class: it turns a field
 * definition into an admin field and a stored value into the value the form
 * shows, with the same filtering of parameters and values as the chapter and
 * featurebox fields. It hands them to an admin UI controller, so a small
 * stand-in controller collects them here.
 */

if (!defined('e107_INIT')) { exit; }

require_once(__DIR__.'/custompages.php');


/**
 * Collects what {@see e_customfields::setAdminUIConfig()} and
 * {@see e_customfields::setAdminUIData()} give an admin UI controller.
 */
class custompages_ui_stub extends e_admin_ui
{
	/** @var array field name => admin field definition */
	private $collected = array();

	/** @var e_model */
	private $stubModel;


	public function __construct()
	{
		$this->stubModel = new e_model();
	}

	public function addTab($key, $val)
	{
	}

	public function setFieldAttr($field, $key = null, $value = null)
	{
		if(is_array($field))
		{
			foreach($field as $name => $def)
			{
				$this->collected[$name] = $def;
			}
		}

		return $this;
	}

	public function getModel()
	{
		return $this->stubModel;
	}

	public function collected()
	{
		return $this->collected;
	}
}


class custompages_form
{
	/**
	 * @param string $config field definitions (JSON)
	 * @param string $prefix form name prefix
	 * @param string|null $data values (JSON)
	 * @return array field key => array('def' => admin field, 'value' => form value)
	 */
	public static function fields($config, $prefix, $data)
	{
		$cf = custompages::fields($config, $data);
		$stub = new custompages_ui_stub();
		$cf->setAdminUIConfig($prefix, $stub);
		$cf->setAdminUIData($prefix, $stub);
		$values = $stub->getModel()->getData();
		$ret = array();

		foreach($stub->collected() as $name => $def)
		{
			$key = substr($name, strlen($prefix) + 2);
			$ret[$key] = array('def' => $def, 'value' => isset($values[$name]) ? $values[$name] : null);
		}

		return $ret;
	}


	/**
	 * The page's fields.
	 *
	 * @param int $pageId
	 * @param array $cat definition of the page's template
	 * @return string
	 */
	public static function render($pageId, $cat)
	{
		$frm = e107::getForm();
		$text = $frm->hidden('x_custompages_cat', (int) $cat['cp_id']);

		$fields = self::fields($cat['cp_fields'], 'x_custompages_v', custompages::values($pageId));

		if(empty($fields))
		{
			return $text."<div class='alert alert-info'>".LAN_CUSTOMPAGES_NO_FIELDS.'</div>';
		}

		$text .= "<table class='table adminform custompages-fields'><colgroup><col class='col-label' /><col class='col-control' /></colgroup><tbody>";

		foreach($fields as $key => $fld)
		{
			$text .= self::row($fld['def'], $frm->renderElement('x_custompages_v__'.$key, $fld['value'], $fld['def']));
		}

		return $text.'</tbody></table>';
	}


	/**
	 * @param array $def admin field definition (title and help already encoded)
	 * @param string $element
	 * @return string a row of the form table
	 */
	private static function row($def, $element)
	{
		$help = !empty($def['help']) ? "<div class='field-help'>".$def['help'].'</div>' : '';

		return '<tr><td>'.varset($def['title']).'</td><td>'.$element.$help.'</td></tr>';
	}


	/**
	 * @param array $page page row (page_id, page_sef, page_chapter)
	 * @return string a button that opens the page on the site in a new tab
	 */
	public static function viewButton($page)
	{
		$tp = e107::getParser();

		return "<a class='btn btn-default btn-secondary btn-sm' href='".$tp->toAttribute(custompages::pageUrl($page))."' target='_blank' rel='noopener'>"
			.$tp->toGlyph('fa-eye').' '.LAN_CUSTOMPAGES_VIEW_PAGE.'</a>';
	}


	/**
	 * @param array $page page row
	 * @return string a button that opens the page in the page editor
	 */
	public static function cpageButton($page)
	{
		return "<a class='btn btn-default btn-secondary btn-sm' href='".e_ADMIN_ABS."cpage.php?mode=page&amp;action=edit&amp;id=".(int) $page['page_id']."'>"
			.e107::getParser()->toGlyph('fa-pencil').' '.LAN_CUSTOMPAGES_EDIT_PAGE.'</a>';
	}
}
