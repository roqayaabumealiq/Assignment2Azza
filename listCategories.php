<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";

$catResult = $dbConn->query("SELECT * FROM categories2");

echo "<h2>جميع الفئات</h2>";
echo "<table><tr><th>ID</th><th>اسم الفئة</th></tr>";
while($row = $catResult->fetch_assoc()){
    echo "<tr><td>".$row['id']."</td><td>".$row['cat_name']."</td></tr>";
}
echo "</table>";
?>
<link rel="stylesheet" href="style.css">

