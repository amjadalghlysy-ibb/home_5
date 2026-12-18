<?php
include "db.php";
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    account_type VARCHAR(50) NOT NULL
)";
$pdo->exec($sqlUsersTable);
echo "<p>user ok</p>";

$sqlProductsTable = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    discount_coupon DECIMAL(10, 2) NOT NULL,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    product_image VARCHAR(255) NOT NULL
)";
$pdo->exec($sqlProductsTable);
echo "<p>montag ok</p>";
$checkStmt = $pdo->query("SELECT user_id FROM users WHERE username = 'amjad'");
$existingAdmin = $checkStmt->fetch(PDO::FETCH_ASSOC);

if (!$existingAdmin) {
    $pdo->exec("INSERT INTO users (username, password, account_type) VALUES ('amjad', '783566976', 'admin')");
    echo "<p>admin / 1234</p>";
}
?>