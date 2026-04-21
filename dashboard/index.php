<?php
session_start();
if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>لوحة التحكم</h1></header>
<main>
<p>مرحباً بك في لوحة التحكم</p>
<a class="btn" href="../logout.php">تسجيل الخروج</a>
</main>
</body>
</html>
