<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST["product_name"];
    $product_price = $_POST["product_price"];
    $discount_coupon = $_POST["discount_coupon"];
    $remaining_amount = $product_price - $discount_coupon;

    $image_name = $_FILES["product_image"]["name"];
    $tmp_name = $_FILES["product_image"]["tmp_name"];
    $image_path = "uploads/" . $image_name;
    move_uploaded_file($tmp_name, $image_path);

    if ($product_name != "" && $product_price != "") {
        $insertSql = "INSERT INTO products (product_name, product_price, discount_coupon, remaining_amount, product_image)
                      VALUES ('$product_name', $product_price, $discount_coupon, $remaining_amount, '$image_path')";
        if ($pdo->exec($insertSql) !== false) {
            header("Location: products.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> إضافة منتج</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .box { width: 420px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        .box input { width: 92%; padding: 8px; margin: 8px 0; }
        .btn-save { padding: 10px 25px; background-color: #137333; color: #fff; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3 style="text-align:center;"> إضافة منتج</h3>
        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <label>اسم المنتج:</label>
            <input type="text" name="product_name" required>

            <label>سعر المنتج:</label>
            <input type="number" step="0.01" id="price" name="product_price" oninput="calc()" required>

            <label>كوبون الخصم:</label>
            <input type="number" step="0.01" id="coupon" name="discount_coupon" value="0" oninput="calc()" required>

            <label>المبلغ المتبقي:</label>
            <input type="number" step="0.01" id="remaining" name="remaining_amount" readonly>

            <label>صورة المنتج:</label>
            <input type="file" name="product_image" accept="image/*" required>

            <br><br>
            <button type="submit" class="btn-save">حفظ</button>
            <a href="dashboard.php" style="margin-right:15px;">العودة للوحة التحكم</a>
        </form>
    </div>

    <script>
        function calc() {
            var p = parseFloat(document.getElementById("price").value) || 0;
            var c = parseFloat(document.getElementById("coupon").value) || 0;
            document.getElementById("remaining").value = p - c;
        }
    </script>
</body>
</html>