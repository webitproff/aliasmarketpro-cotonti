<?php
/**
 * English language file for plugin Alias Market PRO
 * File: plugins/aliasmarketpro/lang/aliasmarketpro.en.lang.php
 *
 * All text strings used by the plugin in Cotonti interface:
 * - plugin name and description (info_name, info_desc)
 * - admin panel settings (cfg_…)
 * - field hints (cfg_…_hint)
 * - dropdown values (cfg_…_params)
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

// ========================
// PLUGIN INFO (ADMIN)
// ========================
$L['info_name']  = 'Alias Market PRO';
$L['info_desc']  = 'Automatically creates product aliases from titles if they are empty.';
$L['info_notes'] = 'Beginners must read the <strong>documentation <a target="_blank" href="https://github.com/webitproff/aliasmarketpro-cotonti">in README.md</a> from the plugin repository</strong>.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['aliasmarketpro_title'] = $L['info_name'];
$L['aliasmarketpro_desc']  = $L['info_desc'];
$L['aliasmarketpro_name']  = $L['info_name'];

// ========================
// PLUGIN SETTINGS (ADMIN)
// ========================

// --- Transliteration ---
$L['cfg_translit']      = 'Transliterate non-Latin characters';
$L['cfg_translit_hint'] = 'If enabled, Cyrillic titles will be converted to Latin script.';

// --- Prepend ID ---
$L['cfg_prepend_id']      = 'Prepend product ID to alias';
$L['cfg_prepend_id_hint'] = 'E.g., "123-product-name" instead of just "product-name".';

// --- Duplicate handling ---
$L['cfg_on_duplicate']        = 'Behavior when duplicate alias is found';
$L['cfg_on_duplicate_hint']   = 'What to append to the alias if it already exists (when ID is not prepended).';
$L['cfg_on_duplicate_params'] = [
    'ID'     => 'Product ID',
    'Random' => 'Random number (2-99)',
];

// --- Word separator ---
$L['cfg_sep']        = 'Word separator in alias';
$L['cfg_sep_hint']   = 'Character that replaces spaces between words.';
$L['cfg_sep_params'] = [
    '-' => 'Hyphen (-)',
    '_' => 'Underscore (_)',
    '.' => 'Dot (.)',
];

// --- Lowercase ---
$L['cfg_lowercase']      = 'Convert alias to lowercase';
$L['cfg_lowercase_hint'] = 'All letters of the alias will become lowercase.';

// ========================
// MESSAGES AND ADMIN INTERFACE
// ========================

// --- Tabs ---
$L['aliasmarketpro_tab_stats']   = 'Statistics';
$L['aliasmarketpro_tab_list']    = 'Lists & Aliases';
$L['aliasmarketpro_tab_manage']  = 'Management';

// --- Statistics ---
$L['aliasmarketpro_stats_total_items']       = 'Total products';
$L['aliasmarketpro_stats_with_alias']        = 'With alias';
$L['aliasmarketpro_stats_without_alias']     = 'Without alias';
$L['aliasmarketpro_stats_without_metatitle'] = 'Without Meta Title';

// --- Table columns ---
$L['aliasmarketpro_col_title']      = 'Title';
$L['aliasmarketpro_col_metatitle']  = 'Meta Title';
$L['aliasmarketpro_col_alias']      = 'Alias';
$L['aliasmarketpro_no_items']       = 'No products found';

// --- Actions ---
$L['create_aliases']              = 'Create aliases';
$L['aliases_written']             = 'Aliases written: {$count}';
$L['aliasmarketpro_update_success'] = 'Data updated successfully';
$L['aliasmarketpro_aliases_cleared'] = 'All aliases cleared';
$L['aliasmarketpro_clear_all']       = 'Clear all aliases';
$L['aliasmarketpro_confirm_clear']   = 'Are you sure you want to clear all aliases?';