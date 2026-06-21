<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model دانشجو
 * مسئول تمام تعاملات با جدول students در دیتابیس (عملیات CRUD)
 */
class Student extends Model
{
    private string $table = 'students';

    /**
     * دریافت تمام دانشجویان (با امکان جستجو)
     */
    public function getAll(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM {$this->table}
                 WHERE full_name LIKE :search OR email LIKE :search OR student_code LIKE :search
                 ORDER BY id DESC"
            );
            $stmt->execute(['search' => "%{$search}%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        }

        return $stmt->fetchAll();
    }

    /**
     * دریافت یک دانشجو بر اساس شناسه
     */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * بررسی تکراری نبودن ایمیل یا کد دانشجویی (هنگام ساخت یا ویرایش)
     */
    public function existsByEmailOrCode(string $email, string $studentCode, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE (email = :email OR student_code = :student_code)";
        $params = ['email' => $email, 'student_code' => $studentCode];

        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * ایجاد یک دانشجوی جدید
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (full_name, student_code, email, major, entry_year)
             VALUES (:full_name, :student_code, :email, :major, :entry_year)"
        );

        return $stmt->execute([
            'full_name'    => $data['full_name'],
            'student_code' => $data['student_code'],
            'email'        => $data['email'],
            'major'        => $data['major'],
            'entry_year'   => $data['entry_year'],
        ]);
    }

    /**
     * بروزرسانی اطلاعات یک دانشجو
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET full_name = :full_name,
                 student_code = :student_code,
                 email = :email,
                 major = :major,
                 entry_year = :entry_year
             WHERE id = :id"
        );

        return $stmt->execute([
            'full_name'    => $data['full_name'],
            'student_code' => $data['student_code'],
            'email'        => $data['email'],
            'major'        => $data['major'],
            'entry_year'   => $data['entry_year'],
            'id'           => $id,
        ]);
    }

    /**
     * حذف یک دانشجو بر اساس شناسه
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
