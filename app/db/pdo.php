<?php

declare(strict_types=1);

function db_connect(array $config): PDO
{
    $db = $config['db'];
    $host = $db['host'] ?? '';
    $hostaddr = $db['hostaddr'] ?? '';
    $port = (int) ($db['port'] ?? 5432);
    $name = $db['name'] ?? '';
    $user = $db['user'] ?? '';
    $pass = $db['pass'] ?? '';
    $sslmode = $db['sslmode'] ?? 'require';

    if (($host === '' && $hostaddr === '') || $name === '' || $user === '') {
        throw new RuntimeException('Database config missing. Fill .env (DB_HOST/DB_NAME/DB_USER/DB_PASS).');
    }

    // When DNS is broken (often: AAAA-only resolution), allow connecting via IP literal.
    // Use hostaddr to bypass resolver; keep host for TLS/SNI when available.
    if ($hostaddr !== '') {
        $dsn = sprintf('pgsql:hostaddr=%s;host=%s;port=%d;dbname=%s;sslmode=%s', $hostaddr, ($host !== '' ? $host : $hostaddr), $port, $name, $sslmode);
    } else {
        $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=%s', $host, $port, $name, $sslmode);
    }
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Connection failures should never kill the whole page with a fatal error.
        db_exit_db_error($e->getMessage());
    } catch (Throwable $e) {
        // Safety net for unexpected DB-related throwables.
        db_exit_db_error($e->getMessage());
    }

    // Unreachable: db_exit_db_error() exits.
    throw new RuntimeException('Unexpected DB connection failure.');
}

/**
 * Like db_connect() but shows a friendly page if .env is empty or DB is unreachable.
 */
function db_require(array $config): PDO
{
    try {
        return db_connect($config);
    } catch (RuntimeException $e) {
        if (str_contains($e->getMessage(), 'Database config missing')) {
            db_exit_setup_needed();
        }
        throw $e;
    } catch (PDOException $e) {
        db_exit_db_error($e->getMessage());
    } catch (Throwable $e) {
        // Safety net: avoid "Uncaught PDOException" crashing the page.
        // In some environments, the thrown exception may not match PDOException exactly.
        db_exit_db_error($e->getMessage());
    }
}

function db_exit_setup_needed(): void
{
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    $envPath = realpath(__DIR__ . '/../../.env') ?: (__DIR__ . '/../../.env');
    require __DIR__ . '/../views/db_not_configured.php';
    exit;
}

function db_exit_db_error(string $message): void
{
    $errorRef = bin2hex(random_bytes(6));
    error_log('[Gear2Go][DB][' . $errorRef . '] ' . $message);
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/../views/db_connection_error.php';
    exit;
}

