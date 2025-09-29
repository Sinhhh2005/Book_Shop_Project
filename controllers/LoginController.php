<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../controllers/UserController.php');

session_start();

// Lấy kết nối database
$db = Database::getInstance();
$pdo = $db->getConnection();
$userController = new UserController($pdo);

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Vui lòng nhập đầy đủ tài khoản và mật khẩu.";
        header("Location: ../views/auth/login.php");
        exit();
    }

    // Gọi hàm đăng nhập từ UserController
    $userController->loginUser($username, $password);
}
