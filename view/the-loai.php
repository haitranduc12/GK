<?php
    include 'header.php';
?>

    <main id="main-content">
        <div class="container">
            <h1 class="section-title" id="page-title">Khám phá theo thể loại</h1>
            <div class="category-page-layout">
                <aside class="category-sidebar">
                    <h2 class="sidebar-title">Danh mục</h2>
                    <ul class="category-list" id="category-list">
                        <!-- Danh mục sẽ được JS chèn vào đây -->
                    </ul>
                </aside>
                <section class="category-content">
                    <div class="category-grid" id="category-grid-view">
                        <!-- Thẻ thể loại sẽ được JS chèn vào đây -->
                    </div>
                    <div class="book-grid" id="category-book-grid">
                        <!-- Sách theo thể loại sẽ được JS chèn vào đây -->
                    </div>
                    <p id="no-results-message">Không có sách nào trong thể loại này.</p>
                </section>
            </div>
        </div>
    </main>

<?php
    include 'footer.php';
?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dữ liệu sách demo (thêm thuộc tính 'category')
            const books = [
                { id: 1, title: "Nhà Giả Kim", author: "Paulo Coelho", cover: "../images/nha-gia-kim.jpg", status: "available", category: "Văn học" },
                { id: 2, title: "Đắc Nhân Tâm", author: "Dale Carnegie", cover: "../images/dac-nhan-tam.jpg", status: "borrowed", category: "Kỹ năng sống" },
                { id: 3, title: "Muôn Kiếp Nhân Sinh", author: "Nguyên Phong", cover: "../images/muon-kiep-nhan-sinh.jpg", status: "available", category: "Tâm linh" },
                { id: 4, title: "Tội Ác và Hình Phạt", author: "Fyodor Dostoevsky", cover: "../images/bo-gia.jpg", status: "available", category: "Văn học" },
                { id: 5, title: "Bố Già", author: "Mario Puzo", cover: "../images/bo-gia.jpg", status: "borrowed", category: "Văn học" },
                { id: 6, title: "Hoàng Tử Bé", author: "Antoine de Saint-Exupéry", cover: "../images/hoang-tu-be.jpg", status: "available", category: "Thiếu nhi" },
                { id: 7, title: "Thép Đã Tôi Thế Đấy", author: "Nikolai Ostrovsky", cover: "../images/thep-da-toi-the-day.jpg", status: "available", category: "Văn học" },
                { id: 8, title: "Rừng Na Uy", author: "Haruki Murakami", cover: "../images/rung-na-uy.jpg", status: "borrowed", category: "Văn học" },
                { id: 9, title: "Để Con Được Ốm", author: "BS. Trí Đoàn", cover: "../images/de-con-duoc-om.jpg", status: "available", category: "Gia đình" },
                { id: 10, title: "Sapiens: Lược Sử Loài Người", author: "Yuval Noah Harari", cover: "../images/sapiens.jpg", status: "available", category: "Khoa học" },
                { id: 11, title: "Người Tù Khổ Sai", author: "Victor Hugo", cover: "../images/nguoi-tu-kho-sai.jpg", status: "available", category: "Văn học" },
                { id: 12, title: "Cuốn Theo Chiều Gió", author: "Margaret Mitchell", cover: "../images/cuon-theo-chieu-gio.jpg", status: "borrowed", category: "Văn học" },
            ];

            const categoryListContainer = document.getElementById('category-list');
            const bookGridContainer = document.getElementById('category-book-grid');
            const categoryGridView = document.getElementById('category-grid-view');
            const noResultsMessage = document.getElementById('no-results-message');
            const categoryDropdownHeader = document.getElementById('category-dropdown-header');
            const pageTitle = document.getElementById('page-title');

            // 1. Lấy danh sách các thể loại duy nhất từ mảng sách
            const categories = [...new Set(books.map(book => book.category).filter(c => c))];

            // 2. Hàm hiển thị các thẻ thể loại
            function renderCategoryGrid() {
                categoryGridView.innerHTML = '';
                bookGridContainer.style.display = 'none';
                categoryGridView.style.display = 'grid';
                noResultsMessage.style.display = 'none';
                pageTitle.innerHTML = 'Khám phá theo thể loại';

                categories.forEach(category => {
                    const bookCount = books.filter(b => b.category === category).length;
                    const card = document.createElement('a');
                    card.className = 'category-card';
                    card.dataset.category = category;
                    card.innerHTML = `
                        <h3>${category}</h3>
                        <p>${bookCount} đầu sách</p>
                    `;
                    categoryGridView.appendChild(card);
                });
            }

            // 3. Hàm hiển thị danh sách thể loại ra sidebar và header
            function populateCategoryLists() {
                const sidebarCategories = ['Tất cả', ...categories];
                categoryListContainer.innerHTML = '';
                categoryDropdownHeader.innerHTML = '';
                sidebarCategories.forEach(category => {
                    // Sidebar
                    const li = document.createElement('li');
                    const link = document.createElement('a');
                    link.textContent = category;
                    link.dataset.category = category;
                    li.appendChild(link);
                    categoryListContainer.appendChild(li);
                });

                // Header Dropdown
                const allCategoriesItem = document.createElement('li');
                allCategoriesItem.innerHTML = `<a href="the-loai.php" class="nav-link"><strong>Tất cả thể loại</strong></a>`;
                categoryDropdownHeader.appendChild(allCategoriesItem);
                
                categories.forEach(category => {
                    // Header Dropdown
                    const categoryURL = `the-loai.php?category=${encodeURIComponent(category)}`;
                    const headerLi = document.createElement('li');
                    headerLi.innerHTML = `<a href="${categoryURL}" class="nav-link">${category}</a>`;
                    categoryDropdownHeader.appendChild(headerLi);
                });

                addPageTransitionListeners();
            }

            // 4. Hàm hiển thị sách theo thể loại
            function renderBooksByCategory(selectedCategory) {
                categoryGridView.style.display = 'none';
                bookGridContainer.style.display = 'grid';

                bookGridContainer.innerHTML = '';
                let booksToRender;

                if (selectedCategory === 'Tất cả') {
                    booksToRender = books;
                } else {
                    booksToRender = books.filter(book => book.category === selectedCategory);
                }

                // Cập nhật tiêu đề trang
                pageTitle.innerHTML = `
                    Thể loại: ${selectedCategory}
                    <a class="back-button" id="back-to-categories"> &larr; Quay lại tất cả thể loại</a>
                `;

                if (booksToRender.length === 0) {
                    noResultsMessage.style.display = 'block';
                } else {
                    noResultsMessage.style.display = 'none';
                }

                booksToRender.forEach(book => {
                    const bookDetailURL = `chi-tiet-sach.php?id=${book.id}`;
                    const bookCardHTML = `
                        <div class="book-card" data-id="${book.id}">
                            <a href="${bookDetailURL}" class="book-link-wrapper nav-link">
                                <img src="${book.cover}" alt="Bìa sách ${book.title}" class="book-cover">
                                <div class="book-info">
                                    <h3 class="book-title">${book.title}</h3>
                                    <p class="book-author">${book.author}</p>
                                </div>
                            </a>
                        </div>
                    `;
                    bookGridContainer.innerHTML += bookCardHTML;
                });
                addPageTransitionListeners(); // Gắn lại hiệu ứng chuyển trang cho các link sách mới
            }

            // 5. Thêm sự kiện click
            categoryListContainer.addEventListener('click', function(e) {
                if (e.target.tagName === 'A') {
                    const currentActive = document.querySelector('.category-list a.active');
                    if (currentActive) currentActive.classList.remove('active');
                    e.target.classList.add('active');

                    const selectedCategory = e.target.dataset.category;
                    renderBooksByCategory(selectedCategory);
                }
            });
            
            categoryGridView.addEventListener('click', function(e) {
                const card = e.target.closest('.category-card');
                if (card) {
                    const selectedCategory = card.dataset.category;
                    renderBooksByCategory(selectedCategory);
                    // Cập nhật active state trên sidebar
                    const currentActive = document.querySelector('.category-list a.active');
                    if (currentActive) currentActive.classList.remove('active');
                    document.querySelector(`.category-list a[data-category="${selectedCategory}"]`).classList.add('active');
                }
            });

            // Sự kiện cho nút "Quay lại"
            pageTitle.addEventListener('click', function(e) {
                if (e.target.id === 'back-to-categories') {
                    renderCategoryGrid();
                    const currentActive = document.querySelector('.category-list a.active');
                    if (currentActive) currentActive.classList.remove('active');
                }
            });

            // 6. Logic khởi tạo trang
            populateCategoryLists();
            const urlParams = new URLSearchParams(window.location.search);
            const categoryFromUrl = urlParams.get('category');

            if (categoryFromUrl) {
                renderBooksByCategory(decodeURIComponent(categoryFromUrl));
                document.querySelector(`.category-list a[data-category="${decodeURIComponent(categoryFromUrl)}"]`).classList.add('active');
            } else {
                renderCategoryGrid(); // Hiển thị lưới thể loại ban đầu
            }

            function addPageTransitionListeners() {
                // Hàm này giờ đây chỉ cần đảm bảo các link mới được tạo (sách, thể loại)
                // cũng có hiệu ứng chuyển trang. Logic chính đã được chuyển vào footer.php
                // và sẽ tự áp dụng cho các link có sẵn khi tải trang.
            }
        });
    </script>