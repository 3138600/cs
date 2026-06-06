<?php

/**
 * @developer Azarenkov M., MakeShop.pro
 * @module ms_automation
 * @license GNU GPLv3
 *
 * @var $mode
 */

use Tygh\Addons\MsSmartDescription\GeniusService\Genius;

if (!defined('BOOTSTRAP')) {
    die('Access denied');
}
$domain = fn_ms_smart_description_get_domain();

$entity = $_REQUEST['entity_name'] ?? '';
$keywords = $_REQUEST['keywords'] ?? '';
$str = 'ms_smart_description.prompt.';

// Вспомогательная функция для получения кастомного промпта
function fn_ms_get_custom_prompt($type, $id) {
    if ($type == 'product') {
        return db_get_field("SELECT ai_custom_prompt FROM ?:products WHERE product_id = ?i", $id);
    } elseif ($type == 'category') {
        return db_get_field("SELECT ai_custom_prompt FROM ?:categories WHERE category_id = ?i", $id);
    }
    return '';
}

$prompts = [
    'product' => [
        'description' => __('ms_smart_description.prompt.product.description') . $entity,
        'title' => __('ms_smart_description.prompt.product.meta_title') . $entity,
        'meta_description' => __('ms_smart_description.prompt.product.meta_description') . $entity,
    ],
    'category' => [
        'description' => __('ms_smart_description.prompt.category.description', ['category_name' => $entity]),
        'title' => __('ms_smart_description.prompt.category.meta_title', ['category_name' => $entity]),
        'meta_description' => __('ms_smart_description.prompt.category.meta_description', ['category_name' => $entity]),
    ]
];

$genius = new Genius();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // --- MODE: get_data (одиночная генерация) ---
    if($mode == 'get_data'){
        $page = $_REQUEST['page'];
        $id = ($page == 'product') ? ($_REQUEST['product_id'] ?? 0) : ($_REQUEST['category_id'] ?? 0);
        $custom = fn_ms_get_custom_prompt($page, $id);
        
        $requestText = '';
        if ($page == 'product'){
            if($_REQUEST['field'] == 'description'){
                $requestText = !empty($custom) ? $custom . " " . $entity : str_ireplace(['[', ']'], '', $prompts['product']['description']);
            }else if($_REQUEST['field'] == 'seo') {
                $requestText = [
                    'title' => str_ireplace(['[', ']'], '', $prompts['product']['title']),
                    'description' => str_ireplace(['[', ']'], '', $prompts['product']['meta_description'])
                ];
            }
        }elseif ($page == 'category'){
            if($_REQUEST['field'] == 'description'){
                $requestText = !empty($custom) ? $custom . " " . $entity : str_ireplace(['[', ']'], '', $prompts['category']['description']);
            }else if($_REQUEST['field'] == 'seo') {
                $requestText = [
                    'title' => str_ireplace(['[', ']'], '', $prompts['category']['title']),
                    'description' => str_ireplace(['[', ']'], '', $prompts['category']['meta_description'])
                ];
            }
        }
        $response = json_decode($genius->getData($requestText, $domain), true);
        if ($response['success']){
            Tygh::$app['ajax']->assign('data', $response['data']);
        }
    }

    // --- MODE: get_data_all (массовая генерация) ---
    if($mode == 'get_data_all'){
        $page = $_REQUEST['page'];
        $id = ($page == 'product') ? ($_REQUEST['product_id'] ?? 0) : ($_REQUEST['category_id'] ?? 0);
        $custom = fn_ms_get_custom_prompt($page, $id);

        $requestText = [];
        if ($page == 'product') {
            $requestText['full_description'] = !empty($custom) ? $custom . " " . $entity : $prompts['product']['description'];
            $requestText['title'] = $prompts['product']['title'];
            $requestText['description'] = $prompts['product']['meta_description'];
        }else if ($page == 'category'){
            $requestText['full_description'] = !empty($custom) ? $custom . " " . $entity : $prompts['category']['description'];
            $requestText['title'] = $prompts['category']['title'];
            $requestText['description'] = $prompts['category']['meta_description'];
        }

        $response = json_decode($genius->getData($requestText, $domain), true);
        if ($response['success']){
            Tygh::$app['ajax']->assign('data', $response['data']);
        }
    }

    // --- MODE: set_data_product (массовое сохранение) ---
    if($mode == 'set_data_product'){
        $dataPrompts = [];
        foreach ($_REQUEST['product_ids'] as $v) {
            $item = fn_get_product_data($v, $a, CART_LANGUAGE, 'product');
            $custom = $item['ai_custom_prompt'] ?? '';
            
            $dataPrompts[$v] = [
                'full_description' => !empty($custom) ? $custom . " " . $item['product'] : __('ms_smart_description.prompt.product.description') . $item['product'],
                'title' => __('ms_smart_description.prompt.product.meta_title') . $item['product'],
                'description' => __('ms_smart_description.prompt.product.meta_description') . $item['product']
            ];
        }
        $response = json_decode($genius->getAllData($dataPrompts, $domain), true);
        foreach ($response['data'] as $key => $item) {
            fn_update_product(['full_description' => $item['full_description'], 'meta_description' => $item['description'], 'page_title' => $item['title']], $key);
        }
    }

    // --- MODE: set_data_category ---
    if($mode == 'set_data_category'){
        $dataPrompts = [];
        foreach ($_REQUEST['category_ids'] as $v) {
            $item = fn_get_category_data($v, CART_LANGUAGE, 'category,meta_keywords');
            $custom = $item['ai_custom_prompt'] ?? '';
            
            $desc = !empty($custom) ? $custom . " " . $item['category'] : __('ms_smart_description.prompt.category.description', ['category_name' => $item['category']]);
            $dataPrompts[$v] = [
                'full_description' => str_ireplace(['[', ']'], '', $desc),
                'title' => str_ireplace(['[', ']'], '', __('ms_smart_description.prompt.category.meta_title', ['category_name' => $item['category']])),
                'description' => str_ireplace(['[', ']'], '', __('ms_smart_description.prompt.category.meta_description', ['category_name' => $item['category']]))
            ];
        }
        $response = json_decode($genius->getAllData($dataPrompts, $domain), true);
        foreach ($response['data'] as $key => $item) {
            fn_update_category(['description' => $item['full_description'], 'meta_description' => $item['description'], 'page_title' => $item['title']], $key);
        }
        return [CONTROLLER_STATUS_OK, 'categories.manage'];
    }
}