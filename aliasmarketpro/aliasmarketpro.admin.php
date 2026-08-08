<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Alias Market PRO admin panel – modern multi-tab interface
 *
 * Filename: aliasmarketpro.admin.php
 * aliasmarketpro plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * ReadMeMore:       https://abuyfile.com/ru/market/cotonti/plugs/aliasmarketpro
 * Support:          https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:           https://github.com/webitproff/aliasmarketpro-cotonti
 * 
 * Date: Aug 6Th, 2026
 *
 * @package Alias Market PRO
 * @version 2.5.1
 * @author webitproff
 * @copyright (c) webitproff 2026
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('aliasmarketpro', 'plug');
require_once cot_langfile('aliasmarketpro', 'plug');

$tab = cot_import('tab', 'G', 'ALP') ?: 'stats';
$a   = cot_import('a',   'G', 'ALP');

$t = new XTemplate(cot_tplfile('aliasmarketpro.admin', 'plug', true));
$adminTitle = Cot::$L['aliasmarketpro_name'];

/* ===== ВКЛАДКИ НАВИГАЦИИ ===== */
$t->assign([
    'TAB_STATS_ACTIVE'  => $tab === 'stats'  ? 'active' : '',
    'TAB_LIST_ACTIVE'   => $tab === 'list'   ? 'active' : '',
    'TAB_MANAGE_ACTIVE' => $tab === 'manage' ? 'active' : '',
    'URL_STATS'         => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'stats']),
    'URL_LIST'          => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'list']),
    'URL_MANAGE'        => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'manage']),
]);
/* ===== Обработка действий create / clear_aliases ===== */
if ($a === 'create' || $a === 'clear_aliases') {
    // Определяем текущий tab для возврата (обычно stats)
    $backTab = cot_import('tab', 'G', 'ALP') ?: 'stats';
    $backUrl = cot_url('admin', [
        'm'   => 'other',
        'p'   => 'aliasmarketpro',
        'tab' => $backTab,
    ]);
    $backUrl = str_replace('&amp;', '&', $backUrl); // убираем экранирование

    if ($a === 'create') {
        $count = 0;
        $res = Cot::$db->query(
            "SELECT fieldmrkt_id, fieldmrkt_title FROM $db_market WHERE fieldmrkt_alias = ''"
        );
        foreach ($res->fetchAll() as $row) {
            aliasmarketpro_update($row['fieldmrkt_title'], $row['fieldmrkt_id']);
            $count++;
        }
        $res->closeCursor();
        cot_message(cot_rc('aliases_written', ['count' => $count]));
    }

    if ($a === 'clear_aliases') {
        Cot::$db->update($db_market, ['fieldmrkt_alias' => ''], '1');
        cot_message(Cot::$L['aliasmarketpro_aliases_cleared']);
    }

    cot_redirect($backUrl);
}
/* ===== Конец обработки действий ===== */

/* ===== СТАТИСТИКА ===== */
if ($tab === 'stats') {
    $totalItems       = Cot::$db->query("SELECT COUNT(*) FROM $db_market WHERE fieldmrkt_title != ''")->fetchColumn();
    $withAlias        = Cot::$db->query("SELECT COUNT(*) FROM $db_market WHERE fieldmrkt_alias != '' AND fieldmrkt_title != ''")->fetchColumn();
    $withoutAlias     = $totalItems - $withAlias;
    $withoutMetatitle = Cot::$db->query("SELECT COUNT(*) FROM $db_market WHERE (fieldmrkt_metatitle = '' OR fieldmrkt_metatitle IS NULL) AND fieldmrkt_title != ''")->fetchColumn();

    $t->assign([
        'STATS_TOTAL_ITEMS'        => $totalItems,
        'STATS_WITH_ALIAS'         => $withAlias,
        'STATS_WITHOUT_ALIAS'      => $withoutAlias,
        'STATS_WITHOUT_METATITLE'  => $withoutMetatitle,
    ]);

    // Кнопка массового создания алиасов
    $t->assign('AUTOALIAS_CREATE_URL', cot_url('admin', 'm=other&p=aliasmarketpro&a=create'));
}

