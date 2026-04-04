<?php
session_start();

// Đường dẫn tương đối từ 'controll' đến 'model'
require_once '../model/user_model.php';

// Chỉ xử lý khi phương thức là POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu và làm sạch
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $userModel = new UserModel();
    $errors = [];

    // --- VALIDATION ---
    // 1. Kiểm tra các trường có trống không
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }

    // 2. Kiểm tra định dạng email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Định dạng email không hợp lệ.";
    }

    // 3. Kiểm tra mật khẩu khớp nhau
    if ($password !== $confirm_password) {
        $errors[] = "Mật khẩu và mật khẩu xác nhận không khớp.";
    }

    // 4. Kiểm tra độ dài mật khẩu
    if (strlen($password) < 6) {
        $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }

    // 5. Kiểm tra tên đăng nhập đã tồn tại chưa
    if ($userModel->findUserByUsername($username)) {
        $errors[] = "Tên đăng nhập này đã tồn tại. Vui lòng chọn tên khác.";
    }

    // 6. Kiểm tra email đã tồn tại chưa
    if ($userModel->isEmailExists($email)) {
        $errors[] = "Email này đã được sử dụng. Vui lòng chọn email khác.";
    }

    // --- XỬ LÝ ---
    if (empty($errors)) {
        // Mã hóa mật khẩu trước khi lưu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        if ($userModel->createUser($username, $email, $hashed_password)) {
            $_SESSION['success_message'] = "Đăng ký thành công! Bây giờ bạn có thể đăng nhập.";
            header("location: ../view/dang_nhap.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Đã có lỗi xảy ra. Vui lòng thử lại.";
        }
    } else {
        // Lưu lỗi vào session và quay lại trang đăng ký
        $_SESSION['error_message'] = implode("<br>", $errors);
    }

    header("location: ../view/dang_ky.php");
    exit();
}
?>