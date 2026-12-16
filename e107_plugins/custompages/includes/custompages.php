<?php
/*
 * Custom Pages - data access shared by the admin addon, the plugin admin and
 * the shortcodes.
 *
 * Only standalone pages (page_chapter = 0) have these fields: a page in a
 * chapter has the chapter's custom fields instead.
 *
 * Tables:
 *   custompages        one row per page template key (cp_template), with the
 *                      definitions of the page's fields (cp_fields)
 *   custompages_value  values of the fields of a page (cpv_page)
 *
 * Field definitions and values use the core custom fields class
 * (e_customfields), stored as JSON the way featurebox stores them.
 */

if (!defined('e107_INIT')) { exit; }


class custompages
{
	/** @var array template key => row of custompages, null when the template has none */
	private static $categories = array();

	/** @var array page id => e_customfields with the page's single fields */
	private static $pageFields = array();


	/**
	 * Loads the plugin's language files (languages/{LANGUAGE}/...).
	 *
	 * @param bool $admin also the admin texts (admin area, Menu Manager options)
	 */
	public static function lan($admin = false)
	{
		static $loaded = array();

		if(isset($loaded[$admin ? 1 : 0]))
		{
			return;
		}

		$loaded[$admin ? 1 : 0] = true;

		e107::lan('custompages', 'global', true);
		e107::lan('custompages', false, true);

		if($admin)
		{
			e107::lan('custompages', true, true);
		}
	}


	/**
	 * @param mixed $key
	 * @return bool whether $key can be a page template key: letters, digits,
	 *              '_' and '-', at most 50 characters
	 */
	public static function isKey($key)
	{
		return is_string($key) && $key !== '' && strlen($key) <= 50 && preg_match('/^[\w-]+$/', $key) === 1;
	}



	/**
	 * @param string $template page template key
	 * @return array|null the definition for the template, null for none
	 */
	public static function category($template)
	{
		if(!self::isKey($template))
		{
			return null;
		}

		if(!array_key_exists($template, self::$categories))
		{
			$row = self::query()->select('*')->from('custompages')->where('cp_template', $template)->fetchRow();
			self::$categories[$template] = !empty($row) ? $row : null;
		}

		return self::$categories[$template];
	}




	/**
	 * @param int $pageId
	 * @return array|null the page row (id, title, sef, chapter, template), null for none
	 */
	public static function page($pageId)
	{
		$row = self::query()
			->select(array('page_id', 'page_title', 'page_sef', 'page_chapter', 'page_template'))
			->from('page')->where('page_id', (int) $pageId)
			->fetchRow();

		return !empty($row) ? $row : null;
	}


	/**
	 * @param array $page page row
	 * @return array|null the definition for a standalone page's template, null
	 *                    for a page in a chapter or a template without one
	 */
	public static function pageCategory($page)
	{
		if(empty($page) || (int) $page['page_chapter'] !== 0)
		{
			return null;
		}

		return self::category((string) $page['page_template']);
	}


	/**
	 * @param array $page page row (page_id, page_sef, page_chapter)
	 * @return string the page's address on the site
	 */
	public static function pageUrl($page)
	{
		return e107::getUrl()->create('page/view/other', $page, array('allow' => 'page_sef,page_id', 'full' => true));
	}


	/**
	 * Holder pages: standalone pages that only keep custom fields for another
	 * part of the site with the same address (e.g. "download" for /download/).
	 *
	 * @return array SEF names from the plugin preference, one per line
	 */
	public static function holders()
	{
		$list = preg_split('/[\r\n,]+/', (string) e107::getPlugPref('custompages', 'holders', ''));
		$list = array_map('trim', (array) $list);

		return array_values(array_filter($list, 'strlen'));
	}


	/**
	 * Whether page lists (Latest Articles Menu) show holder pages like any
	 * other page (preference "Show holder pages in page lists").
	 *
	 * @return bool
	 */
	public static function holdersListed()
	{
		return (bool) e107::getPlugPref('custompages', 'holders_listed', 0);
	}


	/**
	 * Books and the chapters under them, for a book or chapter dropdown:
	 * "Book" and "Book » Chapter", in the order of the page admin.
	 *
	 * @return array chapter id => label
	 */
	public static function chapterOptions()
	{
		$rows = self::query()
			->select('chapter_id', 'chapter_name', 'chapter_parent')->from('page_chapters')
			->orderBy('chapter_order', 'ASC')
			->fetchAll();

		$books    = array();
		$chapters = array();

		foreach((array) $rows as $row)
		{
			if((int) $row['chapter_parent'] === 0)
			{
				$books[(int) $row['chapter_id']] = $row['chapter_name'];
			}
			else
			{
				$chapters[(int) $row['chapter_parent']][(int) $row['chapter_id']] = $row['chapter_name'];
			}
		}

		$tp      = e107::getParser();
		$options = array();

		foreach($books as $id => $name)
		{
			$book         = $tp->toText($name);
			$options[$id] = $book;

			foreach(varset($chapters[$id], array()) as $cid => $cname)
			{
				$options[$cid] = $book.' » '.$tp->toText($cname);
			}
		}

		return $options;
	}


	/**
	 * @param string $sef
	 * @return int id of the standalone page with this SEF name, 0 for none
	 */
	public static function pageIdBySef($sef)
	{
		static $ids = array();
		$sef = trim((string) $sef);

		if($sef === '')
		{
			return 0;
		}

		if(!isset($ids[$sef]))
		{
			$ids[$sef] = (int) self::query()->select('page_id')->from('page')
				->where('page_sef', $sef)->where('page_chapter', 0)
				->limit(1)->fetchOne();
		}

		return $ids[$sef];
	}


