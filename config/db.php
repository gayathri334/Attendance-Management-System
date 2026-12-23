<?php
require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;

    /**
     * Get single PDO database connection instance (Singleton)
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                "mysql:host=%s;port=%s;dbname=%s;charset=%s",
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Return clear instructions if DB connection fails
                die('<div style="font-family:sans-serif; padding:30px; text-align:center; background:#fff5f5; color:#c53030; border:1px solid #feb2b2; margin:50px auto; max-width:600px; border-radius:8px;">' .
                    '<h2>Database Connection Failed</h2>' .
                    '<p>Could not connect to MySQL server. Please verify your credentials in <code>config/config.php</code> or import <code>database/schema.sql</code>.</p>' .
                    '<small style="color:#742a2a;">Error: ' . htmlspecialchars($e->getMessage()) . '</small>' .
                    '</div>');
            }
        }
        return self::$instance;
    }
}
