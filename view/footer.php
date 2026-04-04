    <footer class="main-footer">
        <div class="footer-container container">
    
            <div class="footer-column contact-info">
                <h3>💌 Liên Hệ</h3>
                <p><strong>Thư viện XXX</strong></p>
                <p>Số X đường Y, Phường Z, Quận A, TP. B</p>
                <p>Email: <a href="mailto:ten@thuvienx.com">ten@thuvienx.com</a></p>
                <p>Điện thoại: 024.X.XXX.XXX</p>
                <p class="working-hours">Giờ làm việc: T2-T6 (8:00-17:00) | T7 (8:00-12:00)</p>
            </div>
    
            <div class="footer-column quick-links">
                <h3>🔗 Liên Kết Nhanh</h3>
                <ul>
                    <li><a href="gioi-thieu.php" class="nav-link">Về Chúng tôi</a></li>
                    <li><a href="the-loai.php" class="nav-link">Tra cứu Danh mục</a></li>
                    <li><a href="tin-tuc.php" class="nav-link">Tin tức & Sự kiện</a></li>
                    <li><a href="dang_ky.php" class="nav-link">Đăng ký thành viên</a></li>
                </ul>
            </div>
    
            <div class="footer-column policies">
                <h3>🔒 Chính Sách</h3>
                <ul>
                    <li><a href="#">Chính sách Bảo mật</a></li>
                    <li><a href="#">Quy định sử dụng</a></li>
                    <li><a href="#">Giải quyết khiếu nại</a></li>
                </ul>
            </div>
    
            <div class="footer-column social-media">
                <h3>🌐 Theo dõi</h3>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    
        <div class="footer-bottom">
            <p>&copy; 2024 Thư viện XXX. Bảo lưu mọi quyền.</p>
        </div>
    </footer>

    <button id="scrollTopBtn" title="Lên đầu trang"><i class="fas fa-arrow-up"></i></button>

    <script>
        // Script dùng chung cho toàn trang
        document.addEventListener('DOMContentLoaded', function() {
            // --- LOGIC NÚT SCROLL TO TOP ---
            const scrollTopBtn = document.getElementById('scrollTopBtn');
            if (scrollTopBtn) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 300) {
                        scrollTopBtn.classList.add('show');
                    } else {
                        scrollTopBtn.classList.remove('show');
                    }
                });

                scrollTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // --- HIỆU ỨNG CHUYỂN TRANG ---
            // Hiệu ứng fade-in khi tải trang
            document.body.classList.add("loaded");

            // Hiệu ứng fade-out khi click vào link có class 'nav-link'
            document.querySelectorAll('a.nav-link').forEach(link => {
                link.addEventListener('click', function(event) {
                    // Chỉ áp dụng cho các link nội bộ, không phải link neo (#) hoặc link mở tab mới
                    if (this.href && this.href.indexOf('#') === -1 && this.target !== '_blank') {
                        event.preventDefault();
                        const href = this.getAttribute("href");
                        document.body.style.opacity = 0;
                        setTimeout(() => { window.location.href = href; }, 500);
                    }
                });
            });
        });
    </script>