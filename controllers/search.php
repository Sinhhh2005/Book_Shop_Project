<?php
require_once '../config/database.php'; // Kết nối database
error_log(print_r($_SESSION, true));

session_start(); // Bắt đầu session để lấy thông tin người dùng

$userId = $_SESSION['user']['id'] ?? null; // Lấy ID người dùng nếu đã đăng nhập
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

error_log("User ID: " . ($userId ?? 'NULL')); // Kiểm tra User ID
error_log("Keyword: " . $keyword); // Kiểm tra Keyword

$results = [];

if (!empty($keyword)) {
    try {
        // 1️⃣ Truy vấn sản phẩm
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :keyword OR description LIKE :keyword");
        $stmt->execute(['keyword' => "%$keyword%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2️⃣ Lưu lịch sử tìm kiếm (nếu có user_id)
        if ($userId) {
            $insertStmt = $pdo->prepare("INSERT INTO search_history (user_id, keyword, created_at) VALUES (:user_id, :keyword, NOW())");
            $insertStmt->execute([
                'user_id' => $userId,
                'keyword' => $keyword
            ]);
            error_log("Đã lưu lịch sử: " . $keyword); // Kiểm tra nếu INSERT thành công
        } else {
            error_log("Không lưu được lịch sử: User ID NULL");
        }
    } catch (PDOException $e) {
        error_log("Lỗi lưu lịch sử tìm kiếm: " . $e->getMessage());
    }
}



// Trả về kết quả dưới dạng JSON nếu gọi bằng AJAX
header('Content-Type: application/json');
echo json_encode($results);
?>


<?php include 'views/header.php'; ?>
<main>
    <h2>Kết quả tìm kiếm cho: "<?= htmlspecialchars($keyword) ?>"</h2>

    <?php if (!empty($results)): ?>
        <ul>
            <?php foreach ($results as $product): ?>
                <li>
                    <a href="product.php?id=<?= $product['id'] ?>">
                        <?= htmlspecialchars($product['name']) ?> - <?= number_format($product['price']) ?> VND
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Không tìm thấy sản phẩm nào.</p>
    <?php endif; ?>
</main>
<?php include 'views/footer.php'; ?>
