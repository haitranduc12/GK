<?php
// Xác định trang hiện tại để active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="<?php echo $baseUrl; ?>dashboard.php"><h2>Admin Panel</h2></a>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="<?php echo $baseUrl; ?>dashboard.php"><i class="fa-solid fa-gauge-high"></i> Bảng điều khiển</a>
            </li>
            <li class="<?php echo ($current_page == 'quan_ly_nguoi_dung.php') ? 'active' : ''; ?>">
                <a href="<?php echo $baseUrl; ?>quan_ly_nguoi_dung.php"><i class="fa-solid fa-users"></i> Quản lý Người dùng</a>
            </li>
            <li class="<?php echo ($current_page == 'quan_ly_danh_muc.php') ? 'active' : ''; ?>">
                <a href="<?php echo $baseUrl; ?>quan_ly_danh_muc.php"><i class="fa-solid fa-tags"></i> Quản lý Danh mục</a>
            </li>
            <li class="<?php echo ($current_page == 'quan_ly_san_pham.php') ? 'active' : ''; ?>">
                <a href="<?php echo $baseUrl; ?>quan_ly_san_pham.php"><i class="fa-solid fa-box-archive"></i> Quản lý Sản phẩm</a>
            </li>
            <!-- Các mục quản lý khác sẽ được thêm vào đây -->
        </ul>
    </nav>
</aside>