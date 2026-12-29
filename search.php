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
$search = trim((string)filter_input(INPUT_GET, 'search'));
$lots = $search !== '' ? searchLots($connection, $search) : [];

$page_content = include_template('search.php', [
    'categories' => $categories,
    'lots' => $lots,
    'search' => $search,
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    // 'categories__titles' => array_column($categories, 'title'),
    'user_name' => $user_name,
    'title' => 'Результаты поиска',
    'is_auth' => $is_auth,
    'categories' => $categories,
]));
