
# Alias Market PRO — automatic aliases for Market module products

**Plugin for Cotonti v1.+**  
Automatically creates readable, transliterated aliases (URL paths) for products of the `market` module when a user leaves the alias field empty.  
Completely solves the problem of transliteration depending on the site's interface language: now an **internal transliteration function** is used, not tied to Cotonti core language files.


<img width="1536" height="1024" alt="Плагин Alias Market PRO для Cotonti" src="https://github.com/user-attachments/assets/d391a901-3851-4b65-a34a-97436121d3a7" />


---

## Table of contents

- [History of creation and the problem it solves](#history-of-creation-and-the-problem-it-solves)
- [Features](#features)
- [Requirements](#requirements)
- [Plugin structure](#plugin-structure)
- [Installation](#installation)
- [Plugin settings in the admin panel](#plugin-settings-in-the-admin-panel)
- [Usage](#usage)
- [Administration panel (three tabs)](#administration-panel-three-tabs)
- [Detailed description of each file](#detailed-description-of-each-file)
- [Usage example](#usage-example)
- [Troubleshooting](#troubleshooting)
- [License](#license)
- [Links](#links)

---

## History of creation and the problem it solves

The original plugin (version 2.1.3) used the system language file `cot_langfile('translit', 'core')` for Cyrillic transliteration:

```php
if($cfg['plugin']['aliasmarketpro']['translit'] && file_exists(cot_langfile('translit', 'core')))
{
    include cot_langfile('translit', 'core');
    if (is_array($cot_translit_custom))
    {
        $title = strtr($title, $cot_translit_custom);
    }
    elseif (is_array($cot_translit))
    {
        $title = strtr($title, $cot_translit);
    }
}
```

**Problem:** on a site with a Russian interface language and Ukrainian product titles, the **Russian transliteration table** (GOST 7.79-2000, file `lang/ru/translit.lang.php`) was loaded. Ukrainian letters `і`, `є`, `ї`, `ґ` were missing from that table, so they either remained unchanged or were removed, resulting in an incorrect alias.

**Solution:** completely remove the dependency on core language files and implement an **internal transliteration function** that contains a single character table covering both Russian and Ukrainian alphabets. This guarantees correct alias generation regardless of the current interface language.

---

## Features

- Automatic alias generation from a product title when adding or editing, if the alias field is left empty.
- Internal Cyrillic (Russian + Ukrainian) to Latin transliteration using a single table — independent of Cotonti language files.
- Removes all characters except letters, digits, hyphens, underscores and spaces.
- Settings:
  - enable/disable transliteration;
  - prepend product ID to the alias;
  - behaviour on duplicate alias (append ID or random number);
  - word separator selection (hyphen, underscore, dot);
  - convert to lowercase.
- Administration panel with three tabs:
  - **Statistics** — total products, with alias, without alias, without Meta Title.
  - **Lists & Aliases** — view a list of products with ID, title, meta title and alias.
  - **Management** — bulk edit title, Meta Title and alias for several products on one page with save.
- Actions on the "Statistics" tab:
  - **Create aliases** — bulk generation of aliases for all products where alias is empty.
  - **Clear all aliases** — completely erase the `fieldmrkt_alias` field for all products (with confirmation).
- Pagination in lists and management forms.
- All interface strings are localized (Russian, English).

---

## Requirements

- **Cotonti v1.+** (tested on the current version)
- **Module `market`** (must be installed and active)
- **PHP 8.5+**
- **MySQL 8.4+**
- Administrator rights to access the plugin's control panel.

---

## Plugin structure

```
aliasmarketpro/
├── aliasmarketpro.setup.php           # Plugin registration and settings description
├── aliasmarketpro.market.php          # Hook for adding/editing a product
├── aliasmarketpro.admin.php           # Administration panel
├── inc/
│   └── aliasmarketpro.functions.php   # Transliteration, conversion, update functions
├── lang/
│   ├── aliasmarketpro.ru.lang.php     # Russian language file
│   └── aliasmarketpro.en.lang.php     # English language file
└── tpl/
    └── aliasmarketpro.admin.tpl       # Admin panel template
```

---

## Installation

1. Download the plugin ZIP archive from the [official repository](https://github.com/webitproff/aliasmarketpro-cotonti).
2. Extract the archive into the `plugins/` folder of your site.
3. Go to the Cotonti admin panel → **Extensions**.
4. Find **"Alias Market PRO"** and click **"Install"**.

After installation, the plugin starts working immediately (when adding/editing products, an alias will be generated automatically if the field is empty).

---

## Plugin settings in the admin panel

Settings are available at **Extensions → Alias Market PRO → Configuration**.

| Parameter | Type | Default | Description |
|----------|-----|-------------|----------|
| `translit` | radio | `1` (on) | Enables transliteration of non-Latin characters (Cyrillic) to Latin. |
| `prepend_id` | radio | `0` (off) | Prepend product ID to the alias. Example: `123-product-name`. |
| `on_duplicate` | select | `ID` | Action when a duplicate alias is found (if `prepend_id` is off): `ID` — append the product ID at the end; `Random` — append a random number from 2 to 99. |
| `sep` | select | `-` | Word separator: hyphen (`-`), underscore (`_`), dot (`.`). |
| `lowercase` | radio | `1` (on) | Convert alias to lowercase. |

---

## Usage

### Automatic alias creation

When you add or edit a product in the `market` module and leave the "Alias" field empty, the plugin triggers on hooks `market.add.add.done` and `market.edit.update.done`. The alias generation process:

1. Takes the product title (`fieldmrkt_title`).
2. If transliteration is enabled, the string is processed by the internal function `aliasmarketpro_transliterate()`, which replaces all Cyrillic characters (Russian and Ukrainian) according to a single table.
3. Removes all characters except letters, digits, hyphens, underscores and spaces (regex `[^\p{L}0-9\-_ ]`).
4. Replaces spaces with the selected separator.
5. If "Convert to lowercase" is enabled, all letters become lowercase.
6. If "Prepend ID" is enabled, `{id}{separator}` is added before the alias.
7. Uniqueness check: if the generated alias already exists for another product and `prepend_id` is off, the product ID or a random number (depending on `on_duplicate`) is appended at the end.
8. The finished alias is written to the `fieldmrkt_alias` field.

---

## Administration panel (three tabs)

The panel is accessible via **Admin → Tools → Alias Market PRO**.

### "Statistics" tab
Shows four numbers:

- **Total products** — number of products with a non-empty title.
- **With alias** — products where the `fieldmrkt_alias` field is filled.
- **Without alias** — products with an empty alias.
- **Without Meta Title** — products where the meta title (`fieldmrkt_metatitle`) is not filled.

Action buttons:
- **Create aliases** — starts alias generation for all products where alias is missing.
- **Clear all aliases** — erases aliases for all products (requires confirmation).
- **Configuration** — goes to the plugin settings.

### "Lists & Aliases" tab
Displays a table of all products (paginated, 25 records per page) with columns:

- **ID**
- **Title** (is a link to the product page on the site)
- **Meta Title**
- **Alias**

Intended for a quick overview of the alias status.

### "Management" tab
Allows editing the title, Meta Title and alias for several products on one page (10 records per page). The **ID** field is not editable.

To change data:
1. Make edits in the required fields.
2. Click the **"Update"** button.

After saving, you remain on the same pagination page from which you started.

---

## Detailed description of each file

Below is a detailed description of all plugin files.

---

### `aliasmarketpro.setup.php`

**Purpose:** registers the plugin in the Cotonti system and describes its settings.

Contains two mandatory sections:

- **`[BEGIN_COT_EXT] … [END_COT_EXT]`** – metadata:  
  - `Code` – unique identifier `aliasmarketpro`.  
  - `Name` – display name.  
  - `Category` – `seo` (category in the admin panel).  
  - `Version` – current version (2.5.0 in this file).  
  - `Requires_modules` – `market`.  
  - Access rights for guests and users.

- **`[BEGIN_COT_EXT_CONFIG] … [END_COT_EXT_CONFIG]`** – list of configuration parameters:  
  - `translit`, `prepend_id`, `on_duplicate`, `sep`, `lowercase`.  
  - Each line specifies sort order, field type (radio/select), default value and description.

Without this file, Cotonti cannot install the plugin or provide a settings form.

---

### `aliasmarketpro.market.php`

**Hooks:** `market.add.add.done`, `market.edit.update.done`

Executes immediately after adding or updating a product. The code is minimal:

```php
if (empty($ritem['fieldmrkt_alias']))
{
    require_once cot_incfile('aliasmarketpro', 'plug');
    $ritem['fieldmrkt_alias'] = aliasmarketpro_update($ritem['fieldmrkt_title'], $id);
}
```

If the alias field is empty, the plugin functions are loaded and `aliasmarketpro_update()` is called, which generates a new alias based on the title and product ID. The result is written directly into the `$ritem` array, and the `market` module saves it to the database.

---

### `aliasmarketpro.admin.php`

**Hook:** `tools`

Generates the plugin administration page (in the "Tools" section). Logic:

1. Determines the current tab (`tab`) and action (`a`) from the URL.
2. Assigns navigation variables for the template (active tabs, links).
3. **Special actions handling** (before tab output):
   - `a=create` – selects all products with an empty alias, calls `aliasmarketpro_update()` for each, outputs a message with the number of created aliases.
   - `a=clear_aliases` – sets `fieldmrkt_alias` to empty for all products, outputs a message about clearing.
   - After execution, redirects back to the same tab (preserving parameters).
4. **Tab content generation**:
   - **Statistics** – executes four SQL queries to calculate indicators, passes them to the template, as well as the URL for the "Create aliases" button.
   - **Lists & Aliases** – fetches paginated data (LIMIT/OFFSET) from the `cot_market` table. For each product, computes a URL via `cot_market_url()`, assigns `LIST_ROW_*` variables, and parses the `LIST_ROW` block. If there are no products, outputs `LIST_EMPTY`. Adds pagination.
   - **Management** – similarly fetches paginated data. If a POST request with `a=update` is received, loops over all IDs from the form and updates title, meta title and alias. Uses `$backUrl` with the current page number (`durl`) to return to the same page after saving. The `&amp;` issue in the URL is fixed by replacing `&amp;` → `&` before the redirect.
5. Displays system messages, parses the main `MAIN` block and returns the HTML.

---

### `inc/aliasmarketpro.functions.php`

**Contains the three main functions of the plugin.**

#### `aliasmarketpro_transliterate($str)`
Internal transliteration function. Accepts a string and passes it through a **single replacement array**, ordered from longest sequences to shortest:

- Unique Ukrainian letters: `Є`, `є`, `Ї`, `ї`, `Ґ`, `ґ`, `І`, `і`.
- Russian letters missing in Ukrainian: `ё`, `Ё`, `ы`, `Ы`, `э`, `Э`, `ъ`, `Ъ`.
- Common multi-character combinations: `Щ` → `Shch`, `Ж` → `Zh`, `Х` → `Kh`, `Ц` → `Ts`, `Ч` → `Ch`, `Ш` → `Sh`, `Ю` → `Yu`, `Я` → `Ya`.
- Single letters (common to Russian and Ukrainian): `А` → `A`, `б` → `b`, etc.
- Soft sign and apostrophes are replaced with an empty string (removed).

Returns the string with replacements. Does not depend on external files.

#### `aliasmarketpro_convert($title, $id, $duplicate)`
Main function for converting a title to an alias. Steps:
1. If `translit` is enabled, calls `aliasmarketpro_transliterate()`.
2. Removes forbidden characters via `preg_replace('#[^\p{L}0-9\-_ ]#u', '', $title)`.
3. Replaces spaces with the separator from config.
4. If `lowercase=1`, converts to lowercase.
5. If `prepend_id=1` and `$id` is not empty, adds the prefix `$id . $sep`.
6. If `$duplicate=true`, appends the ID (if set and mode is `ID`) or a random number (mode `Random`) at the end.
Returns the finished alias.

#### `aliasmarketpro_update($title, $id)`
Called when adding/editing a product and during bulk creation. In a `do...while` loop:
- Generates an alias via `aliasmarketpro_convert()`.
- If `prepend_id` is off, checks the database for existence of this alias for another product (`fieldmrkt_id != $id`).
- If a duplicate is found, sets `$duplicate=true`, and on the next iteration `aliasmarketpro_convert` will append the ID/random number.
- When a unique alias is obtained, updates the record in the `cot_market` table.
- Returns the final alias.

---

### Language files (`lang/aliasmarketpro.ru.lang.php`, `en.lang.php`)

Contain all text strings: plugin name, description, setting labels (including hints and dropdown values), tab names, messages.  
Used by the `cot_langfile()` function when loading the plugin.

---

### Template `tpl/aliasmarketpro.admin.tpl`

HTML template with XTemplate blocks for the admin panel. Uses Bootstrap 5 (included in Cotonti v1.+). Main blocks:

- `MAIN` – page container with tabs.
- `LIST_ROW`, `LIST_EMPTY` – table rows in the "Lists & Aliases" tab.
- `MANAGE_ROW`, `MANAGE_EMPTY` – form rows in the "Management" tab.
- Pagination is included via the system tag `{PAGINATION}`.

Tabs are switched using conditional blocks `<!-- IF {PHP.tab} == '...' -->`.

---

## Usage example

**Scenario:** a site with a Russian interface, but a product is added with the Ukrainian title "Новий електроскутер". Alias is left empty.

1. The user saves the product.
2. The plugin calls `aliasmarketpro_transliterate('Новий електроскутер')`.
3. Characters are replaced:  
   - `Н` → `N`, `о` → `o`, `в` → `v`, `и` → `y`, `й` → `y`,  
   - `е` → `e`, `л` → `l`, `к` → `k`, `т` → `t`, `р` → `r`, `о` → `o`,  
   - `с` → `s`, `к` → `k`, `у` → `u`, `т` → `t`, `е` → `e`, `р` → `r`.  
   - Space is replaced with a hyphen (`sep=-`).
4. With `lowercase` enabled, we get `novyj-elektroskuter`.
5. The alias is unique — it is written to the database.

If the old plugin version had used the Russian table, `и` would have turned into `i` (giving `novij`), which does not match the Ukrainian transliteration.

---

## Troubleshooting

- **Alias is not created.** Ensure the plugin is active and that you did not fill the "Alias" field manually — the plugin only works when the field is empty.
- **Table rows do not appear in the admin panel.** Check that the template file `aliasmarketpro.admin.tpl` matches the latest version, and that blocks `LIST_ROW` and `MANAGE_ROW` are directly inside `MAIN` (not wrapped in other blocks).
- **After saving in "Management", the URL contains `&amp;`.** This issue was fixed in version 2.5.1 by forcibly replacing `&amp;` → `&` in the redirect URL. If it still appears, make sure you have the latest `admin.php`.
- **Transliteration does not work as expected.** The transliteration table is hardcoded in `aliasmarketpro_transliterate()`. If a needed character is missing, add it to the `$translit` array (file `functions.php`), observing the order from long to short sequences.
- **The "Create aliases" button has no effect.** Make sure there are records in the `cot_market` table with an empty `fieldmrkt_alias`. Check write permissions to the database.

---

## License

BSD. Free use and modification with attribution.

---

## Links

- [Official GitHub repository](https://github.com/webitproff/aliasmarketpro-cotonti)
- [Plugin page on Cotonti Marketplace](https://abuyfile.com/ru/market/cotonti/plugs/aliasmarketpro)
- [Support forum](https://abuyfile.com/forums/cotonti/custom/plugs/)

___
> RU
___

# Alias Market PRO — автоматические алиасы для товаров модуля Market

**Плагин для Cotonti v1.+**  
Автоматически создаёт читаемые, транслитерированные алиасы (URL‑пути) для товаров модуля `market`, если пользователь оставил поле алиаса пустым.  
Полностью решает проблему зависимости транслитерации от языка интерфейса сайта: теперь используется **внутренняя функция транслитерации**, не завязанная на языковые файлы ядра Cotonti.

---

## Оглавление

- [История создания и решаемая проблема](#история-создания-и-решаемая-проблема)
- [Возможности](#возможности)
- [Требования](#требования)
- [Структура плагина](#структура-плагина)
- [Установка](#установка)
- [Настройка плагина в админке](#настройка-плагина-в-админке)
- [Использование](#использование)
- [Административная панель (три вкладки)](#административная-панель-три-вкладки)
- [Подробное описание каждого файла](#подробное-описание-каждого-файла)
- [Пример использования](#пример-использования)
- [Устранение неполадок](#устранение-неполадок)
- [Лицензия](#лицензия)
- [Ссылки](#ссылки)

---

## История создания и решаемая проблема

Исходный плагин (версия 2.1.3) использовал для транслитерации кириллицы системный языковой файл `cot_langfile('translit', 'core')`:

```php
if($cfg['plugin']['aliasmarketpro']['translit'] && file_exists(cot_langfile('translit', 'core')))
{
    include cot_langfile('translit', 'core');
    if (is_array($cot_translit_custom))
    {
        $title = strtr($title, $cot_translit_custom);
    }
    elseif (is_array($cot_translit))
    {
        $title = strtr($title, $cot_translit);
    }
}
```

**Проблема:** на сайте с русским языком интерфейса и украинским контентом заголовков товаров подгружалась **русская таблица транслитерации** (ГОСТ 7.79-2000, файл `lang/ru/translit.lang.php`). Украинские буквы `і`, `є`, `ї`, `ґ` в ней отсутствовали, поэтому они либо оставались без изменений, либо удалялись, что делало алиас некорректным.

**Решение:** полностью отказаться от зависимости от языковых файлов ядра и реализовать **встроенную функцию транслитерации**, которая содержит единую таблицу символов, охватывающую как русский, так и украинский алфавиты. Это гарантирует корректную генерацию алиаса независимо от текущего языка интерфейса.

---

## Возможности

- Автоматическая генерация алиаса из заголовка товара при его добавлении или редактировании, если поле алиаса не заполнено.
- Внутренняя транслитерация кириллицы (русский + украинский) в латиницу по единой таблице — не зависит от языковых файлов Cotonti.
- Удаление всех символов, кроме букв, цифр, дефиса, подчёркивания и пробела.
- Настройки:
  - включение/отключение транслитерации;
  - добавление ID товара в начало алиаса;
  - поведение при дубликате алиаса (добавление ID или случайного числа);
  - выбор разделителя слов (дефис, подчёркивание, точка);
  - приведение к нижнему регистру.
- Административная панель с тремя вкладками:
  - **Статистика** — общее количество товаров, сколько с алиасами, без алиасов, без Meta Title.
  - **Списки и Алиасы** — просмотр списка товаров с ID, заголовком, мета‑заголовком и алиасом.
  - **Управление** — массовое редактирование заголовка, Meta Title и алиаса для нескольких товаров на одной странице с сохранением изменений.
- Действия на вкладке «Статистика»:
  - **Создать алиасы** — массовая генерация алиасов для всех товаров, у которых алиас пуст.
  - **Очистить все алиасы** — полная очистка поля `fieldmrkt_alias` у всех товаров (с подтверждением).
- Пагинация в списках и формах управления.
- Все интерфейсные строки локализованы (русский, английский).

---

## Требования

- **Cotonti v1.+** (протестировано на актуальной версии)
- **Модуль `market`** (должен быть установлен и активен)
- **PHP 8.5+**
- **MySQL 8.4+**
- Права администратора для доступа к панели управления плагином.

---

## Структура плагина

```
aliasmarketpro/
├── aliasmarketpro.setup.php           # Регистрация плагина и описание настроек
├── aliasmarketpro.market.php          # Хук для добавления/редактирования товара
├── aliasmarketpro.admin.php           # Административная панель
├── inc/
│   └── aliasmarketpro.functions.php   # Функции транслитерации, конвертации, обновления
├── lang/
│   ├── aliasmarketpro.ru.lang.php     # Русский языковой файл
│   └── aliasmarketpro.en.lang.php     # Английский языковой файл
└── tpl/
    └── aliasmarketpro.admin.tpl       # Шаблон админ‑панели
```

---

## Установка

1. Скачайте ZIP‑архив плагина из [официального репозитория](https://github.com/webitproff/aliasmarketpro-cotonti).
2. Распакуйте архив в папку `plugins/` вашего сайта.
3. Зайдите в админ‑панель Cotonti → **Расширения**.
4. Найдите **«Alias Market PRO»** и нажмите **«Установить»**.

После установки плагин сразу начинает работать (при добавлении/редактировании товаров алиас будет генерироваться автоматически, если поле не заполнено).

---

## Настройка плагина в админке

Настройки доступны по пути **Расширения → Alias Market PRO → Конфигурация**.

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `translit` | radio | `1` (вкл.) | Включает транслитерацию нелатинских символов (кириллицы) в латиницу. |
| `prepend_id` | radio | `0` (выкл.) | Добавлять ID товара в начало алиаса. Пример: `123-название-товара`. |
| `on_duplicate` | select | `ID` | Действие при обнаружении дубликата алиаса (если `prepend_id` выключен): `ID` — добавить ID товара в конец; `Random` — добавить случайное число от 2 до 99. |
| `sep` | select | `-` | Разделитель слов: дефис (`-`), подчёркивание (`_`), точка (`.`). |
| `lowercase` | radio | `1` (вкл.) | Приводить алиас к нижнему регистру. |

---

## Использование

### Автоматическое создание алиаса

Когда вы добавляете или редактируете товар в модуле `market` и оставляете поле «Alias» пустым, плагин срабатывает на хуках `market.add.add.done` и `market.edit.update.done`. Процесс генерации алиаса:

1. Берётся заголовок товара (`fieldmrkt_title`).
2. Если включена транслитерация, строка пропускается через внутреннюю функцию `aliasmarketpro_transliterate()`, которая заменяет все кириллические символы (русские и украинские) согласно единой таблице.
3. Удаляются все символы, кроме букв, цифр, дефиса, подчёркивания и пробела (регулярное выражение `[^\p{L}0-9\-_ ]`).
4. Пробелы заменяются на выбранный разделитель.
5. Если включена опция «Приводить к нижнему регистру», все буквы становятся строчными.
6. Если включена опция «Добавить ID в начало», перед алиасом ставится `{id}{разделитель}`.
7. Проверяется уникальность: если сгенерированный алиас уже существует у другого товара и `prepend_id` выключен, то в конец добавляется ID товара или случайное число (в зависимости от настройки `on_duplicate`).
8. Готовый алиас записывается в поле `fieldmrkt_alias`.

---

## Административная панель (три вкладки)

Панель доступна через **Админка → Инструменты → Alias Market PRO**.

### Вкладка «Статистика»
Показывает четыре числа:

- **Всего товаров** — количество товаров с непустым заголовком.
- **С алиасом** — товары, у которых заполнено поле `fieldmrkt_alias`.
- **Без алиаса** — товары с пустым алиасом.
- **Без Meta Title** — товары, у которых не заполнен мета‑заголовок (`fieldmrkt_metatitle`).

Кнопки действий:
- **Создать алиасы** — запускает генерацию алиасов для всех товаров, где алиас отсутствует.
- **Очистить все алиасы** — стирает алиас у всех товаров (требуется подтверждение).
- **Конфигурация** — переход к настройкам плагина.

### Вкладка «Списки и Алиасы»
Отображает таблицу всех товаров (с пагинацией по 25 записей на странице) со столбцами:

- **ID**
- **Заголовок** (является ссылкой на страницу товара на сайте)
- **Meta Title**
- **Алиас**

Предназначена для быстрого обзора состояния алиасов.

### Вкладка «Управление»
Позволяет редактировать заголовок, Meta Title и алиас сразу для нескольких товаров на одной странице (по 10 записей). Поле **ID** не редактируется.

Чтобы изменить данные:
1. Внесите правки в нужные поля.
2. Нажмите кнопку **«Обновить»**.

После сохранения вы останетесь на той же странице пагинации, с которой начали.

---

## Подробное описание каждого файла

Ниже — детальное описание всех файлов плагина.

---

### `aliasmarketpro.setup.php`

**Назначение:** регистрация плагина в системе Cotonti и описание его настроек.

Содержит две обязательные секции:

- **`[BEGIN_COT_EXT] … [END_COT_EXT]`** – метаданные:  
  - `Code` – уникальный идентификатор `aliasmarketpro`.  
  - `Name` – отображаемое имя.  
  - `Category` – `seo` (категория в админке).  
  - `Version` – текущая версия (2.5.0 в данном файле).  
  - `Requires_modules` – `market`.  
  - Права доступа гостей и пользователей.

- **`[BEGIN_COT_EXT_CONFIG] … [END_COT_EXT_CONFIG]`** – список параметров конфигурации:  
  - `translit`, `prepend_id`, `on_duplicate`, `sep`, `lowercase`.  
  - Каждая строка задаёт порядок сортировки, тип поля (radio/select), значение по умолчанию и описание.

Без этого файла Cotonti не сможет установить плагин и предоставить форму настроек.

---

### `aliasmarketpro.market.php`

**Хуки:** `market.add.add.done`, `market.edit.update.done`

Выполняется сразу после добавления или обновления товара. Код минимален:

```php
if (empty($ritem['fieldmrkt_alias']))
{
    require_once cot_incfile('aliasmarketpro', 'plug');
    $ritem['fieldmrkt_alias'] = aliasmarketpro_update($ritem['fieldmrkt_title'], $id);
}
```

Если поле алиаса пусто, подключаются функции плагина и вызывается `aliasmarketpro_update()`, которая генерирует новый алиас на основе заголовка и ID товара. Результат записывается прямо в массив `$ritem`, и модуль `market` сохраняет его в базу данных.

---

### `aliasmarketpro.admin.php`

**Хук:** `tools`

Формирует страницу администрирования плагина (в разделе «Инструменты»). Логика работы:

1. Определяет текущую вкладку (`tab`) и действие (`a`) из URL.
2. Назначает переменные навигации для шаблона (активные вкладки, ссылки).
3. **Обработка специальных действий** (до вывода вкладок):
   - `a=create` – выбирает все товары с пустым алиасом, для каждого вызывает `aliasmarketpro_update()`, выводит сообщение с количеством созданных алиасов.
   - `a=clear_aliases` – обнуляет поле `fieldmrkt_alias` у всех товаров, выводит сообщение об очистке.
   - После выполнения редиректит на ту же вкладку (с сохранением параметров).
4. **Формирование содержимого вкладок**:
   - **Статистика** – выполняет четыре SQL‑запроса для подсчёта показателей, передаёт их в шаблон, а также URL для кнопки «Создать алиасы».
   - **Списки и Алиасы** – получает данные с пагинацией (LIMIT/OFFSET) из таблицы `cot_market`. Для каждого товара вычисляет URL через `cot_market_url()`, присваивает переменные `LIST_ROW_*` и парсит блок `LIST_ROW`. При отсутствии товаров выводит `LIST_EMPTY`. Добавляет пагинацию.
   - **Управление** – аналогично получает данные с пагинацией. Если пришёл POST‑запрос с `a=update`, в цикле обновляет заголовок, мета‑заголовок и алиас для всех ID, переданных в форме. Использует `$backUrl` с номером текущей страницы (`durl`), чтобы после сохранения вернуться на ту же страницу. Проблема с `&amp;` в URL решается заменой `&amp;` → `&` перед редиректом.
5. Выводит системные сообщения, парсит главный блок `MAIN` и возвращает HTML.

---

### `inc/aliasmarketpro.functions.php`

**Содержит три основные функции плагина.**

#### `aliasmarketpro_transliterate($str)`
Внутренняя функция транслитерации. Принимает строку и пропускает через **единый массив замен**, отсортированный от длинных последовательностей к коротким:

- Украинские уникальные буквы: `Є`, `є`, `Ї`, `ї`, `Ґ`, `ґ`, `І`, `і`.
- Русские буквы, отсутствующие в украинском: `ё`, `Ё`, `ы`, `Ы`, `э`, `Э`, `ъ`, `Ъ`.
- Общие многосимвольные комбинации: `Щ` → `Shch`, `Ж` → `Zh`, `Х` → `Kh`, `Ц` → `Ts`, `Ч` → `Ch`, `Ш` → `Sh`, `Ю` → `Yu`, `Я` → `Ya`.
- Одиночные буквы (общие для русского и украинского): `А` → `A`, `б` → `b` и т.д.
- Мягкий знак и апострофы заменяются на пустую строку (удаляются).

Возвращает строку с заменёнными символами. Не зависит от внешних файлов.

#### `aliasmarketpro_convert($title, $id, $duplicate)`
Основная функция преобразования заголовка в алиас. Выполняет шаги:
1. Если `translit` включён, вызывает `aliasmarketpro_transliterate()`.
2. Удаляет запрещённые символы через `preg_replace('#[^\p{L}0-9\-_ ]#u', '', $title)`.
3. Заменяет пробелы на разделитель из конфига.
4. При `lowercase=1` приводит к нижнему регистру.
5. Если `prepend_id=1` и `$id` не пуст, добавляет префикс `$id . $sep`.
6. Если `$duplicate=true`, добавляет в конец ID (если задан и выбран режим `ID`) или случайное число (режим `Random`).
Возвращает готовый алиас.

#### `aliasmarketpro_update($title, $id)`
Вызывается при добавлении/редактировании товара и при массовом создании. В цикле `do...while`:
- Генерирует алиас через `aliasmarketpro_convert()`.
- Если `prepend_id` выключен, проверяет в базе существование такого алиаса у другого товара (`fieldmrkt_id != $id`).
- Если дубликат найден, устанавливает `$duplicate=true`, и на следующей итерации `aliasmarketpro_convert` добавит ID/случайное число.
- Когда получен уникальный алиас, обновляет запись в таблице `cot_market`.
- Возвращает финальный алиас.

---

### Языковые файлы (`lang/aliasmarketpro.ru.lang.php`, `en.lang.php`)

Содержат все текстовые строки: название плагина, описание, подписи к настройкам (включая подсказки и значения выпадающих списков), названия вкладок, сообщения.  
Используются функцией `cot_langfile()` при загрузке плагина.

---

### Шаблон `tpl/aliasmarketpro.admin.tpl`

HTML‑шаблон с блоками XTemplate для админ‑панели. Использует Bootstrap 5 (входит в Cotonti v1.+). Основные блоки:

- `MAIN` – контейнер страницы с вкладками.
- `LIST_ROW`, `LIST_EMPTY` – строки таблицы во вкладке «Списки и Алиасы».
- `MANAGE_ROW`, `MANAGE_EMPTY` – строки формы во вкладке «Управление».
- Пагинация подключается через системный тег `{PAGINATION}`.

Вкладки переключаются через условные блоки `<!-- IF {PHP.tab} == '...' -->`.

---

## Пример использования

**Ситуация:** сайт с русским интерфейсом, но товар добавлен с украинским названием «Новий електроскутер». Алиас не заполнен.

1. Пользователь сохраняет товар.
2. Плагин вызывает `aliasmarketpro_transliterate('Новий електроскутер')`.
3. Символы заменяются:  
   - `Н` → `N`, `о` → `o`, `в` → `v`, `и` → `y`, `й` → `y`,  
   - `е` → `e`, `л` → `l`, `к` → `k`, `т` → `t`, `р` → `r`, `о` → `o`,  
   - `с` → `s`, `к` → `k`, `у` → `u`, `т` → `t`, `е` → `e`, `р` → `r`.  
   - Пробел заменяется на дефис (`sep=-`).
4. С включённым `lowercase` получаем `novyj-elektroskuter`.
5. Алиас уникален — записывается в базу.

Если бы старая версия плагина использовала русскую таблицу, то `и` превратилась бы в `i` (получилось бы `novij`), что не соответствует украинской транслитерации.

---

## Устранение неполадок

- **Алиас не создаётся.** Убедитесь, что плагин активен и что вы не заполняли поле «Alias» вручную — плагин работает только при пустом поле.
- **В админке не отображаются строки таблиц.** Проверьте, что файл шаблона `aliasmarketpro.admin.tpl` соответствует последней версии, а блоки `LIST_ROW` и `MANAGE_ROW` находятся непосредственно внутри `MAIN` (не обёрнуты в другие блоки).
- **После сохранения в «Управлении» URL содержит `&amp;`.** Эта проблема исправлена в версии 2.5.1 путём принудительной замены `&amp;` → `&` в URL редиректа. Если всё ещё проявляется, убедитесь, что у вас актуальный `admin.php`.
- **Транслитерация работает не так, как ожидается.** Таблица транслитерации зашита в `aliasmarketpro_transliterate()`. Если нужного символа нет, добавьте его в массив `$translit` (файл `functions.php`), соблюдая порядок от длинных последовательностей к коротким.
- **Кнопка «Создать алиасы» не даёт результата.** Убедитесь, что в таблице `cot_market` есть записи с пустым `fieldmrkt_alias`. Проверьте права на запись в базу данных.

---

## Лицензия

BSD. Свободное использование и модификация при сохранении авторских прав.

---

## Ссылки

- [Официальный репозиторий GitHub](https://github.com/webitproff/aliasmarketpro-cotonti)
- [Страница плагина на Cotonti Marketplace](https://abuyfile.com/ru/market/cotonti/plugs/aliasmarketpro)
- [Поддержка на форуме](https://abuyfile.com/forums/cotonti/custom/plugs/)
