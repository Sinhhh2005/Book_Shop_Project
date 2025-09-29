<?php
require_once(__DIR__ . '/../models/User.php');

class UserController {
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo; // Gán biến PDOa
        $this->userModel = new User($pdo);
    }

    // 📌 Lấy thông tin cá nhân người dùng
    public function getUserProfile($userId) {
        return $this->userModel->getProfile($userId);
    }

    // 📌 Lấy danh sách đơn hàng của người dùng
    public function getUserOrders($userId) {
        return $this->userModel->getOrders($userId);
    }

    public function getOrderDetails($orderId) {
        return $this->userModel->getOrderDetails($orderId);
    }

    // Đăng ký tài khoản mới
    public function registerUser($username, $email, $password, $phone, $address) {
        return $this->userModel->register($username, $email, $password, $phone, $address);
    }
    public function updateUserProfile($username, $email, $password, $phone, $address) {
        return $this->userModel->updateProfile($username, $email, $password, $phone, $address);
    }

    // Đăng nhập tài khoản
    public function loginUser($username, $password) {
        $user = $this->userModel->login($username, $password);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['error'] = "Tên đăng nhập hoặc mật khẩu không đúng!";
            header("Location: ../views/auth/login.php");
            exit();
        }

        if ($user['status'] == '0') {
            $_SESSION['error'] = "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin!";
            header("Location: ../views/auth/login.php");
            exit();
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        header("Location: ../index.php");
        exit();
    }
    
}
?>
