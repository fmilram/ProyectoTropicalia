<?php
require_once __DIR__ . "/../../config.php";

class Database {

    private static $conn;

    public static function conectar() {

        if (!self::$conn) {
            self::$conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
                DB_USER,
                DB_PASS
            );
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return self::$conn;
    }
}
