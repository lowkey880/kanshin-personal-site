<?php
declare(strict_types=1);

/**
 * PDO connection (MySQL on InfinityFree, SQLite for local development).
 * Returns null when no DSN is configured or the connection fails, so pages degrade
 * gracefully instead of crashing (NFR-09). Timestamps are stored as UNIX integers so
 * the same SQL runs on both engines.
 */
function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    $c = cfg('db', []);
    $dsn = $c['dsn'] ?? '';
    if ($dsn === '') {
        return $pdo = null;
    }
    try {
        $pdo = new PDO($dsn, $c['user'] ?? null, $c['pass'] ?? null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            db_migrate_sqlite($pdo);
        }
    } catch (Throwable $e) {
        error_log('[db] connection failed: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

function db_migrate_sqlite(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL UNIQUE,
        pass_hash TEXT NOT NULL, role TEXT NOT NULL DEFAULT "viewer", created_at INTEGER NOT NULL)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS login_attempts (
        id INTEGER PRIMARY KEY AUTOINCREMENT, ip_hash TEXT NOT NULL, user_hash TEXT NOT NULL,
        success INTEGER NOT NULL, created_at INTEGER NOT NULL)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_la_ip ON login_attempts (ip_hash, created_at)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL,
        message TEXT NOT NULL, ip_hash TEXT NOT NULL, created_at INTEGER NOT NULL)');
}
