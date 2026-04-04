<?php
session_start();

require_once '../model/user_model.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error_message'] = "Vui lòng nhập cả tên đăng nhập và mật khẩu.";
        header("location: ../view/dang_nhap.php");
        exit();
    }

    $userModel = new UserModel();
    $user = $userModel->findUserByUsername($username);

    // Kiểm tra người dùng có tồn tại và mật khẩu có đúng không
    if ($user && password_verify($password, $user['mat_khau'])) {
        // Đăng nhập thành công, lưu thông tin vào session
        $_SESSION["loggedin"] = true;
        $_SESSION["user_id"] = $user['id'];
        $_SESSION["username"] = $user['ten_dang_nhap'];
        $_SESSION["user_role"] = $user['vai_tro'];

        // Phân luồng: nếu là admin thì vào trang admin, ngược lại vào trang chủ
        if ($user['vai_tro'] === 'admin') {
            // Chuyển hướng đến trang quản trị (sẽ tạo sau)
            header("location: ../admin/dashboard.php");
        } else {
            // Chuyển hướng đến trang chủ cho người dùng
            header("location: ../view/thu_vien_so_demo.php");
        }
        exit();

    } else {
        // Đăng nhập thất bại
        $_SESSION['error_message'] = "Tên đăng nhập hoặc mật khẩu không đúng.";
        header("location: ../view/dang_nhap.php");
        exit();
    }
} else {
    // Nếu không phải POST, chuyển về trang đăng nhập
    header("location: ../view/dang_nhap.php");
    exit();
}
?>