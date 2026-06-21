-- ساخت دیتابیس
CREATE DATABASE IF NOT EXISTS student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

-- ساخت جدول دانشجویان
CREATE TABLE IF NOT EXISTS students (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(150) NOT NULL,
    student_code  VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(150) NOT NULL UNIQUE,
    major         VARCHAR(150) NOT NULL,
    entry_year    SMALLINT     NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- داده‌های نمونه برای تست
INSERT INTO students (full_name, student_code, email, major, entry_year) VALUES
('علی محمدی', '9912345', 'ali.mohammadi@example.com', 'مهندسی کامپیوتر', 1399),
('سارا احمدی', '9912346', 'sara.ahmadi@example.com', 'مهندسی برق', 1400),
('رضا کریمی', '9912347', 'reza.karimi@example.com', 'علوم کامپیوتر', 1401);