	/**
	 * @param int $pageId
	 * @return string|null the stored values of the page's single fields (JSON)
	 */
	public static function values($pageId)
	{
		$row = self::query()->select('cpv_fields')->from('custompages_value')->where('cpv_page', (int) $pageId)->fetchOne();

		return is_string($row) ? $row : null;
	}



	/**
	 * @return \e107\Database\QueryBuilder a new query builder (values are bound)
	 */
	public static function query()
	{
		return e107::getDb()->createQueryBuilder();
	}


	/**
	 * A custom fields object of its own: the core one (e107::getCustomFields())
	 * is shared, and the page editor uses it for the chapter fields.
	 *
	 * @param string|array|null $config field definitions (JSON)
	 * @param string|null $data values (JSON), null for none
	 * @return e_customfields
	 */
	public static function fields($config, $data = null)
	{
		e107::getCustomFields(); // loads the class

		$cf = new e_customfields();
		$cf->loadConfig($config);
		$cf->loadData($data);

		return $cf;
	}


	/**
	 * @param e_customfields $cf
	 * @return string the label of its tab, '' for none
	 */
	public static function label($cf)
	{
		$label = $cf->getTabLabel();

		return is_string($label) ? $label : '';
	}


	/**
	 * @param int $pageId
	 * @return e_customfields|null the page's fields with their values, null for
	 *                             a page in a chapter or a template without a definition
	 */
	public static function pageFields($pageId)
	{
		$pageId = (int) $pageId;

		if(!array_key_exists($pageId, self::$pageFields))
		{
			$cat = self::pageCategory(self::page($pageId));
			self::$pageFields[$pageId] = $cat ? self::fields($cat['cp_fields'], self::values($pageId)) : null;
		}

		return self::$pageFields[$pageId];
	}


	/**
	 * @param e_customfields|null $cf
	 * @param string $name field key
	 * @param array $parm shortcode parameters: mode=raw, and for an image w, h, crop...
	 * @return string the value as {@see e_customfields::getFieldValue()} prints it, '' for none
	 */
	public static function fieldValue($cf, $name, $parm = array())
	{
		if(!$cf || !is_string($name) || !array_key_exists($name, $cf->getData()) || !array_key_exists($name, $cf->getConfig()))
		{
			return '';
		}

		unset($parm['name'], $parm['page'], $parm['sef']);
		$value = $cf->getFieldValue($name, $parm);

		return is_scalar($value) ? (string) $value : '';
	}


	/**
	 * @param e_customfields|null $cf
	 * @return string every field with a value, each in a div; for a first
	 *                look at the data in a template that does not name them
	 */
	public static function allValues($cf)
	{
		if(!$cf)
		{
			return '';
		}

		$text = '';

		foreach(array_keys($cf->getConfig()) as $key)
		{
			$value = self::fieldValue($cf, $key);

			if($value === '')
			{
				continue;
			}

			$text .= '<div class="custompages-field custompages-field-'.$key.'">'.$value.'</div>';
		}

		return $text;
	}


	/**
	 * The page the shortcodes print: page=ID, else the page being viewed.
	 *
	 * @param array $parm
	 * @return int 0 for none
	 */
	public static function currentPage($parm)
	{
		if(!empty($parm['page']))
		{
			return (int) $parm['page'];
		}

		if(!empty($parm['sef']))
		{
			return self::pageIdBySef($parm['sef']);
		}

		$vars = e107::getScBatch('page', null, 'cpage')->getVars();

		if(is_array($vars) && !empty($vars['page_id']))
		{
			return (int) $vars['page_id'];
		}

		return 0;
	}



	// Saving ------------------------------------------------------------------

	/**
	 * Save what the form posted for the page's fields.
	 *
	 * @param int $pageId
	 * @param array $cat the definition of the page's template
	 * @param array $posted the posted form
	 */
	public static function saveFromPost($pageId, $cat, $posted)
	{
		$pageId = (int) $pageId;

		// Fields: x_custompages_v__{key}.
		$stored = self::values($pageId);
		$cf = self::fields($cat['cp_fields'], $stored);
		$config = $cf->getConfig();
		$flat = array();

		foreach($config as $key => $def)
		{
			if(array_key_exists('x_custompages_v__'.$key, $posted))
			{
				$flat['x_custompages_v__'.$key] = $posted['x_custompages_v__'.$key];
			}
		}

		if(!empty($flat))
		{
			$res = $cf->processDataPost('x_custompages_v', $flat);
			$json = e107::serialize(isset($res['x_custompages_v']) ? $res['x_custompages_v'] : array(), 'json');

			if($stored === null)
			{
				self::query()->insert('custompages_value')->values(array('cpv_page' => $pageId, 'cpv_fields' => $json))->execute();
			}
			else
			{
				self::query()->update('custompages_value')->set('cpv_fields', $json)->where('cpv_page', $pageId)->execute();
			}
		}
	}


	/**
	 * Clear the cached output of a page, so a change shows at once.
	 *
	 * @param int $pageId
	 */
	public static function clearCache($pageId)
	{
		$pageId = (int) $pageId;
		e107::getCache()->clear('page_'.$pageId.'_');
		e107::getCache()->clear('page-t_'.$pageId.'_');
	}
}



/**
 * @param mixed $parm shortcode parameters: an array, or a bare name
 * @return array
 */
function custompages_parm($parm)
{
	if(is_array($parm))
	{
		return $parm;
	}

	return (is_string($parm) && $parm !== '') ? array('name' => $parm) : array();
}
