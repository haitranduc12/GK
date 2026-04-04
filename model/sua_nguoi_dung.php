<?php
$pageTitle = 'Sửa Người dùng';
include 'includes/header.php';
require_once '../model/user_model.php';

$userModel = new UserModel();
$user = null;

// Kiểm tra ID hợp lệ
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user = $userModel->findUserById($_GET['id']);
}

// Nếu không tìm thấy người dùng, chuyển hướng về trang quản lý
if (!$user) {
    $_SESSION['message'] = "Không tìm thấy người dùng.";
    $_SESSION['message_type'] = "error";
    header("location: quan_ly_nguoi_dung.php");
    exit;
}
?>

<style>
    /* Thêm style cho form sửa */
    .edit-form .form-group { margin-bottom: 15px; }
    .edit-form label { display: block; margin-bottom: 5px; font-weight: bold; }
    .edit-form input[type="text"], .edit-form input[type="email"], .edit-form select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .edit-form button {
        background-color: #3498db;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1em;
    }
    .edit-form button:hover { background-color: #2980b9; }
</style>

<div class="content-box">
    <form action="xu_ly_sua_nguoi_dung.php" method="POST" class="edit-form">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">

        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['ten_dang_nhap']); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-group">
            <label for="role">Vai trò</label>
            <select id="role" name="role" required>
                <option value="user" <?php echo ($user['vai_tro'] == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo ($user['vai_tro'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>

        <button type="submit">Cập nhật</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>