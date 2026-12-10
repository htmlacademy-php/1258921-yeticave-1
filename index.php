<?php

declare(strict_types=1);

require_once './functions/helpers.php';
require_once './mocks/data.php';
require_once './functions/index.php';
require_once './functions/consts.php';

date_default_timezone_set('Europe/Moscow');


function db_connect(): mysqli
{
    $connection = mysqli_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);

    if ($connection == false) {
        print("Ошибка подключения: " . mysqli_connect_error());
        // die("Ошибка подключения: " . mysqli_connect_error());?
    }

    mysqli_set_charset($connection, "utf8mb4");
    // print("Соединение установлено\n");

    return $connection;
}


function getData(mysqli $connection, string $sql, int $mode = MYSQLI_ASSOC): array
{
    $result = mysqli_query($connection, $sql);

    if (!$result) {
        $error = mysqli_error($connection);
        die("Ошибка MySQL: " . $error);
    }
    return mysqli_fetch_all($result, $mode);
}


$connection = db_connect();


$sql_lots = "SELECT
                l.image_src,
                l.title,
                l.start_price,
                l.expiration_date,
                c.title AS category
            FROM lots l
            JOIN categories c ON l.category_id = c.id
            WHERE expiration_date > NOW()
            ORDER BY created_at DESC;";

$lots = getData($connection, $sql_lots);


$sql_categories = "SELECT title, code FROM categories";
$categories = getData($connection, $sql_categories);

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
]);

print($layout_content);
