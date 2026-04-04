<?php
$pageTitle = 'Giỏ hàng của bạn';
$isSubpage = true;
$extraCss = '/thuvien/assets/css/gio_hang.css'; // Thêm CSS cho trang giỏ hàng
include 'header.php';

$uploadsBaseUrl = '/thuvien/';

// Lấy giỏ hàng từ session
$cart = $_SESSION['cart'] ?? [];
$totalPrice = 0;
?>

<main id="main-content" class="container">
    <section class="shopping-cart-section">
        <h1>Giỏ hàng của bạn</h1>

        <?php
        // Hiển thị thông báo (nếu có)
        if (isset($_SESSION['message'])) {
            echo '<div class="form-message ' . $_SESSION['message_type'] . '">' . htmlspecialchars($_SESSION['message']) . '</div>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>

        <?php if (empty($cart)): ?>
            <p>Giỏ hàng của bạn đang trống. <a href="thu_vien_so_demo.php">Tiếp tục mua sắm</a>.</p>
        <?php else: ?>
            <div class="cart-items">
                <?php foreach ($cart as $productId => $item): ?>
                    <?php
                    $itemSubtotal = $item['price'] * $item['quantity'];
                    $totalPrice += $itemSubtotal;
                    ?>
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="<?php echo $uploadsBaseUrl . htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="item-price"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</p>
                            <form action="../controll/xu_ly_gio_hang.php" method="POST" class="quantity-form">
                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                <label for="quantity-<?php echo $productId; ?>">Số lượng:</label>
                                <input type="number" id="quantity-<?php echo $productId; ?>" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" onchange="this.form.submit()">
                                <button type="submit" name="action" value="update" style="display: none;">Cập nhật</button>
                            </form>
                            <form action="../controll/xu_ly_gio_hang.php" method="POST" style="display: inline-block;">
                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                <button type="submit" name="action" value="remove" class="remove-item-btn">Xóa</button>
                            </form>
                        </div>
                        <div class="item-subtotal">
                            <?php echo number_format($itemSubtotal, 0, ',', '.'); ?> đ
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h2>Tổng cộng: <?php echo number_format($totalPrice, 0, ',', '.'); ?> đ</h2>
                <a href="thanh_toan.php" class="checkout-btn">Tiến hành thanh toán</a>
                <a href="thu_vien_so_demo.php" class="continue-shopping-btn">Tiếp tục mua sắm</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>