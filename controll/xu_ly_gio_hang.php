<?php
session_start();
require_once '../model/product_model.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$productModel = new ProductModel();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];
    $productId = $_POST['product_id'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;

    // Đảm bảo product_id và quantity hợp lệ
    if (!is_numeric($productId) || $productId <= 0) {
        $_SESSION['message'] = "ID sản phẩm không hợp lệ.";
        $_SESSION['message_type'] = "error";
        header("location: " . $_SERVER['HTTP_REFERER'] ?? "../view/thu_vien_so_demo.php");
        exit;
    }
    if (!is_numeric($quantity) || $quantity <= 0) {
        $_SESSION['message'] = "Số lượng không hợp lệ.";
        $_SESSION['message_type'] = "error";
        header("location: " . $_SERVER['HTTP_REFERER'] ?? "../view/thu_vien_so_demo.php");
        exit;
    }

    switch ($action) {
        case 'add':
            $product = $productModel->findProductById($productId);
            if ($product) {
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$productId] = [
                        'id' => $product['id'],
                        'name' => $product['ten_san_pham'],
                        'price' => $product['gia'],
                        'image' => $product['hinh_anh'],
                        'quantity' => $quantity
                    ];
                }
                $_SESSION['message'] = "Đã thêm sản phẩm vào giỏ hàng.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Sản phẩm không tồn tại.";
                $_SESSION['message_type'] = "error";
            }
            break;

        case 'update':
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
                $_SESSION['message'] = "Cập nhật số lượng thành công.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Sản phẩm không có trong giỏ hàng.";
                $_SESSION['message_type'] = "error";
            }
            break;

        case 'remove':
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
                $_SESSION['message'] = "Đã xóa sản phẩm khỏi giỏ hàng.";
                $_SESSION['message_type'] = "success";
            }
            break;

        default:
            $_SESSION['message'] = "Hành động không hợp lệ.";
            $_SESSION['message_type'] = "error";
            break;
    }
}

header("location: " . $_SERVER['HTTP_REFERER'] ?? "../view/gio_hang.php"); // Chuyển hướng về trang trước đó hoặc trang giỏ hàng
exit;
?>