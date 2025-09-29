<?php
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    // Lấy tất cả sản phẩm
    public function getAllProducts() {
        return $this->productModel->getAllProducts();
    }
    public function getMostViewedProducts() {
        return $this->productModel->getMostViewedProducts();
    }    
    
    // Lấy danh sách danh mục
    public function getCategories() {
        return $this->productModel->getCategories();
    }

    // Lấy sản phẩm theo danh mục
    public function getProductsByCategory($categoryId) {
        return $this->productModel->getProductsByCategory($categoryId);
    }
    public function calculateAverage($categoryId) {
        return $this->productModel->calculateAverageRating($categoryId);
    }
    public function getFeatured() {
        return $this->productModel->getFeaturedProducts();
    }
    // Lấy chi tiết sản phẩm
    public function getProductDetail($productId) {
        if (!empty($productId) && is_numeric($productId)) {
            $this->productModel->updateViews($productId);
        }
        return $this->productModel->getProductById($productId);
    }
    public function calculateDiscountPrice($price, $discount) {
        return $this->productModel->calculateDiscountPrice($price, $discount);
    }
    public function getReviews($productId) {
        return $this->productModel->getReviewsByProductId($productId);
    }
    public function getDiscountPrice($price, $discount) {
        return $this->productModel->calculateDiscountPrice($price, $discount);
    }
    

    // Thêm sản phẩm
    public function addProduct($data, $imageFiles) {
        $imageNames = [];

        if (!empty($imageFiles['name'][0])) {
            $targetDir = __DIR__ . "/../../images/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            foreach ($imageFiles['name'] as $key => $name) {
                $imageName = basename($name); // Xóa tiền tố thời gian
                $targetFile = $targetDir . $imageName;
                
                if (move_uploaded_file($imageFiles['tmp_name'][$key], $targetFile)) {
                    $imageNames[] = $imageName;
                }
            }
        }

        return $this->productModel->addProduct([
            'name' => $data['name'],
            'price' => $data['price'],
            'category_id' => $data['category_id'],
            'image' => implode(',', $imageNames),
            'description' => $data['description'],
            'discount' => $data['discount'],
            'stock' => $data['stock']
        ]);
    }

    public function updateProduct($data, $imageFiles = null) {
        $imageNames = !empty($data['old_image']) ? explode(',', $data['old_image']) : [];
    
        if (!empty($imageFiles['name'][0])) {
            $targetDir = __DIR__ . "/../../images/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
    
            foreach ($imageFiles['name'] as $key => $name) {
                $imageName = basename($name);
                $targetFile = $targetDir . $imageName;
    
                if (move_uploaded_file($imageFiles['tmp_name'][$key], $targetFile)) {
                    $imageNames[] = $imageName;
                }
            }
        }
    
        // Chuẩn bị dữ liệu cập nhật
        $updatedData = [
            'name' => $data['name'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'category_id' => $data['category_id'],
            'image' => implode(',', $imageNames),
            'description' => $data['description'],
            'discount' => $data['discount']
        ];
    
        try {
            $result = $this->productModel->updateProduct($data['id'], $updatedData);
            return $result; // ✅ Trả về true nếu thành công, false nếu thất bại
        } catch (Exception $e) {
            return false;
        }
    }    

    // Xóa sản phẩm
    public function deleteProduct($id) {
        if (!empty($id) && is_numeric($id)) {
            return $this->productModel->deleteProduct($id);
        }
        return false;
    }

    // Xử lý yêu cầu từ AJAX
public function handleRequest() {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
        $response = ["status" => "error", "message" => "Có lỗi xảy ra."];

        try {
            if ($_POST['action'] === 'add') {
                $status = $this->addProduct($_POST, $_FILES['image'] ?? []);
                if ($status) {
                    $response = ["status" => "success", "message" => "Thêm sản phẩm thành công!"];
                } else {
                    $response["message"] = "Không thể thêm sản phẩm!";
                }
            } elseif ($_POST['action'] === 'edit') {
                $status = $this->updateProduct($_POST, $_FILES['image'] ?? []);
                if ($status) {
                    $response = ["status" => "success", "message" => "Cập nhật sản phẩm thành công!"];
                } else {
                    $response["message"] = "Không thể cập nhật sản phẩm!";
                }
            } elseif ($_POST['action'] === 'delete') {
                $status = $this->deleteProduct($_POST['id']);
                if ($status) {
                    $response = ["status" => "success", "message" => "Xóa sản phẩm thành công!"];
                } else {
                    $response["message"] = "Không thể xóa sản phẩm!";
                }
            }
        } catch (Exception $e) {
            $response["message"] = $e->getMessage();
        }

        echo json_encode($response);
        exit();
    }
}

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller = new ProductController();
    $controller->handleRequest();
}
?>
