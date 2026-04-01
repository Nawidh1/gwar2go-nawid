<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/url.php';
require_once __DIR__ . '/../views/partials/flash.php';

function session_start_once(array $config): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
    ]);
    session_name('gear2go');
    session_start();
}

function auth_user_id(): ?string
{
    return isset($_SESSION['user_id']) ? (string) $_SESSION['user_id'] : null;
}

function auth_require_login(): void
{
    if (!auth_user_id()) {
        flash_set('error', 'Please log in to continue.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
}

function csrf_token(): string
{
    $token = (string)($_SESSION['_csrf_token'] ?? '');
    if ($token === '') {
        $token = bin2hex(random_bytes(32));
        $_SESSION['_csrf_token'] = $token;
    }
    return $token;
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '"/>';
}

function csrf_validate_from_request(): bool
{
    $sessionToken = (string)($_SESSION['_csrf_token'] ?? '');
    $requestToken = (string)($_POST['_csrf'] ?? '');
    if ($sessionToken === '' || $requestToken === '') {
        return false;
    }
    return hash_equals($sessionToken, $requestToken);
}

