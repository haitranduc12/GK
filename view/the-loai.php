<?php
require_once '../model/product_model.php';
$productModel = new ProductModel();
$categoryModel = new CategoryModel();

$categories = $categoryModel->getAllCategories();
$selectedCatId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($selectedCatId) {
    $products = $productModel->getProductsByCategoryId($selectedCatId);
    $selectedCategoryName = '';
    foreach ($categories as $cat) {
        if ($cat['id'] == $selectedCatId) { $selectedCategoryName = $cat['ten_danh_muc']; break; }
    }
    $pageTitle = "Thể loại: " . $selectedCategoryName;
} else {
    $products = $productModel->getAllProducts();
    $pageTitle = "Tất cả thể loại";
}
include 'header.php';
$uploadsBaseUrl = '/thuvien/';
?>

<main id="main-content" class="container">
    <h1 class="section-title fade-in-element"><?php echo $pageTitle; ?></h1>
    
    <div class="category-page-layout">
        <aside class="category-sidebar fade-in-element">
            <h3 class="sidebar-title">Danh mục sách</h3>
            <ul class="category-list">
                <li><a href="the-loai.php" class="<?php echo !$selectedCatId ? 'active' : ''; ?>">Tất cả</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="the-loai.php?id=<?php echo $cat['id']; ?>" 
                           class="<?php echo $selectedCatId == $cat['id'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['ten_danh_muc']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <section class="category-content fade-in-element">
            <?php if (!$selectedCatId): ?>
                <div class="category-grid">
                    <?php foreach ($categories as $cat): ?>
                        <a href="the-loai.php?id=<?php echo $cat['id']; ?>" class="category-card">
                            <i class="fas fa-folder-open" style="font-size: 2rem; color: var(--accent-color);"></i>
                            <h3><?php echo htmlspecialchars($cat['ten_danh_muc']); ?></h3>
                            <p>Khám phá ngay &rarr;</p>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php if (empty($products)): ?>
                        <p>Chưa có sách nào thuộc thể loại này.</p>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <a href="chi_tiet_san_pham.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($product['hinh_anh']); ?>" class="product-image">
                                </a>
                                <div class="product-info">
                                    <h3 class="product-title"><?php echo htmlspecialchars($product['ten_san_pham']); ?></h3>
                                    <span class="status-badge <?php echo ($product['trang_thai'] ?? 1) ? 'status-available' : 'status-unavailable'; ?>">
                                        <?php echo ($product['trang_thai'] ?? 1) ? '● Sẵn có' : '○ Đã mượn'; ?>
                                    </span>
                                    <p class="product-price"><?php echo number_format($product['gia'], 0, ',', '.'); ?> đ</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<style>
    .category-card h3 { margin: 15px 0 5px; color: var(--text-primary); }
    .category-card p { font-size: 0.9em; color: var(--text-secondary); }
    .category-card { text-decoration: none; border: 1px solid var(--border-color); padding: 30px; border-radius: 8px; text-align: center; transition: 0.3s; }
    .category-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: var(--accent-color); }
</style>

<?php include 'footer.php'; ?>