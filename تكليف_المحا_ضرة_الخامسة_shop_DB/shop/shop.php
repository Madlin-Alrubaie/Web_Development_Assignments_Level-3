<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>منتجات المحل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>منتجات المحل</h2>
    <p><a href="login.php?logout=1">تسجيل خروج</a></p>
    <table>
        <tr>
                <th>صورة المنتج</th>
                <th>المبلغ المتبقي</th>
                <th>كوبون الخصم</th>
                <th>سعر المنتج</th>
                <th>اسم المنتج</th>
        </tr>
        <?php for ($i = 0; $i < $count; $i++) { ?>
            <tr>
                <td>
                    <?php if ($products[$i]["image_path"] != "") { ?>
                        <img src="<?php echo $products[$i]["image_path"]; ?>" width="80">
                    <?php } else { echo "لا توجد صورة"; } ?>
                </td>
                <td><?php echo $products[$i]["remaining"]; ?></td>
                <td><?php echo $products[$i]["coupon"]; ?></td>
                <td><?php echo $products[$i]["price"]; ?></td>
                <td><?php echo $products[$i]["product_name"]; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
