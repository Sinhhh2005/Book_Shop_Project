<?php

require_once(__DIR__ . '/../config/database.php');
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Đăng ký người dùng mới
    public function register($username, $email, $password, $phone, $address) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$username, $email, $hashed_password, $phone, $address]);
    }
    

    // Đăng nhập người dùng
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    // 📌 Lấy thông tin cá nhân người dùng
    public function getProfile($userId) {
        $stmt = $this->pdo->prepare("SELECT id, username, email, phone, address FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }    
    
    // 📌 Lấy danh sách đơn hàng của người dùng
    public function getOrders($userId) {
        $sql = "SELECT id, created_at, total_price, status FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getOrderDetails($orderId) {
        $stmt = $this->pdo->prepare("
            SELECT od.*, p.name AS product_name, p.price 
            FROM order_details od
            JOIN products p ON od.product_id = p.id
            WHERE od.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // 📌 Cập nhật thông tin cá nhân người dùng
    public function updateProfile($userId, $username, $email, $phone, $address) {
        $sql = "UPDATE users SET username = :username, email = :email, phone = :phone, address = :address WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            ':id'       => $userId,
            ':username' => $username,
            ':email'    => $email,
            ':phone'    => $phone,
            ':address'  => $address
        ]);
    }

    
}
?>
