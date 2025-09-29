<?php
session_start();

require_once(__DIR__ . '/../../controllers/UserController.php');

// Kết nối database
$pdo = Database::getInstance()->getConnection();
if (!$pdo) {
    die("Lỗi: Không thể kết nối đến cơ sở dữ liệu.");
}

// Khởi tạo UserController
$userController = new UserController($pdo);

$userId = $_SESSION['user']['id']; // Lấy ID người dùng từ session
$userProfile = $userController->getUserProfile($userId);

// Kiểm tra nếu không lấy được thông tin người dùng
if (!$userProfile) {
    die("Lỗi: Không tìm thấy thông tin người dùng.");
}
// 📌 Xử lý cập nhật thông tin cá nhân nếu form gửi lên
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $address  = $_POST['address'] ?? '';

    $updateResult = $userController->updateUserProfile($userId, $username, $email, $phone, $address);

    if ($updateResult) {
        $_SESSION['success'] = "Cập nhật thông tin thành công!";
        header("Location: profile.php");
        exit;
    } else {
        $_SESSION['error'] = "Lỗi khi cập nhật thông tin.";
    }
}
// Lấy danh sách đơn hàng
$orders = $userController->getUserOrders($userId);
if (!is_array($orders)) {
    $orders = [];
}
?>

<?php include __DIR__ . '/../../views/header.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
    <link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_profile.css">
</head>
<body>
    <div class="profile-container">
        <!-- Tabs Điều Hướng -->
        <div class="profile-tabs">
            <div class="tab active" onclick="showTab('account')">THÔNG TIN TÀI KHOẢN</div>
            <div class="tab" onclick="showTab('orders')">DANH SÁCH ĐƠN HÀNG</div>
        </div>

        <!-- Form Thông Tin Tài Khoản -->
        <div id="account-info">
            <form action="profile.php" method="POST">
                <label for="username">Tên tài khoản:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($userProfile['username'], ENT_QUOTES, 'UTF-8'); ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($userProfile['email'], ENT_QUOTES, 'UTF-8'); ?>" required>

                <label for="phone">Số điện thoại:</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($userProfile['phone'], ENT_QUOTES, 'UTF-8'); ?>">

                <label for="address">Địa chỉ:</label>
                <input type="text" id="address" name="address" value="<?= htmlspecialchars($userProfile['address'], ENT_QUOTES, 'UTF-8'); ?>">

                <button type="submit" class="update-btn">Cập nhật tài khoản</button>

            </form>
        </div>

        <!-- Danh Sách Đơn Hàng -->
        <div id="order-list" style="display: none;">
            <?php if (!empty($orders)): ?>
                <table border="1">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Số lượng</th>
                            <th>Sản phẩm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                <td><?= number_format($order['total_price'], 0, ',', '.'); ?> VND</td>
                                <td><?= isset($order['status']) ? htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') : 'Chưa cập nhật'; ?></td>
                                <td>
                                    <?php
                                    $orderDetails = $userController->getOrderDetails($order['id']);
                                    $totalQuantity = array_sum(array_column($orderDetails, 'quantity'));
                                    echo $totalQuantity;
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $groupedProducts = [];
                                    foreach ($orderDetails as $detail) {
                                        $productId = $detail['product_id'];
                                        $productName = htmlspecialchars($detail['product_name'], ENT_QUOTES, 'UTF-8');
                                        $quantity = $detail['quantity'];

                                        // Gom nhóm sản phẩm theo tên
                                        if (isset($groupedProducts[$productId])) {
                                            $groupedProducts[$productId]['quantity'] += $quantity;
                                        } else {
                                            $groupedProducts[$productId] = ['name' => $productName, 'quantity' => $quantity];
                                        }
                                    }

                                    foreach ($groupedProducts as $product):
                                        echo "<p>{$product['name']} (x{$product['quantity']})</p>";
                                    endforeach;
                                    ?>

                                    <?php if ($order['status'] == 'Đã giao'): ?>
                                        <form method="POST" action="submit_order_review.php" style="margin-top: 10px;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <button type="submit">Nhận xét đơn hàng</button>
                                        </form>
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
    </div>

    <script>
        function showTab(tabName) {
            document.getElementById("account-info").style.display = (tabName === 'account') ? "block" : "none";
            document.getElementById("order-list").style.display = (tabName === 'orders') ? "block" : "none";

            let tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            document.querySelector(`.tab[onclick="showTab('${tabName}')"]`).classList.add('active');
        }
    </script>
</body>
</html>

<?php include __DIR__ . '/../../views/footer.php'; ?>
