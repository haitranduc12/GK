<?php
$pageTitle = 'Trang Chủ';
include 'header.php';
require_once '../model/product_model.php'; // Gọi model sản phẩm

$productModel = new ProductModel();
$uploadsBaseUrl = '/thuvien/'; // Đường dẫn gốc tới thư mục uploads

$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$pageHeading = 'Sản phẩm nổi bật';
$products = [];

// Nếu có từ khóa tìm kiếm, thực hiện tìm kiếm. Nếu không, hiển thị tất cả sản phẩm.
if (!empty($searchTerm)) {
    $products = $productModel->searchProducts($searchTerm);
    $pageHeading = 'Kết quả tìm kiếm cho: "' . htmlspecialchars($searchTerm) . '"';
} else {
    $products = $productModel->getAllProducts();
}
?>

<main id="main-content" class="container is-loading">
    <section class="hero-section">
        <h1>Chào mừng đến với Thư Viện Số</h1>
        <p>Khám phá kho tàng tri thức và các sản phẩm tuyệt vời của chúng tôi.</p>
    </section>

    <!-- Skeleton Loading Placeholder -->
    <section id="skeleton-container" class="product-grid-section">
        <h2>Đang tải sản phẩm...</h2>
        <div class="product-grid">
            <?php for($i=0; $i<8; $i++): ?>
                <div class="skeleton-card">
                    <div class="skeleton skeleton-img"></div>
                    <div class="skeleton-content">
                        <div class="skeleton skeleton-line" style="width: 80%; height: 20px;"></div>
                        <div class="skeleton skeleton-line" style="width: 40%;"></div>
                        <div class="skeleton skeleton-line" style="width: 100%; margin-top: 15px; height: 40px;"></div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </section>

    <section class="product-grid-section">
        <h2><?php echo $pageHeading; ?></h2>
        <div class="product-grid">
            <?php if (empty($products)): ?>
                <p>Không tìm thấy sản phẩm nào phù hợp.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="chi_tiet_san_pham.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($product['hinh_anh']); ?>" alt="<?php echo htmlspecialchars($product['ten_san_pham']); ?>" class="product-image">
                        </a>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['ten_san_pham']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($product['ten_danh_muc'] ?? 'Chưa phân loại'); ?></p>
                            <span class="status-badge <?php echo ($product['trang_thai'] ?? 1) ? 'status-available' : 'status-unavailable'; ?>">
                                <?php echo ($product['trang_thai'] ?? 1) ? '● Sẵn có' : '○ Đã mượn'; ?>
                            </span>
                            <p class="product-price"><?php echo number_format($product['gia'], 0, ',', '.'); ?> đ</p>
                            <form action="../controll/xu_ly_gio_hang.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" name="action" value="add" class="add-to-cart-btn" <?php echo !($product['trang_thai'] ?? 1) ? 'disabled style="filter: grayscale(1); cursor: not-allowed;"' : ''; ?>>Thêm vào giỏ</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
    /* CSS cho lưới sản phẩm */
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
    .product-card { border: 1px solid #eee; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: transform 0.2s; }
    .product-card:hover { transform: translateY(-5px); }
    .product-card a { text-decoration: none; color: inherit; }
    .product-image { width: 100%; height: 200px; object-fit: cover; }
    .product-info { padding: 15px; }
    .product-title { font-size: 1.1em; margin: 0 0 5px 0; }
    .product-category { font-size: 0.8em; color: #777; margin: 0 0 10px 0; }
    .product-price { font-size: 1.2em; font-weight: bold; color: #e74c3c; margin: 0 0 15px 0; }
    .add-to-cart-btn { display: block; width: 100%; padding: 10px; background-color: #3498db; color: white; text-align: center; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; font-size: 1em; }
    .add-to-cart-btn:hover { background-color: #2980b9; }
</style>

<script>
    // Loại bỏ class is-loading sau khi tài liệu đã sẵn sàng để ẩn skeleton và hiện nội dung thật
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            document.getElementById('main-content').classList.remove('is-loading');
        }, 500); // Giả lập độ trễ 0.5s để hiệu ứng mượt mà
    });
</script>

<?php include 'footer.php'; ?>