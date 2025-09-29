<?php
require_once(__DIR__ . '/../config/database.php');

class ProductModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
    public function searchProducts($keyword) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM products 
            WHERE name LIKE :keyword 
            OR description LIKE :desc_keyword 
            ORDER BY name ASC
        ");
        $searchTerm = "$keyword%"; // Tìm từ đầu
        $descSearchTerm = "%$keyword%"; // Vẫn tìm kiếm trong mô tả nếu cần
    
        $stmt->bindParam(':keyword', $searchTerm, PDO::PARAM_STR);
        $stmt->bindParam(':desc_keyword', $descSearchTerm, PDO::PARAM_STR);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    
    public function searchProductsPaginated($keyword, $limit, $offset) {
        $sql = "SELECT * FROM products WHERE name LIKE :keyword ORDER BY name ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
    
        // Ràng buộc tham số tìm kiếm
        $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
    
        // Chuyển đổi LIMIT và OFFSET thành kiểu số nguyên để tránh lỗi
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    
        // Thực thi truy vấn
        $stmt->execute();
    
        // Trả về danh sách sản phẩm tìm được
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    public function getTotalProducts() {
        return $this->pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    public function getAllProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Lấy danh sách đánh giá của sản phẩm dựa trên product_id
    public function getReviewsByProductId($productId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.username 
            FROM reviews r 
            LEFT JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

// Tính điểm đánh giá trung bình từ danh sách đánh giá
public function calculateAverageRating($reviews) {
    if (empty($reviews)) {
        return 0; // Nếu chưa có đánh giá, trả về 0
    }
    
    $totalRating = 0;
    foreach ($reviews as $review) {
        $totalRating += $review['rating']; // Giả sử bảng `reviews` có cột `rating`
    }

    return round($totalRating / count($reviews), 1); // Làm tròn 1 chữ số thập phân
}

    
public function getProductById($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    return $product ?: []; // Nếu không có sản phẩm, trả về mảng rỗng thay vì false
}


    public function calculateDiscountPrice($originalPrice, $discountPercentage) {
        if ($discountPercentage > 0) {
            $savingAmount = $originalPrice * ($discountPercentage / 100);
            $finalPrice = $originalPrice - $savingAmount;
            return ['finalPrice' => $finalPrice, 'savingAmount' => $savingAmount];
        }
        return ['finalPrice' => $originalPrice, 'savingAmount' => 0];
    }
    
    public function getProductsByCategory($categoryId) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id DESC");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFeaturedProducts() {
        return $this->pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMostViewedProducts() {
        return $this->pdo->query("SELECT * FROM products ORDER BY views DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProductDetail($productId) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
        return $product ?: null; // Nếu không có sản phẩm, trả về null
    }
    
    public function getDiscountPrice($productId) {
        $stmt = $this->pdo->prepare("SELECT price, discount FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($product) {
            $discountPrice = $product['price'] * (1 - $product['discount'] / 100);
            return number_format($discountPrice, 0, ',', '.') . ' VNĐ';
        }
        
        return "Không có thông tin giá";
    }
    
    public function addProduct($data) {
        $sql = "INSERT INTO products (name, price, stock, category_id, image, description, discount, views) 
                VALUES (:name, :price, :stock, :category_id, :image, :description, :discount, 0)";
        
        $stmt = $this->pdo->prepare($sql);
    
        // Đảm bảo đủ tham số
        $data = [
            'name'        => $data['name'] ?? '',
            'price'       => $data['price'] ?? 0,
            'stock'       => $data['stock'] ?? 0,  // Thêm giá trị mặc định cho stock
            'category_id' => $data['category_id'] ?? null,
            'image'       => $data['image'] ?? '',
            'description' => $data['description'] ?? '',
            'discount'    => $data['discount'] ?? 0
        ];
    
        return $stmt->execute($data);
    }
    

    public function updateProduct($id, $data) {
        $sql = "UPDATE products SET 
                    name = :name, 
                    price = :price, 
                    stock = :stock, 
                    category_id = :category_id, 
                    image = :image, 
                    description = :description, 
                    discount = :discount 
                WHERE id = :id";
    
        $stmt = $this->pdo->prepare($sql);
    
        // Gán giá trị mặc định nếu không có dữ liệu
        $data = [
            'id'          => $id,
            'name'        => $data['name'] ?? '',
            'price'       => $data['price'] ?? 0,
            'stock'       => $data['stock'] ?? 0,  
            'category_id' => $data['category_id'] ?? null,
            'image'       => $data['image'] ?? '',
            'description' => $data['description'] ?? '',
            'discount'    => $data['discount'] ?? 0
        ];
    
        return $stmt->execute($data);
    }

    public function deleteProduct($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateViews($id) {
        $stmt = $this->pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
