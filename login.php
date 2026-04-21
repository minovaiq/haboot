<?php
// login.php
session_start();
require "config/db.php"; // تأكد أن هذا الملف يحتوي على الاتصال بقاعدة البيانات

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        $error = "يرجى إدخال البريد الإلكتروني وكلمة المرور.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();
            if(password_verify($password, $hashed_password)){
                $_SESSION['user_id'] = $user_id;
                header("Location: dashboard/index.php");
                exit;
            } else {
                $error = "كلمة المرور غير صحيحة.";
            }
        } else {
            $error = "البريد الإلكتروني غير مسجل.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة صفحات الهبوط</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Inter', sans-serif; background:#f9fafb; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .login-container { background:white; padding:40px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); width:100%; max-width:400px; text-align:center; }
        h2 { color:#1e40af; margin-bottom:20px; }
        input[type="email"], input[type="password"] { width:100%; padding:12px 15px; margin:10px 0; border:1px solid #d1d5db; border-radius:8px; font-size:1rem; transition:0.3s; }
        input[type="email"]:focus, input[type="password"]:focus { border-color:#2563eb; outline:none; box-shadow:0 0 5px rgba(37,99,235,0.3); }
        button { background:#1e40af; color:white; padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-weight:600; transition:0.3s; width:100%; margin-top:10px; }
        button:hover { background:#2563eb; transform:scale(1.05); }
        .error { color:#dc2626; margin:10px 0; font-size:0.95rem; }
        .links { margin-top:15px; font-size:0.9rem; }
        .links a { color:#1e40af; text-decoration:none; margin:0 5px; }
        .links a:hover { text-decoration:underline; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>تسجيل الدخول</h2>

    <?php if($error) echo '<div class="error">'.$error.'</div>'; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">تسجيل الدخول</button>
    </form>

    <div class="links">
        <a href="register.php">إنشاء حساب جديد</a> | 
        <a href="forgot.php">نسيت كلمة المرور؟</a>
    </div>
</div>

</body>
</html>