<?php

/**
 * @module ms_smart_description
 * @license GNU GPLv3
 */

defined('BOOTSTRAP') or die('Access denied');

/**
 * Функции, выполняемые при установке модуля
 */
if (!function_exists('fn_ms_smart_description_install')) {
    function fn_ms_smart_description_install() {
        // Автоматическое создание поля в базе, если его нет
        $db = \Tygh\Tygh::$app['db'];
        
        // Для товаров
        if (!$db->getField("SHOW COLUMNS FROM ?:products LIKE 'ai_custom_prompt'")) {
            $db->query("ALTER TABLE ?:products ADD COLUMN ai_custom_prompt TEXT");
        }
        
        // Для категорий
        if (!$db->getField("SHOW COLUMNS FROM ?:categories LIKE 'ai_custom_prompt'")) {
            $db->query("ALTER TABLE ?:categories ADD COLUMN ai_custom_prompt TEXT");
        }
    }
}

/**
 * Функции, выполняемые при удалении модуля
 */
function fn_ms_smart_description_uninstall() {
    // Здесь можно добавить код для удаления колонок, если нужно
}

function fn_ms_smart_description_get_domain()
{
    $host = parse_url(fn_url())['host'];
    $parseHost = explode('.', $host);
    if (count($parseHost) >= 2) {
        return $parseHost[count($parseHost) - 2] . '.' . $parseHost[count($parseHost) - 1];
    }
    return $host;
}