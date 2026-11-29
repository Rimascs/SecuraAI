
<?php
/**
 * SecuraAI - Database Configuration Template
 *
 * Copy this file to database.php and update
 * the database credentials for your environment.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'predictive_ids');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');

function getDBConnection() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST
                 . ";dbname=" . DB_NAME
                 . ";charset=" . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $pdo = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                $options
            );

        } catch (PDOException $e) {
            error_log("SecuraAI: Database connection failed.");
            http_response_code(500);
            exit("Database connection failed.");
        }
    }

    return $pdo;
}
