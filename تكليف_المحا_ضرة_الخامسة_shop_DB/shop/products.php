<?php
include "check_admin.php";
include "db.php";

if (isset($_GET["delete_id"])) {
    $id = $_GET["delete_id"];
    $pdo->exec("DELETE FROM products WHERE product_id = $id");
    header("Location: products.php");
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
    <title>واجهة المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>واجهة المنتجات</h2>
    <p><a href="dashboard.php">لوحة التحكم</a></p>
    <table>
        <tr>
                <th>صورة المنتج</th>
                <th>المبلغ المتبقي</th>
                <th>كوبون الخصم</th>
                <th>سعر المنتج</th>
                <th>اسم المنتج</th>
                <th>الإجراءات</th>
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
                <td>
                    <a href="edit_product.php?edit_id=<?php echo $products[$i]["product_id"]; ?>">تعديل</a>
                    <a class="del" href="products.php?delete_id=<?php echo $products[$i]["product_id"]; ?>">حذف</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
