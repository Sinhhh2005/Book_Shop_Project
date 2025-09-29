<?php
require_once __DIR__ . '/../models/ProductModel.php';

class SearchController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function search() {
        // Kiểm tra nếu query không tồn tại hoặc rỗng
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

        if ($keyword === '') {
            return ['keyword' => '', 'result' => []]; // Trả về mảng rỗng nếu không có từ khóa
        }

        // Tìm kiếm sản phẩm theo từ khóa
        $products = $this->productModel->searchProducts($keyword);

        return ['keyword' => $keyword, 'result' => $products];
    }
}
?>
