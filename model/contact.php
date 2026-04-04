<?php
if (!function_exists('get_db_connection')) {
    // Hàm này giúp lấy kết nối CSDL một cách an toàn
    function get_db_connection() {
        static $conn = null;
        if ($conn === null) {
            // Bật báo cáo lỗi cho mysqli để dễ dàng gỡ lỗi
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
 * Lớp UserModel để quản lý các thao tác CSDL với bảng nguoi_dung.
 * Sử dụng Prepared Statements để bảo mật.
 */
class UserModel
{
    /**
     * Tìm người dùng bằng tên đăng nhập.
     * @return array|null Dữ liệu người dùng hoặc null nếu không tìm thấy.
     */
    public function findUserByUsername($username)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id, ten_dang_nhap, mat_khau, vai_tro FROM nguoi_dung WHERE ten_dang_nhap = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Kiểm tra xem email đã tồn tại chưa.
     * @return bool True nếu tồn tại, False nếu không.
     */
    public function isEmailExists($email)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id FROM nguoi_dung WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    /**
     * Thêm người dùng mới vào CSDL.
     * @return bool True nếu thành công, False nếu thất bại.
     */
    public function createUser($username, $email, $hashed_password)
    {
        $conn = get_db_connection();
        $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, email, mat_khau) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        return $stmt->execute();
    }

    // Các hàm khác như select_all_users, update_user, delete_user sẽ được thêm vào đây
    // cho chức năng quản lý người dùng của Admin.

    /**
     * Lấy tất cả người dùng từ CSDL.
     * @return array Mảng chứa tất cả người dùng.
     */
    public function getAllUsers()
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id, ten_dang_nhap, email, vai_tro, ngay_tao FROM nguoi_dung ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Tìm người dùng bằng ID.
     * @return array|null Dữ liệu người dùng hoặc null nếu không tìm thấy.
     */
    public function findUserById($id)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id, ten_dang_nhap, email, vai_tro FROM nguoi_dung WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Cập nhật thông tin người dùng.
     * @return bool True nếu thành công, False nếu thất bại.
     */
    public function updateUser($id, $username, $email, $role)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("UPDATE nguoi_dung SET ten_dang_nhap = ?, email = ?, vai_tro = ? WHERE id = ?");
        $stmt->bind_param("sssi", $username, $email, $role, $id);
        return $stmt->execute();
    }

    /**
     * Xóa người dùng bằng ID.
     * @return bool True nếu thành công, False nếu thất bại.
     */
    public function deleteUserById($id)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("DELETE FROM nguoi_dung WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Kiểm tra xem tên đăng nhập đã tồn tại cho người dùng khác chưa (khi cập nhật).
     * @return bool True nếu tồn tại, False nếu không.
     */
    public function isUsernameExistsForAnotherUser($username, $userId)
    {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id FROM nguoi_dung WHERE ten_dang_nhap = ? AND id != ?");
        $stmt->bind_param("si", $username, $userId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
}
?>