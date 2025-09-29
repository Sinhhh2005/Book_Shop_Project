<?php
require_once __DIR__ . '/../config/database.php';
class AdminModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function getAllOrderReviews() {
        $stmt = $this->pdo->query("SELECT r.id, r.order_id, u.email as user_email, r.review, r.created_at 
                                   FROM order_reviews r 
                                   JOIN users u ON r.user_id = u.id 
                                   ORDER BY r.created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // ✅ 1. Lấy danh sách tất cả người dùng
    public function getAllUsers() {
        try {
            $stmt = $this->pdo->query("SELECT id, username, email, role, status FROM users");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách người dùng: " . $e->getMessage());
            return [];
        }
    }

    // ✅ Cập nhật trạng thái tài khoản (khoá/mở khóa)
    public function toggleUserStatus($userId, $status) {
        $sql = "UPDATE users SET status = :status WHERE id = :user_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['status' => $status, 'user_id' => $userId]);
    }

    // ✅ 3. Cập nhật thông tin người dùng
    public function updateUser($userId, $username, $email) {
        try {
            $stmt = $this->pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$username, $email, $userId]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi cập nhật thông tin người dùng: " . $e->getMessage());
            return false;
        }
    }
    public function updateUserRole($userId, $role) {
        $sql = "UPDATE users SET role = :role WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['role' => $role, 'id' => $userId]);
    }
    

    // ✅ 4. Kiểm tra đăng nhập admin
    public function checkAdminLogin($username, $password) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, password FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                return $admin['id'];
            }
            return false;
        } catch (PDOException $e) {
            error_log("Lỗi đăng nhập admin: " . $e->getMessage());
            return false;
        }
    }

    // ✅ 5. Lấy thông tin admin theo ID
    public function getAdminById($adminId) {
        try {
            $stmt = $this->pdo->prepare("SELECT id, username FROM admins WHERE id = ?");
            $stmt->execute([$adminId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy thông tin admin: " . $e->getMessage());
            return null;
        }
    }

    // ✅ 6. Thêm sản phẩm có discount
    public function addProduct($name, $price, $category_id, $image, $discount) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO products (name, price, category_id, image, discount) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $category_id, $image, $discount]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Lỗi thêm sản phẩm: " . $e->getMessage());
            return false;
        }
    }

    // ✅ 7. Cập nhật sản phẩm có discount
    public function updateProduct($id, $name, $price, $category_id, $image, $discount) {
        try {
            $stmt = $this->pdo->prepare("UPDATE products SET name = ?, price = ?, category_id = ?, image = ?, discount = ? WHERE id = ?");
            $stmt->execute([$name, $price, $category_id, $image, $discount, $id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi cập nhật sản phẩm: " . $e->getMessage());
            return false;
        }
    }

    // ✅ 8. Lấy danh sách sản phẩm (mới)
    public function getAllProducts() {
        try {
            $stmt = $this->pdo->query("SELECT id, name, price, category_id, image, discount FROM products ORDER BY id DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách sản phẩm: " . $e->getMessage());
            return [];
        }
    }

    // ✅ 9. Xóa sản phẩm (mới)
    public function deleteProduct($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi xóa sản phẩm: " . $e->getMessage());
            return false;
        }
    }
    
}
?>
