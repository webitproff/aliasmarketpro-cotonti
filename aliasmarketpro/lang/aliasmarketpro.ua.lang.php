<?php
/**
 * Russian language file for plugin Alias Market PRO
 * File: plugins/aliasmarketpro/lang/aliasmarketpro.ru.lang.php
 *
 * Все текстовые строки, используемые плагином в интерфейсе Cotonti:
 * - название и описание плагина (info_name, info_desc)
 * - настройки в админ-панели (cfg_…)
 * - подсказки к полям (cfg_…_hint)
 * - значения для выпадающих списков (cfg_…_params)
 *
 * aliasmarketpro plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * ReadMeMore:       https://abuyfile.com/ru/market/cotonti/plugs/aliasmarketpro
 * Support:          https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:           https://github.com/webitproff/aliasmarketpro-cotonti
 *
 * Date: 2026-11-18
 * @package aliasmarketpro
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/aliasmarketpro-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['info_name']  = 'Alias Market PRO';
$L['info_desc']  = 'Generates market product aliases from titles with configurable length.';
$L['info_notes'] = 'Documentation: <a target="_blank" href="https://github.com/webitproff/aliasmarketpro-cotonti">README.md</a>.';

$L['aliasmarketpro_title'] = $L['info_name'];
$L['aliasmarketpro_desc']  = $L['info_desc'];
$L['aliasmarketpro_name']  = $L['info_name'];

$L['cfg_translit']      = 'Transliterate non-Latin characters';
$L['cfg_translit_hint'] = 'Cyrillic will be transliterated to Latin before alias generation.';

$L['cfg_lowercase']      = 'Lowercase alias';
$L['cfg_lowercase_hint'] = 'Convert all letters to lowercase.';

$L['cfg_sep']        = 'Word separator';
$L['cfg_sep_hint']   = 'Character used to replace spaces between words.';
$L['cfg_sep_params'] = [
    '-' => 'Hyphen (-)',
    '_' => 'Underscore (_)',
    '.' => 'Dot (.)',
];

$L['cfg_max_length']        = 'Maximum alias length';
$L['cfg_max_length_hint']   = 'Characters in the final alias, including ID prefix and uniqueness suffix. Truncation happens at the last whole word.';
$L['cfg_max_length_params'] = [
    '24' => '24 characters',
    '36' => '36 characters',
    '52' => '52 characters',
    '78' => '78 characters',
];

$L['cfg_prepend_id']      = 'Prepend product ID to alias';
$L['cfg_prepend_id_hint'] = 'E.g. <code>123-product-title</code>. Guarantees uniqueness without a suffix.';

$L['cfg_on_duplicate']        = 'Duplicate resolution strategy';
$L['cfg_on_duplicate_hint']   = 'What to append to the alias when it already exists (with prepend ID off). <strong>Hash</strong> — deterministic 6-char hash; <strong>ID</strong> — product ID; <strong>Random</strong> — random number 2–9999.';
$L['cfg_on_duplicate_params'] = [
    'ID'     => 'Product ID (deterministic)',
    'Hash'   => 'Title hash (deterministic)',
    'Random' => 'Random number (2–9999)',
];

$L['cfg_perpage_list']        = 'Items per page — List tab';
$L['cfg_perpage_list_hint']   = 'Number of items per list page.';
$L['cfg_perpage_manage']      = 'Items per page — Manage tab';
$L['cfg_perpage_manage_hint'] = 'Number of items per edit page.';

$L['aliasmarketpro_tab_stats']  = 'Statistics';
$L['aliasmarketpro_tab_list']   = 'Lists & Aliases';
$L['aliasmarketpro_tab_manage'] = 'Manage';

$L['aliasmarketpro_stats_total_items']       = 'Total products';
$L['aliasmarketpro_stats_with_alias']        = 'With alias';
$L['aliasmarketpro_stats_without_alias']     = 'Without alias';
$L['aliasmarketpro_stats_without_metatitle'] = 'Without Meta Title';

$L['aliasmarketpro_col_pcod']      = 'Product code';
$L['aliasmarketpro_col_title']     = 'Title';
$L['aliasmarketpro_col_metatitle'] = 'Meta Title';
$L['aliasmarketpro_col_alias']     = 'Alias';
$L['aliasmarketpro_no_items']      = 'No products';

$L['create_aliases']                = 'Create aliases';
$L['aliases_written']               = 'Aliases written: {$count}';
$L['aliasmarketpro_update_success'] = 'Data updated successfully';
$L['aliasmarketpro_aliases_cleared']= 'All aliases cleared';
$L['aliasmarketpro_clear_all']      = 'Clear all aliases';
$L['aliasmarketpro_confirm_clear']  = 'Are you sure you want to clear all aliases?';
