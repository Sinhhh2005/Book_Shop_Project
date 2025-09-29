<?php
session_start();
require_once(__DIR__ . '/../../config/database.php');

if (!isset($_SESSION['user']['id'])) {
    die("Bạn chưa đăng nhập!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user']['id'];
    $order_id = $_POST['order_id'];
    $review = trim($_POST['review']);

    // Lấy kết nối PDO
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Kiểm tra xem đơn hàng đã có nhận xét chưa
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_reviews WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $reviewExists = $stmt->fetchColumn();

    if ($reviewExists) {
        // Cập nhật nhận xét nếu đã tồn tại
        $stmt = $pdo->prepare("UPDATE order_reviews SET review = ? WHERE order_id = ?");
        $stmt->execute([$review, $order_id]);
    } else {
        // Chèn nhận xét mới
        $stmt = $pdo->prepare("INSERT INTO order_reviews (user_id, order_id, review) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $order_id, $review]);
    }

    $_SESSION['success'] = "Cảm ơn bạn đã nhận xét!";
    header("Location: profile.php");
    exit;
}
?>
