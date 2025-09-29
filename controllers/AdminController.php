<?php
require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class AdminController {
    private $adminModel;
    private $productModel;

    public function __construct() {
        $db = Database::getInstance();
        $pdo = $db->getConnection();
        $this->adminModel = new AdminModel($pdo);
        $this->productModel = new ProductModel($pdo);
    }
    public function getAllOrderReviews() {
        return $this->adminModel->getAllOrderReviews();
    }
    // 🔹 Chuyển hướng trang (dùng cho các hành động không phải AJAX)
    private function redirect($url) {
        header("Location: $url");
        exit();
    }

    // =====================================
    // 🔹 QUẢN LÝ NGƯỜI DÙNG
    // =====================================

    // ✅ Lấy danh sách người dùng
    public function getUsers() {
        return $this->adminModel->getAllUsers() ?: [];
    }

    // ✅ Hiển thị danh sách người dùng
    public function index() {
        $users = $this->getUsers();
        require_once __DIR__ . '/../views/admin/admin_users.php';
    }

    // ✅ Khóa / mở khóa tài khoản (Hỗ trợ AJAX)
    public function toggleUserStatus() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Nhận dữ liệu JSON
            $data = json_decode(file_get_contents("php://input"), true);
    
            if (!isset($data['user_id'], $data['status'])) {
                echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ"]);
                exit();
            }
    
            $userId = (int) $data['user_id'];
            $newStatus = ($data['status'] == 1) ? 0 : 1;
    
            $success = $this->adminModel->toggleUserStatus($userId, $newStatus);
    
            header('Content-Type: application/json');
            echo json_encode([
                "success" => $success,
                "message" => $success ? "Cập nhật trạng thái thành công!" : "Lỗi cập nhật trạng thái!",
                "new_status" => $newStatus
            ]);
            exit();
        }
    }
    

    // ✅ Cập nhật vai trò người dùng (Hỗ trợ AJAX)
    public function updateUserRole() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Nhận dữ liệu JSON
            $data = json_decode(file_get_contents("php://input"), true);
    
            if (!isset($data['user_id'], $data['role'])) {
                echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ"]);
                exit();
            }
    
            $userId = (int) $data['user_id'];
            $role = ($data['role'] === 'admin') ? 'admin' : 'user';
    
            $success = $this->adminModel->updateUserRole($userId, $role);
    
            header('Content-Type: application/json');
            echo json_encode([
                "success" => $success,
                "message" => $success ? "Cập nhật vai trò thành công!" : "Lỗi khi cập nhật vai trò!"
            ]);
            exit();
        }
    }
    

    // ✅ Cập nhật thông tin người dùng
    public function updateUser() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['user_id'], $_POST['username'], $_POST['email'])) {
            $userId = (int) $_POST['user_id'];
            $username = trim(htmlspecialchars($_POST['username']));
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);

            if (!$email) {
                error_log("Email không hợp lệ: " . $_POST['email']);
                return;
            }

            if ($this->adminModel->updateUser($userId, $username, $email)) {
                $this->redirect("?action=index");
            }
        }
    }

    // =====================================
    // 🔹 QUẢN LÝ SẢN PHẨM
    // =====================================

    // ✅ Lấy danh sách sản phẩm
    public function listProducts() {
        return $this->productModel->getAllProducts();
    }

    // ✅ Lấy sản phẩm theo ID
    public function getProductById($id) {
        return $this->productModel->getProductById($id);
    }

    // ✅ Hiển thị trang quản lý sản phẩm
    public function products() {
        require_once __DIR__ . '/../views/admin/admin_products.php';
    }

    // ✅ Thêm sản phẩm
    public function addProduct() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['name'], $_POST['price'], $_POST['category_id'], $_POST['image'], $_POST['discount'], $_POST['description'])) {
            $name = trim(htmlspecialchars($_POST['name']));
            $price = (float) $_POST['price'];
            $category_id = (int) $_POST['category_id'];
            $image = trim(htmlspecialchars($_POST['image']));
            $discount = (float) $_POST['discount'];
            $description = trim(htmlspecialchars($_POST['description']));

            if ($this->productModel->addProduct($name, $price, $category_id, $image, $discount, $description)) {
                $this->redirect("?action=products");
            }
        }
    }

    // ✅ Cập nhật sản phẩm
    public function updateProduct() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['name'], $_POST['price'], $_POST['category_id'], $_POST['image'], $_POST['discount'], $_POST['description'])) {
            $id = (int) $_POST['id'];
            $name = trim(htmlspecialchars($_POST['name']));
            $price = (float) $_POST['price'];
            $category_id = (int) $_POST['category_id'];
            $image = trim(htmlspecialchars($_POST['image']));
            $discount = (float) $_POST['discount'];
            $description = trim(htmlspecialchars($_POST['description']));

            if ($this->productModel->updateProduct($id, $name, $price, $category_id, $image, $discount, $description)) {
                $this->redirect("?action=products");
            }
        }
    }

    // ✅ Xóa sản phẩm
    public function deleteProduct() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
            $id = (int) $_POST['id'];

            if ($this->productModel->deleteProduct($id)) {
                $this->redirect("?action=products");
            }
        }
    }

    // ✅ API lấy danh sách sản phẩm (JSON)
    public function apiGetProducts() {
        header('Content-Type: application/json');
        echo json_encode($this->productModel->getAllProducts());
        exit();
    }
}

// =====================================
// 🔹 ĐIỀU HƯỚNG ACTION
// =====================================
// ✅ Xử lý JSON cho AJAX
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

// Debug: In ra dữ liệu từ AJAX để kiểm tra
error_log("Dữ liệu nhận từ AJAX: " . print_r($data, true));

$action = $data['action'] ?? ($_POST['action'] ?? $_GET['action'] ?? 'index');

$controller = new AdminController();

// Xử lý action AJAX trước
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    switch ($action) {
        case 'toggleUserStatus':
            $controller->toggleUserStatus();
            exit();
        case 'updateUserRole':
            $controller->updateUserRole();
            exit();
    }
}

// Xử lý điều hướng trang
$routes = [
    'index' => 'index',
    'products' => 'products',
    'addProduct' => 'addProduct',
    'updateProduct' => 'updateProduct',
    'deleteProduct' => 'deleteProduct',
    'apiGetProducts' => 'apiGetProducts',
];

if (array_key_exists($action, $routes)) {
    $controller->{$routes[$action]}();
} else {
    $controller->index();
}

?>
