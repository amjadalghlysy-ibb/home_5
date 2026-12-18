<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body { background-color: #f5f7fa; margin: 40px; }
        .dashboard { width: 320px; margin: auto; background: #222; color: #fff; padding: 20px; text-align: center; }
        .dashboard a { display: block; background: #4a76a8; color: #fff; text-decoration: none; padding: 12px; margin: 10px 0; }
        .dashboard a.logout { background: #666; margin-top: 25px; }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>لوحة التحكم</h2>
        <p>مرحباً: <?php echo $_SESSION["username"]; ?></p>
        <a href="add_product.php">إضافة منتج</a>
        <a href="manage_users.php">إدارة المستخدمين</a>
        <a href="products.php">عرض المنتجات</a>
        <a href="auth_page.php?logout=1" class="logout">تسجيل خروج</a>
    </div>
</body>
</html>