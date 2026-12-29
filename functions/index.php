<?php

declare(strict_types=1);


function formatSum(int $number)
{
    $number = ceil($number);
    if ($number > 1000) {
        $number = number_format($number, 0, ".", " ");
    }
    return $number .= " ₽";
}

function get_dt_range(string $lot_date): array
{

    $current_timestamp = time();
    $timestamp_lot_date = strtotime($lot_date);

    $interval = max(END_OF_COUNTER, $timestamp_lot_date - $current_timestamp);
    $hours = floor($interval / SECONDS_PER_HOUR);
    $minutes = floor(($interval / SECONDS_PER_HOUR - $hours) * SECONDS_PER_MINUTE);

    return [sprintf('%02d', $hours), sprintf('%02d', $minutes)];
}

function hsc(mixed  $value): mixed
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function addLot(mysqli $connection, array $data, string $image, int $authorId): int
{
    $sql = "INSERT INTO lots (title, description, image_src, start_price, bid_increment, expiration_date, category_id, author_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [
        $data['lot-name'],
        $data['message'],
        $image,
        $data['lot-rate'],
        $data['lot-step'],
        $data['lot-date'],
        $data['category'],
        $authorId,
    ]);

    return (int)mysqli_insert_id($connection);
}

function isEmailTaken(mysqli $connection, string $email): bool
{
    $stmt = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_execute($stmt, [$email]);

    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null;
}

function addUser(mysqli $connection, array $data): void
{
    $sql = "INSERT INTO users (email, password, name, contact_info) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [
        $data['email'],
        password_hash($data['password'], PASSWORD_DEFAULT),
        $data['name'],
        json_encode($data['message'], JSON_UNESCAPED_UNICODE),
    ]);
}

function getUserByEmail(mysqli $connection, string $email): ?array
{
    $stmt = mysqli_prepare($connection, "SELECT id, name, password FROM users WHERE email = ?");
    mysqli_stmt_execute($stmt, [$email]);

    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function searchLots(mysqli $connection, string $search): array
{
    $sql = "SELECT l.*, c.title AS category
            FROM lots l
            JOIN categories c ON l.category_id = c.id
            WHERE MATCH(l.title, l.description) AGAINST(?)
              AND l.expiration_date > NOW()";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [$search]);

    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getLotBets(mysqli $connection, int $lotId): array
{
    $sql = "SELECT b.amount, b.created_at, b.user_id, u.name
            FROM bets b
            JOIN users u ON b.user_id = u.id
            WHERE b.lot_id = ?
            ORDER BY b.id DESC";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [$lotId]);

    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function addBet(mysqli $connection, int $amount, int $userId, int $lotId): void
{
    mysqli_begin_transaction($connection);

    $stmt = mysqli_prepare($connection, "INSERT INTO bets (amount, user_id, lot_id) VALUES (?, ?, ?)");
    mysqli_stmt_execute($stmt, [$amount, $userId, $lotId]);

    $stmt = mysqli_prepare($connection, "UPDATE lots SET price = ? WHERE id = ?");
    mysqli_stmt_execute($stmt, [$amount, $lotId]);

    mysqli_commit($connection);
}

function getUserBets(mysqli $connection, int $userId): array
{
    $sql = "SELECT b.amount, b.created_at, l.id AS lot_id, l.title, l.image_src,
               l.expiration_date, c.title AS category,
               u.contact_info AS contacts,
               (l.winner_id = b.user_id AND b.amount = l.price) AS is_win
        FROM bets b
        JOIN lots l ON b.lot_id = l.id
        JOIN categories c ON l.category_id = c.id
        JOIN users u ON l.author_id = u.id
        WHERE b.user_id = ?
        ORDER BY b.id DESC";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [$userId]);

    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getActiveLotsByCategory(mysqli $connection, int $categoryId): array
{
    $sql = "SELECT l.id, l.image_src, l.title, l.start_price, l.expiration_date, c.title AS category
            FROM lots l
            JOIN categories c ON l.category_id = c.id
            WHERE l.category_id = ? AND l.expiration_date > NOW()
            ORDER BY l.created_at DESC";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_execute($stmt, [$categoryId]);

    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}
