<?php
require_once(__DIR__ . '/../config/database.php');

$pdo = Database::getInstance()->getConnection(); // Lấy kết nối PDO


// Định nghĩa BASE_URL nếu chưa có
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/book_apps/Books_shop/'); // Cập nhật đường dẫn chính xác của dự án
}

// Kiểm tra và bắt đầu session nếu chưa có
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $rating = $_POST['rating'] ?? null;
    $comment = trim($_POST['comment'] ?? '');

    // Kiểm tra người dùng đăng nhập chưa
    if (!isset($_SESSION['user'])) {
        die("Bạn cần đăng nhập để gửi đánh giá.");
    }

    $user_id = $_SESSION['user']['id']; // Lấy ID người dùng từ session

    // Kiểm tra dữ liệu đầu vào
    if (empty($product_id) || empty($rating) || empty($comment)) {
        die("Vui lòng nhập đầy đủ thông tin!");
    }
    
    if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
        die("Đánh giá không hợp lệ!");
    }

    try {
        // Kết nối database
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Thêm đánh giá vào database (LOẠI BỎ username)
        $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, created_at) 
                               VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$product_id, $user_id, $rating, $comment]);

        // Chuyển hướng về trang sản phẩm sau khi gửi đánh giá
        header("Location: " . BASE_URL . "views/product.php?id=" . $product_id);
        exit();
    } catch (PDOException $e) {
        die("Lỗi: " . $e->getMessage());
    }
}
?>
