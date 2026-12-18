<?php
include "check_admin.php";
include "db.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];
    $type = $_POST["user_type"];

    $stmt = $pdo->query("SELECT user_id FROM users WHERE username = '$user'");
    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        $msg = "اسم المستخدم موجود مسبقاً";
    } else {
        $pdo->exec("INSERT INTO users (username, password, user_type) VALUES ('$user', '$pass', '$type')");
        $msg = "تم حفظ المستخدم بنجاح";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>إدارة المستخدمين</h2>
        <form method="POST" action="users.php">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" required>
            <label>نوع الحساب</label>
            <select name="user_type" size="2" required>
                <option value="admin">admin</option>
                <option value="enduser" selected>enduser</option>
            </select>
            <button type="submit">حفظ</button>
        </form>
        <div class="msg"><?php echo $msg; ?></div>
        <a href="dashboard.php">لوحة التحكم</a>
    </div>
</body>
</html>
