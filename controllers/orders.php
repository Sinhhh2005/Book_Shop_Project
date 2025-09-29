<?php
session_start();
require_once(__DIR__ . '/../../controllers/OrderController.php');

// Kiểm tra nếu người dùng chưa đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: /book_apps/Books_shop/views/auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$orderController = new OrderController();
$orders = $orderController->getUserOrders($user_id);

include(__DIR__ . '/../header.php'); 
?>

<div class="container mt-5">
    <h2>Danh sách đơn hàng của bạn</h2>
    
    <?php if (!empty($_SESSION['success'])) : ?>
        <p class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['error'])) : ?>
        <p class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <?php if (count($orders) > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order) : ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= $order['created_at'] ?></td>
                        <td><?= number_format($order['total_price'], 0, ',', '.') ?> VND</td>
                        <td><?= $order['status'] ?></td>
                        <td>
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-info btn-sm">Xem chi tiết</a>
                            <?php if ($order['status'] == 'Chờ xác nhận') : ?>
                                <a href="../../controllers/orders.php?action=cancel&id=<?= $order['id'] ?>" class="btn btn-danger btn-sm">Hủy đơn</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Bạn chưa có đơn hàng nào.</p>
    <?php endif; ?>
</div>

<?php include(__DIR__ . '/../footer.php'); ?>
