<?php
session_start();
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../models/OrderModel.php');

if (!isset($_SESSION['user'])) {
    header("Location: /book_apps/Books_shop/views/auth/login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: /book_apps/Books_shop/views/cart.php");
    exit();
}

$orderModel = new OrderModel($pdo);
$cartItems = [];
$totalPrice = 0;

// Lấy danh sách sản phẩm từ giỏ hàng
$ids = implode(",", array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($cartItems as &$item) {
    $item['quantity'] = $_SESSION['cart'][$item['id']];
    $item['subtotal'] = $item['price'] * $item['quantity'];
    $totalPrice += $item['subtotal'];
}

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $customer_name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $note = $_POST['note'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';

    $user_id = $_SESSION['user']['id'] ?? null;

    if ($customer_name && $phone && $address && $payment_method) {
        // Lưu đơn hàng vào database
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, address, note, payment_method, total_price, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$user_id, $customer_name, $phone, $address, $note, $payment_method, $totalPrice]);

        $orderId = $pdo->lastInsertId();

        // Lưu chi tiết đơn hàng
        foreach ($cartItems as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
        }

        // Xóa giỏ hàng sau khi đặt hàng
        unset($_SESSION['cart']);
        header("Location: /book_apps/Books_shop/views/orders/success.php?order_id=" . $orderId);
        exit();
    } else {
        $error = "Vui lòng điền đầy đủ thông tin!";
    }
}

include(__DIR__ . '/../views/orders/checkout.php');
