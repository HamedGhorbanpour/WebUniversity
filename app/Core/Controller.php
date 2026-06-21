<?php

namespace App\Core;

/**
 * کلاس پایه برای تمام Controller ها
 * شامل متد کمکی برای رندر کردن View ها
 */
abstract class Controller
{
    /**
     * بارگذاری یک فایل View به همراه داده‌های آن
     *
     * @param string $view مسیر فایل ویو نسبت به پوشه Views (بدون پسوند .php)
     * @param array  $data داده‌هایی که باید در ویو در دسترس باشند
     */
    protected function view(string $view, array $data = []): void
    {
        // استخراج آرایه داده‌ها به متغیرهای جداگانه برای استفاده در ویو
        extract($data);

        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            die("فایل ویو یافت نشد: {$view}");
        }

        require __DIR__ . '/../Views/layouts/header.php';
        require $viewPath;
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    /**
     * هدایت (Redirect) به یک URL دیگر
     */
    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
