<?php

declare(strict_types=1);

function db_connect(array $config): PDO
{
    $db = $config['db'];
    $host = $db['host'] ?? '';
    $port = (int) ($db['port'] ?? 5432);
    $name = $db['name'] ?? '';
    $user = $db['user'] ?? '';
    $pass = $db['pass'] ?? '';
    $sslmode = $db['sslmode'] ?? 'require';

    if ($host === '' || $name === '' || $user === '') {
        throw new RuntimeException('Database config missing. Fill .env (DB_HOST/DB_NAME/DB_USER/DB_PASS).');
    }

    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=%s', $host, $port, $name, $sslmode);
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

