<?php
session_start();
include "db.php";

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: auth_page.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username != "" && $password != "") {
        $loginStmt = $pdo->query("SELECT user_id, username, password, account_type FROM users WHERE username = '$username' AND password = '$password'");
        $userRow = $loginStmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow) {
            $_SESSION["username"] = $userRow["username"];
            $_SESSION["account_type"] = $userRow["account_type"];

            if ($userRow["account_type"] == "admin") {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: client_products.php");
                exit;
            }
        } else {
            $msg = "اسم المستخدم أو كلمة السر غير صحيحة";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول / أمجد مصلح الغليسي</title>
    <style>
        body { background-color: #f5f7fa; margin: 50px; }
        .box { width: 400px; margin: auto; background: #fff; padding: 25px; border: 1px solid #ccc; text-align: center; }
        .box input { width: 85%; padding: 9px; margin: 8px 0; }
        .btn-login { padding: 9px 20px; background-color: #2c3e50; color: #fff; border: none; cursor: pointer; }
        .msg { margin-top: 12px; color: #c5221f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>تسجيل الدخول</h2>
        <form method="POST" action="auth_page.php">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" required>
            <br><br>
            <button type="submit" class="btn-login">دخول</button>
        </form>
        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>
    </div>
</body>
</html>