<?php
if (!isset($data['order']) || empty($data['order'])) {
    die("Lỗi: Đơn hàng không tồn tại!");
}

$order = $data['order'];
$items = $data['items'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="/book_apps/Books_shop/assets/styles.css">
</head>
<body>

    <h2>Chi tiết đơn hàng #<?= htmlspecialchars($order['id']) ?></h2>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($order['phone']) ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
    <p><strong>Ghi chú:</strong> <?= htmlspecialchars($order['note']) ?></p>
    <p><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
    <p><strong>Trạng thái:</strong> <?= htmlspecialchars($order['status']) ?></p>
    <p><strong>Tổng tiền:</strong> <?= number_format($order['total_price'], 0, ',', '.') ?> VNĐ</p>

    <h3>Sản phẩm trong đơn hàng</h3>
    <table border="1">
        <tr>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Tổng</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><img src="/book_apps/Books_shop/uploads/<?= htmlspecialchars($item['image']) ?>" width="50"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['quantity']) ?></td>
            <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
            <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="/book_apps/Books_shop/views/orders/order_tracking.php">Quay lại danh sách đơn hàng</a>

</body>
</html>
