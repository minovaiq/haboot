<?php
require "config/db.php";

$slug = $_GET['slug'] ?? '';
$result = $conn->query("SELECT * FROM landing_pages WHERE slug='$slug'");
$page = $result->fetch_assoc();

if(!$page) die("هذه الصفحة غير موجودة.");

// --- زيادة عدد المشاهدات تلقائياً ---
$conn->query("UPDATE landing_pages SET views = views + 1 WHERE id = ".$page['id']);

// --- إرسال الطلب للبوت ---
if(isset($_POST['order'])){
    $name      = $_POST['name'];
    $phone     = $_POST['phone'];
    $province  = $_POST['province'];
    $district  = $_POST['district'];
    $area      = $_POST['area'];

    $botToken = $page['telegram_token'];
    $chatID   = $page['telegram_chat'];

    $message  = "طلب جديد من صفحة: ".$page['title']."\n";
    $message .= "الاسم: $name\n";
    $message .= "رقم الهاتف: $phone\n";
    $message .= "المحافظة: $province\n";
    $message .= "القضاء: $district\n";
    $message .= "المنطقة: $area";

    // إرسال الرسالة للبوت
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$botToken/sendMessage");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'chat_id' => $chatID,
        'text'    => $message
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);

    // حفظ الطلب في جدول orders
    $stmt = $conn->prepare("INSERT INTO orders (landing_id,name,phone,province,district,area) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss", $page['id'], $name, $phone, $province, $district, $area);
    $stmt->execute();

    $success = "تم إرسال طلبك للبوت بنجاح!";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title><?php echo $page['title']; ?></title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<h1>🌟 <?php echo $page['title']; ?></h1>
</header>

<section class="product">
<img src="uploads/<?php echo $page['image']; ?>" alt="">
<p><?php echo $page['description']; ?></p>
<p>السعر: <?php echo $page['price']; ?> $</p>

<form method="POST">
    <input type="text" name="name" placeholder="الاسم" required>
    <input type="text" name="phone" placeholder="رقم الهاتف" required>
    <input type="text" name="province" placeholder="المحافظة" required>
    <input type="text" name="district" placeholder="القضاء" required>
    <input type="text" name="area" placeholder="المنطقة" required>
    <button type="submit" name="order">اطلب الآن</button>
</form>

<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

<!-- تم إخفاء عدد المشاهدات وعدد الطلبات عن الزائر -->

</section>

<script src="js/script.js"></script>
</body>
</html>