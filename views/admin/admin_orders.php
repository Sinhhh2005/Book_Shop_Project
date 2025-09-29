<?php
// Kiểm tra nếu biến $orders chưa được khởi tạo (trường hợp truy cập trực tiếp)
if (!isset($orders)) {
    require_once(__DIR__ . '/../../controllers/OrderController.php');
    $controller = new OrderController();
    $orders = $controller->getAllOrders();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
    <link rel="stylesheet" href="../../public/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Danh sách đơn hàng</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Địa chỉ</th>
            <th>Điện thoại</th>
            <th>Tổng tiền</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th>Phương thức thanh toán</th>
            <th>Ghi chú</th>
        </tr>
        <?php foreach ($orders as $order): ?>
        <tr id="order_<?= $order['id'] ?>">
            <td><?= htmlspecialchars($order['id']) ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= htmlspecialchars($order['address']) ?></td>
            <td><?= htmlspecialchars($order['phone']) ?></td>
            <td><?= number_format($order['total_price']) ?> VNĐ</td>
            <td><?= htmlspecialchars($order['created_at']) ?></td>
            <td>
                <select class="order-status" data-id="<?= $order['id'] ?>">
                    <?php foreach (["Đang xử lý", "Đang giao", "Đã giao"] as $status): ?>
                        <option value="<?= $status ?>" <?= ($order['status'] == $status) ? 'selected' : '' ?>>
                            <?= $status ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td><?= htmlspecialchars($order['payment_method'] ?? 'Không có') ?></td>
            <td><?= htmlspecialchars($order['note'] ?? 'Không có') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <script>
    $(document).ready(function() {
        $(".order-status").change(function() {
            var orderId = $(this).data("id");
            var newStatus = $(this).val();

            $.ajax({
                url: "../../controllers/OrderController.php?action=update_status",
                type: "POST",
                data: { order_id: orderId, status: newStatus },
                dataType: "json",
                success: function(response) {
                    alert(response.message);
                },
                error: function() {
                    alert("Lỗi kết nối đến máy chủ!");
                }
            });
        });
    });
    </script>
</body>
</html>
