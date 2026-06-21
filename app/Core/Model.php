<?php

namespace App\Core;

/**
 * کلاس پایه برای تمام Model ها
 * شامل دسترسی به اتصال دیتابیس
 */
abstract class Model
{
    protected \PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}
