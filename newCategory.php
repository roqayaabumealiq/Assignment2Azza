<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";

if(isset($_POST['addCatBtn'])){
    $catTitle = $_POST['catTitle'];
    $dbConn->query("INSERT INTO categories2 (cat_name) VALUES ('$catTitle')");
    echo "<div class='alert alert-success'>تمت إضافة الفئة!</div>";
}
?>
<link rel="stylesheet" href="style.css">

<h2>إضافة فئة جديدة</h2>
<form method="POST">
    اسم الفئة: <input type="text" name="catTitle" required>
    <input type="submit" name="addCatBtn" value="أضف">
</form>