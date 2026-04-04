<?php
$pageTitle = 'Quản lý Sản phẩm';
include 'includes/header.php';
require_once '../model/product_model.php';

$productModel = new ProductModel();
$products = $productModel->getAllProducts();

$uploadsBaseUrl = '/thuvien/'; // Đường dẫn gốc tới thư mục uploads
?>

<div class="content-box">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Danh sách Sản phẩm</h3>
        <a href="them_san_pham.php" style="background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
            <i class="fa-solid fa-plus"></i> Thêm Sản phẩm mới
        </a>
    </div>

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
                <th>Hình ảnh</th>
                <th>Tên Sản phẩm</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Chưa có sản phẩm nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                    <td>
                        <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($product['hinh_anh']); ?>" alt="<?php echo htmlspecialchars($product['ten_san_pham']); ?>" width="60" height="60" style="object-fit: cover;">
                    </td>
                    <td><?php echo htmlspecialchars($product['ten_san_pham']); ?></td>
                    <td><?php echo number_format($product['gia'], 0, ',', '.'); ?> đ</td>
                    <td><?php echo htmlspecialchars($product['ten_danh_muc'] ?? 'N/A'); ?></td>
                    <td class="action-buttons">
                        <a href="sua_san_pham.php?id=<?php echo $product['id']; ?>" class="btn-edit"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                        <a href="xu_ly_xoa_san_pham.php?id=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>