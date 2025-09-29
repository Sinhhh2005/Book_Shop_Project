<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    die("Bạn chưa đăng nhập!");
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2>Lịch sử mua hàng</h2>
<table border="1">
    <tr>
        <th>Sản phẩm</th>
        <th>Đánh giá</th>
    </tr>
    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= htmlspecialchars($order['name']) ?></td>
        <td>
            <form method="POST" action="submit_review.php">
                <input type="hidden" name="product_id" value="<?= $order['product_id'] ?>">
                <select name="rating">
                    <option value="1">★☆☆☆☆</option>
                    <option value="2">★★☆☆☆</option>
                    <option value="3">★★★☆☆</option>
                    <option value="4">★★★★☆</option>
                    <option value="5">★★★★★</option>
                </select>
                <textarea name="comment" placeholder="Nhận xét"></textarea>
                <button type="submit">Gửi</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
