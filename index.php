<?php
require_once 'config/config.php';
require_once 'config/db.php';
require_once 'controllers/ProductController.php';

$productController = new ProductController();
$products = $productController->getAllProducts();

include 'views/header.php';
include 'views/danh_muc_san_pham.php';
include 'views/footer.php';
?>
