<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>منصة إنشاء صفحات هبوط</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<h1>منصة إنشاء صفحات الهبوط</h1>
</header>
<main>
<p>أنشئ صفحات هبوط لمنتجاتك بسهولة وارسل الطلبات مباشرة لتلجرام!</p>
<div>
<a href="dashboard/login.php" class="btn">تسجيل الدخول</a>
<a href="dashboard/register.php" class="btn">إنشاء حساب</a>
</div>
</main>
<footer>
&copy; 2026 منصة إنشاء صفحات الهبوط
</footer>
</body>
</html>
