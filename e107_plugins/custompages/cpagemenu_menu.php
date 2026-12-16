<?php
/*
 * Custom Pages - "Latest articles" menu.
 * The newest pages the visitor may see, as a plain list of links with dates:
 * standalone pages and pages of books and chapters the visitor may see.
 * Holder pages are left out, unless Holder Pages > "Show holder pages in
 * page lists" is on.
 * Markup: templates/pagelist_menu_template.php (a theme may override it).
 *
 * Settings: caption, limit and book or chapter come from the plugin's prefs
 * (Custom Pages > Latest Articles Menu); Menu Manager (e_menu.php) can
 * override each one for this placement, an empty option keeps the pref.
 */

if (!defined('e107_INIT')) { exit; }

require_once(e_PLUGIN.'custompages/includes/custompages.php');

custompages::lan();

$menuParms = is_array($parm) ? $parm : array();
$prefs     = e107::getPlugPref('custompages');

$limit = !empty($menuParms['limit']) ? (int) $menuParms['limit'] : (int) varset($prefs['latest_limit'], 10);
$limit = max(1, min(50, $limit ?: 10));

$chapter = (isset($menuParms['chapter']) && $menuParms['chapter'] !== '') ? (int) $menuParms['chapter'] : (int) varset($prefs['latest_chapter'], 0);

$visitor = \e107\Userclass\Membership::current();

// Visible chapters whose book is visible too (a book is a chapter with parent 0).
$visible = array();
$all     = e107::getDb()->createQueryBuilder()
	->select('chapter_id', 'chapter_parent')->from('page_chapters')
	->where($visitor->predicate('chapter_visibility'))
	->fetchAll();

foreach((array) $all as $row)
{
	$visible[(int) $row['chapter_id']] = (int) $row['chapter_parent'];
}

$allowed = array(0);

foreach($visible as $id => $parent)
{
	if($parent === 0 || isset($visible[$parent]))
	{
		$allowed[] = $id;
	}
}

// One book (its own pages and its chapters') or one chapter.
if($chapter > 0)
{
	$allowed = array_values(array_filter($allowed, function ($id) use ($chapter, $visible)
	{
		return $id === $chapter || ($id > 0 && $visible[$id] === $chapter);
	}));

	if(empty($allowed))
	{
		return null;
	}
}

$query = e107::getDb()->createQueryBuilder()
	->select('*')->from('page')
	->whereIn('page_chapter', $allowed)
	->where('page_title', '!=', '')
	->where($visitor->predicate('page_class'));

if(!custompages::holdersListed() && ($holders = custompages::holders()))
{
	$query->whereNotIn('page_sef', $holders);
}

$pages = $query->orderBy('page_datestamp', 'DESC')->setMaxResults($limit)->fetchAll();

if(empty($pages))
{
	return null;
}

$tp       = e107::getParser();
$template = e107::getTemplate('custompages', 'pagelist_menu', 'default');
$sc       = e107::getScBatch('page', null, 'cpage');

// The page batch is shared: give the viewed page its vars back afterwards,
// other shortcodes ({CPAGE...}, Custom Pages fields) read them.
$viewed = $sc->getVars();
$items  = '';

foreach($pages as $page)
{
	$sc->setVars($page);
	$items .= $tp->parseTemplate($template['item'], true, $sc);
}

$sc->setVars($viewed);

$caption = '';

foreach(array(varset($menuParms['caption']), varset($prefs['latest_caption'])) as $value)
{
	$value = is_array($value) ? varset($value[e_LANGUAGE], '') : (string) $value;

	if(trim($value) !== '')
	{
		$caption = $value;
		break;
	}
}

$caption = ($caption !== '') ? $caption : LAN_CUSTOMPAGES_LATEST;

e107::getRender()->tablerender($tp->toHTML($caption, false, 'TITLE'), $template['start'] . $items . $template['end'], 'pagelist-menu');
