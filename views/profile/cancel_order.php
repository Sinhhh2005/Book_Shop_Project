<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: /book_apps/Books_shop/views/auth/login.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user']['id'];

// Kiểm tra đơn hàng có thuộc về người dùng không và chưa xử lý
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'Chưa xử lý'");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<p class='alert alert-danger'>Đơn hàng không hợp lệ hoặc đã được xử lý!</p>";
    exit();
}

// Hủy đơn hàng
$stmt = $pdo->prepare("UPDATE orders SET status = 'Đã hủy' WHERE id = ?");
$stmt->execute([$order_id]);

header("Location: orders.php?cancel_success=1");
exit();
?>
