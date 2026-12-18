<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

// الحذف
if (isset($_GET["delete_id"])) {
    $del_id = $_GET["delete_id"];
    $delSql = "DELETE FROM products WHERE product_id = $del_id";
    $pdo->exec($delSql);
    header("Location: products.php");
    exit;
}

$sql = "SELECT * FROM products ORDER BY product_id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .top { text-align: center; margin-bottom: 20px; }
        .grid { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .card { width: 240px; background: #fff; border: 1px solid #ccc; padding: 12px; text-align: center; }
        .card img { width: 100%; height: 140px; object-fit: cover; margin-bottom: 10px; }
        .item { background: #4a76a8; color: #fff; padding: 6px; margin: 5px 0; }
        .actions { margin-top: 12px; display: flex; justify-content: space-around; }
        .btn-edit { background: #f1c40f; color: #000; padding: 6px 18px; text-decoration: none; font-weight: bold; }
        .btn-del { background: #c5221f; color: #fff; padding: 6px 18px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="top">
        <h2> المنتجات</h2>
        <a href="dashboard.php">لوحة التحكم</a> |
        <a href="add_product.php">إضافة منتج جديد</a>
    </div>

    <div class="grid">
        <?php if ($count > 0) {
            for ($i = 0; $i < $count; $i++) {
                $p_id = $products[$i]["product_id"];
                $p_name = $products[$i]["product_name"];
                $p_price = $products[$i]["product_price"];
                $p_coupon = $products[$i]["discount_coupon"];
                $p_rem = $products[$i]["remaining_amount"];
                $p_img = $products[$i]["product_image"];
        ?>
            <div class="card">
                <img src="<?php echo $p_img; ?>" alt="صورة المنتج">
                <div class="item">اسم المنتج: <?php echo $p_name; ?></div>
                <div class="item">سعر المنتج: <?php echo $p_price; ?></div>
                <div class="item">كوبون الخصم: <?php echo $p_coupon; ?></div>
                <div class="item">المبلغ المتبقي: <?php echo $p_rem; ?></div>
                <div class="actions">
                    <a class="btn-edit" href="edit_product.php?edit_id=<?php echo $p_id; ?>">تعديل</a>
                    <a class="btn-del" href="products.php?delete_id=<?php echo $p_id; ?>">حذف</a>
                </div>
            </div>
        <?php } } else { ?>
            <p>لا توجد منتجات مضافة حالياً.</p>
        <?php } ?>
    </div>
</body>
</html>