document.addEventListener('DOMContentLoaded', function() {
    // Lấy dữ liệu sách một lần
    const books = getBooksData();
    const pathPrefix = document.body.dataset.pathPrefix || './';

    // --- CÁC HÀM DÙNG CHUNG ---

    // 1. Hiệu ứng header khi cuộn
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        });
    }

    // 2. Hiệu ứng xuất hiện khi cuộn
    function observeFadeInElements() {
        const fadeInElements = document.querySelectorAll('.fade-in-element, .book-card, .review-card, .news-card, .value-item');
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
    observeFadeInElements(); // Chạy lần đầu
    // Tạo một MutationObserver để theo dõi các thay đổi trong DOM và áp dụng lại hiệu ứng
    const mainContent = document.getElementById('main-content');
    if (mainContent) {
        const mutationObserver = new MutationObserver(mutations => {
            for (let mutation of mutations) {
                if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    observeFadeInElements(); // Áp dụng lại cho các phần tử mới
                    addPageTransitionListeners(); // Gắn lại sự kiện chuyển trang
                    break;
                }
            }
        });
        mutationObserver.observe(mainContent, { childList: true, subtree: true });
    }


    // 3. Nút cuộn lên đầu trang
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

    // 4. Hiệu ứng chuyển trang
    document.body.classList.add("loaded");
    function addPageTransitionListeners() {
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.dataset.listenerAttached) return;
            link.addEventListener('click', function(event) {
                const href = this.getAttribute("href");
                if (href && href.charAt(0) !== '#' && !this.getAttribute('target')) {
                    event.preventDefault();
                    document.body.style.opacity = 0;
                    setTimeout(() => { window.location.href = href; }, 500);
                }
            });
            link.dataset.listenerAttached = 'true';
        });
    }
    addPageTransitionListeners();

    // 5. Logic tìm kiếm (chuyển hướng về trang chủ)
    const searchInput = document.querySelector('.search-bar');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    window.location.href = `${pathPrefix}thu_vien_so_demo.php?search=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
    }

    // 6. Tạo dropdown thể loại động
    const categoryDropdown = document.getElementById('category-dropdown');
    function createCategoryDropdown() {
        if (!categoryDropdown) return;
        const categories = [...new Set(books.map(book => book.category).filter(c => c))];
        categoryDropdown.innerHTML = '';

        const allCategoriesItem = document.createElement('li');
        allCategoriesItem.innerHTML = `<a href="${pathPrefix}view/the-loai.php" class="nav-link"><strong>Tất cả thể loại</strong></a>`;
        categoryDropdown.appendChild(allCategoriesItem);

        categories.forEach(category => {
            const categoryURL = `${pathPrefix}view/the-loai.php?category=${encodeURIComponent(category)}`;
            const listItem = document.createElement('li');
            listItem.innerHTML = `<a href="${categoryURL}" class="nav-link">${category}</a>`;
            categoryDropdown.appendChild(listItem);
        });
    }
    createCategoryDropdown();
});