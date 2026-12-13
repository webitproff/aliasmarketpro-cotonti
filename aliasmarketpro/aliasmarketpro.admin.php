<?php
declare(strict_types=1);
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
 *
 * Date: 2026-11-18
 * @package aliasmarketpro
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/aliasmarketpro-cotonti
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('aliasmarketpro', 'plug');


$tab = cot_import('tab', 'G', 'ALP') ?: 'stats';
$a   = cot_import('a',   'G', 'ALP');

$t = new XTemplate(cot_tplfile('aliasmarketpro.admin', 'plug', true));
$adminTitle = Cot::$L['aliasmarketpro_name'];

$t->assign([
    'TAB_STATS_ACTIVE'  => $tab === 'stats'  ? 'active' : '',
    'TAB_LIST_ACTIVE'   => $tab === 'list'   ? 'active' : '',
    'TAB_MANAGE_ACTIVE' => $tab === 'manage' ? 'active' : '',
    'URL_STATS'         => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'stats']),
    'URL_LIST'          => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'list']),
    'URL_MANAGE'        => cot_url('admin', ['m'=>'other','p'=>'aliasmarketpro','tab'=>'manage']),
]);

/* ===== Bulk actions ===== */
if ($a === 'create' || $a === 'clear_aliases') {
    $backTab = cot_import('tab', 'G', 'ALP') ?: 'stats';
    $backUrl = str_replace('&amp;', '&', cot_url('admin', [
        'm' => 'other', 'p' => 'aliasmarketpro', 'tab' => $backTab,
    ]));

    if ($a === 'create') {
        $count = 0;
        $res = Cot::$db->query(
            'SELECT fieldmrkt_id, fieldmrkt_title FROM ' . Cot::$db->market
            . " WHERE fieldmrkt_alias = ''"
        );
        while ($row = $res->fetch()) {
            aliasmarketpro_update(
                (string) $row['fieldmrkt_title'],
                (int) $row['fieldmrkt_id']
            );
            $count++;
        }
        cot_message(cot_rc('aliases_written', ['count' => $count]));
    }

    if ($a === 'clear_aliases') {
        Cot::$db->update(Cot::$db->market, ['fieldmrkt_alias' => ''], '1');
        cot_message(Cot::$L['aliasmarketpro_aliases_cleared']);
    }

    cot_redirect($backUrl);
}

/* ===== STATISTICS ===== */
if ($tab === 'stats') {
    $t->assign([
        'STATS_TOTAL_ITEMS' => (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->market . " WHERE fieldmrkt_title <> ''"
        )->fetchColumn(),
        'STATS_WITH_ALIAS' => (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->market
            . " WHERE fieldmrkt_title <> '' AND fieldmrkt_alias <> ''"
        )->fetchColumn(),
    ]);

    $t->assign([
        'STATS_WITHOUT_ALIAS' => (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->market
            . " WHERE fieldmrkt_title <> '' AND fieldmrkt_alias = ''"
        )->fetchColumn(),
        'STATS_WITHOUT_METATITLE' => (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->market
            . " WHERE fieldmrkt_title <> '' AND (fieldmrkt_metatitle = '' OR fieldmrkt_metatitle IS NULL)"
        )->fetchColumn(),
    ]);

    $t->assign('AUTOALIAS_CREATE_URL', cot_url('admin', 'm=other&p=aliasmarketpro&a=create'));
}

/* ===== LISTS & ALIASES ===== */
if ($tab === 'list') {
    $perPage = max(5, (int) (Cot::$cfg['plugin']['aliasmarketpro']['perpage_list'] ?? 25));
    [$pg, $d, $durl] = cot_import_pagenav('d', $perPage);

    $total = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->market . " WHERE fieldmrkt_title <> ''"
    )->fetchColumn();

    $items = Cot::$db->query(
        'SELECT fieldmrkt_id, fieldmrkt_pcod, fieldmrkt_title, fieldmrkt_alias, fieldmrkt_metatitle, fieldmrkt_cat, fieldmrkt_metadesc'
        . ' FROM ' . Cot::$db->market
        . " WHERE fieldmrkt_title <> '' ORDER BY fieldmrkt_id DESC LIMIT $d, $perPage"
    )->fetchAll();

    foreach ($items as $row) {
		$itemUrl = cot_url('market', !empty($row['fieldmrkt_alias'])
			? ['c' => $row['fieldmrkt_cat'], 'al' => $row['fieldmrkt_alias']]
			: ['c' => $row['fieldmrkt_cat'], 'id' => $row['fieldmrkt_id']]
		);
		
        $t->assign([
            'LIST_ROW_ID'        => (int) $row['fieldmrkt_id'],
            'LIST_ROW_PCOD'      => htmlspecialchars((string) $row['fieldmrkt_pcod']),
            'LIST_ROW_TITLE'     => htmlspecialchars((string) $row['fieldmrkt_title']),
            'LIST_ROW_TITLE_URL' => $itemUrl,
            'LIST_ROW_ALIAS'     => htmlspecialchars((string) $row['fieldmrkt_alias']),
            'LIST_ROW_METATITLE' => htmlspecialchars((string) $row['fieldmrkt_metatitle']),
            'LIST_ROW_METADESC' => htmlspecialchars((string) $row['fieldmrkt_metadesc']),
        ]);
        $t->parse('MAIN.LIST_ROW');
    }
    if (empty($items)) {
        $t->parse('MAIN.LIST_EMPTY');
    }

    $pagenav = cot_pagenav(
        'admin',
        ['m'=>'other','p'=>'aliasmarketpro','tab'=>'list'],
        $d, $total, $perPage, 'd'
    );
    $t->assign(cot_generatePaginationTags($pagenav));
}

