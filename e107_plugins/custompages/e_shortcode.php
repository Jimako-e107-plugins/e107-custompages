<?php
/*
 * Custom Pages - shortcodes for page templates.
 *
 * {CUSTOMPAGES_FIELD: name=intro}              value of a single field
 * {CUSTOMPAGES_FIELD: name=photo&w=800&h=600}  an image field as an image
 * {CUSTOMPAGES_FIELD: name=link&mode=raw}      the bare value, e.g. for href
 * {CUSTOMPAGES_FIELDTITLE: name=intro}         the field's title
 * {CUSTOMPAGES_FIELDS}                         every field with a value
 *
 * They read the page being viewed; page=ID or sef=NAME reads another page,
 * e.g. {CUSTOMPAGES_FIELD: sef=download&name=eyebrow} in a download template.
 * Only standalone pages (no chapter) have values.
 */

if (!defined('e107_INIT')) { exit; }

require_once(e_PLUGIN.'custompages/includes/custompages.php');


class custompages_shortcodes extends e_shortcode
{
	public function sc_custompages_field($parm = null)
	{
		$parm = custompages_parm($parm);
		$page = custompages::currentPage($parm);

		return $page ? custompages::fieldValue(custompages::pageFields($page), varset($parm['name']), $parm) : '';
	}


	public function sc_custompages_fieldtitle($parm = null)
	{
		$parm = custompages_parm($parm);
		$page = custompages::currentPage($parm);
		$cf = $page ? custompages::pageFields($page) : null;

		return ($cf && isset($parm['name'])) ? (string) $cf->getFieldTitle($parm['name']) : '';
	}


	public function sc_custompages_fields($parm = null)
	{
		$parm = custompages_parm($parm);
		$page = custompages::currentPage($parm);

		return $page ? custompages::allValues(custompages::pageFields($page)) : '';
	}

}
