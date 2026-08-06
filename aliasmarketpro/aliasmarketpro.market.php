<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.add.add.done,market.edit.update.done
[END_COT_EXT]
==================== */

/**
 * Creates alias when adding or updating a market
 * 
 * Filename: plugins/aliasmarketpro/aliasmarketpro.market.php
 *
 * aliasmarketpro plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * ReadMeMore:       https://abuyfile.com/ru/market/cotonti/plugs/aliasmarketpro
 * Support:          https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:           https://github.com/webitproff/aliasmarketpro-cotonti
 * 
 * Date: Aug 6Th, 2026
 * @package aliasmarketpro
 * @version 2.5.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/aliasmarketpro-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

if (empty($ritem['fieldmrkt_alias']))
{
	require_once cot_incfile('aliasmarketpro', 'plug');
	$ritem['fieldmrkt_alias'] = aliasmarketpro_update($ritem['fieldmrkt_title'], $id);
}
