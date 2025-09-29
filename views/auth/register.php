<?php
require_once(__DIR__ . '/../../controllers/RegisterController.php');
?>

<?php include(__DIR__ . '/../header.php'); ?>
<link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_register.css">

<!-- Giao diện đăng ký -->
<div class="register-container">
    <h2>ĐĂNG KÝ</h2>
    <p>Vui lòng nhập Email và Mật khẩu</p>

    <!-- Hiển thị lỗi nếu có -->
    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error-message"><?= htmlspecialchars($_SESSION['error']); ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="/book_apps/Books_shop/controllers/RegisterController.php" method="POST">
        <input type="text" name="username" placeholder="Họ và tên" required>
        <input type="email" name="email" placeholder="Địa chỉ email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <input type="text" name="phone" placeholder="Số điện thoại" required>
        <input type="text" name="address" placeholder="Địa chỉ" required>

        <button type="submit" name="register" class="btn register-btn">ĐĂNG KÝ</button>
    </form>


    <button class="btn google-btn">ĐĂNG NHẬP GOOGLE</button>
    <button class="btn facebook-btn">ĐĂNG NHẬP FACEBOOK</button>

    <hr>
    <p class="login-text">Bạn đã có tài khoản?</p>
    <a href="/book_apps/Books_shop/views/auth/login.php" class="btn login-btn">ĐĂNG NHẬP</a>
</div>

<?php include(__DIR__ . '/../footer.php'); ?>
