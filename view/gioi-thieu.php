<?php 
$pageTitle = "Giới thiệu - Thư viện số";
$activePage = "gioi-thieu";
$isSubpage = true; // Biến này cho biết đây là trang con
include 'header.php'; 
?>

    <main id="main-content">
        <div class="container">
            <section class="hero-section fade-in-element">
                <h1>Về Thư Viện Số</h1>
                <p>Lan tỏa tri thức, kết nối đam mê. Nơi mọi người có thể tiếp cận kho tàng kiến thức vô tận một cách dễ dàng và hoàn toàn miễn phí.</p>
            </section>

            <section class="content-section fade-in-element">
                <h2>Sứ mệnh & Tầm nhìn</h2>
                <div class="mission-vision">
                    <div class="mission">
                        <h3>Sứ mệnh</h3>
                        <p>Chúng tôi tin rằng tri thức là sức mạnh và mọi người đều có quyền tiếp cận với nó. Sứ mệnh của Thư viện số là xây dựng một nền tảng mở, nơi bạn đọc từ khắp mọi nơi có thể tìm kiếm, khám phá và mượn đọc hàng ngàn đầu sách giá trị, góp phần nâng cao văn hóa đọc trong cộng đồng.</p>
                    </div>
                    <div class="vision">
                        <h3>Tầm nhìn</h3>
                        <p>Trở thành thư viện số hàng đầu tại Việt Nam, tiên phong trong việc ứng dụng công nghệ để tạo ra một không gian đọc hiện đại, thân thiện và không giới hạn. Chúng tôi hướng tới một tương lai nơi tri thức được chia sẻ rộng rãi, thúc đẩy sự phát triển bền vững của xã hội.</p>
                    </div>
                </div>
            </section>

            <section class="content-section fade-in-element">
                <h2>Giá trị cốt lõi</h2>
                <div class="core-values">
                    <div class="value-item">
                        <i class="fas fa-book-open"></i>
                        <h3>Mở & Miễn phí</h3>
                        <p>Cam kết cung cấp quyền truy cập tri thức cho tất cả mọi người mà không có rào cản về chi phí.</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-users"></i>
                        <h3>Hướng đến cộng đồng</h3>
                        <p>Xây dựng một cộng đồng đọc giả vững mạnh, nơi mọi người có thể chia sẻ và học hỏi lẫn nhau.</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-lightbulb"></i>
                        <h3>Đổi mới & Sáng tạo</h3>
                        <p>Luôn tìm tòi, áp dụng công nghệ mới để cải thiện trải nghiệm người dùng và chất lượng dịch vụ.</p>
                    </div>
                </div>
            </section>

            <section class="content-section fade-in-element">
                <h2>Lịch sử hình thành</h2>
                <p>Thư viện số được khởi xướng vào năm 2024 bởi một nhóm những người trẻ đam mê sách và công nghệ. Bắt đầu từ một ý tưởng nhỏ về việc số hóa những cuốn sách cũ, dự án đã nhanh chóng phát triển thành một nền tảng hoàn chỉnh với sự đóng góp của nhiều tình nguyện viên và sự ủng hộ của cộng đồng. Chúng tôi tự hào về hành trình đã qua và luôn nỗ lực không ngừng để mang lại nhiều giá trị hơn nữa.</p>
            </section>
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

            // --- LOGIC HIỆU ỨNG ---
            function observeFadeInElements() {
                const fadeInElements = document.querySelectorAll('.fade-in-element');
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1
                });
                fadeInElements.forEach(el => observer.observe(el));
            }
            observeFadeInElements();
        });
    </script>