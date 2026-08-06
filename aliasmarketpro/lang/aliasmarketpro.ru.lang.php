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
 * Date: Aug 6Th, 2026
 * @package aliasmarketpro
 * @version 2.5.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/aliasmarketpro-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Alias Market PRO';
$L['info_desc']  = 'Автоматическое создание алиасов товаров из заголовков, если они не заполнены.';
$L['info_notes'] = 'Новичкам обязательно читать <strong>документацию <a target="_blank" href="https://github.com/webitproff/aliasmarketpro-cotonti">в README.md</a> из репозитория плагина</strong>.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['aliasmarketpro_title'] = $L['info_name'];
$L['aliasmarketpro_desc']  = $L['info_desc'];
$L['aliasmarketpro_name']  = $L['info_name'];

// ========================
// НАСТРОЙКИ ПЛАГИНА (АДМИНКА)
// ========================

// --- Транслитерация ---
$L['cfg_translit']      = 'Транслитерировать нелатинские символы';
$L['cfg_translit_hint'] = 'Если включено, кириллические заголовки будут преобразованы в латиницу.';

// --- Добавление ID в начало ---
$L['cfg_prepend_id']      = 'Добавить ID товара в начало алиаса';
$L['cfg_prepend_id_hint'] = 'Например, "123-название-товара" вместо простого "название-товара".';

// --- Действие при дубликате ---
$L['cfg_on_duplicate']        = 'Поведение при обнаружении дубликата алиаса';
$L['cfg_on_duplicate_hint']   = 'Что добавить к алиасу, если такой уже существует (если ID не добавляется в начало).';
$L['cfg_on_duplicate_params'] = [
    'ID'     => 'ID товара',
    'Random' => 'Случайное число (2-99)',
];

// --- Разделитель слов ---
$L['cfg_sep']        = 'Разделитель слов в алиасе';
$L['cfg_sep_hint']   = 'Символ, которым заменяются пробелы между словами.';
$L['cfg_sep_params'] = [
    '-' => 'Дефис (-)',
    '_' => 'Подчёркивание (_)',
    '.' => 'Точка (.)',
];

// --- Нижний регистр ---
$L['cfg_lowercase']      = 'Приводить алиас к нижнему регистру';
$L['cfg_lowercase_hint'] = 'Все буквы алиаса станут строчными.';

// ========================
// СООБЩЕНИЯ И ИНТЕРФЕЙС АДМИНКИ
// ========================

// --- Статистика ---
$L['aliasmarketpro_tab_stats']   = 'Статистика';
$L['aliasmarketpro_tab_list']    = 'Списки и Алиасы';
$L['aliasmarketpro_tab_manage']  = 'Управление';

$L['aliasmarketpro_stats_total_items']      = 'Всего товаров';
$L['aliasmarketpro_stats_with_alias']       = 'С алиасом';
$L['aliasmarketpro_stats_without_alias']    = 'Без алиаса';
$L['aliasmarketpro_stats_without_metatitle'] = 'Без Meta Title';

// --- Таблицы ---
$L['aliasmarketpro_col_title']      = 'Заголовок';
$L['aliasmarketpro_col_metatitle']  = 'Meta Title';
$L['aliasmarketpro_col_alias']      = 'Алиас';
$L['aliasmarketpro_no_items']       = 'Товаров нет';

// --- Действия ---
$L['create_aliases'] = 'Создать алиасы';
$L['aliases_written'] = 'Алиасов записано: {$count}';
$L['aliasmarketpro_update_success'] = 'Данные успешно обновлены';
$L['aliasmarketpro_aliases_cleared'] = 'Все алиасы очищены';
$L['aliasmarketpro_clear_all'] = 'Очистить все алиасы';
$L['aliasmarketpro_confirm_clear'] = 'Вы уверены, что хотите очистить все алиасы?';