<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

$env = env_load(__DIR__ . '/../../.env');

return [
    'env' => env_get($env, 'APP_ENV', 'dev'),
    'app_url' => rtrim((string) env_get($env, 'APP_URL', 'http://localhost:8000'), '/'),
    'app_secret' => (string) env_get($env, 'APP_SECRET', 'change_me'),
    'db' => [
        'host' => (string) env_get($env, 'DB_HOST', ''),
        'port' => (int) (env_get($env, 'DB_PORT', '5432') ?? '5432'),
        'name' => (string) env_get($env, 'DB_NAME', ''),
        'user' => (string) env_get($env, 'DB_USER', ''),
        'pass' => (string) env_get($env, 'DB_PASS', ''),
        'sslmode' => (string) env_get($env, 'DB_SSLMODE', 'require'),
    ],
    'mail' => [
        'from' => (string) env_get($env, 'MAIL_FROM', 'hello@gear2go.local'),
        'from_name' => (string) env_get($env, 'MAIL_FROM_NAME', 'Gear2Go'),
    ],
    'paths' => [
        'storage' => realpath(__DIR__ . '/../../storage') ?: (__DIR__ . '/../../storage'),
        'uploads_public' => realpath(__DIR__ . '/../../public/assets/img/uploads') ?: (__DIR__ . '/../../public/assets/img/uploads'),
    ],
];

