# سیستم مدیریت دانشجویان — PHP خام با معماری MVC

پروژه‌ای آماده برای ارائه دانشگاهی شامل عملیات کامل **CRUD** (ایجاد، نمایش، ویرایش، حذف) برای مدیریت دانشجویان، نوشته‌شده با **PHP خام** بدون فریم‌ورک، با رعایت کامل معماری **MVC**.

## ساختار پروژه

```
student-mvc/
│
├── app/
│   ├── Controllers/
│   │   └── StudentController.php   # منطق کنترل درخواست‌ها
│   ├── Models/
│   │   └── Student.php             # تعامل با دیتابیس (Query ها)
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   └── footer.php
│   │   └── students/
│   │       ├── index.php           # لیست دانشجویان
│   │       ├── create.php          # فرم افزودن
│   │       └── edit.php            # فرم ویرایش
│   └── Core/
│       ├── Database.php            # اتصال PDO (Singleton)
│       ├── Model.php                # کلاس پایه Model
│       ├── Controller.php           # کلاس پایه Controller
│       └── Router.php               # مسیریابی درخواست‌ها
│
├── config/
│   ├── database.php                # تنظیمات اتصال دیتابیس
│   └── autoload.php                # Autoloader کلاس‌ها (PSR-4 بدون Composer)
│
├── database/
│   └── schema.sql                  # اسکریپت ساخت دیتابیس + داده نمونه
│
└── public/
    ├── index.php                   # نقطه ورود اصلی (Front Controller)
    └── assets/css/style.css
```

## معماری MVC به‌کار رفته

| لایه | مسئولیت | فایل مربوطه |
|---|---|---|
| **Model** | ارتباط با دیتابیس، اعتبار داده‌ها در سطح دیتابیس | `app/Models/Student.php` |
| **View** | فقط نمایش HTML، بدون منطق برنامه | `app/Views/students/*.php` |
| **Controller** | دریافت ورودی کاربر، اعتبارسنجی، فراخوانی Model، ارسال داده به View | `app/Controllers/StudentController.php` |

درخواست‌ها از `public/index.php` وارد می‌شوند → توسط `Router` بر اساس URL و متد HTTP به Controller مناسب فرستاده می‌شوند → Controller از Model داده می‌گیرد → نتیجه به View پاس داده می‌شود.

## مراحل راه‌اندازی

### ۱. ساخت دیتابیس
فایل `database/schema.sql` را در MySQL اجرا کنید:
```bash
mysql -u root -p < database/schema.sql
```
یا کل محتوای فایل را در phpMyAdmin / Adminer کپی و اجرا کنید.

### ۲. تنظیم اتصال دیتابیس
فایل `config/database.php` را باز کرده و در صورت نیاز `username`، `password` را مطابق محیط خودتان تغییر دهید.

### ۳. اجرای پروژه
از پوشه `public` به‌عنوان ریشه (document root) استفاده کنید.

**با سرور توکار PHP** (ساده‌ترین روش برای تست):
```bash
cd public
php -S localhost:8000
```
سپس در مرورگر به آدرس زیر بروید:
```
http://localhost:8000/students
```

**با XAMPP/WAMP/Laragon:**
پروژه را داخل `htdocs` کپی کرده و `public` را به‌عنوان Document Root تنظیم کنید (یا با Virtual Host)، سپس آدرس `http://localhost/students` را باز کنید.

## مسیرهای (Routes) موجود

| متد | مسیر | عملکرد |
|---|---|---|
| GET | `/students` | نمایش لیست دانشجویان (با جستجو) |
| GET | `/students/create` | نمایش فرم افزودن |
| POST | `/students/store` | ذخیره دانشجوی جدید |
| GET | `/students/edit/{id}` | نمایش فرم ویرایش |
| POST | `/students/update/{id}` | بروزرسانی اطلاعات |
| POST | `/students/delete/{id}` | حذف دانشجو |

## ویژگی‌های امنیتی رعایت‌شده

- استفاده از **Prepared Statements** (PDO) در تمام Query ها برای جلوگیری از SQL Injection
- استفاده از `htmlspecialchars()` در View ها برای جلوگیری از XSS
- اعتبارسنجی کامل ورودی‌ها در سطح Controller (فرمت ایمیل، طول نام، یکتایی کد دانشجویی و ایمیل)
- جداسازی کامل تنظیمات حساس (اطلاعات دیتابیس) در `config/database.php`

## نکات برای توسعه بیشتر (اختیاری برای ارائه)

- افزودن صفحه‌بندی (Pagination) به لیست دانشجویان
- افزودن سیستم احراز هویت (Login/Logout) برای مدیر سیستم
- افزودن دسته‌بندی رشته‌ها به‌صورت جدول جدا (نرمال‌سازی دیتابیس)
- خروجی گرفتن از لیست دانشجویان به Excel یا PDF
