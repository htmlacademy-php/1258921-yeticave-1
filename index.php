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
 * @var string $title
 */

date_default_timezone_set('Europe/Moscow');


$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);
require_once './getwinner.php';

$lots = getLastActiveLots($connection);

$categories = getCategories($connection);
$categories__titles = array_column($categories, 'title');


$page_content = include_template('main.php', [
    'categories' => $categories,
    'lots' => $lots,
]);

$layout_content = include_template('./layout/main.php', [
    'page_content' => $page_content,
    'categories__titles' => $categories__titles,
    'user_name' => $user_name,
    'title' => $title,
    'is_auth' => $is_auth,
    'categories' => $categories,
]);

print($layout_content);
