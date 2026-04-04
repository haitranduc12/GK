<?php
session_start();
require_once '../model/product_model.php';

// Bảo vệ
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $productId = $_GET['id'];

    $productModel = new ProductModel();
    if ($productModel->deleteProductById($productId)) {
        $_SESSION['message'] = "Xóa sản phẩm thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Lỗi: Không thể xóa sản phẩm.";
        $_SESSION['message_type'] = "error";
    }
}

header("location: quan_ly_san_pham.php");
exit;