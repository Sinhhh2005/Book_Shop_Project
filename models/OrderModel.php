<?php
require_once(__DIR__ . '/../config/database.php');
class OrderModel {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function getAllOrders() {
        $stmt = $this->pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrdersByUserId($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderDetails($order_id, $user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderItems($order_id) {
        $stmt = $this->pdo->prepare("SELECT od.*, p.name, p.image FROM order_details od 
                                     JOIN products p ON od.product_id = p.id 
                                     WHERE od.order_id = ?");
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createOrder($user_id, $customer_name, $phone, $address, $note, $payment_method, $total_price) {
        try {
            $sql = "INSERT INTO orders (user_id, customer_name, phone, address, note, payment_method, total_price, status, created_at) 
                    VALUES (:user_id, :customer_name, :phone, :address, :note, :payment_method, :total_price, 'Đang xử lý', NOW())";
    
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':user_id' => $user_id,
                ':customer_name' => $customer_name,
                ':phone' => $phone,
                ':address' => $address,
                ':note' => $note,
                ':payment_method' => $payment_method,
                ':total_price' => $total_price
            ]);
    
            if (!$result) {
                die("Lỗi khi tạo đơn hàng: " . implode(" | ", $stmt->errorInfo()));
            }
    
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            die("Lỗi MySQL: " . $e->getMessage());
        }
    }
    

    public function addOrderDetail($order_id, $product_id, $quantity, $price) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$order_id, $product_id, $quantity, $price]);
        } catch (PDOException $e) {
            error_log("Lỗi thêm chi tiết đơn hàng: " . $e->getMessage());
            return false;
        }
    }

    public function canCancelOrder($order_id, $user_id) {
        $stmt = $this->pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $user_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        return $order && $order['status'] === 'Chờ xác nhận';
    }

    public function cancelOrder($order_id, $user_id) {
        if (!$this->canCancelOrder($order_id, $user_id)) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE orders SET status = 'Đã hủy' WHERE id = ? AND user_id = ?");
        return $stmt->execute([$order_id, $user_id]);
    }

    public function updateOrderStatus($order_id, $status) {
        $sql = "UPDATE orders SET status = :status WHERE id = :order_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['status' => $status, 'order_id' => $order_id]);
    }
    

    public function getTotalRevenue() {
        try {
            $stmt = $this->pdo->query("SELECT SUM(total_price) as total_revenue FROM orders");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total_revenue'] ?? 0;
        } catch (PDOException $e) {
            error_log("Lỗi lấy tổng doanh thu: " . $e->getMessage());
            return 0;
        }
    }

    public function getOrderCount() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total_orders FROM orders");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total_orders'] ?? 0;
        } catch (PDOException $e) {
            error_log("Lỗi lấy số lượng đơn hàng: " . $e->getMessage());
            return 0;
        }
    }

    public function getOrdersByStatus() {
        try {
            $stmt = $this->pdo->query("
                SELECT status, COUNT(*) as count 
                FROM orders 
                GROUP BY status
            ");
            return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            error_log("Lỗi lấy số lượng đơn hàng theo trạng thái: " . $e->getMessage());
            return [];
        }
    }
}
