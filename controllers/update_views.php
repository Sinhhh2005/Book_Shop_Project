<?php
require_once '../config/database.php';
require_once '../models/ProductModel.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $productId = (int)$_GET['id'];

    $productModel = new ProductModel(Database::getInstance()->getConnection());
    if ($productModel->updateViews($productId)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}

?>
