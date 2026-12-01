<?php
// includes/db.php - Provides db(), one shared PDO connection to the MySQL database.

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Returns the shared PDO connection, creating it on first use.
 * Connection errors are logged, never shown to the user.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $exception) {
        error_log('Database connection failed: ' . $exception->getMessage());
        http_response_code(500);
        exit('Database connection failed. Please try again later.');
    }

    return $pdo;
}
