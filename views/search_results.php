<?php
require_once __DIR__ . '/../controllers/SearchController.php';

$searchController = new SearchController();
$data = $searchController->search();

$keyword = htmlspecialchars($data['keyword'] ?? '');
$result = $data['result'] ?? [];
?>
<?php include __DIR__ . '/../views/header.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kết quả tìm kiếm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h3 class="text-center mt-3">Kết quả tìm kiếm cho: <strong><?= $keyword ?></strong></h3>

        <?php if (!empty($result)): ?>
            <div class="row mt-4">
                <?php foreach ($result as $row): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <?php 
                                $images = explode(',', $row['image']); 
                                $firstImage = trim($images[0]); 
                            ?>
                            <img src="/book_apps/Books_shop/images/<?= htmlspecialchars($firstImage) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">

                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                                <p class="card-text text-danger">
                                    <?= number_format($row['price'], 0, ',', '.') ?> VNĐ
                                </p>
                                <a href="product.php?id=<?= $row['id'] ?>" class="btn btn-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-danger">Không tìm thấy sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php include __DIR__ . '/footer.php'; ?>