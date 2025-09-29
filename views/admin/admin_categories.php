<?php
session_start();
require_once __DIR__ . '/../../controllers/CategoryController.php';

$categoryController = new CategoryController();
$categories = $categoryController->getCategories();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Danh mục</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/book_apps/Books_shop/public/js/admin_categories.js"></script>
</head>
<body>
    <h2>Danh sách danh mục</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($categories as $category): ?>
        <tr id="row-<?= $category['id'] ?>">
            <td><?= htmlspecialchars($category['id']) ?></td>
            <td>
                <input type="text" class="category-name" data-id="<?= $category['id'] ?>" value="<?= htmlspecialchars($category['name']) ?>">
            </td>
            <td>
                <button class="update-category" data-id="<?= $category['id'] ?>">Cập nhật</button>
                <button class="delete-category" data-id="<?= $category['id'] ?>">Xóa</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Thêm danh mục mới</h2>
    <input type="text" id="new-category-name" placeholder="Tên danh mục" required>
    <button id="add-category">Thêm</button>
</body>
</html>
