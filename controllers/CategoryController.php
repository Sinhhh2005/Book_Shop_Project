<?php
require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
    }

    public function getCategories() {
        return $this->categoryModel->getAllCategories();
    }

    public function addCategory($name) {
        return $this->categoryModel->addCategory($name);
    }

    public function updateCategory($id, $name) {
        return $this->categoryModel->updateCategory($id, $name);
    }

    public function deleteCategory($id) {
        return $this->categoryModel->deleteCategory($id);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            if ($_POST['action'] === 'add' && !empty($_POST['name'])) {
                $result = $this->addCategory($_POST['name']);
                echo json_encode(["status" => "success", "message" => "Danh mục đã được thêm", "id" => $result]);
                exit;
            } elseif ($_POST['action'] === 'update' && !empty($_POST['id']) && !empty($_POST['name'])) {
                $this->updateCategory($_POST['id'], $_POST['name']);
                echo json_encode(["status" => "success", "message" => "Danh mục đã được cập nhật"]);
                exit;
            } elseif ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
                $this->deleteCategory($_POST['id']);
                echo json_encode(["status" => "success", "message" => "Danh mục đã được xóa"]);
                exit;
            }
        }
    }
}

// Xử lý AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: application/json");
    $controller = new CategoryController();
    $controller->handleRequest();
}
