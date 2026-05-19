<?php
include "connectDB.php";
if(isset($_POST['signupBtn'])){
    $fullName = $_POST['fullName'];
    $emailAddr = $_POST['emailAddr'];
    $passWord = password_hash($_POST['passWord'], PASSWORD_DEFAULT);

    $dbConn->query("INSERT INTO users2 (name,email,password) VALUES ('$fullName','$emailAddr','$passWord')");
    echo "<div class='alert alert-success'>تم إنشاء الحساب! <a href='signin.php'>تسجيل الدخول</a></div>";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-box">
        <h2>إنشاء حساب جديد</h2>
        <form method="POST">
            الاسم الكامل: <input type="text" name="fullName" required><br>
            البريد الإلكتروني: <input type="email" name="emailAddr" required><br>
            كلمة المرور: <input type="password" name="passWord" required><br>
            <input type="submit" name="signupBtn" value="سجل الآن">
        </form>
    </div>
</div>
</body>
</html>