<?php
require "../config/db.php";

// معالجة البحث
$search = $_GET['search'] ?? '';
$search_query = "";
if($search != ""){
    $search_query = "WHERE title LIKE '%$search%' OR slug LIKE '%$search%'";
}

// جلب الصفحات مع البحث
$pages = $conn->query("SELECT * FROM landing_pages $search_query ORDER BY id DESC");

// حساب عدد الصفحات
$total_pages = $conn->query("SELECT COUNT(*) as total FROM landing_pages")->fetch_assoc()['total'];
?>
<footer>
<a href="/privacy-policy.php">سياسة الخصوصية</a> |
<a href="/terms.php">الشروط والأحكام</a> |
<a href="/about.php">من نحن</a> |
<a href="/contact.php">اتصل بنا</a>
</footer>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم - 5STAR</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    background:#f0f2f7; 
    margin:0; 
    padding:0; 
}
header { 
    background: linear-gradient(135deg,#4b7bec,#3867d6); 
    color:#fff; 
    padding:25px 20px; 
    text-align:center; 
    font-size:28px; 
    font-weight:bold; 
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}
.container { 
    max-width:1300px; 
    margin:30px auto; 
    padding:0 20px; 
}
.add-button-container { 
    text-align:right; 
    margin-bottom:10px; 
}
a.button, button.button { 
    padding:10px 18px; 
    border-radius:8px; 
    text-decoration:none; 
    color:#fff; 
    margin:2px 2px; 
    display:inline-block; 
    font-size:14px; 
    border:none; 
    cursor:pointer; 
    transition:0.3s;
    font-weight:bold;
}
a.add { background: linear-gradient(90deg,#20bf6b,#2ecc71); }
a.add:hover { background: linear-gradient(90deg,#27ae60,#1abc9c); }
a.edit { background: linear-gradient(90deg,#f7b731,#f8c471); }
a.edit:hover { background: linear-gradient(90deg,#f6b93b,#f39c12); }
a.delete { background: linear-gradient(90deg,#eb3b5a,#e74c3c); }
a.delete:hover { background: linear-gradient(90deg,#c23616,#d63031); }
button.test { background: linear-gradient(90deg,#3867d6,#2980b9); }
button.test:hover { background: linear-gradient(90deg,#2e64c5,#1f618d); }
a.view { background: linear-gradient(90deg,#9b59b6,#8e44ad); }
a.view:hover { background: linear-gradient(90deg,#8e44ad,#7d3c98); }

.search-container { 
    margin-bottom: 15px; 
    display:flex; 
    justify-content:space-between; 
    align-items:center; 
    flex-wrap: wrap;
}
.search-container form input[type="text"] { 
    padding:8px 12px; 
    border-radius:6px; 
    border:1px solid #ccc; 
    width:250px; 
    margin-bottom:5px;
}
.search-container .total-pages { 
    font-weight:bold; 
    color:#555; 
    margin-bottom:5px;
}

table { 
    width:100%; 
    border-collapse:collapse; 
    background:#fff; 
    border-radius:12px; 
    overflow:hidden; 
    box-shadow:0 8px 20px rgba(0,0,0,0.1); 
}
table th, table td { 
    padding:14px 16px; 
    text-align:center; 
    vertical-align: middle;
}
table th { 
    background:#4b7bec; 
    color:#fff; 
    font-weight:600; 
    text-transform: uppercase;
    font-size:14px;
}
table tr:nth-child(even){ background:#f9f9f9; }
table tr:hover { background:#e8f0fe; }
td form { display:inline; }
td img { width:60px; height:60px; object-fit:cover; border-radius:8px; }
.page-stats { 
    background:#20bf6b; 
    color:#fff; 
    padding:4px 10px; 
    border-radius:6px; 
    font-weight:bold; 
    display:inline-block;
    font-size:13px;
}

@media screen and (max-width:1024px){
    table th, table td { font-size:13px; padding:10px 8px; }
    a.button, button.button { padding:7px 12px; font-size:12px; }
    .search-container form input[type="text"] { width:150px; }
}
@media screen and (max-width:768px){
    .container { padding:10px; }
    .add-button-container { text-align:center; margin-bottom:15px; }
    table { font-size:12px; }
    .search-container { flex-direction:column; align-items:flex-start; }
}
</style>
</head>
<body>
<header>لوحة التحكم - 5STAR</header>
<div class="container">

<div class="add-button-container">
<a href="add_landing.php" class="button add">➕ إنشاء صفحة هبوط جديدة</a>
</div>

<div class="search-container">
<form method="GET">
<input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="ابحث باسم الصفحة أو الـSlug">
<button type="submit" class="button edit">🔍 بحث</button>
</form>
<div class="total-pages">عدد الصفحات: <?php echo $total_pages; ?></div>
</div>

<table>
<tr>
<th>الصورة</th>
<th>الاسم</th>
<th>Slug</th>
<th>السعر</th>
<th>المشاهدات</th>
<th>الطلبات</th>
<th>إجراءات</th>
</tr>
<?php while($row = $pages->fetch_assoc()): ?>
<?php
// جلب عدد الطلبات لكل صفحة
$orders_count = $conn->query("SELECT COUNT(*) as total FROM orders WHERE landing_id=".$row['id'])->fetch_assoc()['total'];
?>
<tr>
<td>
<?php if($row['image']): ?>
<img src="../uploads/<?php echo $row['image']; ?>" alt="صورة المنتج">
<?php else: ?>
<img src="../assets/images/no-image.png" alt="بدون صورة">
<?php endif; ?>
</td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['slug']; ?></td>
<td><?php echo $row['price']; ?> $</td>
<td><span class="page-stats"><?php echo $row['views'] ?? 0; ?></span></td>
<td><span class="page-stats"><?php echo $orders_count; ?></span></td>
<td>
<a href="edit_landing.php?id=<?php echo $row['id']; ?>" class="button edit">✏ تعديل</a>
<a href="delete_landing.php?id=<?php echo $row['id']; ?>" class="button delete" onclick="return confirm('هل تريد الحذف؟')">🗑 حذف</a>
<form method="POST" action="test_send.php" style="display:inline;">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button type="submit" class="button test">⚡ اختبار</button>
</form>
<a href="../landing.php?slug=<?php echo $row['slug']; ?>" target="_blank" class="button view">👁 عرض الصفحة</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>