<?php
$pageTitle = 'Sửa Sản phẩm';
include 'includes/header.php';
require_once '../model/product_model.php';

$productModel = new ProductModel();
$categoryModel = new CategoryModel();

$product = null;
$productId = $_GET['id'] ?? null;

// Kiểm tra ID hợp lệ và lấy thông tin sản phẩm
if ($productId && is_numeric($productId)) {
    $product = $productModel->findProductById($productId);
}

// Nếu không tìm thấy sản phẩm, chuyển hướng về trang quản lý
if (!$product) {
    $_SESSION['message'] = "Không tìm thấy sản phẩm.";
    $_SESSION['message_type'] = "error";
    header("location: quan_ly_san_pham.php");
    exit;
}

$categories = $categoryModel->getAllCategories();
$uploadsBaseUrl = '/thuvien/';
?>

<!-- Sử dụng lại style từ trang thêm sản phẩm -->
<style>
    .form-product .form-group { margin-bottom: 15px; }
    .form-product label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-product input[type="text"],
    .form-product input[type="number"],
    .form-product select,
    .form-product textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .form-product textarea { min-height: 120px; }
    .form-product button {
        background-color: #3498db;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1em;
    }
    .current-image { max-width: 150px; max-height: 150px; display: block; margin-top: 10px; border-radius: 5px; }
</style>

<div class="content-box">
    <h3>Sửa thông tin sản phẩm</h3>
    <form action="xu_ly_sua_san_pham.php" method="POST" class="form-product" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
        
        <div class="form-group">
            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['ten_san_pham']); ?>" required>
        </div>
        <div class="form-group">
            <label for="category">Danh mục</label>
            <select id="category" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($product['id_danh_muc'] == $category['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['ten_danh_muc']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($product['gia']); ?>" required min="0">
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($product['mo_ta']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh mới (để trống nếu không muốn thay đổi)</label>
            <input type="file" id="image" name="image" accept="image/*">
            <p>Ảnh hiện tại:</p>
            <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($product['hinh_anh']); ?>" alt="Ảnh hiện tại" class="current-image">
        </div>
        <button type="submit">Cập nhật sản phẩm</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>