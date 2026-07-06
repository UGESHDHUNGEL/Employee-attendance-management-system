<?php
/**
 * Database Configuration
 * PDO connection with strict security settings.
 */

date_default_timezone_set('Asia/Kathmandu');

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'np02cs4a240122');
define('DB_USER', 'np02cs4a240122');
define('DB_PASS', 'oJUQaAiAzN');
define('DB_CHARSET', 'utf8mb4');

/**
 * Create and return a PDO database connection.
 *
 * @return PDO
 */
function get_database_connection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            // Force MySQL to use Nepal time for this connection so CURRENT_TIMESTAMP matches PHP
            $pdo->exec("SET time_zone = '+05:45';");
        } catch (PDOException $e) {
            // In production, log the error and show a generic message
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            die('Database connection failed. Please try again later.');
        }
    }

    return $pdo;
}
