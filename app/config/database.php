<?php
declare(strict_types=1);

/**
 * Set DB_HOST, DB_NAME, DB_USER and DB_PASS in the hosting environment.
 * No credentials are committed to this repository.
 */
function database_connection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;
    if ($attempted) return $pdo;
    $attempted = true;

    $host = getenv('DB_HOST') ?: '';
    $name = getenv('DB_NAME') ?: '';
    $user = getenv('DB_USER') ?: '';
    $pass = getenv('DB_PASS') ?: '';
    if ($host === '' || $name === '' || $user === '') return null;

    try {
        $port = getenv('DB_PORT') ?: '3306';
        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4';
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (Throwable $error) {
        error_log('[PADAY.ID] Database connection failed: ' . $error->getMessage());
        return null;
    }
}
