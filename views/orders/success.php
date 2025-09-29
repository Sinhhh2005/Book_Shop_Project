<?php 
session_start();
$order_id = $_SESSION['order_id'] ?? 'Không xác định';
include(__DIR__ . '/../header.php'); 
?>

<div class="container mt-5 text-center">
    <h2>Đặt hàng thành công!</h2>
    <p>Cảm ơn bạn đã mua hàng. Đơn hàng của bạn có mã: <strong>#<?= htmlspecialchars($_GET['order_id'] ?? 'Không xác định') ?></strong></p>
    <a href="/book_apps/Books_shop/" class="btn btn-primary">Quay về trang chủ</a>
</div>

<?php include(__DIR__ . '/../footer.php'); ?>
