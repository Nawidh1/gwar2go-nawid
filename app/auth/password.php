<?php

declare(strict_types=1);

function password_hash_bcrypt(string $password): string
{
    $hash = password_hash($password, PASSWORD_BCRYPT);
    if ($hash === false) {
        throw new RuntimeException('Failed to hash password.');
    }
    return $hash;
}

function password_verify_bcrypt(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

