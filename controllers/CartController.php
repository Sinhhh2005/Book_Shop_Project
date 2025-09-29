<?php
session_start();
require_once(__DIR__ . '/../models/CartModel.php');
require_once(__DIR__ . '/../models/ProductModel.php');
require_once(__DIR__ . '/UserController.php');

// Khởi tạo kết nối CSDL
$database = Database::getInstance();
$pdo = $database->getConnection();
$cartModel = new CartModel($pdo);
$productModel = new ProductModel();

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm sản phẩm vào giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == "add" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: ../controllers/cart.php");
    exit();
}

// Cập nhật số lượng sản phẩm
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $_SESSION['cart'][$id] = max(1, intval($qty));
    }
    header("Location: ../controllers/cart.php");
    exit();
}

// Xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == "remove" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: ../controllers/cart.php");
    exit();
}

// Xóa toàn bộ giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == "clear") {
    unset($_SESSION['cart']);
    header("Location: ../controllers/cart.php");
    exit();
}

// Lấy sản phẩm trong giỏ hàng
$cartItems = $cartModel->getCartItems($_SESSION['cart']);
$totalPrice = $cartModel->calculateTotal($cartItems);

// Kiểm tra tồn kho trước khi thanh toán
if (isset($_GET['action']) && $_GET['action'] == "checkout") {
    $outOfStock = [];

    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = $productModel->getProductById($id);
        if ($product && $qty > $product['stock']) {
            $outOfStock[$id] = $product['stock'];
        }
    }

    if (!empty($outOfStock)) {
        $_SESSION['error_message'] = "Một số sản phẩm không đủ hàng trong kho. Vui lòng kiểm tra lại!";
        header("Location: ../controllers/cart.php");
        exit();
    }

    // Nếu tất cả sản phẩm đều đủ hàng, chuyển đến trang thanh toán
    header("Location: ../views/orders/checkout.php");
    exit();
}

?>
