<?php
require_once(__DIR__ . '/../../controllers/LoginController.php');

include(__DIR__ . '/../header.php');
?>

<link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_login.css">

<!-- Giao diện đăng nhập -->
<div class="login-container">
    <h2>ĐĂNG NHẬP</h2>
    <p>Vui lòng nhập Tài khoản và Mật khẩu</p>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error-message"><?= htmlspecialchars($_SESSION['error']); ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="/book_apps/Books_shop/controllers/LoginController.php" method="POST">
        <input type="text" name="username" placeholder="Họ và tên" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <a href="forgot-password.php" class="forgot-password">Quên mật khẩu?</a>
        <button type="submit" class="btn login-btn">ĐĂNG NHẬP</button>
    </form>

    <button class="btn google-btn">ĐĂNG NHẬP GOOGLE</button>
    <button class="btn facebook-btn">ĐĂNG NHẬP FACEBOOK</button>

    <hr>
    <p class="register-text">Dành cho khách hàng mới</p>
    <a href="register.php" class="btn register-btn">ĐĂNG KÝ</a>
</div>

<?php include(__DIR__ . '/../footer.php'); ?>
