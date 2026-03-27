<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

$envCandidates = [
    __DIR__ . '/../../.env',                 // repo root
    dirname(__DIR__, 2) . '/.env',           // app/.env (fallback)
    dirname(__DIR__, 3) . '/.env',           // gear2go/.env (fallback)
];
$envPathUsed = null;
$env = [];
foreach ($envCandidates as $p) {
    if (file_exists($p) && is_readable($p)) {
        $env = env_load($p);
        $envPathUsed = $p;
        break;
    }
}

// Fallback: regex parse if keys still missing (encoding / line-ending edge cases)
if ($envPathUsed && (($env['DB_HOST'] ?? '') === '' || ($env['DB_NAME'] ?? '') === '' || ($env['DB_USER'] ?? '') === '')) {
    $raw = (string) @file_get_contents($envPathUsed);
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
    foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_SSLMODE'] as $k) {
        if (preg_match('/^' . preg_quote($k, '/') . '=(.*)$/m', $raw, $m)) {
            $env[$k] = trim((string) $m[1]);
        }
    }
}

$envRawOk = false;
$envRawSha1 = null;
$envRawSnippets = [];
if ($envPathUsed) {
    $raw = @file_get_contents($envPathUsed);
    if ($raw !== false) {
        $envRawOk = true;
        $envRawSha1 = sha1($raw);
        foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_SSLMODE'] as $k) {
            if (preg_match('/^' . preg_quote($k, '/') . '=(.*)$/m', $raw, $m)) {
                $envRawSnippets[$k] = trim((string) $m[1]);
            }
        }
    }
}

return [
    'env' => env_get($env, 'APP_ENV', 'dev'),
    'app_url' => rtrim((string) env_get($env, 'APP_URL', 'http://localhost:8000'), '/'),
    'app_secret' => (string) env_get($env, 'APP_SECRET', 'change_me'),
        // Extra secret required to unlock admin moderation actions.
        // This prevents normal users (and even admins who only log in normally)
        // from accessing /admin moderation pages.
        // Simple admin login password (used by /login admin flow).
        // Can be overridden via .env (ADMIN_LOGIN_CODE).
        'admin_login_code' => (string) env_get($env, 'ADMIN_LOGIN_CODE', 'admin123wachtwoord'),
    'debug' => [
        'env_path' => $envPathUsed,
        'env_candidates' => $envCandidates,
        'env_raw_ok' => $envRawOk,
        'env_raw_sha1' => $envRawSha1,
        'env_raw_snippets' => $envRawSnippets,
    ],
    'db' => [
        'host' => (string) env_get($env, 'DB_HOST', ''),
        'hostaddr' => (string) env_get($env, 'DB_HOSTADDR', ''),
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
    'admin_emails' => array_values(array_filter(array_map(
        static fn (string $s): string => strtolower(trim($s)),
        explode(',', (string) env_get($env, 'ADMIN_EMAILS', ''))
    ))),
    'paths' => [
        'storage' => realpath(__DIR__ . '/../../storage') ?: (__DIR__ . '/../../storage'),
        'uploads_public' => realpath(__DIR__ . '/../../public/assets/img/uploads') ?: (__DIR__ . '/../../public/assets/img/uploads'),
    ],
];

