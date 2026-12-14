<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $std_id = (int) ($_POST["std_id"] ?? 0);
    $age    = (int) ($_POST["age"] ?? 0);
    $name   = trim($_POST["name"] ?? "");

   
    $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    $type = "";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $info = getimagesize($_FILES["photo"]["tmp_name"]); 
        $type = $info["mime"] ?? "";
    }

  
    $check = $conn->query("SELECT std_id FROM students WHERE std_id = $std_id");

    if ($std_id <= 0 || $age <= 0 || $name == "") {
        $message = "أكمل جميع البيانات بشكل صحيح";
    } else if (!isset($types[$type])) {
        $message = "اختر صورة JPG أو PNG أو WEBP بحجم أقل من 2 ميجا";
    } else if (count($check->fetch_all()) > 0) {
        $message = "رقم الطالب مستخدم من قبل";
    } else {
      
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }
        $photo = $std_id . "_" . time() . "." . $types[$type];

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $photo)) {
            
            $safeName = $conn->real_escape_string($name);

            $sql = "INSERT INTO students (std_id, name, age, photo)
                    VALUES ($std_id, '$safeName', $age, '$photo')";

            if ($conn->query($sql)) {
                header("Location: students.php"); 
                exit;
            }
        } else {
            $message = "تعذر حفظ الصورة";
        }
    }
}


$result = $conn->query("SELECT * FROM students ORDER BY num ASC");
$students = $result->fetch_all(MYSQLI_ASSOC);
$count = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>بطاقات الطلاب</title>
    <style>
        body { font-family: Tahoma, sans-serif; max-width: 780px; margin: 30px auto; padding: 0 15px; background: #f4f6f8; }
        form { background: #fff; padding: 20px; border-radius: 10px; }
        input, button { width: 100%; box-sizing: border-box; padding: 10px; margin: 6px 0; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; }
        button { background: #2c3e50; color: #fff; cursor: pointer; }
        .error { color: #c5221f; font-weight: bold; }
        .cards { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 20px; }
        .card { background: #fff; width: 170px; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .card img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>

   
    <form method="POST" action="" enctype="multipart/form-data">
        <p class="error"><?php echo $message; ?></p>
        <input type="number" name="std_id" placeholder="رقم الطالب (ID)" min="1" required>
        <input type="text" name="name" placeholder="اسم الطالب" maxlength="100" required>
        <input type="number" name="age" placeholder="العمر" min="1" max="100" required>
        <label>صورة الطالب</label>
        <input type="file" name="photo" accept="image/*" required>
        <button type="submit">إضافة</button>
    </form>

    <div class="cards">
    <?php if ($count > 0) { for ($i = 0; $i < $count; $i++) { ?>
        <div class="card">
            <img src="uploads/<?php echo $students[$i]["photo"]; ?>" alt="صورة الطالب">
          
            <h3><?php echo htmlspecialchars($students[$i]["name"]); ?></h3>
            <p>الرقم: <?php echo $students[$i]["std_id"]; ?></p>
            <p>العمر: <?php echo $students[$i]["age"]; ?></p>
        </div>
    <?php } } else { ?>
        <p>لا يوجد طلاب بعد، أضف أول طالب.</p>
    <?php } ?>
    </div>

</body>
</html>
