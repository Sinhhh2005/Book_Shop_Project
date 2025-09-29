<?php 
require_once(__DIR__ . '/../../controllers/CheckoutController.php'); 
require_once(__DIR__ . '/../../controllers/UserController.php'); 

$checkout = new CheckoutController();
$checkout->processCheckout();

$userId = $_SESSION['user']['id']; 
$userController = new UserController(Database::getInstance()->getConnection());
$user = $userController->getUserProfile($userId); // Lấy thông tin người dùng

include("../header.php"); 
?>

<div class="container mt-5">
    <h2>Thanh toán</h2>
    <?php if (!empty($checkout->error)) : ?>
        <p class="alert alert-danger"><?= $checkout->error ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="customer_name" class="form-control" 
                value="<?= htmlspecialchars($user['username'] ?? '') ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" 
                value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" 
                value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ giao hàng</label>
            <input type="text" name="address" class="form-control" 
                value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" class="form-control"></textarea>
        </div>

        <h4>Chọn phương thức thanh toán</h4>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_method" value="COD" required>
            <label class="form-check-label">Thanh toán khi nhận hàng (COD)</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_method" value="Bank Transfer" required>
            <label class="form-check-label">Chuyển khoản ngân hàng</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_method" value="E-Wallet" required>
            <label class="form-check-label">Ví điện tử (Momo, ZaloPay, VNPay)</label>
        </div>

        <p class="fs-4 text-end"><strong>Tổng tiền: <?= number_format($checkout->totalPrice ?? 0, 0, ',', '.') ?> VND</strong></p>

        <button type="submit" class="btn btn-success">Xác nhận đặt hàng</button>
        <a href="/book_apps/Books_shop/controllers/cart.php" class="btn btn-secondary">Quay lại giỏ hàng</a>
    </form>
</div>

<?php include("../footer.php"); ?>
