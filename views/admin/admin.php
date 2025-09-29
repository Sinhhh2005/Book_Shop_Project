<?php
session_start();

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản trị Admin</title>
    <link rel="stylesheet" href="/book_apps/Books_shop/public/css/admin_style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>
<body>
    <h1>Chào mừng Admin!</h1>

    <nav>
        <ul>
            <li class="menu-item active" data-page="admin_users.php">Quản lý Người dùng</li>
            <li class="menu-item" data-page="admin_products.php">Quản lý Sản phẩm</li>
            <li class="menu-item" data-page="admin_categories.php">Quản lý Danh mục</li>
            <li class="menu-item" data-page="admin_orders.php">Quản lý Đơn hàng</li>
            <li class="menu-item" data-page="admin_order_reviews.php">Quản lý Đánh giá Đơn hàng</li>
            <li class="menu-item" data-page="admin_reports.php">Báo cáo Doanh thu</li>
            <li class="menu-item" onclick="window.location.href='/book_apps/Books_shop/index.php'">Trang chủ</li>
        </ul>
    </nav>

    <div id="content">
        <!-- Nội dung sẽ được tải tại đây -->
    </div>
    <script src="/book_apps/Books_shop/public/js/admin.js"></script>
</body>
</html>
