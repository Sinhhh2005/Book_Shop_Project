<?php
require_once "../config/database.php"; // Kết nối database
// Lấy đối tượng PDO từ class Database
$db = Database::getInstance();
$pdo = $db->getConnection();

if (!$pdo) {
    die("Lỗi: Không thể kết nối cơ sở dữ liệu.");
}

if (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = :category_id");
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($products) > 0) {
            foreach ($products as $product) {
                $images = explode(',', $product['image']);
                $firstImage = trim($images[0]);

                // Tính giá giảm nếu có discount
                $discount = isset($product['discount']) ? intval($product['discount']) : 0;
                $originalPrice = $product['price'];
                $discountedPrice = $discount > 0 ? $originalPrice * (1 - $discount / 100) : $originalPrice;

                echo "<div class='product-item'>";
                echo "<div class='product-image'>";
                echo "<img src='images/" . htmlspecialchars($firstImage) . "' alt='" . htmlspecialchars($product['name']) . "'>";

                // Hiển thị giảm giá nếu có
                if ($discount > 0) {
                    echo "<div class='discount-badge'>-$discount%</div>";
                }
                echo "</div>";

                // Thông tin sản phẩm
                echo "<h3 class='product-name'>" . htmlspecialchars($product['name']) . "</h3>";

                // Hiển thị giá
                echo "<div class='price-container'>";
                if ($discount > 0) {
                    echo "<span class='old-price'>" . number_format($originalPrice, 0, ',', '.') . " VND</span>";
                }
                echo "<span class='new-price'>" . number_format($discountedPrice, 0, ',', '.') . " VND</span>";
                echo "</div>";

                // Nút mua ngay
                    echo "<a href='views/product.php?action=add&id=" . $product['id'] . "' class='buy-now'><i class='fa fa-shopping-cart'></i> 🛒 Mua ngay</a>";

                echo "</div>";
            }
        } else {
            echo "<p>Không có sản phẩm nào trong danh mục này.</p>";
        }
    } catch (PDOException $e) {
        echo "Lỗi truy vấn: " . $e->getMessage();
    }
} else {
    echo "<p>Danh mục không hợp lệ.</p>";
}
?>
<link rel="stylesheet" href="public/css/style_load_product.css">