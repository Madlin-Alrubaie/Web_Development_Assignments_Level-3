<?php
// رفع صورة المنتج (من خارج المحاضرات)
function uploadImage()
{
    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] != 0) {
        return "";
    }
    $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
        return "";
    }
    $path = "uploads/" . time() . "." . $ext;
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $path)) {
        return $path;
    }
    return "";
}
