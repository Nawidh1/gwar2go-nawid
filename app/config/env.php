<?php

declare(strict_types=1);

function env_load(string $path): array
{
    if (!is_readable($path)) {
        return [];
    }

    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') {
        return [];
    }
    // UTF-8 BOM
    if (str_starts_with($raw, "\xEF\xBB\xBF")) {
        $raw = substr($raw, 3);
    }

    $out = [];
    $lines = preg_split("/\r\n|\n|\r/", $raw) ?: [];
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
        if ($key === '') {
            continue;
        }
        $val = trim(substr($line, $eqPos + 1));
        if ($val !== '' && (($val[0] === '"' && str_ends_with($val, '"')) || ($val[0] === "'" && str_ends_with($val, "'")))) {
            $val = substr($val, 1, -1);
        }
        $out[$key] = $val;
    }

    return $out;
}

/** DB_* must come from .env only — Windows often has empty DB_HOST etc. in getenv() and would override. */
function env_get(array $env, string $key, ?string $default = null): ?string
{
    $dbOnlyFile = str_starts_with($key, 'DB_');
    if (array_key_exists($key, $env)) {
        return $env[$key];
    }
    if ($dbOnlyFile) {
        return $default;
    }
    $v = getenv($key);
    if ($v !== false && $v !== '') {
        return $v;
    }
    return $default;
}

