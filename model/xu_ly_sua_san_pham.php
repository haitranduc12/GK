<?php
session_start();
require_once '../model/product_model.php';

// Bảo vệ
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_role"] !== 'admin') {
    header("location: ../view/dang_nhap.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $categoryId = $_POST['category_id'];
    $imagePath = null; // Mặc định là không cập nhật ảnh

    $productModel = new ProductModel();

    // Xử lý upload hình ảnh mới nếu có
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        // Lấy thông tin ảnh cũ để xóa
        $oldProduct = $productModel->findProductById($id);
        $oldImagePath = $oldProduct ? $_SERVER['DOCUMENT_ROOT'] . '/thuvien/' . $oldProduct['hinh_anh'] : '';

        $targetDir = "../uploads/";
        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $imagePath = 'uploads/' . $fileName; // Đường dẫn ảnh mới
                // Xóa ảnh cũ nếu upload ảnh mới thành công
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            } else {
                $_SESSION['message'] = "Lỗi khi tải ảnh lên.";
                $_SESSION['message_type'] = "error";
                header("location: sua_san_pham.php?id=" . $id);
                exit;
            }
        } else {
            $_SESSION['message'] = "Chỉ cho phép upload file ảnh JPG, JPEG, PNG, GIF, WEBP.";
            $_SESSION['message_type'] = "error";
            header("location: sua_san_pham.php?id=" . $id);
            exit;
        }
    }

    // Gọi hàm cập nhật từ model
    if ($productModel->updateProduct($id, $name, $description, $price, $categoryId, $imagePath)) {
        $_SESSION['message'] = "Cập nhật sản phẩm thành công.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Đã có lỗi xảy ra, không thể cập nhật sản phẩm.";
        $_SESSION['message_type'] = "error";
    }

    header("location: quan_ly_san_pham.php");
    exit;
} else {
    // Nếu truy cập trực tiếp, chuyển về trang quản lý
    header("location: quan_ly_san_pham.php");
    exit;
}