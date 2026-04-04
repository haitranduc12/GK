<?php
// Bắt đầu session để quản lý trạng thái đăng nhập và thông báo
session_start();

// Nếu người dùng đã đăng nhập, chuyển hướng họ về trang chủ
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    // Giả sử trang chủ là thu_vien_so_demo.php và nó nằm ở thư mục view
    header("location: thu_vien_so_demo.php");
    exit;
}

$pageTitle = 'Đăng ký tài khoản';
$activePage = 'dang-ky'; // Không có trong nav nhưng có thể cần
$isSubpage = true; // Đánh dấu đây là trang con để header xử lý đường dẫn
include 'header.php';
?>

<!-- Sử dụng layout tương tự trang đăng nhập để nhất quán -->
<main id="main-content" class="form-page-container">
    <form action="../controll/xu_ly_dang_ky.php" method="POST" class="form-container-box" id="register-form">
        <h2>Tạo tài khoản</h2>
        <p style="margin-bottom: 20px; color: #666;">Chào mừng bạn đến với Thư viện số!</p>

        <?php
        // Hiển thị thông báo lỗi nếu có từ file xử lý
        if (isset($_SESSION['error_message'])) {
            echo '<p class="form-message error">' . htmlspecialchars($_SESSION['error_message']) . '</p>';
            unset($_SESSION['error_message']);
        }
        // Hiển thị thông báo thành công nếu có
        if (isset($_SESSION['success_message'])) {
            echo '<p class="form-message success">' . htmlspecialchars($_SESSION['success_message']) . '</p>';
            unset($_SESSION['success_message']);
        }
        ?>

        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit">Đăng ký</button>

        <p class="sub-link">
            Đã có tài khoản? <a href="dang_nhap.php" class="nav-link">Đăng nhập ngay</a>
        </p>
    </form>
</main>

<script>
    // Thêm xác thực mật khẩu phía client để cải thiện UX
    document.getElementById('register-form').addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (password !== confirmPassword) {
            alert('Mật khẩu và mật khẩu xác nhận không khớp. Vui lòng nhập lại.');
            event.preventDefault(); // Ngăn form được gửi đi
        }
    });
</script>

<?php include 'footer.php'; ?>