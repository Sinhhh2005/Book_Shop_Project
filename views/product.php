<?php
require_once(__DIR__ . '/../controllers/ProductController.php');

$productController = new ProductController();

// Kiểm tra nếu ID hợp lệ
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Sản phẩm không tồn tại!");
}

$id = $_GET['id'];
$product = $productController->getProductDetail($id);

if (!$product) {
    die("Sản phẩm không tồn tại!");
}

// Cập nhật lượt xem sản phẩm
$productController->getProductDetail($id);

// Lấy thông tin giảm giá
$discountInfo = $productController->getDiscountPrice($product['price'], $product['discount']);
$finalPrice = $discountInfo['finalPrice'];
$savingAmount = $discountInfo['savingAmount'];

// Lấy danh sách ảnh sản phẩm
$imageList = explode(',', $product['image']); // Tách ảnh thành mảng

// Lấy danh sách đánh giá sản phẩm
$reviews = $productController->getReviews($id);
$averageRating = $productController->calculateAverage($reviews);
$reviewCount = count($reviews);

// Lấy danh sách sản phẩm nổi bật
$featuredProducts = $productController->getFeatured();

?>



<?php include __DIR__ . '/../views/header.php'; ?>
<link rel="stylesheet" href="/book_apps/Books_shop/public/css/style_product.css">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-5">
            <div id="productImageCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($imageList as $index => $image): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <img src="/book_apps/Books_shop/images/<?= htmlspecialchars(trim($image)) ?>" 
                                class="img-fluid rounded shadow-sm w-100" 
                                alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productImageCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productImageCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
            <div class="mt-2 d-flex justify-content-center">
                <?php foreach ($imageList as $index => $image): ?>
                    <img src="/book_apps/Books_shop/images/<?= htmlspecialchars(trim($image)) ?>" 
                        class="img-thumbnail mx-1" 
                        style="width: 60px; height: 60px; cursor: pointer;" 
                        onclick="document.querySelector('#productImageCarousel .carousel-item.active').classList.remove('active'); document.querySelectorAll('#productImageCarousel .carousel-item')[<?= $index ?>].classList.add('active');">
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-7">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <?php if ($product['discount'] > 0): ?>
                <p class="text-danger fs-4">
                    <strong>Giá:</strong> <span class="text-decoration-line-through"> <?= number_format($product['price'], 0, ',', '.') ?> VND</span>
                    <br>
                    <strong>Giá khuyến mãi:</strong> <span class="fw-bold"> <?= number_format($finalPrice, 0, ',', '.') ?> VND</span>
                    <br>
                    <span class="text-success fw-bold">Tiết kiệm: <?= number_format($savingAmount, 0, ',', '.') ?> VND (<?= $product['discount'] ?>%)</span>
                </p>
            <?php else: ?>
                <p class="text-danger fs-4"><strong>Giá:</strong> <?= number_format($product['price'], 0, ',', '.') ?> VND</p>
            <?php endif; ?>

            <p>
                <strong>Đánh giá:</strong>
                <span class="text-warning">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi <?= $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                    <?php endfor; ?>
                </span> (<?= $reviewCount ?> đánh giá)
            </p>
            <p>
                <strong>Lượt xem:</strong> <?= number_format($product['views']) ?> lần
            </p>
            <p>
                <strong>Số lượng tồn kho:</strong> <?= number_format($product['stock']) ?> cuốn
            </p>
            <p><strong>Mô tả:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <a href="/book_apps/Books_shop/controllers/cart.php?action=add&id=<?= $product['id'] ?>" class="btn btn-warning btn-lg">
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
            </a>
        </div>
    </div>

    <div class="reviews-section mt-5">
        <h4>Đánh giá sản phẩm</h4>
        <?php if ($reviewCount > 0): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review border p-3 mb-3">
                    <strong><?= htmlspecialchars($review['username']) ?></strong>
                    <br>
                    <span class="rating-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi <?= $i <= $review['rating'] ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <p><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Chưa có đánh giá nào.</p>
        <?php endif; ?>
    </div>
    
    <div class="write-review mt-5">
        <h4>Viết đánh giá của bạn</h4>
        <?php if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])): ?>
            <form method="post" action="/book_apps/Books_shop/controllers/review.php">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Đánh giá</label>
                    <select name="rating" class="form-control" required>
                        <option value="5">5 sao</option>
                        <option value="4">4 sao</option>
                        <option value="3">3 sao</option>
                        <option value="2">2 sao</option>
                        <option value="1">1 sao</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nhận xét</label>
                    <textarea name="comment" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
            </form>
        <?php else: ?>
            <p><a href="/book_apps/Books_shop/auth/login.php">Đăng nhập</a> để viết đánh giá.</p>
        <?php endif; ?>
    </div>


    <div class="featured-products mt-5">
        <h4>Sản phẩm nổi bật</h4>
        <div class="row">
            <?php foreach ($featuredProducts as $featured): ?>
                <div class="col-md-3">
                    <div class="card featured-product-card p-2 shadow-sm">
                        <div class="position-relative">
                            <a href="/book_apps/Books_shop/views/product.php?id=<?= $featured['id'] ?>">
                                <?php $featuredImage = explode(',', $featured['image'])[0]; ?>
                                <img src="/book_apps/Books_shop/images/<?= htmlspecialchars(trim($featuredImage)) ?>" class="card-img-top rounded" alt="<?= htmlspecialchars($featured['name']) ?>">
                            </a>
                            <?php if ($featured['discount'] > 0): ?>
                                <span class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 rounded-bottom-left">
                                    -<?= $featured['discount'] ?>%
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body text-center">
                            <h6 class="text-dark"><?= htmlspecialchars($featured['name']) ?></h6>
                            
                            <?php if ($featured['discount'] > 0): ?>
                                <p class="text-muted mb-0"><del><?= number_format($featured['price'], 0, ',', '.') ?> VND</del></p>
                                <p class="text-danger fw-bold">
                                    <?= number_format($featured['price'] * (1 - $featured['discount'] / 100), 0, ',', '.') ?> VND
                                </p>
                            <?php else: ?>
                                <p class="text-danger fw-bold"><?= number_format($featured['price'], 0, ',', '.') ?> VND</p>
                            <?php endif; ?>

                            <a href="/book_apps/Books_shop/views/product.php?id=<?= $featured['id'] ?>" class="btn btn-warning w-100 fw-bold">
                                🛒 Mua ngay
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php include __DIR__ . '/footer.php'; ?>
