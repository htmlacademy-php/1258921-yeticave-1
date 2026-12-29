<?php

/**
 * @var mysqli $connection
 */

declare(strict_types=1);

// require_once __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

$sql = "SELECT l.id AS lot_id, l.title, u.id AS user_id, u.name, u.email
        FROM lots l
        JOIN bets b ON b.id = (SELECT MAX(id) FROM bets WHERE lot_id = l.id)
        JOIN users u ON u.id = b.user_id
        WHERE l.winner_id IS NULL AND l.expiration_date <= NOW()";

$winners = mysqli_fetch_all(mysqli_query($connection, $sql), MYSQLI_ASSOC);

if ($winners) {
    $autoload = __DIR__ . '/vendor/autoload.php';
    $config = __DIR__ . '/mail.config.php';
    $canSend = is_file($autoload) && is_file($config);

    if ($canSend) {
        require_once $autoload;
    }

    foreach ($winners as $winner) {
        $stmt = mysqli_prepare($connection, "UPDATE lots SET winner_id = ? WHERE id = ?");
        mysqli_stmt_execute($stmt, [$winner['user_id'], $winner['lot_id']]);

        if (!$canSend) {
            continue;
        }

        try {
            $mailer = new Mailer(Transport::fromDsn(require $config));
            $email = (new Email())
                ->from('keks@phpdemo.ru')
                ->to($winner['email'])
                ->subject('Ваша ставка победила')
                ->html(include_template('email.php', ['winner' => $winner, 'baseUrl' => 'http://localhost:8000']));
            $mailer->send($email);
        } catch (\Throwable $e) {
            error_log('Письмо не отправлено: ' . $e->getMessage());
        }
    }
}
