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

if ($is_auth) {
    http_response_code(403);
    exit();
}

date_default_timezone_set('Europe/Moscow');

$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);
$categories = getCategories($connection);

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['email', 'password', 'name', 'message'] as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
        if ($data[$field] === '') {
            $errors[$field] = 'Заполните это поле';
        }
    }

    if (!isset($errors['email'])) {
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный e-mail';
        } elseif (isEmailTaken($connection, $data['email'])) {
            $errors['email'] = 'Этот e-mail уже занят';
        }
    }

    if (!$errors) {
        addUser($connection, $data);
        header('Location: login.php');
        exit();
    }
}
$page_content = include_template('sign-up.php', [
    'categories' => $categories,
    'errors' => $errors,
    'data' => $data,
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    'user_name' => $user_name,
    'title' => 'Регистрация',
    'is_auth' => $is_auth,
    'categories' => $categories,
]));
