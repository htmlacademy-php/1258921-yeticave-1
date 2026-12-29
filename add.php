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

if (!$is_auth) {
    http_response_code(403);
    exit();
}

date_default_timezone_set('Europe/Moscow');

$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);
$categories = getCategories($connection);

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['lot-name', 'category', 'message', 'lot-rate', 'lot-step', 'lot-date'];

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
        if ($data[$field] === '') {
            $errors[$field] = 'Заполните это поле';
        }
    }

    $ids = array_map('intval', array_column($categories, 'id'));
    if (!isset($errors['category']) && !in_array((int)$data['category'], $ids, true)) {
        $errors['category'] = 'Выберите категорию из списка';
    }

    $positive = ['options' => ['min_range' => 1]];
    foreach (['lot-rate', 'lot-step'] as $field) {
        if (!isset($errors[$field]) && filter_var($data[$field], FILTER_VALIDATE_INT, $positive) === false) {
            $errors[$field] = 'Введите целое число больше нуля';
        }
    }

    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    if (!isset($errors['lot-date']) && (!is_date_valid($data['lot-date']) || $data['lot-date'] < $tomorrow)) {
        $errors['lot-date'] = 'Дата в формате ГГГГ-ММ-ДД, не раньше завтрашней';
    }

    if (($_FILES['lot-img']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors['lot-img'] = 'Загрузите изображение';
    } elseif (!in_array(mime_content_type($_FILES['lot-img']['tmp_name']), ['image/png', 'image/jpeg'], true)) {
        $errors['lot-img'] = 'Нужен файл jpg, jpeg или png';
    }

    if (!$errors) {
        $tmp = $_FILES['lot-img']['tmp_name'];
        $extension = mime_content_type($tmp) === 'image/png' ? 'png' : 'jpg';
        $path = 'uploads/' . uniqid() . '.' . $extension;

        if (move_uploaded_file($tmp, $path)) {
            $authorId = (int)$_SESSION['user']['id'];
            $lotId = addLot($connection, $data, $path, $authorId);

            header('Location: lot.php?id=' . $lotId);
            exit();
        }

        $errors['lot-img'] = 'Не удалось сохранить файл';
    }
}

$page_content = include_template('add.php', [
    'categories' => $categories,
    'errors' => $errors,
    'data' => $data,
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    // 'categories__titles' => array_column($categories, 'title'),
    'user_name' => $user_name,
    'title' => 'Добавление лота',
    'is_auth' => $is_auth,
    'categories' => $categories,
]));
