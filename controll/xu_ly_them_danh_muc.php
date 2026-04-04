<?php
session_start();
require_once '../model/product_model.php';

// Bảo vệ: Chỉ admin mới có quyền truy cập
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['category_name']))) {
    $categoryName = trim($_POST['category_name']);

    $categoryModel = new CategoryModel();
    if ($categoryModel->createCategory($categoryName)) {
        $_SESSION['message'] = "Thêm danh mục thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Đã có lỗi xảy ra, không thể thêm danh mục.";
        $_SESSION['message_type'] = "error";
    }
}

header("location: quan_ly_danh_muc.php");
exit;