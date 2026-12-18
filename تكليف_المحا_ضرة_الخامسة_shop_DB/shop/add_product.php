<?php
include "check_admin.php";
include "db.php";
include "upload.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["product_name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $price - $coupon;
    $image = uploadImage();

    $pdo->exec("INSERT INTO products (product_name, price, coupon, remaining, image_path)
                VALUES ('$name', $price, $coupon, $remaining, '$image')");

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.min.js"></script>
    <script src="calc.js"></script>
</head>
<body>
    <div class="box">
        <h2>إضافة منتج</h2>
        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <input type="text" name="product_name" placeholder="اسم المنتج" required>
            <input type="number" name="price" id="price" placeholder="سعر المنتج" min="0" required>
            <input type="number" name="coupon" id="coupon" placeholder="كوبون الخصم" min="0" required>
            <input type="number" id="remaining" placeholder="المبلغ المتبقي" readonly>
            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/*">
            <button type="submit">حفظ</button>
        </form>
        <a href="dashboard.php">لوحة التحكم</a>
    </div>
</body>
</html>
