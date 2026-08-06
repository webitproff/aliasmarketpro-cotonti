<?php
/**
 * Alias Market PRO functions
 * File: plugins/aliasmarketpro/inc/aliasmarketpro.functions.php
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

require_once cot_incfile('market', 'module');

/**
 * Единая функция транслитерации кириллицы (русский + украинский) в латиницу
 * Покрывает все буквы обоих алфавитов.
 *
 * @param string $str Исходная строка
 * @return string
 */
function aliasmarketpro_transliterate($str)
{
    // Универсальная таблица: сначала самые длинные последовательности
    $translit = [
        // Украинские спецсимволы (уникальные)
        'Є' => 'Ye',   'є' => 'ye',
        'Ї' => 'Yi',   'ї' => 'yi',
        'Ґ' => 'G',    'ґ' => 'g',
        'І' => 'I',    'і' => 'i',
        // Русские буквы, отсутствующие в украинском
        'ё' => 'yo',   'Ё' => 'Yo',
        'ы' => 'y',    'Ы' => 'Y',
        'э' => 'e',    'Э' => 'E',
        'ъ' => '',     'Ъ' => '',
        // Общие многосимвольные комбинации (рус/укр)
        'Щ' => 'Shch', 'щ' => 'shch',
        'Ж' => 'Zh',   'ж' => 'zh',
        'Х' => 'Kh',   'х' => 'kh',
        'Ц' => 'Ts',   'ц' => 'ts',
        'Ч' => 'Ch',   'ч' => 'ch',
        'Ш' => 'Sh',   'ш' => 'sh',
        'Ю' => 'Yu',   'ю' => 'yu',
        'Я' => 'Ya',   'я' => 'ya',
        // Одиночные буквы (общие для обоих алфавитов)
        'А' => 'A', 'а' => 'a',
        'Б' => 'B', 'б' => 'b',
        'В' => 'V', 'в' => 'v',
        'Г' => 'G', 'г' => 'g',
        'Д' => 'D', 'д' => 'd',
        'Е' => 'E', 'е' => 'e',
        'З' => 'Z', 'з' => 'z',
        'И' => 'I', 'и' => 'i',
        'Й' => 'Y', 'й' => 'y',
        'К' => 'K', 'к' => 'k',
        'Л' => 'L', 'л' => 'l',
        'М' => 'M', 'м' => 'm',
        'Н' => 'N', 'н' => 'n',
        'О' => 'O', 'о' => 'o',
        'П' => 'P', 'п' => 'p',
        'Р' => 'R', 'р' => 'r',
        'С' => 'S', 'с' => 's',
        'Т' => 'T', 'т' => 't',
        'У' => 'U', 'у' => 'u',
        'Ф' => 'F', 'ф' => 'f',
        // Мягкий знак и апострофы — исчезают
        'ь' => '', 'Ь' => '',
        "'" => '', '`' => '', '’' => '',
    ];

    return strtr($str, $translit);
}

/**
 * Converts a title into an alias
 *
 * @param string $title Title
 * @param int $id Page ID
 * @param bool $duplicate TRUE if duplicate alias was previously detected
 * @return string
 */
function aliasmarketpro_convert($title, $id = 0, $duplicate = false)
{
    global $cfg;

    // Транслитерация (всегда внутренней функцией)
    if ($cfg['plugin']['aliasmarketpro']['translit']) {
        $title = aliasmarketpro_transliterate($title);
    }

    // Удаляем всё, кроме букв, цифр, дефиса, подчёркивания и пробела
    $title = preg_replace('#[^\p{L}0-9\-_ ]#u', '', $title);
    $title = str_replace(' ', $cfg['plugin']['aliasmarketpro']['sep'], $title);

    if ($cfg['plugin']['aliasmarketpro']['lowercase']) {
        $title = mb_strtolower($title);
    }

    if ($cfg['plugin']['aliasmarketpro']['prepend_id'] && !empty($id)) {
        $title = $id . $cfg['plugin']['aliasmarketpro']['sep'] . $title;
    } elseif ($duplicate) {
        switch ($cfg['plugin']['aliasmarketpro']['on_duplicate']) {
            case 'ID':
                if (!empty($id)) {
                    $title .= $cfg['plugin']['aliasmarketpro']['sep'] . $id;
                    break;
                }
            default:
                $title .= $cfg['plugin']['aliasmarketpro']['sep'] . rand(2, 99);
                break;
        }
    }

    return $title;
}

/**
 * Updates an alias for a specific market item
 *
 * @param string $title Page title
 * @param int $id Page ID
 */
function aliasmarketpro_update($title, $id)
{
    global $cfg, $db, $db_market;
    $duplicate = false;
    do {
        $alias = aliasmarketpro_convert($title, $id, $duplicate);
        if (!$cfg['plugin']['aliasmarketpro']['prepend_id']
            && $db->query("SELECT COUNT(*) FROM $db_market
                WHERE fieldmrkt_alias = '$alias' AND fieldmrkt_id != $id")->fetchColumn() > 0) {
            $duplicate = true;
        } else {
            $db->update($db_market, ['fieldmrkt_alias' => $alias], "fieldmrkt_id = $id");
            $duplicate = false;
        }
    } while ($duplicate && !$cfg['plugin']['aliasmarketpro']['prepend_id']);
    return $alias;
}