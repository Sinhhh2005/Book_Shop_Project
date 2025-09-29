<?php
session_start();
require_once(__DIR__ . '/../../config/database.php');

if (!isset($_SESSION['user']['id'])) {
    die("Bạn chưa đăng nhập!");
}

// Lấy order_id từ form
$order_id = $_POST['order_id'];

?>
<?php include __DIR__ . '/../../views/header.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhận xét đơn hàng</title>
</head>
<body>
    <h2>Nhận xét đơn hàng #<?= htmlspecialchars($order_id, ENT_QUOTES, 'UTF-8'); ?></h2>
    <form action="process_order_review.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order_id; ?>">
        <textarea name="review" placeholder="Nhập nhận xét về đơn hàng của bạn..." required></textarea>
        <button type="submit">Gửi nhận xét</button>
    </form>
</body>
</html>
<?php include __DIR__ . '/../../views/footer.php'; ?>