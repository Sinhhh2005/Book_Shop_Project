<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php'; // Kết nối CSDL
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop Bán Sách</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_header.css">
</head>

<!-- Tawk.to Script -->
<script src="/book_apps/Books_shop/public/js/tawkto_header.js"></script>

<body>

<!-- Header -->
<header class="bg-white py-2 border-bottom">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Logo -->
            <div>
                <a href="/book_apps/Books_shop/index.php">
                    <img id="logo" src="/book_apps/Books_shop/images/logo.png" alt="Logo" class="img-fluid" style="max-height: 70px;">
                </a>
            </div>

            <!-- Thanh tìm kiếm -->
            <div class="flex-grow-1 mx-4 position-relative">
                <form class="d-flex" action="/book_apps/Books_shop/views/search_results.php" method="GET">
                    <input id="searchInput" class="form-control me-2" type="search" placeholder="Tìm kiếm sách..." name="q" autocomplete="off" required>
                    <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <div id="searchHistory" class="list-group position-absolute w-100 d-none"></div>
            </div>

            <!-- Liên hệ, tài khoản, giỏ hàng -->
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-telephone"></i> <strong>Hotline:</strong> 0932 329 959
                </div>

                <!-- Dropdown tài khoản -->
                <?php if (isset($_SESSION['user']) && !empty($_SESSION['user'])): ?>
                    <div class="dropdown me-3">
                        <a class="dropdown-toggle text-dark d-flex align-items-center" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                            <i class="bi bi-person"></i> Xin chào, <?= htmlspecialchars($_SESSION['user']['username']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/book_apps/Books_shop/views/user/profile.php"><i class="bi bi-person-circle"></i> Thông tin cá nhân</a></li>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <li><a class="dropdown-item text-danger" href="/book_apps/Books_shop/views/admin/admin.php"><i class="bi bi-shield-lock"></i> Admin Control Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/book_apps/Books_shop/controllers/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/book_apps/Books_shop/views/auth/login.php" class="text-dark me-3 d-flex align-items-center" style="text-decoration: none;">
                        <i class="bi bi-person"></i> Đăng nhập
                    </a>
                <?php endif; ?>

                <!-- Giỏ hàng -->
                <a href="/book_apps/Books_shop/controllers/cart.php" class="text-dark d-flex align-items-center" style="text-decoration: none;">
                    <i class="bi bi-cart"></i> Giỏ hàng (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script src="/book_apps/Books_shop/public/js/script_header.js"></script>
</body>
</html>
