<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

$eid = $_GET["edit_id"];
$stmtEdit = $pdo->query("SELECT * FROM products WHERE product_id = $eid");
$rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_val = $_POST["edit_id"];
    $product_name = $_POST["product_name"];
    $product_price = $_POST["product_price"];
    $discount_coupon = $_POST["discount_coupon"];
    $remaining_amount = $product_price - $discount_coupon;
    $image_path = $_POST["old_image"];

    if ($_FILES["product_image"]["name"] != "") {
        $image_name = $_FILES["product_image"]["name"];
        $tmp_name = $_FILES["product_image"]["tmp_name"];
        $image_path = "uploads/" . $image_name;
        move_uploaded_file($tmp_name, $image_path);
    }

    $updateSql = "UPDATE products
                  SET product_name = '$product_name',
                      product_price = $product_price,
                      discount_coupon = $discount_coupon,
                      remaining_amount = $remaining_amount,
                      product_image = '$image_path'
                  WHERE product_id = $id_val";
    $pdo->exec($updateSql);

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> تعديل المنتجات</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .box { width: 420px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        .box input { width: 92%; padding: 8px; margin: 8px 0; }
        .btn-upd { padding: 10px 25px; background-color: #137333; color: #fff; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3 style="text-align:center;"> تعديل المنتجات</h3>
        <form method="POST" action="edit_product.php?edit_id=<?php echo $rowEdit["product_id"]; ?>" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" value="<?php echo $rowEdit["product_id"]; ?>">
            <input type="hidden" name="old_image" value="<?php echo $rowEdit["product_image"]; ?>">

            <label>اسم المنتج:</label>
            <input type="text" name="product_name" value="<?php echo $rowEdit["product_name"]; ?>" required>

            <label>سعر المنتج:</label>
            <input type="number" step="0.01" id="price" name="product_price" value="<?php echo $rowEdit["product_price"]; ?>" oninput="calc()" required>

            <label>كوبون الخصم:</label>
            <input type="number" step="0.01" id="coupon" name="discount_coupon" value="<?php echo $rowEdit["discount_coupon"]; ?>" oninput="calc()" required>

            <label>المبلغ المتبقي:</label>
            <input type="number" step="0.01" id="remaining" name="remaining_amount" value="<?php echo $rowEdit["remaining_amount"]; ?>" readonly>

            <label>صورة المنتج :</label>
            <input type="file" name="product_image" accept="image/*">

            <br><br>
            <button type="submit" class="btn-upd">تحديث</button>
            <a href="products.php" style="margin-right:15px;">إلغاء</a>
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