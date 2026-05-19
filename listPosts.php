<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";
$postResult = $dbConn->query("SELECT posts2.*, categories2.cat_name FROM posts2 JOIN categories2 ON posts2.cat_id = categories2.id WHERE deleted=0");

echo "<h2>جميع الأخبار</h2>";
echo "<table><tr><th>العنوان</th><th>الفئة</th><th>التفاصيل</th><th>الصورة</th><th>تعديل</th><th>حذف</th></tr>";
while($row = $postResult->fetch_assoc()){
    echo "<tr>
        <td>".$row['title']."</td>
        <td>".$row['cat_name']."</td>
        <td>".$row['details']."</td>
        <td><img src='uploads2/".$row['post_image']."' width='80'></td>
        <td><a href='updatePost.php?id=".$row['id']."'>تعديل</a></td>
        <td><a href='removePost.php?id=".$row['id']."'>حذف</a></td>
    </tr>";
}
echo "</table>";
?>
<link rel="stylesheet" href="style.css">