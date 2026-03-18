<?php

declare(strict_types=1);

function auth_is_admin(PDO $pdo, array $config): bool
{
    $uid = auth_user_id();
    if ($uid === null || $uid === '') {
        return false;
    }
    $admins = $config['admin_emails'] ?? [];
    if ($admins === []) {
        return false;
    }
    $stmt = $pdo->prepare('select lower(email) as e from users where id = :id');
    $stmt->execute([':id' => $uid]);
    $row = $stmt->fetch();
    if (!$row || empty($row['e'])) {
        return false;
    }
    $email = strtolower((string) $row['e']);
    foreach ($admins as $a) {
        if (strtolower((string) $a) === $email) {
            return true;
        }
    }
    return false;
}

function auth_require_admin(array $config): void
{
    auth_require_login();
    $pdo = db_require($config);
    if (!auth_is_admin($pdo, $config)) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}
