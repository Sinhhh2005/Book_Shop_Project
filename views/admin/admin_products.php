<?php
require_once __DIR__ . '/../../controllers/ProductController.php';

$productController = new ProductController();
$products = $productController->getAllProducts();
$categories = $productController->getCategories();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Danh sách Sản phẩm</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Giảm giá (%)</th>
        <th>Giá sau giảm</th>
        <th>Tồn kho</th>
        <th>Danh mục</th>
        <th>Hình ảnh</th>
        <th>Mô tả</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= htmlspecialchars($product['id']) ?></td>
        <td><?= htmlspecialchars($product['name']) ?></td>
        <td><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</td>
        <td><?= $product['discount'] ?>%</td>
        <td><?= number_format($product['price'] * (1 - $product['discount'] / 100), 0, ',', '.') ?> VNĐ</td>
        <td><?= htmlspecialchars($product['stock']) ?> sản phẩm</td> <!-- ✅ Hiển thị tồn kho -->
        <td>
            <?php 
                foreach ($categories as $category) {
                    if ($category['id'] == $product['category_id']) {
                        echo htmlspecialchars($category['name']);
                        break;
                    }
                }
            ?>
        </td>
        <td>
            <?php 
                // Kiểm tra nếu có ảnh
                if (!empty($product['image'])) {
                    $images = explode(',', $product['image']);
                    $firstImage = trim($images[0]); // Lấy ảnh đầu tiên

                    // Kiểm tra ảnh có tồn tại không
                    $imagePath = "/book_apps/Books_shop/images/" . htmlspecialchars($firstImage);
                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $imagePath)) {
                        echo '<img src="' . $imagePath . '" alt="Ảnh sản phẩm" width="50">';
                    } else {
                        echo "Ảnh không tồn tại!";
                    }
                } else {
                    echo "Chưa có ảnh!";
                }
            ?>
        </td>

        <td><?= nl2br(htmlspecialchars($product['description'])) ?></td>
        <td>
            <button class="edit-product" data-id="<?= $product['id'] ?>" 
                data-name="<?= htmlspecialchars($product['name']) ?>" 
                data-price="<?= $product['price'] ?>"
                data-discount="<?= $product['discount'] ?>"
                data-stock="<?= $product['stock'] ?>"
                data-category_id="<?= $product['category_id'] ?>"
                data-image="<?= htmlspecialchars($product['image']) ?>"
                data-description="<?= htmlspecialchars($product['description']) ?>">
                Sửa
            </button>
            <button class="delete-product" data-id="<?= $product['id'] ?>">Xóa</button>
        </td>
    </tr>
    <?php endforeach; ?>
</table>


<h2>Thêm/Sửa sản phẩm</h2>
<form id="product-form" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id">
    <input type="hidden" name="existing_images">

    <label>Tên sản phẩm:</label>
    <input type="text" name="name" placeholder="Tên sản phẩm" required>

    <label>Giá:</label>
    <input type="number" name="price" placeholder="Giá" required>

    <label>Giảm giá (%):</label>
    <input type="number" name="discount" placeholder="Giảm giá (%)" min="0" max="100" required>

    <label>Tồn kho:</label>
    <input type="number" name="stock" placeholder="Tồn kho" min="0" required>

    <label>Danh mục:</label>
    <select name="category_id" required>
        <option value="">Chọn danh mục</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Hình ảnh sản phẩm:</label>
    <input type="file" id="image-upload" name="image[]" accept="image/*" multiple>
    
    <!-- ✅ Hiển thị ảnh cũ và ảnh mới rõ ràng -->
    <div id="image-preview"></div>
    
    <label>Mô tả sản phẩm:</label>
    <textarea name="description" placeholder="Mô tả sản phẩm"></textarea>

    <button type="submit">Lưu</button>
    <button type="button" id="reset-form">Hủy</button> <!-- ✅ Thêm nút hủy -->
</form>


<script src="/book_apps/Books_shop/public/js/admin_products.js"></script>
</body>
</html>
