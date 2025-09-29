<?php
session_start();
require_once(__DIR__ . '/../models/OrderModel.php');

class CheckoutController {
    private $orderModel;
    private $pdo;
    public $cartItems = [];
    public $totalPrice = 0;
    public $error = '';

    public function __construct() {
        $this->orderModel = new OrderModel(Database::getInstance()->getConnection());
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function processCheckout() {
        if (empty($_SESSION['cart'])) {
            header("Location: /book_apps/Books_shop/views/cart.php");
            exit();
        }
    
        // Load giỏ hàng và tính tổng tiền
        $this->loadCartItems();
    
        // Nếu người dùng gửi form thanh toán
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->handleOrder();
        }
    
        // Không include view ở đây, để file `checkout.php` tự xử lý
    }
    

    private function loadCartItems() {
        if (!empty($_SESSION['cart'])) {
            $ids = implode(",", array_keys($_SESSION['cart']));
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($ids)");
            $stmt->execute();
            $this->cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($this->cartItems as &$item) {
                $item['quantity'] = $_SESSION['cart'][$item['id']];
                $item['subtotal'] = $item['price'] * $item['quantity'];
                $this->totalPrice += $item['subtotal']; // Cộng dồn tổng tiền
            }
        }
    }

    private function handleOrder() {
        $customer_name = $_POST['customer_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $note = $_POST['note'] ?? '';
        $payment_method = $_POST['payment_method'] ?? '';
        $user_id = $_SESSION['user']['id'] ?? 0; // Đảm bảo user_id có giá trị

        if ($customer_name && $phone && $address && $payment_method) {
            $orderId = $this->orderModel->createOrder($user_id, $customer_name, $phone, $address, $note, $payment_method, $this->totalPrice);

            foreach ($this->cartItems as $item) {
                $this->orderModel->addOrderDetail($orderId, $item['id'], $item['quantity'], $item['price']);
            }            

            unset($_SESSION['cart']);
            header("Location: success.php?order_id=" . $orderId);
            exit();
        } else {
            $this->error = "Vui lòng điền đầy đủ thông tin!";
        }
    }
}

$checkout = new CheckoutController();
$checkout->processCheckout();
?>