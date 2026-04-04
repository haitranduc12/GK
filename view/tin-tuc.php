<?php 
$pageTitle = "Tin tức - Thư viện số";
$activePage = "tin-tuc";
$isSubpage = true; // Biến này cho biết đây là trang con
include 'header.php'; 
?>

    <main id="main-content">
        <div class="container">
            <h1 class="section-title">Tin tức & Sự kiện</h1>
            <div class="news-grid">
                <!-- Tin tức mẫu 1 -->
                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1550399105-c4db5fb85c18?q=80&w=2071&auto=format&fit=crop" alt="Sách mới" class="news-image">
                    <div class="news-content">
                        <p class="news-date">Ngày 20 tháng 07, 2024</p>
                        <h2 class="news-title">Thư viện cập nhật hơn 100 đầu sách mới trong tháng 7</h2>
                        <p class="news-excerpt">Chào mừng bạn đọc, trong tháng này chúng tôi đã bổ sung rất nhiều sách hay thuộc các thể loại Khoa học, Văn học và Kỹ năng sống...</p>
                        <a href="#" class="read-more-btn nav-link">Đọc tiếp &rarr;</a>
                    </div>
                </div>
                <!-- Tin tức mẫu 2 -->
                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2070&auto=format&fit=crop" alt="Sự kiện" class="news-image">
                    <div class="news-content">
                        <p class="news-date">Ngày 15 tháng 07, 2024</p>
                        <h2 class="news-title">Sự kiện "Ngày hội đọc sách" và giao lưu tác giả Nguyễn Nhật Ánh</h2>
                        <p class="news-excerpt">Một sự kiện đặc biệt dành cho những người yêu sách. Hãy đến tham gia và có cơ hội nhận chữ ký từ tác giả được yêu thích...</p>
                        <a href="#" class="read-more-btn nav-link">Đọc tiếp &rarr;</a>
                    </div>
                </div>
                <!-- Tin tức mẫu 3 -->
                <div class="news-card">
                    <img src="https://images.unsplash.com/photo-1533669495936-aa3d580175a1?q=80&w=2070&auto=format&fit=crop" alt="Bảo trì" class="news-image">
                    <div class="news-content">
                        <p class="news-date">Ngày 10 tháng 07, 2024</p>
                        <h2 class="news-title">Thông báo bảo trì và nâng cấp hệ thống Thư viện số</h2>
                        <p class="news-excerpt">Để nâng cao chất lượng phục vụ, hệ thống sẽ tạm dừng để bảo trì từ 23:00 ngày 25/07 đến 05:00 ngày 26/07. Mong bạn đọc thông cảm.</p>
                        <a href="#" class="read-more-btn nav-link">Đọc tiếp &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php 
include 'footer.php'; 
?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dữ liệu sách demo (chỉ cần để lấy thể loại)
            const books = [
                { id: 1, category: "Văn học" }, { id: 2, category: "Kỹ năng sống" },
                { id: 3, category: "Tâm linh" }, { id: 4, category: "Văn học" },
                { id: 5, category: "Văn học" }, { id: 6, category: "Thiếu nhi" },
                { id: 7, category: "Văn học" }, { id: 8, category: "Văn học" },
                { id: 9, category: "Gia đình" }, { id: 10, category: "Khoa học" },
                { id: 11, category: "Văn học" }, { id: 12, category: "Văn học" },
            ];

            // --- LOGIC TẠO DROPDOWN THỂ LOẠI ĐỘNG ---
            const categoryDropdown = document.getElementById('category-dropdown-header');
            function createCategoryDropdown() {
                const categories = [...new Set(books.map(book => book.category).filter(c => c))];
                if (!categoryDropdown) return;
                categoryDropdown.innerHTML = ''; // Xóa menu cũ

                const allCategoriesItem = document.createElement('li');
                allCategoriesItem.innerHTML = `<a href="the-loai.php" class="nav-link">Tất cả thể loại</a>`;
                categoryDropdown.appendChild(allCategoriesItem);

                categories.forEach(category => {
                    const categoryURL = `the-loai.php?category=${encodeURIComponent(category)}`;
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `<a href="${categoryURL}" class="nav-link">${category}</a>`;
                    categoryDropdown.appendChild(listItem);
                });
            }
            createCategoryDropdown();

            // Hiệu ứng fade-in
            document.body.classList.add("loaded");

            // Hiệu ứng fade-out khi chuyển trang
            function addPageTransitionListeners() {
                document.querySelectorAll('.nav-link').forEach(link => {
                    if (link.dataset.listenerAttached) return;
                    link.addEventListener('click', function(event) {
                        event.preventDefault();
                        const href = this.getAttribute("href");
                        document.body.style.opacity = 0;
                        setTimeout(() => { window.location.href = href; }, 500);
                    });
                    link.dataset.listenerAttached = 'true';
                });
            }
            addPageTransitionListeners();

            // Logic tìm kiếm (chuyển hướng)
            const searchInput = document.querySelector('.search-bar');
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value.trim();
                    if (searchTerm) {
                        window.location.href = `thu_vien_so_demo.php?search=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });

            // --- LOGIC NÚT SCROLL TO TOP ---
            const scrollTopBtn = document.getElementById('scrollTopBtn');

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
            // --- KẾT THÚC LOGIC NÚT SCROLL TO TOP ---
        });
    </script>