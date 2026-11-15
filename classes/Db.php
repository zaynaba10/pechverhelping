<?php
// Db-singleton: één databankverbinding voor de hele app (deel 6).
// Student 4 mag deze class later uitbreiden; de rest van de code roept gewoon Db::getConnection() aan.

class Db
{
    private static ?PDO $conn = null;

    public static function getConnection(): PDO
    {
        if (self::$conn === null) {
            $config = parse_ini_file(__DIR__ . '/../config/config.ini', true);
            if ($config === false) {
                throw new Exception('config/config.ini ontbreekt. Kopieer config.example.ini naar config.ini.');
            }
            $db = $config['database'];

            $dsn = 'mysql:host=' . $db['host'] . ';port=' . $db['port'] . ';dbname=' . $db['dbname'] . ';charset=utf8mb4';
            self::$conn = new PDO($dsn, $db['user'], $db['password']);
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$conn;
    }
}
