<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";
$catList = $dbConn->query("SELECT * FROM categories2");

if(isset($_POST['addPostBtn'])){
    $postTitle = $_POST['postTitle'];
    $postCatID = $_POST['postCatID'];
    $postDetails = $_POST['postDetails'];
    $postImage = $_FILES['postImage']['name'];
    $targetPath = "uploads2/".basename($postImage);
    move_uploaded_file($_FILES['postImage']['tmp_name'], $targetPath);
    $authorID = $_SESSION['user2ID'];

    $dbConn->query("INSERT INTO posts2 (title,cat_id,details,post_image,user_id) VALUES ('$postTitle','$postCatID','$postDetails','$postImage','$authorID')");
    echo "<div class='alert alert-success'>تم إضافة الخبر!</div>";
}
?>
<link rel="stylesheet" href="style.css">

<h2>إضافة خبر جديد</h2>
<form method="POST" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="postTitle" required>
    الفئة: 
    <select name="postCatID">
        <?php while($cat=$catList->fetch_assoc()){
            echo "<option value='".$cat['id']."'>".$cat['cat_name']."</option>";
        } ?>
    </select>
    التفاصيل:<br>
    <textarea name="postDetails" rows="5" required></textarea>
    صورة الخبر: <input type="file" name="postImage" required>
    <input type="submit" name="addPostBtn" value="أضف">
</form>