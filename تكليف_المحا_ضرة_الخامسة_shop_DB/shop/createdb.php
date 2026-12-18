<?php
include "db.php";

// جدول المستخدمين
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    user_type VARCHAR(20) NOT NULL
)");

// جدول المنتجات
$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    coupon INT NOT NULL,
    remaining INT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL
)");

// حساب المدير
$stmt = $pdo->query("SELECT user_id FROM users WHERE username = 'admin'");
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdo->exec("INSERT INTO users (username, password, user_type) VALUES ('admin', '1234', 'admin')");
}

// منتجات المثال الموجودة في التكليف
$stmt = $pdo->query("SELECT product_id FROM products");
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdo->exec("INSERT INTO products (product_name, price, coupon, remaining) VALUES
        ('عصير', 200, 100, 100),
        ('عنب', 500, 100, 400),
        ('تفاح', 200, 100, 100),
        ('جزر', 100, 100, 0)");
}

echo "<p>تم إنشاء قاعدة البيانات والجداول بنجاح.</p>";
echo '<a href="login.php">الانتقال إلى صفحة تسجيل الدخول</a>';
