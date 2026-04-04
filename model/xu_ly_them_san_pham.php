<?php
session_start();
require_once '../model/product_model.php';

// Bảo vệ
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $categoryId = $_POST['category_id'];
    $imagePath = '';

    // Xử lý upload hình ảnh
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $targetDir = "../uploads/"; // Thư mục lưu ảnh
        // Tạo tên file duy nhất để tránh ghi đè
        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Kiểm tra định dạng ảnh
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        if (in_array(strtolower($fileType), $allowTypes)) {
            // Upload file lên server
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // Lưu đường dẫn tương đối vào CSDL
                $imagePath = 'uploads/' . $fileName;
            } else {
                $_SESSION['message'] = "Lỗi khi tải ảnh lên.";
                $_SESSION['message_type'] = "error";
                header("location: them_san_pham.php");
                exit;
            }
        } else {
            $_SESSION['message'] = "Chỉ cho phép upload file ảnh JPG, JPEG, PNG, GIF, WEBP.";
            $_SESSION['message_type'] = "error";
            header("location: them_san_pham.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Vui lòng chọn hình ảnh cho sản phẩm.";
        $_SESSION['message_type'] = "error";
        header("location: them_san_pham.php");
        exit;
    }

    $productModel = new ProductModel();
    if ($productModel->createProduct($name, $description, $price, $categoryId, $imagePath)) {
        $_SESSION['message'] = "Thêm sản phẩm thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Đã có lỗi xảy ra, không thể thêm sản phẩm.";
        $_SESSION['message_type'] = "error";
    }

    header("location: quan_ly_san_pham.php");
    exit;
}