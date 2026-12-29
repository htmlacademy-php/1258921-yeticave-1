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

if (!$is_auth) {
    http_response_code(403);
    exit();
}

$page_content = include_template('my-bets.php', [
    'categories' => $categories,
    'bets' => getUserBets($connection, (int)$_SESSION['user']['id']),
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    // 'categories__titles' => array_column($categories, 'title'),
    'user_name' => $user_name,
    'title' => 'Мои ставки',
    'is_auth' => $is_auth,
    'categories' => $categories,
]));
