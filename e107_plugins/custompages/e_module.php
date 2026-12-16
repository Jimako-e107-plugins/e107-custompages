<?php
/*
 * Custom Pages - holder pages.
 *
 * A holder page (preference "Holder Pages") only keeps custom fields for
 * another part of the site with the same address, e.g. the page "download"
 * for the download plugin at /download/. Opened through page.php (page.php?id=80
 * or page.php?80) it would show an empty page, so the visitor is sent to /sef/.
 */

if (!defined('e107_INIT')) { exit; }

if(defined('e_PAGE') && e_PAGE === 'page.php' && !deftrue('e_ADMIN_AREA'))
{
	$cpId = 0;

	if(isset($_GET['id']))
	{
		$cpId = (int) $_GET['id'];
	}
	elseif(defined('e_QUERY') && ctype_digit((string) e_QUERY))
	{
		$cpId = (int) e_QUERY;
	}

	if($cpId > 0 && e107::getPlugPref('custompages', 'holders'))
	{
		require_once(e_PLUGIN.'custompages/includes/custompages.php');

		$cpPage = custompages::page($cpId);

		if($cpPage && (int) $cpPage['page_chapter'] === 0 && in_array((string) $cpPage['page_sef'], custompages::holders(), true))
		{
			e107::redirect(SITEURL.rawurlencode($cpPage['page_sef']).'/', 301);
		}
	}

	unset($cpId, $cpPage);
}
