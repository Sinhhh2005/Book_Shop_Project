<?php
require_once(__DIR__ . '/../config/database.php');
class CartModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Lấy thông tin sản phẩm trong giỏ hàng
    public function getCartItems($cart) {
        if (empty($cart)) {
            return [];
        }

        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as &$item) {
            $itemId = $item['id'];
            $item['quantity'] = $cart[$itemId] ?? 1;
            
            // Lấy ảnh đầu tiên nếu có nhiều ảnh
            $images = explode(',', $item['image']);
            $item['image'] = trim($images[0]);

            $item['subtotal'] = $item['price'] * $item['quantity'];
        }
        return $items;
    }

    // Tính tổng tiền
    public function calculateTotal($cartItems) {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
?>
