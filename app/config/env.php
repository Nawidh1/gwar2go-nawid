<?php

declare(strict_types=1);

function env_load(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }

    $out = [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $eqPos = strpos($line, '=');
        if ($eqPos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $eqPos));
        $val = trim(substr($line, $eqPos + 1));
        if ($val !== '' && (($val[0] === '"' && str_ends_with($val, '"')) || ($val[0] === "'" && str_ends_with($val, "'")))) {
            $val = substr($val, 1, -1);
        }
        $out[$key] = $val;
    }

    return $out;
}

function env_get(array $env, string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $env)) {
        return $env[$key];
    }
    $v = getenv($key);
    if ($v !== false) {
        return $v;
    }
    return $default;
}

