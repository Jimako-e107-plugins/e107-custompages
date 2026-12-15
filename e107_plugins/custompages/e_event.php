<?php
/*
 * Custom Pages - events.
 * A deleted page takes its field values with it (custompages_value).
 */

if (!defined('e107_INIT')) { exit; }


class custompages_event
{
	public function config()
	{
		return array(
			array(
				'name'     => 'admin_page_deleted',
				'function' => 'pageDeleted',
			),
		);
	}


	/**
	 * @param array $data admin UI event data, 'id' = page id
	 * @return void
	 */
	public function pageDeleted($data)
	{
		$id = is_array($data) ? (int) varset($data['id'], 0) : 0;

		if($id < 1)
		{
			return;
		}

		e107::getDb()->createQueryBuilder()->delete('custompages_value')->where('cpv_page', $id)->execute();
	}
}
