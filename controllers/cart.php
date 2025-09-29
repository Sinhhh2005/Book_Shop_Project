<?php
require_once(__DIR__ . '/CartController.php');
include(__DIR__ . '/../views/header.php');

// Kiểm tra tồn kho
$outOfStock = [];

foreach ($cartItems as $item) {
    if ($item['quantity'] > $item['stock']) {
        $outOfStock[$item['id']] = $item['stock'];
    }
}
?>

<div class="container mt-5">
    <h2>Giỏ hàng của bạn</h2>

    <?php if (!empty($cartItems)) : ?>
        <form method="post" action="../controllers/CartController.php">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item) : ?>
                        <tr>
                            <td><img src="../images/<?= htmlspecialchars($item['image']) ?>" width="80" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?> VND</td>
                            <td>
                                <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="form-control" style="width: 80px;">
                                <?php if (isset($outOfStock[$item['id']])) : ?>
                                    <p class="text-danger">Chỉ còn <?= $item['stock'] ?> sản phẩm!</p>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format($item['subtotal'], 0, ',', '.') ?> VND</td>
                            <td>
                                <a href="../controllers/CartController.php?action=remove&id=<?= $item['id'] ?>" class="btn btn-danger btn-sm">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p class="fs-4 text-end"><strong>Tổng tiền: <?= number_format($totalPrice, 0, ',', '.') ?> VND</strong></p>

            <div class="text-end">
                <button type="submit" name="update_cart" class="btn btn-primary">Cập nhật giỏ hàng</button>
                <a href="../controllers/CartController.php?action=clear" class="btn btn-warning">Xóa giỏ hàng</a>

                <?php if (isset($_SESSION['user']['id']) && !empty($_SESSION['user']['id'])) : ?>
                    <?php if (empty($outOfStock)) : ?>
                        <a href="../controllers/CartController.php?action=checkout" class="btn btn-success">Thanh toán</a>
                    <?php else : ?>
                        <p class="alert alert-danger mt-3">Có sản phẩm không đủ hàng. Vui lòng cập nhật giỏ hàng trước khi thanh toán.</p>
                    <?php endif; ?>
                <?php else : ?>
                    <a href="../views/auth/login.php" class="btn btn-danger">Đăng nhập để thanh toán</a>
                <?php endif; ?>
            </div>
        </form>
    <?php else : ?>
        <p class="alert alert-info">Giỏ hàng của bạn đang trống.</p>
    <?php endif; ?>
</div>

<?php include(__DIR__ . '/../views/footer.php'); ?>