/* ===== СПИСКИ И АЛИАСЫ ===== */
if ($tab === 'list') {
    $perPage = Cot::$cfg['plugin']['aliasmarketpro']['perpage_list'] ?? 25;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);
    $total = Cot::$db->query("SELECT COUNT(*) FROM $db_market WHERE fieldmrkt_title != ''")->fetchColumn();
    $items = Cot::$db->query(
        "SELECT fieldmrkt_id, fieldmrkt_title, fieldmrkt_alias, fieldmrkt_metatitle, fieldmrkt_cat
         FROM $db_market WHERE fieldmrkt_title != ''
         ORDER BY fieldmrkt_id DESC LIMIT $d, $perPage"
    )->fetchAll();

    foreach ($items as $row) {
        $itemUrl = cot_market_url($row);
        $t->assign([
            'LIST_ROW_ID'         => $row['fieldmrkt_id'],
            'LIST_ROW_TITLE'      => htmlspecialchars($row['fieldmrkt_title']),
            'LIST_ROW_TITLE_URL'  => $itemUrl,
            'LIST_ROW_ALIAS'      => htmlspecialchars($row['fieldmrkt_alias']),
            'LIST_ROW_METATITLE'  => htmlspecialchars($row['fieldmrkt_metatitle']),
        ]);
        $t->parse('MAIN.LIST_ROW');    // строка внутри foreach
    }
    if (empty($items)) {
        $t->parse('MAIN.LIST_EMPTY');
    }

    $pagenav = cot_pagenav('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'list'], $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));
}

/* ===== УПРАВЛЕНИЕ (редактирование) ===== */
if ($tab === 'manage') {
    // Определяем пагинацию ДО обработки, чтобы сохранить её в backUrl
    $perPage = Cot::$cfg['plugin']['aliasmarketpro']['perpage_manage'] ?? 10;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    // Формируем URL для возврата (без a=update)
	// Формируем URL для возврата (без a=update)
	$backUrl = cot_url('admin', [
		'm'   => 'other',
		'p'   => 'aliasmarketpro',
		'tab' => 'manage',
		'd'   => $durl
	]);
	// Убираем HTML-сущности, чтобы cot_redirect не передал &amp;
	$backUrl = str_replace('&amp;', '&', $backUrl);

    // Обработка сохранения
    if ($a === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $ids        = $_POST['ids']        ?? [];
        $titles     = $_POST['title']      ?? [];
        $metatitles = $_POST['metatitle']  ?? [];
		$metadescs  = $_POST['metadesc']   ?? [];
        $aliases    = $_POST['alias']      ?? [];

        foreach ($ids as $id) {
            $id        = (int)$id;
            $title     = trim($titles[$id]     ?? '');
            $metatitle = trim($metatitles[$id] ?? '');
			$metadesc = trim($metadescs[$id] ?? '');
            $alias     = trim($aliases[$id]    ?? '');

            if ($id > 0) {
                Cot::$db->update($db_market, [
                    'fieldmrkt_title'     => $title,
                    'fieldmrkt_metatitle' => $metatitle,
					'fieldmrkt_metadesc'  => $metadesc,  // новая строка
                    'fieldmrkt_alias'     => $alias,
                ], "fieldmrkt_id = $id");
            }
        }
        cot_message(Cot::$L['aliasmarketpro_update_success']);
        // Редирект на ту же страницу, где были
        cot_redirect($backUrl);
    }

    // Дальше обычное отображение списка
    $total = Cot::$db->query("SELECT COUNT(*) FROM $db_market WHERE fieldmrkt_title != ''")->fetchColumn();
	$items = Cot::$db->query(
		"SELECT fieldmrkt_id, fieldmrkt_title, fieldmrkt_alias, fieldmrkt_metatitle, fieldmrkt_metadesc
		 FROM $db_market WHERE fieldmrkt_title != ''
		 ORDER BY fieldmrkt_id DESC LIMIT $d, $perPage"
	)->fetchAll();

    foreach ($items as $row) {
        $t->assign([
            'MANAGE_ID'         => $row['fieldmrkt_id'],
            'MANAGE_TITLE'      => htmlspecialchars($row['fieldmrkt_title']),
            'MANAGE_ALIAS'      => htmlspecialchars($row['fieldmrkt_alias']),
            'MANAGE_METATITLE'  => htmlspecialchars($row['fieldmrkt_metatitle']),
		    'MANAGE_METADESC'   => htmlspecialchars($row['fieldmrkt_metadesc'] ?? ''), // новая строка
        ]);
        $t->parse('MAIN.MANAGE_ROW');
    }
    if (empty($items)) {
        $t->parse('MAIN.MANAGE_EMPTY');
    }

    $pagenav = cot_pagenav('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'manage'], $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));
    $t->assign('MANAGE_FORM_URL', cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'manage','a'=>'update','d'=>$durl]));
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');
