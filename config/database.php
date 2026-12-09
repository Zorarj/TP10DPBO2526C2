<?php
class Database
{
    private static ?PDO $conn = null;

    public static function get(): PDO
    {
        if (self::$conn === null) {
            self::$conn = new PDO(
                'mysql:host=localhost;dbname=db_perpustakaan;charset=utf8mb4',
                'root',   // username
                '',       // password
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$conn;
    }
}
