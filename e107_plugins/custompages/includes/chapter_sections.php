<?php
/*
 * Custom Pages - a chapter's pages grouped by a dropdown custom field of the
 * chapter (e.g. "section"), as accordions. Used by chapter_sections_menu.php
 * on the pages; a theme can call render() on the chapter page.
 *
 * Markup: templates/chapter_sections_template.php, keys "default" (chapter
 * page) and "menu" (side panel). A theme overrides it in
 * templates/custompages/chapter_sections_template.php.
 */

if (!defined('e107_INIT')) { exit; }


class custompages_chapter_sections
{
	/**
	 * Same page filter as page.php listPages(): titled pages the visitor may
	 * see, in page_order. Sections follow the order of the field's options;
	 * pages without a section come first, without a heading.
	 *
	 * @param int    $chapterId
	 * @param string $field     custom field name of the chapter
	 * @return array|null ['chapter' => row, 'labels' => key => label, 'groups' => key => [page rows]]
	 */
	public static function tree($chapterId, $field = 'section')
	{
		$chapterId = (int) $chapterId;
		$field     = preg_replace('/[^a-z0-9_]/i', '', (string) $field);
		$db        = e107::getDb();
		$visitor   = \e107\Userclass\Membership::current();

		if($chapterId < 1)
		{
			return null;
		}

		$chapter = $db->createQueryBuilder()
			->select('*')->from('page_chapters')
			->where('chapter_id', $chapterId)
			->where($visitor->predicate('chapter_visibility'))
			->setMaxResults(1)
			->fetchRow();

		if(empty($chapter))
		{
			return null;
		}

		$pages = $db->createQueryBuilder()
			->select('*')->from('page')
			->where('page_chapter', $chapterId)
			->where('page_title', '!=', '')
			->where($visitor->predicate('page_class'))
			->orderBy('page_order', 'ASC')
			->fetchAll();

		if(empty($pages))
		{
			return null;
		}

		$labels = array();

		if(!empty($chapter['chapter_fields']))
		{
			$config = (new e_customfields())->loadConfig($chapter['chapter_fields'])->getConfig();

			if(!empty($config[$field]['writeParms']))
			{
				$parms = $config[$field]['writeParms'];
				$parms = is_string($parms) ? e107::getParser()->isJSON($parms) : $parms;

				if(is_array($parms) && !empty($parms['optArray']) && is_array($parms['optArray']))
				{
					$labels = $parms['optArray'];
				}
			}
		}

		$groups = array('' => array());

		foreach(array_keys($labels) as $key)
		{
			$groups[(string) $key] = array();
		}

		foreach($pages as $page)
		{
			$data = array();

			if(!empty($page['page_fields']))
			{
				$data = (new e_customfields())->loadData($page['page_fields'])->getData();
			}

			$key = (isset($data[$field]) && is_scalar($data[$field])) ? (string) $data[$field] : '';
			// The chapter's boolean custom field "video": the page holds a video.
			$page['_video'] = !empty($data['video']);
			$groups[$key][] = $page;
		}

		return array('chapter' => $chapter, 'labels' => $labels, 'groups' => $groups);
	}


	/**
	 * @param int    $chapterId
	 * @param string $field
	 * @param int    $current  page being viewed: highlighted, and only its
	 *                         section open; 0 opens every section
	 * @param string $key      template key (default|menu)
	 * @return string
	 */
	public static function render($chapterId, $field = 'section', $current = 0, $key = 'default')
	{
		$tree = self::tree($chapterId, $field);

		if(empty($tree))
		{
			return '';
		}

		// A theme may call this directly: load the plugin's LANs.
		require_once(e_PLUGIN . 'custompages/includes/custompages.php');
		custompages::lan();

		$tp       = e107::getParser();
		$template = e107::getTemplate('custompages', 'chapter_sections', $key);
		$current  = (int) $current;
		$id       = 'chapterSections' . (int) $chapterId . ($key === 'default' ? '' : '-' . preg_replace('/[^a-z0-9]/i', '', $key));
		$sc       = e107::getScBatch('page', null, 'cpage');

		$icon      = varset($template['icon'], '');
		$iconVideo = varset($template['icon_video'], $icon);
		$video     = $tp->simpleParse(varset($template['video'], ''), array('LABEL' => LAN_CUSTOMPAGES_VIDEO));

		// The page batch is shared: give the viewed page its vars back after
		// building the URLs, other shortcodes ({CPAGE...}, Custom Pages) read them.
		$viewed = $sc->getVars();
		$text   = '';
		$n      = 0;

		foreach($tree['groups'] as $group => $pages)
		{
			if(empty($pages))
			{
				continue;
			}

			$links   = '';
			$hasPage = false;

			foreach($pages as $page)
			{
				$active  = ((int) $page['page_id'] === $current);
				$hasPage = $hasPage || $active;

				$sc->setVars($page);

				$links .= $tp->simpleParse($template['item'], array(
					'URL'     => $tp->toAttribute($sc->sc_cpageurl()),
					'TITLE'   => $tp->toHTML($page['page_title'], false, 'TITLE'),
					'ICON'    => $page['_video'] ? $iconVideo : $icon,
					'VIDEO'   => $page['_video'] ? $video : '',
					'ACTIVE'  => $active ? ' active' : '',
					'CURRENT' => $active ? ' aria-current="page"' : '',
				));
			}

			if($group === '')
			{
				$text .= $tp->simpleParse($template['loose'], array('LINKS' => $links));
				continue;
			}

			$n++;
			$open  = ($current === 0) || $hasPage;
			$label = isset($tree['labels'][$group]) ? $tree['labels'][$group] : $group;

			$text .= $tp->simpleParse($template['section'], array(
				'PANEL'     => $id . '-' . $n,
				'LABEL'     => $tp->toHTML($label, false, 'TITLE'),
				'COUNT'     => count($pages),
				'LINKS'     => $links,
				'SHOW'      => $open ? ' show' : '',
				'COLLAPSED' => $open ? '' : ' collapsed',
				'EXPANDED'  => $open ? 'true' : 'false',
			));
		}

		$sc->setVars($viewed);

		$chapter = $tree['chapter'];
		$vars    = array(
			'ID'           => $id,
			'CHAPTER_NAME' => $tp->toHTML($chapter['chapter_name'], false, 'TITLE'),
			'CHAPTER_URL'  => $tp->toAttribute(self::chapterUrl($chapter)),
		);

		return $tp->simpleParse($template['start'], $vars) . $text . $tp->simpleParse($template['end'], $vars);
	}


	/**
	 * @param array $chapter page_chapters row
	 * @return string
	 */
	public static function chapterUrl($chapter)
	{
		$book = e107::getDb()->createQueryBuilder()
			->select('chapter_sef')->from('page_chapters')
			->where('chapter_id', (int) $chapter['chapter_parent'])
			->setMaxResults(1)
			->fetchRow();

		$chapter['book_sef'] = !empty($book['chapter_sef']) ? $book['chapter_sef'] : 'no-sef-found';

		return e107::getUrl()->create('page/chapter/index', $chapter, 'allow=chapter_id,chapter_sef,book_sef');
	}
}
