<?php

declare(strict_types=1);

require_once './functions/helpers.php';
require_once './mocks/data.php';
require_once './functions/index.php';
require_once './functions/consts.php';
require_once './database/config.php';

date_default_timezone_set('Europe/Moscow');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit();
}

$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);
$lot = getLotById($connection, $id);

if (!$lot) {
    http_response_code(404);
    exit();
}

$categories = getCategories($connection);

$page_content = include_template('lot.php', [
    'lot' => $lot,
    'categories' => $categories,
]);

$layout_content = include_template('./layout/main.php', [
    'page_content' => $page_content,
    'categories__titles' => array_column($categories, 'title'),
    'user_name' => $user_name,
    'title' => $lot['title'],
    'is_auth' => $is_auth,
]);

print($layout_content);
