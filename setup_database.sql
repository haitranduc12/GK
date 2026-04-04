-- Tạo cơ sở dữ liệu nếu chưa tồn tại (tên db khớp với config trong product_model.php)
-- Chọn cơ sở dữ liệu 'test' đã có của bạn
USE test;

-- Tạo bảng danh mục
CREATE TABLE IF NOT EXISTS danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng sản phẩm
CREATE TABLE IF NOT EXISTS san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_san_pham VARCHAR(255) NOT NULL,
    mo_ta TEXT,
    gia DECIMAL(10, 0) NOT NULL,
    hinh_anh VARCHAR(255),
    id_danh_muc INT,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_danh_muc) REFERENCES danh_muc(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng người dùng (cần thiết cho chức năng đăng nhập)
CREATE TABLE IF NOT EXISTS nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    vai_tro ENUM('user', 'admin') DEFAULT 'user',
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm dữ liệu mẫu cho danh mục
INSERT INTO danh_muc (ten_danh_muc) VALUES ('Văn học'), ('Kinh tế'), ('Khoa học'), ('Kỹ năng sống');

-- Thêm dữ liệu mẫu cho sản phẩm (Bạn cần đảm bảo file ảnh tồn tại trong thư mục uploads)
INSERT INTO san_pham (ten_san_pham, mo_ta, gia, id_danh_muc, hinh_anh) VALUES 
('Nhà Giả Kim', 'Tiểu thuyết nổi tiếng của Paulo Coelho.', 79000, 1, 'nha_gia_kim.jpg'),
('Đắc Nhân Tâm', 'Nghệ thuật thu phục lòng người.', 86000, 4, 'dac_nhan_tam.jpg'),
('Sapiens', 'Lược sử loài người.', 150000, 3, 'sapiens.jpg'),
('Kinh Tế Học Hài Hước', 'Góc nhìn lạ về kinh tế.', 120000, 2, 'kinh_te_hoc.jpg');
