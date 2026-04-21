<?php
require "../config/db.php";

$id = $_GET['id'] ?? null;
if(!$id) {
    die("صفحة غير موجودة.");
}

// جلب بيانات الصفحة
$result = $conn->query("SELECT * FROM landing_pages WHERE id='$id'");
$page = $result->fetch_assoc();
if(!$page) die("صفحة غير موجودة.");

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $price = $_POST['price'];
    $slug  = $_POST['slug'];
    $bot_token = $_POST['telegram_token'];
    $chat_id   = $_POST['telegram_chat'];

    // رفع صورة جديدة إذا تم اختيارها
    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        $tmp   = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/".$image);
    } else {
        $image = $page['image'];
    }

    $stmt = $conn->prepare("UPDATE landing_pages SET 
        title=?, description=?, image=?, price=?, slug=?, telegram_token=?, telegram_chat=? WHERE id=?");
    $stmt->bind_param("sssssssi", $title, $desc, $image, $price, $slug, $bot_token, $chat_id, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل صفحة هبوط</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f6f8; padding:20px; }
form { background:#fff; padding:20px; border-radius:10px; max-width:600px; margin:auto; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
input, textarea { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { background:#4b7bec; color:#fff; padding:10px 15px; border:none; border-radius:6px; cursor:pointer; }
button:hover { opacity:0.85; }
</style>
</head>
<body>
<h2 style="text-align:center;">تعديل صفحة هبوط</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?php echo $page['title']; ?>" placeholder="عنوان الصفحة" required>
    <textarea name="description" placeholder="وصف الصفحة" required><?php echo $page['description']; ?></textarea>
    <input type="file" name="image">
    <input type="number" step="0.01" name="price" value="<?php echo $page['price']; ?>" placeholder="سعر المنتج" required>
    <input type="text" name="slug" value="<?php echo $page['slug']; ?>" placeholder="رابط Slug" required>
    <input type="text" name="telegram_token" value="<?php echo $page['telegram_token']; ?>" placeholder="توكن بوت Telegram" required>
    <input type="text" name="telegram_chat" value="<?php echo $page['telegram_chat']; ?>" placeholder="Chat ID للبوت" required>
    <button type="submit" name="update">تحديث الصفحة</button>
</form>
</body>
</html>