<?php
require_once '../model/product_model.php';

$productId = $_GET['id'] ?? null;

if (!$productId || !is_numeric($productId)) {
    // Nếu không có ID hoặc ID không hợp lệ, chuyển về trang chủ
    header("location: thu_vien_so_demo.php");
    exit;
}

$productModel = new ProductModel();
$product = $productModel->findProductById($productId);

if (!$product) {
    // Nếu không tìm thấy sản phẩm, báo lỗi hoặc chuyển hướng
    die("Không tìm thấy sản phẩm.");
}

$pageTitle = htmlspecialchars($product['ten_san_pham']);
include 'header.php';
$uploadsBaseUrl = '/thuvien/';
?>

<main id="main-content" class="container">
    <div class="product-detail-container">
        <div class="product-detail-image">
            <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($product['hinh_anh']); ?>" alt="<?php echo htmlspecialchars($product['ten_san_pham']); ?>">
        </div>
        <div class="product-detail-info">
            <h1><?php echo htmlspecialchars($product['ten_san_pham']); ?></h1>
            <p class="detail-price"><?php echo number_format($product['gia'], 0, ',', '.'); ?> đ</p>
            <p class="detail-status">
                Trạng thái: <span class="status-badge <?php echo ($product['trang_thai'] ?? 1) ? 'status-available' : 'status-unavailable'; ?>">
                    <?php echo ($product['trang_thai'] ?? 1) ? 'Sẵn có' : 'Đã mượn'; ?>
                </span>
            </p>
            <div class="description">
                <h3>Mô tả sản phẩm</h3>
                <p><?php echo nl2br(htmlspecialchars($product['mo_ta'])); ?></p>
            </div>
            <div class="actions">
                <form action="../controll/xu_ly_gio_hang.php" method="POST" style="display: flex; gap: 15px; width: 100%;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                    <button type="submit" name="action" value="add" class="add-to-cart-btn-large" <?php echo !($product['trang_thai'] ?? 1) ? 'disabled style="background-color: #ccc; cursor: not-allowed;"' : ''; ?>>Thêm vào giỏ hàng</button>
                </form>
                
            </div>
        </div>
    </div>
</main>

<style>
    .product-detail-container { display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; margin-top: 40px; }
    .product-detail-image img { width: 100%; border-radius: 8px; }
    .detail-price { font-size: 2em; font-weight: bold; color: #e74c3c; margin: 20px 0; }
    .description { margin-bottom: 30px; line-height: 1.6; }
    .actions { display: flex; gap: 15px; }
    .quantity-input { width: 70px; padding: 10px; text-align: center; border: 1px solid #ccc; border-radius: 4px; }
    .add-to-cart-btn-large { flex-grow: 1; padding: 15px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; font-size: 1.1em; cursor: pointer; }
    .add-to-cart-btn-large:hover { background-color: #c0392b; }
</style>

<?php include 'footer.php'; ?>