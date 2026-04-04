<?php
session_start();
require_once '../model/user_model.php';

// Bảo vệ: Chỉ admin mới có quyền truy cập
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    $userModel = new UserModel();
    $errors = [];

    // --- VALIDATION ---
    if (empty($username) || empty($email) || empty($role)) {
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Định dạng email không hợp lệ.";
    }

    // Kiểm tra tên đăng nhập đã tồn tại cho người dùng khác chưa
    if ($userModel->isUsernameExistsForAnotherUser($username, $id)) {
        $errors[] = "Tên đăng nhập này đã được sử dụng.";
    }

    // --- XỬ LÝ ---
    if (empty($errors)) {
        if ($userModel->updateUser($id, $username, $email, $role)) {
            $_SESSION['message'] = "Cập nhật thông tin người dùng thành công.";
            $_SESSION['message_type'] = "success";
            header("location: quan_ly_nguoi_dung.php");
            exit();
        } else {
            $_SESSION['message'] = "Đã có lỗi xảy ra, không thể cập nhật.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        $_SESSION['message'] = implode("<br>", $errors);
        $_SESSION['message_type'] = "error";
    }

    // Nếu có lỗi, quay lại trang sửa
    header("location: sua_nguoi_dung.php?id=" . $id);
    exit();
}