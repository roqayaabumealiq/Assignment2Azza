<?php
session_start();
if(!isset($_SESSION['user2ID'])){
    header("Location: signin.php");
    exit;
}
include "connectDB.php";
include "navbar.php";
$postID = $_GET['id'];
$postRes = $dbConn->query("SELECT * FROM posts2 WHERE id='$postID'");
$postRow = $postRes->fetch_assoc();

$catList = $dbConn->query("SELECT * FROM categories2");

if(isset($_POST['updatePostBtn'])){
    $postTitle = $_POST['postTitle'];
    $postCatID = $_POST['postCatID'];
    $postDetails = $_POST['postDetails'];

    if($_FILES['postImage']['name'] != ""){
        $postImage = $_FILES['postImage']['name'];
        move_uploaded_file($_FILES['postImage']['tmp_name'], "uploads2/".$postImage);
        $dbConn->query("UPDATE posts2 SET title='$postTitle', cat_id='$postCatID', details='$postDetails', post_image='$postImage' WHERE id='$postID'");
    } else {
        $dbConn->query("UPDATE posts2 SET title='$postTitle', cat_id='$postCatID', details='$postDetails' WHERE id='$postID'");
    }
    header("Location: listPosts.php");
    exit;
}
?>
<link rel="stylesheet" href="style.css">
<h2>تعديل الخبر</h2>
<form method="POST" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="postTitle" value="<?php echo $postRow['title']; ?>" required>
    الفئة: 
    <select name="postCatID">
        <?php while($cat=$catList->fetch_assoc()){
            $sel = ($cat['id']==$postRow['cat_id']) ? "selected" : "";
            echo "<option value='".$cat['id']."' $sel>".$cat['cat_name']."</option>";
        } ?>
    </select>
    التفاصيل:<br>
    <textarea name="postDetails" rows="5" required><?php echo $postRow['details']; ?></textarea>
    صورة الخبر: <input type="file" name="postImage">
    <input type="submit" name="updatePostBtn" value="تحديث الخبر">
</form>