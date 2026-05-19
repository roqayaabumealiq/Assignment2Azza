<?php
session_start();
if(!isset($_SESSION['user2ID'])){ header("Location: signin.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title> </title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container">
<h2>مرحبًا بك، <?php echo $_SESSION['user2Name']; ?></h2>
<div class="card" onclick="location.href='newCategory.php';">إضافة فئة</div>
<div class="card" onclick="location.href='listCategories.php';">عرض الفئات</div>
<div class="card" onclick="location.href='createPost.php';">إضافة خبر</div>
<div class="card" onclick="location.href='listPosts.php';">عرض الأخبار</div>
<div class="card" onclick="location.href='archivedPosts.php';">الأخبار المحذوفة</div>
</div>
</body>
</html>