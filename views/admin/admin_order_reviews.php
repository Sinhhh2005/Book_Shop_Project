<?php
require_once __DIR__ . '/../../controllers/AdminController.php';

$adminController = new AdminController();
$reviews = $adminController->getAllOrderReviews();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đánh giá Đơn hàng</title>
</head>
<body>
<h2>Quản lý Đánh giá Đơn hàng</h2>
<div id="orderReviewsContainer">
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Đơn hàng</th>
                <th>Người dùng</th>
                <th>Nhận xét</th>
                <th>Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $review): ?>
            <tr>
                <td><?= $review['id'] ?></td>
                <td>#<?= $review['order_id'] ?></td>
                <td><?= htmlspecialchars($review['user_email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($review['review'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $review['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>