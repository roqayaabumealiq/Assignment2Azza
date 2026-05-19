<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";
$postID = $_GET['id'];

// حذف منطقي فقط
$dbConn->query("UPDATE posts2 SET deleted=1 WHERE id='$postID'");

header("Location: listPosts.php");
exit;
?>