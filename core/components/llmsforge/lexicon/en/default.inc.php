<?php
$_lang['llmsforge'] = 'LLMS Forge';
$_lang['llmsforge.desc'] = 'llms.txt and Markdown page generator for AI agents';

$_lang['area_general'] = 'General';

$_lang['setting_llmsforge.enabled'] = 'Enable publication';
$_lang['setting_llmsforge.enabled_desc'] = 'Opens the public addresses /llms.txt and /llms-txt/slug. Values: 1 for on, 0 for off.';
$_lang['setting_llmsforge.title'] = 'Site title';
$_lang['setting_llmsforge.title_desc'] = 'Heading of the /llms.txt document. Up to 500 bytes.';
$_lang['setting_llmsforge.description'] = 'Site description';
$_lang['setting_llmsforge.description_desc'] = 'Short description shown under the /llms.txt heading.';
$_lang['setting_llmsforge.main_mode'] = 'How llms.txt is created';
$_lang['setting_llmsforge.main_mode_desc'] = 'Values: auto builds the document from the selected resources, manual uses the text from the "llms.txt text" setting.';
$_lang['setting_llmsforge.main_markdown'] = 'llms.txt text';
$_lang['setting_llmsforge.main_markdown_desc'] = 'Complete Markdown document for manual mode. It must contain a # heading. Up to 60 KB.';
$_lang['setting_llmsforge.include_ids'] = 'Selected resources';
$_lang['setting_llmsforge.include_ids_desc'] = 'Comma-separated IDs of the resources listed in /llms.txt. Up to 5000 resources.';
$_lang['setting_llmsforge.exclude_ids'] = 'Excluded resources';
$_lang['setting_llmsforge.exclude_ids_desc'] = 'Comma-separated IDs of the resources left out of /llms.txt even if they are selected.';
$_lang['setting_llmsforge.sections'] = 'Sections';
$_lang['setting_llmsforge.sections_desc'] = 'Assigns resources to /llms.txt sections. A JSON object with resource IDs as keys and section names as values. Easier to edit on the LLMS Forge page.';
$_lang['setting_llmsforge.documents'] = 'Page cards';
$_lang['setting_llmsforge.documents_desc'] = 'List of /llms-txt/slug Markdown cards in JSON. Up to 200 cards. Easier to edit on the LLMS Forge page.';
$_lang['setting_llmsforge.tv_names'] = 'Template variables (TV)';
$_lang['setting_llmsforge.tv_names_desc'] = 'Comma-separated names of the TVs whose values are added to cards created from resources.';
$_lang['setting_llmsforge.ms3_fields'] = 'miniShop3 fields';
$_lang['setting_llmsforge.ms3_fields_desc'] = 'Comma-separated product fields added to cards created from resources. Available: price, old_price, article, weight, vendor, made_in.';
