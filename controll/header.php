<?php
session_start();

// Bảo vệ trang admin: Kiểm tra xem người dùng đã đăng nhập và có phải là admin không
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    // Nếu không, chuyển hướng về trang đăng nhập
    header("location: ../view/dang_nhap.php");
    exit;
}

// Đường dẫn gốc cho các tài nguyên CSS, JS
$baseUrl = '/thuvien/admin/'; // Thay đổi nếu cần
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Trang Quản Trị' : 'Trang Quản Trị'; ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <header class="admin-header">
                <div class="header-left">
                    <h1><?php echo isset($pageTitle) ? $pageTitle : 'Bảng điều khiển'; ?></h1>
                </div>
                <div class="header-right">
                    <span class="welcome-message">Chào, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
                    <a href="../controll/xu_ly_dang_xuat.php" class="logout-button">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </div>
            </header>
            <main class="admin-main">