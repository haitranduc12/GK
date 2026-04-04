<?php
// Bật báo cáo lỗi cho mysqli để dễ dàng gỡ lỗi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'test'); // Đảm bảo đây là tên database chính xác

try {
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    // Đặt bộ ký tự thành utf8mb4 để hỗ trợ đầy đủ Unicode, tốt hơn 'utf8'
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Ghi lại lỗi thay vì hiển thị cho người dùng cuối
    error_log("Lỗi kết nối MySQL: " . $e->getMessage());
    // Hiển thị thông báo lỗi thân thiện
    die("Lỗi: Không thể kết nối đến cơ sở dữ liệu. Vui lòng thử lại sau.");
}
?>