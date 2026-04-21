<?php
require "../config/db.php";

if(isset($_POST['id'])){
    $id = $_POST['id'];

    // جلب بيانات الصفحة
    $stmt = $conn->prepare("SELECT * FROM landing_pages WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $page = $result->fetch_assoc();

    if(!$page){
        die("هذه الصفحة غير موجودة.");
    }

    // بيانات اختبارية للصفحة
    $name     = "اختبار";
    $phone    = "0000000000";
    $province = "محافظة تجريبية";
    $district = "قضاء تجريبي";
    $area     = "منطقة تجريبية";

    $botToken = $page['telegram_token'];
    $chatID   = $page['telegram_chat'];

    $message  = "⚡ رسالة اختبار من صفحة: ".$page['title']."\n";
    $message .= "الاسم: $name\n";
    $message .= "رقم الهاتف: $phone\n";
    $message .= "المحافظة: $province\n";
    $message .= "القضاء: $district\n";
    $message .= "المنطقة: $area";

    // إرسال الرسالة للبوت باستخدام cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$botToken/sendMessage");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'chat_id' => $chatID,
        'text'    => $message
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // بعد الإرسال، العودة مباشرة للوحة التحكم
    header("Location: dashboard.php?test=success");
    exit;
} else {
    die("معرّف الصفحة غير محدد.");
}
?>