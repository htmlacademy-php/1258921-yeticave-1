<?php

declare(strict_types=1);

require_once './functions/helpers.php';
require_once './mocks/data.php';
require_once './functions/session.php';
require_once './functions/index.php';
require_once './functions/consts.php';
require_once './database/config.php';

/**
 * @var bool $is_auth
 * @var string $user_name
 */

date_default_timezone_set('Europe/Moscow');


$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);

$categories = getCategories($connection);
$id = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$category = array_column($categories, null, 'id')[$id] ?? null;

if (!$category) {
    http_response_code(404);
    exit();
}

$page_content = include_template('all-lots.php', [
    'categories' => $categories,
    'category' => $category,
    'lots' => getActiveLotsByCategory($connection, $id),
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    'categories' => $categories,
    'user_name' => $user_name,
    'title' => $category['title'],
    'is_auth' => $is_auth,
]));
