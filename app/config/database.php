<?php
// app/config/database.php
require_once __DIR__ . '/config.php';

class DatabaseConnection {
    public static function getConnection(): PDO {
        $host = env('DB_HOST','127.0.0.1');
        $port = env('DB_PORT','3306');
        $dbname = env('DB_NAME','payment_validation');
        $user = env('DB_USER','root');
        $pass = env('DB_PASS','');
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    }
}
