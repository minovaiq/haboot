<?php
require "../config/db.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $slug = $_POST['slug'];
    $telegram_token = $_POST['telegram_token'];
    $telegram_chat = $_POST['telegram_chat'];

    $image = "";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image);
    }

    // تحقق من وجود slug مسبقًا
    $check = $conn->prepare("SELECT id FROM landing_pages WHERE slug=?");
    $check->bind_param("s", $slug);
    $check->execute();
    $check->store_result();
    if($check->num_rows > 0){
        die("عذرًا، رابط الصفحة (Slug) موجود مسبقًا. الرجاء تغييره.");
    }

    // إدخال الصفحة الجديدة
    $stmt = $conn->prepare("INSERT INTO landing_pages 
    (title,description,image,price,slug,telegram_token,telegram_chat)
    VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssss",$title,$description,$image,$price,$slug,$telegram_token,$telegram_chat);
    $stmt->execute();

    // بعد الإنشاء، إعادة التوجيه مباشرة للوحة التحكم
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إنشاء صفحة هبوط</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f2f7;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 700px;
    margin: 50px auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    color: #333;
}
label {
    font-weight: 600;
    display: block;
    margin-top: 20px;
    color: #555;
}
input[type="text"], input[type="number"], input[type="file"], textarea {
    width: 100%;
    padding: 14px;
    margin-top: 8px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: 0.3s;
}
input[type="text"]:focus, input[type="number"]:focus, textarea:focus {
    border-color: #4b7bec;
    outline: none;
    box-shadow: 0 0 8px rgba(75,123,236,0.2);
}
textarea {
    resize: none;
    height: 120px;
}
.note {
    font-size: 12px;
    color: #888;
    margin-top: 5px;
}
button {
    width: 100%;
    padding: 16px;
    margin-top: 30px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(90deg, #4b7bec, #3867d6);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(90deg, #3867d6, #4b7bec);
}
@media screen and (max-width: 768px){
    .container { padding: 20px; margin: 20px; }
    h2 { font-size: 24px; }
    input, textarea { padding: 12px; }
    button { padding: 14px; font-size: 15px; }
}
</style>
</head>
<body>
<div class="container">
<h2>إنشاء صفحة هبوط جديدة</h2>
<form method="POST" enctype="multipart/form-data">
    <label>عنوان الصفحة</label>
    <input type="text" name="title" required>

    <label>وصف الصفحة</label>
    <textarea name="description" required></textarea>

    <label>صورة المنتج</label>
    <input type="file" name="image">

    <label>سعر المنتج</label>
    <input type="number" name="price" required>

    <label>رابط الصفحة (Slug)</label>
    <input type="text" name="slug" placeholder="مثال: my-product" required>
    <div class="note">هذا هو الرابط الذي يظهر في صفحة الهبوط، ويجب أن يكون فريدًا.</div>

    <label>توكن بوت Telegram</label>
    <input type="text" name="telegram_token">

    <label>Chat ID للبوت</label>
    <input type="text" name="telegram_chat">

    <button type="submit">إنشاء صفحة</button>
</form>
</div>
</body>
</html>