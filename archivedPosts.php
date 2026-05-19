<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";
$archivedRes = $dbConn->query("SELECT posts2.*, categories2.cat_name FROM posts2 JOIN categories2 ON posts2.cat_id = categories2.id WHERE deleted=1");

echo "<h2>الأخبار المحذوفة</h2>";
echo "<table><tr><th>العنوان</th><th>الفئة</th><th>التفاصيل</th><th>الصورة</th><th>استعادة</th></tr>";
while($row = $archivedRes->fetch_assoc()){
    echo "<tr>
        <td>".$row['title']."</td>
        <td>".$row['cat_name']."</td>
        <td>".$row['details']."</td>
        <td><img src='uploads2/".$row['post_image']."' width='80'></td>
        <td><a href='restorePost.php?id=".$row['id']."'>استعادة</a></td>
    </tr>";
}
echo "</table>";
?>
<link rel="stylesheet" href="style.css">