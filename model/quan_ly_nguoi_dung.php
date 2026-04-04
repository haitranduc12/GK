<?php 
$pageTitle = 'Quản lý Người dùng';
include 'includes/header.php'; 
require_once '../model/user_model.php';

$userModel = new UserModel();
$users = $userModel->getAllUsers();
?>

<div class="content-box">
    <?php
    // Hiển thị thông báo (nếu có)
    if (isset($_SESSION['message'])) {
        echo '<div class="message ' . $_SESSION['message_type'] . '">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
    ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['ten_dang_nhap']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['vai_tro']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($user['ngay_tao'])); ?></td>
                <td class="action-buttons">
                    <a href="sua_nguoi_dung.php?id=<?php echo $user['id']; ?>" class="btn-edit"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                    <a href="xu_ly_xoa_nguoi_dung.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>