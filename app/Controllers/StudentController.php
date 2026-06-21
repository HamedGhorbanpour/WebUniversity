<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;

/**
 * Controller دانشجو
 * مدیریت درخواست‌های مربوط به نمایش، افزودن، ویرایش و حذف دانشجویان
 */
class StudentController extends Controller
{
    private Student $studentModel;

    public function __construct()
    {
        $this->studentModel = new Student();
    }

    /**
     * نمایش لیست تمام دانشجویان (با امکان جستجو)
     * GET /students
     */
    public function index(): void
    {
        $search   = trim($_GET['search'] ?? '');
        $students = $this->studentModel->getAll($search);

        $this->view('students/index', [
            'students' => $students,
            'search'   => $search,
            'success'  => $_GET['success'] ?? null,
        ]);
    }

    /**
     * نمایش فرم افزودن دانشجوی جدید
     * GET /students/create
     */
    public function create(): void
    {
        $this->view('students/create', [
            'errors' => [],
            'old'    => [],
        ]);
    }

    /**
     * ذخیره دانشجوی جدید در دیتابیس
     * POST /students/store
     */
    public function store(): void
    {
        $data   = $this->sanitize($_POST);
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->view('students/create', [
                'errors' => $errors,
                'old'    => $data,
            ]);
            return;
        }

        if ($this->studentModel->existsByEmailOrCode($data['email'], $data['student_code'])) {
            $errors[] = 'ایمیل یا کد دانشجویی قبلاً در سیستم ثبت شده است.';
            $this->view('students/create', [
                'errors' => $errors,
                'old'    => $data,
            ]);
            return;
        }

        $this->studentModel->create($data);
        $this->redirect('/students?success=created');
    }

    /**
     * نمایش فرم ویرایش دانشجو
     * GET /students/edit/{id}
     */
    public function edit(string $id): void
    {
        $student = $this->studentModel->find((int) $id);

        if (!$student) {
            $this->redirect('/students');
            return;
        }

        $this->view('students/edit', [
            'student' => $student,
            'errors'  => [],
        ]);
    }

    /**
     * بروزرسانی اطلاعات دانشجو
     * POST /students/update/{id}
     */
    public function update(string $id): void
    {
        $id   = (int) $id;
        $data = $this->sanitize($_POST);

        $student = $this->studentModel->find($id);
        if (!$student) {
            $this->redirect('/students');
            return;
        }

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->view('students/edit', [
                'student' => array_merge($student, $data),
                'errors'  => $errors,
            ]);
            return;
        }

        if ($this->studentModel->existsByEmailOrCode($data['email'], $data['student_code'], $id)) {
            $errors[] = 'ایمیل یا کد دانشجویی متعلق به دانشجوی دیگری است.';
            $this->view('students/edit', [
                'student' => array_merge($student, $data),
                'errors'  => $errors,
            ]);
            return;
        }

        $this->studentModel->update($id, $data);
        $this->redirect('/students?success=updated');
    }

    /**
     * حذف یک دانشجو
     * POST /students/delete/{id}
     */
    public function delete(string $id): void
    {
        $this->studentModel->delete((int) $id);
        $this->redirect('/students?success=deleted');
    }

    /**
     * پاک‌سازی ابتدایی ورودی‌های کاربر
     */
    private function sanitize(array $input): array
    {
        return [
            'full_name'    => trim(strip_tags($input['full_name'] ?? '')),
            'student_code' => trim(strip_tags($input['student_code'] ?? '')),
            'email'        => trim(strip_tags($input['email'] ?? '')),
            'major'        => trim(strip_tags($input['major'] ?? '')),
            'entry_year'   => trim(strip_tags($input['entry_year'] ?? '')),
        ];
    }

    /**
     * اعتبارسنجی داده‌های فرم دانشجو
     */
    private function validate(array $data): array
    {
        $errors = [];

        if ($data['full_name'] === '') {
            $errors[] = 'نام و نام خانوادگی الزامی است.';
        } elseif (mb_strlen($data['full_name']) < 3) {
            $errors[] = 'نام و نام خانوادگی باید حداقل ۳ کاراکتر باشد.';
        }

        if ($data['student_code'] === '') {
            $errors[] = 'کد دانشجویی الزامی است.';
        } elseif (!preg_match('/^[A-Za-z0-9]+$/', $data['student_code'])) {
            $errors[] = 'کد دانشجویی فقط می‌تواند شامل حروف و اعداد انگلیسی باشد.';
        }

        if ($data['email'] === '') {
            $errors[] = 'ایمیل الزامی است.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'فرمت ایمیل وارد شده صحیح نیست.';
        }

        if ($data['major'] === '') {
            $errors[] = 'رشته تحصیلی الزامی است.';
        }

        if ($data['entry_year'] === '') {
            $errors[] = 'سال ورود الزامی است.';
        } elseif (!ctype_digit($data['entry_year']) || (int) $data['entry_year'] < 1380 || (int) $data['entry_year'] > 1410) {
            $errors[] = 'سال ورود باید عددی معتبر (شمسی) باشد.';
        }

        return $errors;
    }
}
