<?php
session_start();
include "connectDB.php";
if(isset($_POST['signinBtn'])){
    $emailAddr = $_POST['emailAddr'];
    $passWord = $_POST['passWord'];

    $result = $dbConn->query("SELECT * FROM users2 WHERE email='$emailAddr'");
    if($result->num_rows > 0){
        $userRow = $result->fetch_assoc();
        if(password_verify($passWord, $userRow['password'])){
            $_SESSION['user2ID'] = $userRow['id'];
            $_SESSION['user2Name'] = $userRow['name'];
            header("Location: mainPanel.php");
            exit;
        } else { echo "كلمة المرور خاطئة"; }
    } else { echo "البريد غير موجود"; }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-box">
        <h2>تسجيل الدخول</h2>
        <form method="POST">
            البريد الإلكتروني: <input type="email" name="emailAddr" required><br>
            كلمة المرور: <input type="password" name="passWord" required><br>
            <input type="submit" name="signinBtn" value="دخول">
        </form>
    </div>
</div>
</body>
</html>