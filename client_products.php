<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY product_id ASC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>المنتجات المتوفرة</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .top-bar { width: 80%; margin: 0 auto 20px auto; text-align: left; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #2c3e50; color: #fff; }
        img { width: 70px; height: 70px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="top-bar">
        مرحباً: <strong><?php echo $_SESSION["username"]; ?></strong> |
        <a href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>

    <h2 style="text-align:center;">المنتجات الموجوده</h2>

    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <th>صورة المنتج</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) {
                for ($i = 0; $i < $count; $i++) { ?>
                <tr>
                    <td><?php echo $products[$i]["product_name"]; ?></td>
                    <td><?php echo $products[$i]["product_price"]; ?></td>
                    <td><?php echo $products[$i]["discount_coupon"]; ?></td>
                    <td><?php echo $products[$i]["remaining_amount"]; ?></td>
                    <td><img src="<?php echo $products[$i]["product_image"]; ?>" alt="صورة المنتج"></td>
                </tr>
            <?php } } else { ?>
                <tr>
                    <td colspan="5">لا توجد منتجات حالياً</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>