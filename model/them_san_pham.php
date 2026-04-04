<?php
$pageTitle = 'Thêm Sản phẩm';
include 'includes/header.php';
require_once '../model/product_model.php';

$categoryModel = new CategoryModel();
$categories = $categoryModel->getAllCategories();
?>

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
        background-color: #007bff;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1em;
    }
</style>

<div class="content-box">
    <h3>Thêm sản phẩm mới</h3>
    <form action="xu_ly_them_san_pham.php" method="POST" class="form-product" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="category">Danh mục</label>
            <select id="category" name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['ten_danh_muc']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" id="price" name="price" required min="0">
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" name="description"></textarea>
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" id="image" name="image" accept="image/*" required>
        </div>
        <button type="submit">Lưu sản phẩm</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>