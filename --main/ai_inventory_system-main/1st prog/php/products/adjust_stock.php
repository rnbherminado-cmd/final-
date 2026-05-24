<?php
session_start();
require_once '../config/db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../index.html?error=Please login first');
    exit();
}

$role = $_SESSION['users_role'] ?? 'clerk';
$store_id = $_SESSION['store_id'] ?? 0;

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

if (!$product_id || !$action) {
    header('Location: product_management.php?error=Invalid request');
    exit();
}

$stmt = $connection->prepare("SELECT product_quantity, store_id FROM product WHERE product_id = ?");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($action !== 'delete') {
    if ($result->num_rows !== 1) {
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Product not found');
        exit();
    }
    $row = $result->fetch_assoc();
    $productStoreId = (int)$row['store_id'];
}

// Clerk can only modify products from their store
if ($role === 'clerk') {
    if (isset($productStoreId) && $productStoreId !== intval($store_id)) {
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Clerks can only modify products from their store');
        exit();
    }
}

if ($action === 'increase') {
    if ($quantity <= 0) {
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Please provide a valid quantity');
        exit();
    }
    
    $updateStmt = $connection->prepare("CALL SpUpdateProductStock_Orpaida(?, ?, ?)");
    $updateStmt->bind_param('isi', $product_id, $action, $quantity);
    if ($updateStmt->execute()) {
        $updateStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?message=Stock increased successfully');
        exit();
    } else {
        $updateStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Failed to update stock');
        exit();
    }

} elseif ($action === 'decrease') {
    if ($quantity <= 0) {
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Please provide a valid quantity');
        exit();
    }
    
    $updateStmt = $connection->prepare("CALL SpUpdateProductStock_Orpaida(?, ?, ?)");
    $updateStmt->bind_param('isi', $product_id, $action, $quantity);
    if ($updateStmt->execute()) {
        $updateStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?message=Stock decreased successfully');
        exit();
    } else {
        $updateStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Failed to update stock');
        exit();
    }

} elseif ($action === 'delete') {
    // Only owner can delete products
    if ($role !== 'owner') {
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Only the owner can delete products');
        exit();
    }
    
    $deleteStmt = $connection->prepare("CALL SpDeleteProduct_Santiago(?)");
    $deleteStmt->bind_param('i', $product_id);
    if ($deleteStmt->execute()) {
        $deleteStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?message=Product deleted successfully');
        exit();
    } else {
        $deleteStmt->close();
        $stmt->close();
        $connection->close();
        header('Location: product_management.php?error=Failed to delete product');
        exit();
    }
} else {
    $stmt->close();
    $connection->close();
    header('Location: product_management.php?error=Unknown action');
    exit();
}

?>
