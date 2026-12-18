<?php
include "check_admin.php";
include "db.php";
include "upload.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["product_id"];
    $name = $_POST["product_name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $price - $coupon;
    $image = uploadImage();

    $pdo->exec("UPDATE products
                SET product_name = '$name', price = $price, coupon = $coupon, remaining = $remaining
                WHERE product_id = $id");

    // نغير الصورة فقط إذا تم اختيار صورة جديدة
    if ($image != "") {
        $pdo->exec("UPDATE products SET image_path = '$image' WHERE product_id = $id");
    }

    header("Location: products.php");
    exit;
}

if (!isset($_GET["edit_id"])) {
    header("Location: products.php");
    exit;
}
$id = $_GET["edit_id"];
$stmt = $pdo->query("SELECT * FROM products WHERE product_id = $id");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.min.js"></script>
    <script src="calc.js"></script>
</head>
<body>
    <div class="box">
        <h2>تعديل المنتج</h2>
        <form method="POST" action="edit_product.php" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?php echo $row["product_id"]; ?>">
            <input type="text" name="product_name" placeholder="اسم المنتج" value="<?php echo $row["product_name"]; ?>" required>
            <input type="number" name="price" id="price" placeholder="سعر المنتج" min="0" value="<?php echo $row["price"]; ?>" required>
            <input type="number" name="coupon" id="coupon" placeholder="كوبون الخصم" min="0" value="<?php echo $row["coupon"]; ?>" required>
            <input type="number" id="remaining" placeholder="المبلغ المتبقي" value="<?php echo $row["remaining"]; ?>" readonly>
            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/*">
            <button type="submit">تحديث</button>
        </form>
        <a href="dashboard.php">لوحة التحكم</a>
    </div>
</body>
</html>
