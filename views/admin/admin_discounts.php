<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/DiscountModel.php';

// Khởi tạo model khuyến mãi
$discountModel = new DiscountModel($pdo);
$discounts = $discountModel->getAllDiscounts();

// Xử lý thêm, sửa, xóa mã giảm giá
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['action'] == 'add') {
        $code = $_POST['code'];
        $discount = $_POST['discount'];
        $discountModel->addDiscount($code, $discount);
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $code = $_POST['code'];
        $discount = $_POST['discount'];
        $discountModel->updateDiscount($id, $code, $discount);
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $discountModel->deleteDiscount($id);
    }
    header("Location: admin_discounts.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Khuyến mãi</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body>
    <h2>Danh sách mã giảm giá</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Mã</th>
            <th>Giảm giá (%)</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($discounts as $discount): ?>
        <tr>
            <td><?= htmlspecialchars($discount['id']) ?></td>
            <td><?= htmlspecialchars($discount['code']) ?></td>
            <td><?= htmlspecialchars($discount['discount']) ?>%</td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $discount['id'] ?>">
                    <input type="text" name="code" value="<?= htmlspecialchars($discount['code']) ?>" required>
                    <input type="number" name="discount" value="<?= htmlspecialchars($discount['discount']) ?>" required>
                    <button type="submit" name="action" value="update">Cập nhật</button>
                </form>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $discount['id'] ?>">
                    <button type="submit" name="action" value="delete" onclick="return confirm('Bạn có chắc muốn xóa mã này?');">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Thêm mã giảm giá</h2>
    <form method="post">
        <input type="text" name="code" placeholder="Mã giảm giá" required>
        <input type="number" name="discount" placeholder="Phần trăm giảm" required>
        <button type="submit" name="action" value="add">Thêm</button>
    </form>
    <a href="admin.php" class="btn btn-primary" style="margin-bottom: 10px;">
    ⬅ Quay lại trang quản lý
    </a>
</body>
</html>
