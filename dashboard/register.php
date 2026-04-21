<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error='';
$success='';

if(isset($_POST['register'])){
$username=trim($_POST['username']);
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

if(empty($username)||empty($_POST['password'])){
$error="يرجى ملء جميع الحقول";
}else{

$stmt=$conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows>0){
$error="اسم المستخدم موجود";
}else{

$stmt=$conn->prepare("INSERT INTO users (username,password) VALUES (?,?)");
$stmt->bind_param("ss",$username,$password);

if($stmt->execute()){
$success="تم إنشاء الحساب بنجاح";
}else{
$error="حدث خطأ";
}

}

$stmt->close();

}
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>إنشاء حساب</h1></header>
<main>
<form method="POST">
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<?php if($success) echo "<div class='success'>$success</div>"; ?>
<input type="text" name="username" placeholder="اسم المستخدم" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<button type="submit" name="register">تسجيل</button>
</form>
<a class="btn" href="login.php">تسجيل الدخول</a>
</main>
</body>
</html>
