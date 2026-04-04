<?php
session_start();
require_once '../model/user_model.php';

// Bảo vệ: Chỉ admin mới có quyền truy cập
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $userId = $_GET['id'];

    // Ngăn admin tự xóa chính mình
    if ($userId == $_SESSION['user_id']) {
        $_SESSION['message'] = "Bạn không thể xóa tài khoản của chính mình!";
        $_SESSION['message_type'] = "error";
        header("location: quan_ly_nguoi_dung.php");
        exit;
    }

    $userModel = new UserModel();
    if ($userModel->deleteUserById($userId)) {
        $_SESSION['message'] = "Xóa người dùng thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Đã có lỗi xảy ra, không thể xóa người dùng.";
        $_SESSION['message_type'] = "error";
    }
}

header("location: quan_ly_nguoi_dung.php");
exit;