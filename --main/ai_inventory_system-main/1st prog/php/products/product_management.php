<?php
session_start();
require_once '../config/db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../index.html?error=Please login first');
    exit();
}

$role = $_SESSION['users_role'] ?? 'clerk';
$storeId = $_SESSION['store_id'] ?? 0;
$message = isset($_GET['message']) ? $_GET['message'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$cssPath = '../../css/style.css';

$products = [];
$query = "CALL `SpSelectProducts_Valenzuela`(?)";
$stmt = $connection->prepare($query);
$allStoreId = 0;
$stmt->bind_param('i', $allStoreId);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$stmt->close();

$reduceProducts = [];
$query = "CALL `SpSelectProducts_Valenzuela`(?)";
$stmt = $connection->prepare($query);
$filterStoreId = ($role === 'clerk') ? intval($storeId) : 0;
$stmt->bind_param('i', $filterStoreId);
$stmt->execute();
$reduceResult = $stmt->get_result();
if ($reduceResult) {
    while ($row = $reduceResult->fetch_assoc()) {
        $reduceProducts[] = $row;
    }
}
$stmt->close();

$connection->close();

include '../../html/product_management.html';
?>
