<?php
require_once 'controllers/ProductController.php';

$controller = new ProductController();
$products = $controller->getAllProducts();
$most_viewed = $controller->getMostViewedProducts();
$categories = $controller->getCategories();
?>
<link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_danh_muc_san_pham.css">

<!-- Banner -->
<div class="banner">
    <div class="banner-container">
        <img src="/book_apps/Books_shop/images/banner1.jpg" class="banner-img active" alt="Banner 1">
        <img src="/book_apps/Books_shop/images/banner2.jpg" class="banner-img" alt="Banner 2">
        <img src="/book_apps/Books_shop/images/banner3.jpg" class="banner-img" alt="Banner 3">
        <button class="prev" onclick="prevSlide()">❮</button>
        <button class="next" onclick="nextSlide()">❯</button>
    </div>
</div>

<!-- SẢN PHẨM XEM NHIỀU NHẤT -->
<div class="most-viewed">
    <h3>📊 SẢN PHẨM XEM NHIỀU NHẤT</h3>
    <div class="most-viewed-list">
        <?php if (!empty($most_viewed)): ?>
            <?php foreach ($most_viewed as $product): ?>
                <?php
                $images = explode(',', $product['image']);
                $firstImage = trim($images[0]);
                ?>
                <div class="product">
                    <img src="/book_apps/Books_shop/images/<?= htmlspecialchars($firstImage) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <h3 class="product-title"> <?= htmlspecialchars($product['name']) ?> </h3>
                    <p class="views-count">👀 <span id="views-<?= $product['id'] ?>"><?= $product['views'] ?></span> lượt xem</p>
                    <a href="/book_apps/Books_shop/views/product.php?id=<?= $product['id'] ?>" class="buy-now"> 🛒 Xem ngay </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Không có sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</div>

<div class="container">
<div class="category-menu">
    <h3>TẤT CẢ DANH MỤC</h3>
    <ul>
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <li>
                    <a href="#" class="category-item" data-id="<?= $category['id'] ?>">
                        <img src="/book_apps/Books_shop/icons/<?= htmlspecialchars($category['icon']) ?>" alt="Icon"> 
                        <?= htmlspecialchars($category['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Không có danh mục nào.</p>
        <?php endif; ?>
    </ul>
</div>

    <div class="product-list" id="product-container">
        <?php foreach ($products as $product): ?>
            <?php
            $images = explode(',', $product['image']);
            $firstImage = trim($images[0]);
            $discount = (int)$product['discount'];
            $price = (float)$product['price'];
            $discountedPrice = $price * (1 - $discount / 100);
            ?>
            <div class="product">
                <?php if ($discount > 0): ?>
                    <span class="discount-badge">-<?= $discount ?>%</span>
                <?php endif; ?>
                <img src="/book_apps/Books_shop/images/<?= htmlspecialchars($firstImage) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <h3 class="product-title"> <?= htmlspecialchars($product['name']) ?> </h3>
                <p>
                    <?php if ($discount > 0): ?>
                        <span class="old-price"> <?= number_format($price, 0, ',', '.') ?> VNĐ </span>
                        <span class="new-price"> <?= number_format($discountedPrice, 0, ',', '.') ?> VNĐ </span>
                    <?php else: ?>
                        <span class="new-price"> <?= number_format($price, 0, ',', '.') ?> VNĐ </span>
                    <?php endif; ?>
                </p>
                <a href="/book_apps/Books_shop/views/product.php?id=<?= $product['id'] ?>" class="buy-now"> 🛒 Mua ngay </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="/book_apps/Books_shop/public/js/script_danh_muc_san_pham.js"></script>
