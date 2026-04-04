<?php
session_start();
require_once '../model/product_model.php';

// Bảo vệ: Chỉ admin mới có quyền truy cập
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $categoryId = $_GET['id'];

    $categoryModel = new CategoryModel();
    if ($categoryModel->deleteCategoryById($categoryId)) {
        $_SESSION['message'] = "Xóa danh mục thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Lỗi: Không thể xóa danh mục.";
        $_SESSION['message_type'] = "error";
    }
}

header("location: quan_ly_danh_muc.php");
exit;