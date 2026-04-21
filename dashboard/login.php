<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error='';

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$stmt=$conn->prepare("SELECT id,password FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$stmt->bind_result($id,$hash);

if($stmt->fetch() && password_verify($password,$hash)){
$_SESSION['user_id']=$id;
header("Location: index.php");
exit;
}else{
$error="بيانات تسجيل الدخول غير صحيحة";
}

$stmt->close();

}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>تسجيل الدخول</h1></header>
<main>
<form method="POST">
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<input type="text" name="username" placeholder="اسم المستخدم" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<button type="submit" name="login">دخول</button>
</form>
<a class="btn" href="register.php">إنشاء حساب</a>
</main>
</body>
</html>
