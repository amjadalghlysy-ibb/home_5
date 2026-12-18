<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $account_type = $_POST["account_type"];

    if ($username != "" && $password != "") {
        $checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = '$username'");
        $foundUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($foundUser) {
            $msg = "اسم المستخدم مسجل مسبقاً";
        } else {
            $insertSql = "INSERT INTO users (username, password, account_type) VALUES ('$username', '$password', '$account_type')";
            if ($pdo->exec($insertSql) !== false) {
                $msg = "تم حفظ المستخدم بنجاح";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .box { width: 420px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        .box input, .box select { width: 92%; padding: 8px; margin: 8px 0; }
        .btn-save { padding: 10px 25px; background-color: #137333; color: #fff; border: none; cursor: pointer; }
        .msg { margin-top: 10px; font-weight: bold; color: #137333; }
    </style>
</head>
<body>
    <div class="box">
        <h3 style="text-align:center;">إدارة المستخدمين</h3>
        <form method="POST" action="manage_users.php">
            <label>اسم المستخدم:</label>
            <input type="text" name="username" required>

            <label>كلمة السر:</label>
            <input type="password" name="password" required>

            <label>نوع الحساب:</label>
            <select name="account_type">
                <option value="admin">admin</option>
                <option value="enduser">enduser</option>
            </select>

            <br><br>
            <button type="submit" class="btn-save">حفظ</button>
            <a href="dashboard.php" style="margin-right:15px;">العودة للوحة التحكم</a>
        </form>
        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>
    </div>
</body>
</html>