<?php
require "../config/db.php";

$id = $_GET['id'] ?? null;
if(!$id) {
    die("صفحة غير موجودة.");
}

// جلب بيانات الصفحة للتحقق وحذف الصورة إذا موجودة
$result = $conn->query("SELECT * FROM landing_pages WHERE id='$id'");
$page = $result->fetch_assoc();
if(!$page) die("الصفحة غير موجودة.");

// حذف الصورة المرفوعة من السيرفر إذا كانت موجودة
if(!empty($page['image']) && file_exists("../uploads/".$page['image'])){
    unlink("../uploads/".$page['image']);
}

// حذف الصفحة من قاعدة البيانات
$conn->query("DELETE FROM landing_pages WHERE id='$id'");

// إعادة التوجيه للوحة التحكم
header("Location: dashboard.php");
exit;
?>