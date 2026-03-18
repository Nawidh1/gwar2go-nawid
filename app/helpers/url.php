<?php

declare(strict_types=1);

/**
 * URL path prefix when the app lives in a subfolder (e.g. /developmen/gear2go/public).
 */
function g2g_web_base(): string
{
    $d = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
    $d = str_replace('\\', '/', (string) $d);
    $d = rtrim($d, '/');
    if ($d === '' || $d === '.' || $d === '/') {
        return '';
    }
    return $d;
}

function g2g_u(string $path): string
{
    $b = g2g_web_base();
    if ($path === '') {
        return $b === '' ? '/' : $b . '/';
    }
    if (!str_starts_with($path, '/')) {
        $path = '/' . $path;
    }
    return $b . $path;
}

/**
 * Route path for matching (always starts with /, no subfolder prefix).
 */
function g2g_route_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $uri = $uri === null ? '/' : str_replace('\\', '/', $uri);
    $b = g2g_web_base();
    if ($b !== '' && str_starts_with($uri, $b)) {
        $rest = substr($uri, strlen($b));
    } else {
        $rest = $uri;
    }
    if ($rest === '' || $rest === false) {
        return '/';
    }
    $rest = '/' . ltrim($rest, '/');
    if ($rest === '/index.php' || str_ends_with($rest, '/index.php')) {
        $rest = str_replace('/index.php', '', $rest);
        $rest = $rest === '' ? '/' : $rest;
    }
    return $rest === '' ? '/' : $rest;
}

/** Full URL to the app root (for &lt;base href&gt;). */
function g2g_base_url(): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = g2g_web_base();
    return $scheme . '://' . $host . ($path === '' ? '/' : $path . '/');
}
