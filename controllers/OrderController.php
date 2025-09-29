<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../models/OrderModel.php');

class OrderController {
    private $orderModel;

    public function __construct() {
        $db = Database::getInstance();
        $this->orderModel = new OrderModel($db->getConnection());
    }
    public function getAllOrders() {
        return $this->orderModel->getAllOrders();
    }
    
    public function index() {
        $orders = $this->orderModel->getAllOrders();
    
        if (!is_array($orders)) { 
            $orders = [];
        }
    
        require __DIR__ . '/../views/admin/admin_orders.php';
    }
    
    public function showOrderDetails($order_id) {
        if (!isset($_SESSION['user']['id'])) {
            header("Location: /book_apps/Books_shop/views/auth/login.php");
            exit();
        }

        $user_id = $_SESSION['user']['id'];
        $order = $this->orderModel->getOrderDetails($order_id, $user_id);
        $items = $this->orderModel->getOrderItems($order_id);

        if (!$order) {
            die("Đơn hàng không tồn tại!");
        }

        require_once __DIR__ . '/../views/orders/order_details.php';
    }

    public function placeOrder() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['error'] = "Bạn chưa đăng nhập!";
            header("Location: /book_apps/Books_shop/views/orders/checkout.php");
            exit();
        }
        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = "Giỏ hàng của bạn đang trống!";
            header("Location: /book_apps/Books_shop/views/orders/checkout.php");
            exit();
        }

        $user_id = $_SESSION['user']['id'];
        $customer_name = htmlspecialchars($_POST['customer_name'] ?? '');
        $phone = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING);
        $address = htmlspecialchars($_POST['address'] ?? '');
        $note = htmlspecialchars($_POST['note'] ?? '');
        $payment_method = $_POST['payment_method'] ?? '';
        $cartItems = $_SESSION['cart'];

        // Tính tổng giá trị đơn hàng
        $total_price = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cartItems));

        // Trạng thái đơn hàng mặc định
        $status = "Chờ xác nhận";

        // Tạo đơn hàng
        $order_id = $this->orderModel->createOrder($user_id, $customer_name, $phone, $address, $note, $payment_method, $total_price, $status);

        if ($order_id) {
            // Thêm chi tiết đơn hàng
            foreach ($cartItems as $item) {
                $this->orderModel->addOrderDetail($order_id, $item['id'], $item['quantity'], $item['price']);
            }

            // Xóa giỏ hàng sau khi đặt hàng thành công
            unset($_SESSION['cart']);

            $_SESSION['success'] = "Đơn hàng đã được đặt thành công!";
            header("Location: /book_apps/Books_shop/views/orders/success.php");
            exit();
        } else {
            $_SESSION['error'] = "Lỗi khi đặt hàng, vui lòng thử lại!";
            header("Location: /book_apps/Books_shop/views/orders/checkout.php");
            exit();
        }
    }
}


    public function cancelOrder($order_id) {
        $user_id = $_SESSION['user']['id'] ?? null;
        if (!$user_id) {
            $_SESSION['error'] = "Bạn chưa đăng nhập!";
            header("Location: /book_apps/Books_shop/views/auth/login.php");
            exit();
        }

        if ($this->orderModel->canCancelOrder($order_id, $user_id)) {
            if ($this->orderModel->cancelOrder($order_id, $user_id)) {
                $_SESSION['success'] = "Đơn hàng đã được hủy.";
            } else {
                $_SESSION['error'] = "Không thể hủy đơn hàng này!";
            }
        } else {
            $_SESSION['error'] = "Đơn hàng không thể hủy!";
        }
        header("Location: /book_apps/Books_shop/controllers/orders.php");
        exit();
    }

    public function updateOrderStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
            header('Content-Type: application/json');
    
            $success = $this->orderModel->updateOrderStatus($_POST['order_id'], $_POST['status']);
    
            if ($success) {
                echo json_encode(["success" => true, "message" => "Cập nhật trạng thái thành công!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Lỗi khi cập nhật trạng thái!"]);
            }
            exit();
        }
    
        // Nếu không phải POST request, trả về lỗi
        echo json_encode(["success" => false, "message" => "Yêu cầu không hợp lệ!"]);
        exit();
    }
    

    public static function getStatusText($status) {
        switch ($status) {
            case 'Chờ xác nhận': return "Chờ xác nhận";
            case 'Đang giao': return "Đang giao";
            case 'Đã giao': return "Đã giao";
            case 'Đã hủy': return "Đã hủy";
            default: return "Không xác định";
        }
    }
    
}

$orderController = new OrderController();

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'place_order':
            $orderController->placeOrder();
            break;
        case 'cancel':
            if (isset($_GET['id'])) {
                $orderController->cancelOrder($_GET['id']);
            }
            break;
        case 'update_status':
            $orderController->updateOrderStatus();
            break;
    }
}
?>
