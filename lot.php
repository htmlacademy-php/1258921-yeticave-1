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

$bets = getLotBets($connection, $id);
$errors = [];
$cost = '';
$minBet = (int)($lot['price'] ?? $lot['start_price']) + (int)$lot['bid_increment'];

$canBet = $is_auth
    && strtotime($lot['expiration_date']) > time()
    && (int)$lot['author_id'] !== (int)$_SESSION['user']['id']
    && (int)($bets[0]['user_id'] ?? 0) !== (int)$_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canBet) {
        http_response_code(403);
        exit();
    }

    $cost = trim($_POST['cost'] ?? '');

    if (filter_var($cost, FILTER_VALIDATE_INT, ['options' => ['min_range' => $minBet]]) === false) {
        $errors['cost'] = 'Введите целое число не меньше ' . $minBet;
    } else {
        addBet($connection, (int)$cost, (int)$_SESSION['user']['id'], $id);
        header('Location: lot.php?id=' . $id);
        exit();
    }
}

$categories = getCategories($connection);

$page_content = include_template('lot.php', [
    'lot' => $lot,
    'categories' => $categories,
    'is_auth' => $is_auth,
    'canBet' => $canBet,
    'bets' => $bets,
    'errors' => $errors,
    'cost' => $cost,
]);

$layout_content = include_template('./layout/main.php', [
    'page_content' => $page_content,
    'user_name' => $user_name,
    'title' => $lot['title'],
    'is_auth' => $is_auth,
    'categories' => $categories,
]);

print($layout_content);