/* ===== MANAGEMENT (editing) ===== */
if ($tab === 'manage') {
    $perPage = max(5, (int) (Cot::$cfg['plugin']['aliasmarketpro']['perpage_manage'] ?? 10));
    [$pg, $d, $durl] = cot_import_pagenav('d', $perPage);

    $backUrl = str_replace('&amp;', '&', cot_url('admin', [
        'm' => 'other', 'p' => 'aliasmarketpro', 'tab' => 'manage', 'd' => $durl,
    ]));

    if ($a === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $ids        = (array) ($_POST['ids']       ?? []);
        $titles     = (array) ($_POST['title']     ?? []);
        $metatitles = (array) ($_POST['metatitle'] ?? []);
        $metadescs = (array) ($_POST['metadesc'] ?? []);
        $aliases    = (array) ($_POST['alias']     ?? []);

        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id <= 0) {
                continue;
            }

            $title     = trim((string) ($titles[$id]     ?? ''));
            $metatitle = trim((string) ($metatitles[$id] ?? ''));
            $metadesc = trim((string) ($metadescs[$id] ?? ''));
            $alias     = trim((string) ($aliases[$id]    ?? ''));

            // Sanitize alias: keep only allowed characters
            $alias = preg_replace('/[^a-z0-9_\-\.]/i', '', $alias) ?? '';

            Cot::$db->update(Cot::$db->market, [
                'fieldmrkt_title'     => $title,
                'fieldmrkt_metatitle' => $metatitle,
                'fieldmrkt_metadesc' => $metadesc,
                'fieldmrkt_alias'     => $alias,
            ], 'fieldmrkt_id = ?', [$id]);
        }

        cot_message(Cot::$L['aliasmarketpro_update_success']);
        cot_redirect($backUrl);
    }

    $total = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->market . " WHERE fieldmrkt_title <> ''"
    )->fetchColumn();

    $items = Cot::$db->query(
        'SELECT fieldmrkt_id, fieldmrkt_pcod, fieldmrkt_title, fieldmrkt_alias, fieldmrkt_metatitle, fieldmrkt_cat, fieldmrkt_metadesc'
        . ' FROM ' . Cot::$db->market
        . " WHERE fieldmrkt_title <> '' ORDER BY fieldmrkt_id DESC LIMIT $d, $perPage"
    )->fetchAll();

    foreach ($items as $row) {

		$itemUrl = cot_url('market', !empty($row['fieldmrkt_alias'])
			? ['c' => $row['fieldmrkt_cat'], 'al' => $row['fieldmrkt_alias']]
			: ['c' => $row['fieldmrkt_cat'], 'id' => $row['fieldmrkt_id']]
		);
		
        $t->assign([
            'MANAGE_ID'         => (int) $row['fieldmrkt_id'],
            'MANAGE_PCOD'       => htmlspecialchars((string) $row['fieldmrkt_pcod']),
            'MANAGE_TITLE'      => htmlspecialchars((string) $row['fieldmrkt_title']),
            'MANAGE_TITLE_URL'  => $itemUrl,
            'MANAGE_ALIAS'      => htmlspecialchars((string) $row['fieldmrkt_alias']),
            'MANAGE_METATITLE'  => htmlspecialchars((string) $row['fieldmrkt_metatitle']),
            'MANAGE_METADESC'  => htmlspecialchars((string) $row['fieldmrkt_metadesc']),
        ]);
        $t->parse('MAIN.MANAGE_ROW');
    }
    if (empty($items)) {
        $t->parse('MAIN.MANAGE_EMPTY');
    }

    $pagenav = cot_pagenav(
        'admin',
        ['m'=>'other','p'=>'aliasmarketpro','tab'=>'manage'],
        $d, $total, $perPage, 'd'
    );
    $t->assign(cot_generatePaginationTags($pagenav));
    $t->assign('MANAGE_FORM_URL', cot_url('admin', [
        'm'=>'other','p'=>'aliasmarketpro','tab'=>'manage','a'=>'update','d'=>$durl,
    ]));
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');