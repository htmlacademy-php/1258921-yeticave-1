<?php
function db_connect(string $host, string $user, string $password, string $database, int $port = 3306): mysqli
{
    $connection = mysqli_connect($host, $user, $password, $database, $port);

    if ($connection === false) {
        print("Ошибка подключения: " . mysqli_connect_error());
    }

    mysqli_set_charset($connection, "utf8mb4");

    return $connection;
}
