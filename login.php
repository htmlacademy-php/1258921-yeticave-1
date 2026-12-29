<?php

declare(strict_types=1);

require_once './functions/helpers.php';
require_once './mocks/data.php';
require_once './functions/session.php';
require_once './functions/index.php';
require_once './functions/consts.php';
require_once './database/config.php';

date_default_timezone_set('Europe/Moscow');

$connection = db_connect("127.0.0.1", "root", "NewPass123", "yeticave", 3306);
$categories = getCategories($connection);

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['email', 'password'] as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
        if ($data[$field] === '') {
            $errors[$field] = 'Заполните это поле';
        }
    }

    if (!$errors) {
        $user = getUserByEmail($connection, $data['email']);

        if ($user && password_verify($data['password'], $user['password'] ?? '')) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name']];
            header('Location: index.php');
            exit();
        }

        $errors['password'] = 'Вы ввели неверный email/пароль';
    }
}

$page_content = include_template('login.php', [
    'categories' => $categories,
    'errors' => $errors,
    'data' => $data,
]);

print(include_template('./layout/main.php', [
    'page_content' => $page_content,
    'user_name' => $user_name,
    'title' => 'Вход',
    'is_auth' => $is_auth,
    'categories' => $categories,
]));
