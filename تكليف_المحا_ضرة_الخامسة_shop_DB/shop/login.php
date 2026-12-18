<?php
session_start();
include "db.php";

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    $stmt = $pdo->query("SELECT * FROM users WHERE username = '$user' AND password = '$pass'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION["username"] = $row["username"];
        $_SESSION["user_type"] = $row["user_type"];

        if ($row["user_type"] == "admin") {
            header("Location: dashboard.php");
        } else {
            header("Location: shop.php");
        }
        exit;
    } else {
        $msg = "اسم المستخدم أو كلمة السر غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>تسجيل الدخول</h2>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" required>
            <button type="submit">دخول</button>
        </form>
        <div class="msg"><?php echo $msg; ?></div>
    </div>
</body>
</html>
