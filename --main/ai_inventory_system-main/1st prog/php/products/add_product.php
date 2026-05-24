<?php
session_start();
require_once '../config/db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../index.html?error=Please login first");
    exit();
}

if ($_SESSION['users_role'] !== 'owner') {
    header("Location: ../products/product_management.php?error=Only the owner can add products");
    exit();
}

$product_name = trim($_POST['product_name'] ?? '');
$product_quantity = isset($_POST['product_quantity']) ? intval($_POST['product_quantity']) : 0;
$store_id = $_SESSION['store_id'] ?? 0;

if (empty($product_name) || $product_quantity <= 0) {
    header("Location: ../products/product_management.php?error=Please provide a valid product name and quantity");
    exit();
}

$stmt = $connection->prepare("CALL SpAddProduct_Valenzuela(?, ?, ?)");
$stmt->bind_param("isi", $store_id, $product_name, $product_quantity);

if ($stmt->execute()) {
    header("Location: ../products/product_management.php?message=Product added successfully");
} else {
    header("Location: ../products/product_management.php?error=Failed to add product");
}
$stmt->close();
$connection->close();
exit();
