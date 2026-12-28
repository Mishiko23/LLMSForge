<?php
$_lang['llmsforge'] = 'LLMS Forge';
$_lang['llmsforge.desc'] = 'Генератор llms.txt и Markdown-карточек для AI-агентов';

$_lang['area_general'] = 'Основные';

$_lang['setting_llmsforge.enabled'] = 'Включить публикацию';
$_lang['setting_llmsforge.enabled_desc'] = 'Открывает публичные адреса /llms.txt и /llms-txt/slug. Значения: 1 — включено, 0 — выключено.';
$_lang['setting_llmsforge.title'] = 'Название сайта';
$_lang['setting_llmsforge.title_desc'] = 'Заголовок документа /llms.txt. До 500 байт.';
$_lang['setting_llmsforge.description'] = 'Описание сайта';
$_lang['setting_llmsforge.description_desc'] = 'Краткое описание, которое выводится под заголовком /llms.txt.';
$_lang['setting_llmsforge.main_mode'] = 'Способ создания llms.txt';
$_lang['setting_llmsforge.main_mode_desc'] = 'Значения: auto — собирать документ из выбранных ресурсов, manual — использовать текст из настройки «Текст llms.txt».';
$_lang['setting_llmsforge.main_markdown'] = 'Текст llms.txt';
$_lang['setting_llmsforge.main_markdown_desc'] = 'Готовый документ в формате Markdown для ручного режима. Должен содержать заголовок #. До 60 КБ.';
$_lang['setting_llmsforge.include_ids'] = 'Выбранные ресурсы';
$_lang['setting_llmsforge.include_ids_desc'] = 'ID ресурсов через запятую, которые попадут в /llms.txt. До 5000 ресурсов.';
$_lang['setting_llmsforge.exclude_ids'] = 'Исключённые ресурсы';
$_lang['setting_llmsforge.exclude_ids_desc'] = 'ID ресурсов через запятую, которые не попадут в /llms.txt, даже если они выбраны.';
$_lang['setting_llmsforge.sections'] = 'Разделы';
$_lang['setting_llmsforge.sections_desc'] = 'Распределение ресурсов по разделам /llms.txt. Объект JSON, где ключ — ID ресурса, а значение — название раздела. Удобнее настраивать на странице LLMS Forge.';
$_lang['setting_llmsforge.documents'] = 'Карточки страниц';
$_lang['setting_llmsforge.documents_desc'] = 'Список Markdown-карточек /llms-txt/slug в формате JSON. До 200 карточек. Удобнее настраивать на странице LLMS Forge.';
$_lang['setting_llmsforge.tv_names'] = 'Дополнительные поля (TV)';
$_lang['setting_llmsforge.tv_names_desc'] = 'Имена TV через запятую, значения которых добавляются в карточки, созданные из ресурсов.';
$_lang['setting_llmsforge.ms3_fields'] = 'Поля miniShop3';
$_lang['setting_llmsforge.ms3_fields_desc'] = 'Поля товара через запятую, которые добавляются в карточки, созданные из ресурсов. Доступны: price, old_price, article, weight, vendor, made_in.';
