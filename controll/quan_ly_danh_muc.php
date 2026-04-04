<?php
$pageTitle = 'Quản lý Danh mục';
include 'includes/header.php';
require_once '../model/product_model.php';

$categoryModel = new CategoryModel();
$categories = $categoryModel->getAllCategories();
?>

<style>
    .category-management {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 30px;
    }
    .form-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    }
    .form-container h3 { margin-top: 0; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .form-container button {
        background-color: #28a745;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .form-container button:hover { background-color: #218838; }
</style>

<div class="category-management">
    <div class="form-container">
        <h3>Thêm Danh mục mới</h3>
        <form action="xu_ly_them_danh_muc.php" method="POST">
            <div class="form-group">
                <label for="category_name">Tên danh mục</label>
                <input type="text" id="category_name" name="category_name" required>
            </div>
            <button type="submit">Thêm mới</button>
        </form>
    </div>

    <div class="content-box">
        <?php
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
                    <th>Tên Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo htmlspecialchars($category['id']); ?></td>
                    <td><?php echo htmlspecialchars($category['ten_danh_muc']); ?></td>
                    <td class="action-buttons">
                        <a href="xu_ly_xoa_danh_muc.php?id=<?php echo $category['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này không? Việc này có thể ảnh hưởng đến các sản phẩm liên quan.');"><i class="fa-solid fa-trash"></i> Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>