<?php
// Bắt đầu session để quản lý trạng thái đăng nhập và thông báo
session_start();

// --- DEBUGGING ---
// Nếu người dùng đã đăng nhập, chuyển hướng họ về trang chủ
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: thu_vien_so_demo.php"); // Hoặc trang chính của bạn
    exit;
}

$pageTitle = "Đăng nhập - Thư viện số";
include 'header.php';
?>
<!-- Thêm CSS trực tiếp vào đây để áp dụng giao diện mới -->
<style>
    /* Gỡ bỏ các style mặc định của main-content để form được căn giữa trang */
    #main-content {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh; /* Chiều cao tối thiểu để căn giữa theo chiều dọc */
        padding: 20px 0;
    }

    /* CSS cho container form */
    .login-container {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 100%;
        max-width: 400px; /* Giới hạn chiều rộng tối đa */
    }

    /* CSS cho tiêu đề */
    .login-container h2 {
        color: #333;
        margin-bottom: 30px;
        font-size: 2em;
    }

    /* CSS cho các input và label */
    .login-container .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .login-container label {
        display: block;
        margin-bottom: 8px;
        color: #555;
        font-weight: bold;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 12px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 1em;
        box-sizing: border-box; /* Đảm bảo padding không làm tăng kích thước */
    }

    /* CSS cho nút Đăng Nhập */
    .login-container button[type="submit"] {
        background-color: #007bff;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
        width: 100%;
        transition: background-color 0.3s ease;
    }

    .login-container button[type="submit"]:hover {
        background-color: #0056b3;
    }

    /* CSS cho link "Chưa có tài khoản" */
    .login-container .register-link {
        display: block;
        margin-top: 20px;
        color: #007bff;
        text-decoration: none;
        font-size: 0.9em;
        transition: color 0.3s ease;
    }

    .login-container .register-link:hover {
        color: #0056b3;
        text-decoration: underline;
    }
    .form-message.error {
        color: #D8000C;
        background-color: #FFD2D2;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
    }
</style>

<main id="main-content" class="form-page-container">
    <form action="../controll/xu_ly_dang_nhap.php" method="post" class="form-container-box">
        <h2>Đăng Nhập</h2>
        <?php
        // Giữ lại logic hiển thị lỗi
        if (isset($_SESSION['error_message'])) {
            echo '<p class="form-message error">' . htmlspecialchars($_SESSION['error_message']) . '</p>';
            unset($_SESSION['error_message']);
        }
        ?>
        <div class="form-group">
            <label for="username">Tên đăng nhập:</label>
            <!-- Giữ lại name="username" để tương thích với file xử lý -->
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu:</label>
            <!-- Giữ lại name="password" để tương thích với file xử lý -->
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Đăng Nhập</button>
        <!-- Giữ lại link đến trang đăng ký hiện tại -->
        <a href="dang_ky.php" class="sub-link">Chưa có tài khoản? Đăng ký ngay</a>
    </form>
</main>

<?php include 'footer.php'; ?>