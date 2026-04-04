<?php 
// Tiêu đề sẽ được cập nhật bằng JS, nhưng ta có thể đặt tiêu đề mặc định
$pageTitle = "Chi tiết sách - Thư viện số"; 
$activePage = "the-loai"; // Đánh dấu active cho mục Thể loại
$isSubpage = true; 
include 'header.php'; 
?>

    <main id="main-content">
        <div class="container">
            <div id="book-detail-content" class="fade-in-element">
                <!-- Nội dung chi tiết sách sẽ được JS chèn vào đây -->
                <p>Đang tải thông tin sách...</p>
            </div>

            <!-- Khu vực Đánh giá & Bình luận (đứng riêng) -->
            <section id="reviews-section" class="reviews-section fade-in-element" style="display: none;">
                <!-- Nội dung đánh giá sẽ được JS chèn vào đây -->
            </section>

            <!-- Khu vực sách cùng thể loại -->
            <section id="related-books-section" class="related-books-section fade-in-element" style="display: none;">
                <h2 class="section-title">Sách cùng thể loại</h2>
                <div class="book-grid" id="related-books-grid"></div>
            </section>
        </div>
    </main>

<?php 
include 'footer.php'; 
?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const STORAGE_KEY = 'library_books_data';
            const HISTORY_STORAGE_KEY = 'library_borrowing_history';

            // Dữ liệu sách mặc định, bao gồm cả mô tả, trích đoạn...
            // Dữ liệu này sẽ được kết hợp với trạng thái từ localStorage.
            const defaultBookDetails = [
                { id: 1, description: "Một câu chuyện đầy cảm hứng về việc theo đuổi ước mơ và lắng nghe trái tim mình.", excerpts: ["Khi bạn thực lòng mong muốn điều gì, cả vũ trụ sẽ hợp lại giúp bạn đạt được nó.", "Bí mật của cuộc sống chính là ngã bảy lần và đứng dậy tám lần."], reviews: [{author: "Trần An", rating: 5, comment: "Cuốn sách thay đổi cuộc đời tôi!"}, {author: "Lê Bình", rating: 4, comment: "Rất đáng đọc, nhiều triết lý sâu sắc."}] },
                { id: 2, description: "Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử, giúp bạn xây dựng mối quan hệ tốt đẹp.", excerpts: ["Hãy thành thật khen ngợi và chân thành công nhận giá trị của người khác."], reviews: [{author: "Phạm Cường", rating: 5, comment: "Sách gối đầu giường của mọi nhà lãnh đạo."}] },
                { id: 3, description: "Hành trình khám phá các quy luật của vũ trụ, nhân quả và luân hồi qua nhiều kiếp sống.", excerpts: [], reviews: [] },
                { id: 4, description: "Một tác phẩm tâm lý tội phạm kinh điển, đào sâu vào nội tâm phức tạp của con người.", excerpts: [], reviews: [] },
                { id: 5, description: "Câu chuyện về gia đình mafia Corleone, quyền lực, tội ác và lòng trung thành.", excerpts: ["Tôi sẽ đưa ra một lời đề nghị mà hắn không thể từ chối."], reviews: [{author: "Sơn Tùng", rating: 5, comment: "Tuyệt tác!"}] },
                { id: 6, description: "Một câu chuyện triết lý sâu sắc dành cho cả trẻ em và người lớn về tình bạn và tình yêu.", excerpts: ["Người ta chỉ nhìn rõ bằng trái tim. Cái cốt lõi vô hình trong mắt trần."], reviews: [] },
                { id: 7, description: "Tác phẩm kinh điển về ý chí và nghị lực sống phi thường của thế hệ thanh niên trong thời kỳ cách mạng.", excerpts: [], reviews: [] },
                { id: 8, description: "Một câu chuyện hoài niệm về tuổi trẻ, tình yêu, và sự mất mát.", excerpts: [], reviews: [] },
                { id: 9, description: "Cung cấp kiến thức khoa học giúp cha mẹ chăm sóc con một cách đúng đắn và bình tĩnh.", excerpts: [], reviews: [] },
                { id: 10, description: "Một cái nhìn tổng quan hấp dẫn về lịch sử của loài người từ thời kỳ đồ đá đến nay.", excerpts: [], reviews: [] },
                { id: 11, description: "Tên khác là 'Những người khốn khổ', một bức tranh xã hội Pháp thế kỷ 19 đầy bi tráng.", excerpts: [], reviews: [] },
                { id: 12, description: "Câu chuyện tình yêu kinh điển trong bối cảnh Nội chiến Hoa Kỳ.", excerpts: [], reviews: [] },
            ];

            // Hàm lấy dữ liệu sách từ localStorage
            function getBooksData() {
                const storedBooks = localStorage.getItem(STORAGE_KEY);
                if (storedBooks) {
                    return JSON.parse(storedBooks);
                }
                // Nếu không có, nên quay về trang chủ để khởi tạo
                // Nhưng để phòng lỗi, ta sẽ trả về một mảng rỗng
                return [];
            }

            // Hàm lấy/khởi tạo dữ liệu lịch sử
            function getHistoryData() {
                const storedHistory = localStorage.getItem(HISTORY_STORAGE_KEY);
                return storedHistory ? JSON.parse(storedHistory) : [];
            }

            let books = getBooksData(); // Lấy danh sách sách và trạng thái hiện tại
            const bookDetailContainer = document.getElementById('book-detail-content');

            // Lấy ID sách từ URL
            const urlParams = new URLSearchParams(window.location.search);
            const bookId = parseInt(urlParams.get('id'));

            // Tìm sách trong mảng dữ liệu từ localStorage
            const book = books.find(b => b.id === bookId);

            if (book) {
                // Kết hợp thông tin chi tiết (mô tả, review...) vào đối tượng sách
                const bookDetails = defaultBookDetails.find(d => d.id === book.id) || {};
                const fullBookData = { ...book, ...bookDetails };

                document.title = `${fullBookData.title} - Thư viện số`; // Cập nhật tiêu đề trang

                // Hàm để render nội dung chi tiết
                function renderBookDetails(currentBook) {
                const isAvailable = book.status === 'available';

                const bookDetailHTML = `
                    <div class="book-detail-container">
                        <div class="book-cover-wrapper">
                            <img src="${book.cover}" alt="Bìa sách ${book.title}" class="book-cover-large">
                        </div>
                        <div class="book-detail-info">
                            <h1>${book.title}</h1>
                            <p class="book-detail-author">Tác giả: ${book.author}</p>
                            <div class="book-description">
                                <p>${currentBook.description || 'Chưa có mô tả cho sách này.'}</p>
                            </div>
                            ${currentBook.excerpts && currentBook.excerpts.length > 0 ? `
                                <div class="book-excerpts">
                                    <h3>Trích đoạn hay</h3>
                                    ${currentBook.excerpts.map(excerpt => `<div class="excerpt-item"><p>${excerpt}</p></div>`).join('')}
                                </div>
                            ` : ''}
                            <p class="book-detail-status ${isAvailable ? 'status-available' : 'status-borrowed'}">
                                Tình trạng: ${isAvailable ? 'Còn sách' : 'Đã mượn'}
                            </p>
                            <button id="borrow-detail-button" class="borrow-button ${isAvailable ? 'btn-borrow' : 'btn-return'}">
                                ${isAvailable ? 'Đăng ký mượn' : 'Trả sách'}
                            </button>
                        </div>
                    </div>
                `;
                bookDetailContainer.innerHTML = bookDetailHTML;
                addBorrowButtonListener(); // Gắn sự kiện cho nút
                }

                // Hàm xử lý sự kiện mượn/trả
                function handleBorrowReturn() {
                    let history = getHistoryData();
                    const today = new Date().toISOString().split('T')[0]; // Lấy ngày hiện tại dạng YYYY-MM-DD

                    // Thay đổi trạng thái
                    if (book.status === 'available') {
                        book.status = 'borrowed';
                        // Thêm vào lịch sử mượn
                        history.unshift({ id: book.id, borrowDate: today, returnDate: null, status: 'borrowing' });
                    } else {
                        book.status = 'available';
                        // Cập nhật lịch sử: tìm lần mượn gần nhất của sách này mà chưa trả
                        const historyEntry = history.find(item => item.id === book.id && item.status !== 'returned');
                        if (historyEntry) {
                            historyEntry.returnDate = today;
                            historyEntry.status = 'returned';
                        }
                    }
                    
                    // Cập nhật localStorage cho cả sách và lịch sử
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(books));
                    localStorage.setItem(HISTORY_STORAGE_KEY, JSON.stringify(history));

                    // Render lại chi tiết sách để cập nhật giao diện ngay lập tức
                    renderBookDetails(book);

                    // Thông báo cho người dùng (tùy chọn)
                    alert(`Bạn đã ${book.status === 'available' ? 'trả' : 'mượn'} thành công sách "${book.title}"!`);
                }

                function addBorrowButtonListener() {
                    document.getElementById('borrow-detail-button').addEventListener('click', handleBorrowReturn);
                }

                renderBookDetails(fullBookData); // Render lần đầu

                // --- RENDER PHẦN ĐÁNH GIÁ RIÊNG BIỆT ---
                const reviewsSection = document.getElementById('reviews-section');
                const reviews = fullBookData.reviews || [];
                let reviewsHTML = `
                    <h2>Đánh giá & Bình luận</h2>
                    <div class="review-form">
                        <h3>Viết đánh giá của bạn</h3>
                        <div class="form-group">
                            <label>Chấm điểm:</label>
                            <div class="star-rating-input" data-rating="0">
                                <i class="fa-regular fa-star" data-value="1"></i>
                                <i class="fa-regular fa-star" data-value="2"></i>
                                <i class="fa-regular fa-star" data-value="3"></i>
                                <i class="fa-regular fa-star" data-value="4"></i>
                                <i class="fa-regular fa-star" data-value="5"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="review-comment">Bình luận:</label>
                            <textarea id="review-comment" placeholder="Chia sẻ cảm nhận của bạn..."></textarea>
                        </div>
                        <button class="action-button">Gửi đánh giá</button>
                    </div>
                    <div class="review-list">
                `;
                if (reviews.length > 0) {
                    reviews.forEach(review => {
                        const stars = Array(5).fill(0).map((_, i) => 
                            `<i class="fa-${i < review.rating ? 'solid' : 'regular'} fa-star"></i>`
                        ).join('');
                        reviewsHTML += `
                            <div class="review-item">
                                <img src="https://placehold.co/50x50/6c757d/ffffff?text=${review.author.charAt(0)}" alt="Avatar" class="review-avatar">
                                <div class="review-content">
                                    <p class="author">${review.author}</p>
                                    <div class="star-rating">${stars}</div>
                                    <p class="comment">${review.comment}</p>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    reviewsHTML += '<p>Chưa có đánh giá nào cho sách này. Hãy là người đầu tiên đánh giá!</p>';
                }
                reviewsHTML += '</div>';
                reviewsSection.innerHTML = reviewsHTML;
                reviewsSection.style.display = 'block';
                // --- KẾT THÚC RENDER ĐÁNH GIÁ ---

                // Hiển thị sách cùng thể loại
                const relatedBooksSection = document.getElementById('related-books-section');
                const relatedBooksGrid = document.getElementById('related-books-grid');
                
                if (fullBookData.category) {
                    const relatedBooks = books
                        .filter(relatedBook => relatedBook.category === book.category && relatedBook.id !== book.id)
                        .sort(() => 0.5 - Math.random()) // Xáo trộn ngẫu nhiên
                        .slice(0, 5); // Lấy 5 cuốn sách

                    if (relatedBooks.length > 0) {
                        let relatedBooksHTML = '';
                        relatedBooks.forEach(rb => {
                            relatedBooksHTML += `
                                <div class="book-card fade-in-element">
                                    <a href="chi-tiet-sach.php?id=${rb.id}" class="book-link-wrapper nav-link">
                                        <img src="${rb.cover}" alt="Bìa sách ${rb.title}" class="book-cover">
                                        <div class="book-info">
                                            <h3 class="book-title">${rb.title}</h3>
                                            <p class="book-author">${rb.author}</p>
                                        </div>
                                    </a>
                                </div>
                            `;
                        });
                        relatedBooksGrid.innerHTML = relatedBooksHTML;
                        relatedBooksSection.style.display = 'block';
                    }
                }

                observeFadeInElements(); // Kích hoạt hiệu ứng cho các phần tử mới

                // --- LOGIC CHO ĐÁNH GIÁ SAO ---
                const starRatingInput = document.querySelector('.star-rating-input');
                if (starRatingInput) {
                    const stars = starRatingInput.querySelectorAll('.fa-star');
                    stars.forEach(star => {
                        star.addEventListener('mouseover', () => {
                            const rating = star.dataset.value;
                            stars.forEach(s => {
                                s.classList.toggle('fa-solid', s.dataset.value <= rating);
                                s.classList.toggle('fa-regular', s.dataset.value > rating);
                            });
                        });
                        star.addEventListener('click', () => {
                            starRatingInput.dataset.rating = star.dataset.value;
                        });
                        starRatingInput.addEventListener('mouseout', () => {
                            const currentRating = starRatingInput.dataset.rating;
                            stars.forEach(s => s.classList.toggle('fa-solid', s.dataset.value <= currentRating));
                        });
                    });
                }
            } else {
                bookDetailContainer.innerHTML = '<h1>Không tìm thấy sách</h1><p>Sách bạn đang tìm kiếm không tồn tại hoặc đã bị xóa. Vui lòng <a href="../thu_vien_so_demo.php">quay lại trang chủ</a>.</p>';
            }

            // --- LOGIC TẠO DROPDOWN THỂ LOẠI ĐỘNG ---
            const categoryDropdown = document.getElementById('category-dropdown-header');
            function createCategoryDropdown() {
                const categories = [...new Set(books.map(book => book.category).filter(c => c))];
                categoryDropdown.innerHTML = ''; // Xóa menu cũ

                // Thêm mục "Tất cả thể loại" ở đầu
                const allCategoriesItem = document.createElement('li');
                allCategoriesItem.innerHTML = `<a href="the-loai.php" class="nav-link">Tất cả thể loại</a>`;
                categoryDropdown.appendChild(allCategoriesItem);

                // Thêm các thể loại riêng lẻ
                categories.forEach(category => {
                    const categoryURL = `the-loai.php?category=${encodeURIComponent(category)}`;
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `<a href="${categoryURL}" class="nav-link">${category}</a>`;
                    categoryDropdown.appendChild(listItem);
                });
                addPageTransitionListeners(); // Gắn lại sự kiện cho các link mới trong dropdown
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

            // --- LOGIC HIỆU ỨNG ---
            // 1. Hiệu ứng header khi cuộn
            const header = document.querySelector('.site-header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('header-scrolled');
                } else {
                    header.classList.remove('header-scrolled');
                }
            });

            // 2. Hiệu ứng xuất hiện khi cuộn
            function observeFadeInElements() {
                const fadeInElements = document.querySelectorAll('.fade-in-element, .book-card');
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });
                fadeInElements.forEach(el => observer.observe(el));
            }
            observeFadeInElements();
            // --- KẾT THÚC LOGIC HIỆU ỨNG ---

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

            // Logic tìm kiếm (chuyển hướng)
            const searchInput = document.querySelector('.search-bar');
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value.trim();
                    if (searchTerm) {
                        // Chuyển hướng về trang chủ để hiển thị kết quả
                        window.location.href = `../thu_vien_so_demo.php?search=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });
        });
    </script>