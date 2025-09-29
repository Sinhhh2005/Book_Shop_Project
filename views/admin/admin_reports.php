<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/OrderModel.php';
require_once '../../models/AdminModel.php';


// Lấy kết nối từ Database singleton
$db = Database::getInstance();
$pdo = $db->getConnection();

$adminModel = new AdminModel($pdo);

// Khởi tạo model đơn hàng
$orderModel = new OrderModel($pdo);
$totalRevenue = $orderModel->getTotalRevenue();
$orderCount = $orderModel->getOrderCount();
$statusCounts = $orderModel->getOrdersByStatus();
$totalRevenue = $orderModel->getTotalRevenue();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo thống kê</title>
</head>
<body>
    <h2>Báo cáo Thống kê</h2>

    <div>
        <h3>📊 Tổng quan</h3>
        <p><strong>Doanh thu:</strong> <?= number_format($totalRevenue) ?> VNĐ</p>
        <p><strong>Tổng số đơn hàng:</strong> <?= $orderCount ?> đơn</p>
    </div>

    <div>
        <h3>📌 Trạng thái đơn hàng</h3>
        <table border="1">
            <tr>
                <th>Trạng thái</th>
                <th>Số lượng</th>
            </tr>
            <?php foreach ($statusCounts as $status => $count): ?>
                <tr>
                    <td><?= htmlspecialchars($status) ?></td>
                    <td><?= $count ?> đơn</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
