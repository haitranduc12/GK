<?php
// Bắt đầu session ở đầu mỗi trang để có thể truy cập biến $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Xác định đường dẫn gốc để các link hoạt động chính xác
// $isSubpage được định nghĩa trong các trang con như dang_ky.php
$pathPrefix = isset($isSubpage) && $isSubpage ? '' : ''; 

// Tính tổng số lượng sản phẩm trong giỏ hàng để tránh lỗi Undefined variable
$cartItemCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartItemCount += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link đến file style.css nằm cùng thư mục view -->
    <link rel="stylesheet" href="<?php echo $pathPrefix; ?>style.css">
    <!-- Thêm FontAwesome để hiển thị icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if (isset($extraCss)): ?>
        <link rel="stylesheet" href="<?php echo $extraCss; ?>">
    <?php endif; ?>
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Thư Viện Số'; ?></title>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="thu_vien_so_demo.php" class="logo">Thư Viện Số</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="thu_vien_so_demo.php" class="nav-link">Trang Chủ</a></li>
                    <li class="dropdown">
                        <a href="the-loai.php" class="nav-link">Thể Loại <i class="fa fa-chevron-down" style="font-size: 0.8em;"></i></a>
                        <ul class="dropdown-menu" id="category-dropdown-header">
                            <li><a href="the-loai.php">Tất cả thể loại</a></li>
                            <!-- Danh mục sẽ được tự động thêm vào đây nếu bạn dùng JS hoặc PHP để load -->
                        </ul>
                    </li>
                    <li><a href="gioi-thieu.php" class="nav-link">Giới Thiệu</a></li>
                    <li><a href="#" class="nav-link">Liên Hệ</a></li>
                </ul>
            </nav>
            <div class="header-right-actions">
                <form action="thu_vien_so_demo.php" method="GET" class="search-form">
                    <input type="search" name="search" placeholder="Tìm kiếm sản phẩm..." class="search-input" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="search-button">🔍</button>
                </form>
                <a href="gio_hang.php" class="cart-icon-link">
                    🛒 <span class="cart-item-count"><?php echo $cartItemCount; ?></span>
                </a>
                <div class="header-auth">
                    <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                        <span class="welcome-user">Chào, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
                        <a href="../controll/xu_ly_dang_xuat.php" class="auth-link">Đăng xuất</a>
                    <?php else: ?>
                        <a href="dang_nhap.php" class="auth-link">Đăng nhập</a>
                        <a href="dang_ky.php" class="auth-link register-btn">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <style>
        /* Thêm style cho phần chào mừng người dùng */
        .header-auth { display: flex; align-items: center; gap: 15px; }
        .header-right-actions { display: flex; align-items: center; gap: 20px; }
        .welcome-user { color: #333; font-weight: 500; }
        .auth-link { text-decoration: none; color: #333; }
        .register-btn { background-color: #3498db; color: white; padding: 8px 12px; border-radius: 4px; }
        .search-form { display: flex; }
        .search-input { border: 1px solid #ccc; padding: 8px; border-radius: 4px 0 0 4px; border-right: none; }
        .search-button { background: #3498db; border: none; color: white; padding: 8px 12px; cursor: pointer; border-radius: 0 4px 4px 0; }
        .site-header .container {
            display: flex; justify-content: space-between; align-items: center;
        }
        .cart-icon-link {
            position: relative;
            font-size: 1.5em;
            color: #333;
            text-decoration: none;
            margin-left: 15px;
            margin-right: 15px;
        }
        .cart-item-count {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #e74c3c;
            color: white;
            font-size: 0.6em;
            padding: 2px 6px;
            border-radius: 50%;
            line-height: 1;
        }
    </style>