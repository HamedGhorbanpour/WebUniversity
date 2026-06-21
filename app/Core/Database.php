<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * کلاس Database
 * مسئول برقراری اتصال به دیتابیس با استفاده از PDO (الگوی Singleton)
 */
class Database
{
    private static ?PDO $connection = null;

    /**
     * جلوگیری از ساخت نمونه‌ی مستقیم از این کلاس
     */
    private function __construct()
    {
    }

    /**
     * برگرداندن یک اتصال PDO واحد (Singleton)
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $config = require __DIR__ . '/../../config/database.php';

            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

            try {
                self::$connection = new PDO($dsn, $config['username'], $config['password'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('خطا در اتصال به دیتابیس: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
