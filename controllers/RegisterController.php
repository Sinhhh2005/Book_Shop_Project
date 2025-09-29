<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/UserController.php');

session_start();

// Lấy kết nối database
$db = Database::getInstance();
$pdo = $db->getConnection();
$userController = new UserController($pdo);

// Xử lý đăng ký khi form gửi đi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($username) || empty($email) || empty($password) || empty($phone) || empty($address)) {
        $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin.";
        header("Location: " . BASE_URL . "views/auth/register.php");
        exit();
    }

    $success = $userController->registerUser($username, $email, $password, $phone, $address);

    if ($success) {
        header("Location: ../views/auth/login.php");
        exit();
    } else {
        $_SESSION['error'] = "Đăng ký thất bại, vui lòng thử lại!";
        header("Location: ../views/auth/register.php");
        exit();
    }
}
?>
