<?php
if (!function_exists('get_db_connection')) {
    // Hàm này giúp lấy kết nối CSDL một cách an toàn
    function get_db_connection() {
        static $conn = null;
        if ($conn === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            
            define('DB_SERVER', 'localhost');
            define('DB_USERNAME', 'root');
            define('DB_PASSWORD', '');
            define('DB_NAME', 'test');
            
            try {
                $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
                mysqli_set_charset($conn, "utf8mb4");
            } catch (mysqli_sql_exception $e) {
                error_log("Lỗi kết nối MySQL: " . $e->getMessage());
                die("Lỗi: Không thể kết nối đến cơ sở dữ liệu.");
            }
        }
        return $conn;
    }
}

/**
 * Lớp CategoryModel để quản lý các thao tác CSDL với bảng danh_muc.
 */
class CategoryModel
{
    /**
     * Lấy tất cả danh mục.
     */
    public function getAllCategories()
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id, ten_danh_muc FROM danh_muc ORDER BY ten_danh_muc ASC");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Thêm một danh mục mới.
     */
    public function createCategory($categoryName)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("INSERT INTO danh_muc (ten_danh_muc) VALUES (?)");
        $stmt->bind_param("s", $categoryName);
        return $stmt->execute();
    }

    /**
     * Xóa một danh mục.
     */
    public function deleteCategoryById($id)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("DELETE FROM danh_muc WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Các hàm khác như findById, update sẽ được thêm sau
}

/**
 * Lớp ProductModel để quản lý các thao tác CSDL với bảng san_pham.
 * Chúng ta sẽ xây dựng lớp này ở bước tiếp theo.
 */
class ProductModel
{
    /**
     * Lấy tất cả sản phẩm cùng với tên danh mục.
     */
    public function getAllProducts()
    {
        $conn = get_db_connection();
        $sql = "SELECT sp.*, dm.ten_danh_muc 
                FROM san_pham sp 
                LEFT JOIN danh_muc dm ON sp.id_danh_muc = dm.id 
                ORDER BY sp.ngay_tao DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy sản phẩm theo ID danh mục.
     */
    public function getProductsByCategoryId($categoryId)
    {
        $conn = get_db_connection();
        $sql = "SELECT sp.*, dm.ten_danh_muc 
                FROM san_pham sp 
                LEFT JOIN danh_muc dm ON sp.id_danh_muc = dm.id 
                WHERE sp.id_danh_muc = ?
                ORDER BY sp.ngay_tao DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Thêm một sản phẩm mới.
     */
    public function createProduct($name, $description, $price, $categoryId, $imagePath)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("INSERT INTO san_pham (ten_san_pham, mo_ta, gia, id_danh_muc, hinh_anh) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $categoryId, $imagePath);
        return $stmt->execute();
    }

    /**
     * Tìm sản phẩm bằng ID.
     */
    public function findProductById($id)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT * FROM san_pham WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Cập nhật thông tin sản phẩm.
     * Nếu $imagePath là null, không cập nhật hình ảnh.
     */
    public function updateProduct($id, $name, $description, $price, $categoryId, $imagePath = null)
    {
        $conn = get_db_connection();
        if ($imagePath) {
            // Cập nhật cả hình ảnh
            $stmt = $conn->prepare("UPDATE san_pham SET ten_san_pham = ?, mo_ta = ?, gia = ?, id_danh_muc = ?, hinh_anh = ? WHERE id = ?");
            $stmt->bind_param("ssdisi", $name, $description, $price, $categoryId, $imagePath, $id);
        } else {
            // Không cập nhật hình ảnh
            $stmt = $conn->prepare("UPDATE san_pham SET ten_san_pham = ?, mo_ta = ?, gia = ?, id_danh_muc = ? WHERE id = ?");
            $stmt->bind_param("ssdis", $name, $description, $price, $categoryId, $id);
        }
        return $stmt->execute();
    }

    /**
     * Xóa sản phẩm bằng ID.
     */
    public function deleteProductById($id)
    {
        // Trước khi xóa, lấy đường dẫn ảnh để xóa file
        $product = $this->findProductById($id);
        if ($product && $product['hinh_anh']) {
            $imageFullPath = $_SERVER['DOCUMENT_ROOT'] . '/thuvien/' . $product['hinh_anh'];
            if (file_exists($imageFullPath)) {
                unlink($imageFullPath); // Xóa file ảnh
            }
        }
        $conn = get_db_connection();
        $stmt = $conn->prepare("DELETE FROM san_pham WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Tìm kiếm sản phẩm theo từ khóa.
     * Tìm trong tên sản phẩm và mô tả.
     */
    public function searchProducts($searchTerm)
    {
        $conn = get_db_connection();
        $sql = "SELECT sp.*, dm.ten_danh_muc 
                FROM san_pham sp 
                LEFT JOIN danh_muc dm ON sp.id_danh_muc = dm.id 
                WHERE sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ?
                ORDER BY sp.ngay_tao DESC";
        $stmt = $conn->prepare($sql);
        $likeTerm = '%' . $searchTerm . '%';
        $stmt->bind_param("ss", $likeTerm, $likeTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

?>