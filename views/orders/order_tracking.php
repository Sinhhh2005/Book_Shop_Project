<?php
session_start();
require_once(__DIR__ . '/../../config/database.php');

$user_id = $_SESSION['user']['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

include(__DIR__ . '/../header.php'); 
?>

<div class="container mt-5">
    <h2>Lịch sử đơn hàng</h2>
    
    <?php if (empty($orders)) : ?>
        <p>Bạn chưa có đơn hàng nào.</p>
    <?php else : ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order) : ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($order['created_at'])) ?></td>
                        <td><?= number_format($order['total_price'], 0, ',', '.') ?> VND</td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($order['status']) ?></span></td>
                        <td><a href="order_details.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">Xem</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include(__DIR__ . '/../footer.php'); ?>
