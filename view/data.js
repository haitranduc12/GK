const STORAGE_KEY = 'library_books_data';
const HISTORY_STORAGE_KEY = 'library_borrowing_history';

// Dữ liệu sách mặc định
const defaultBooks = [
    { id: 1, title: "Nhà Giả Kim", author: "Paulo Coelho", cover: "images/nha-gia-kim.jpg", status: "available", category: "Văn học", featured: true, description: "Một câu chuyện đầy cảm hứng về việc theo đuổi ước mơ và lắng nghe trái tim mình.", excerpts: ["Khi bạn thực lòng mong muốn điều gì, cả vũ trụ sẽ hợp lại giúp bạn đạt được nó.", "Bí mật của cuộc sống chính là ngã bảy lần và đứng dậy tám lần."], reviews: [{author: "Trần An", rating: 5, comment: "Cuốn sách thay đổi cuộc đời tôi!"}, {author: "Lê Bình", rating: 4, comment: "Rất đáng đọc, nhiều triết lý sâu sắc."}] },
    { id: 2, title: "Đắc Nhân Tâm", author: "Dale Carnegie", cover: "images/dac-nhan-tam.jpg", status: "borrowed", category: "Kỹ năng sống", featured: true, description: "Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử, giúp bạn xây dựng mối quan hệ tốt đẹp.", excerpts: ["Hãy thành thật khen ngợi và chân thành công nhận giá trị của người khác."], reviews: [{author: "Phạm Cường", rating: 5, comment: "Sách gối đầu giường của mọi nhà lãnh đạo."}] },
    { id: 3, title: "Muôn Kiếp Nhân Sinh", author: "Nguyên Phong", cover: "images/muon-kiep-nhan-sinh.jpg", status: "available", category: "Tâm linh", featured: true, description: "Hành trình khám phá các quy luật của vũ trụ, nhân quả và luân hồi qua nhiều kiếp sống.", excerpts: [], reviews: [] },
    { id: 4, title: "Tội Ác và Hình Phạt", author: "Fyodor Dostoevsky", cover: "images/bo-gia.jpg", status: "available", category: "Văn học", featured: false, description: "Một tác phẩm tâm lý tội phạm kinh điển, đào sâu vào nội tâm phức tạp của con người.", excerpts: [], reviews: [] },
    { id: 5, title: "Bố Già", author: "Mario Puzo", cover: "images/bo-gia.jpg", status: "borrowed", category: "Văn học", featured: true, description: "Câu chuyện về gia đình mafia Corleone, quyền lực, tội ác và lòng trung thành.", excerpts: ["Tôi sẽ đưa ra một lời đề nghị mà hắn không thể từ chối."], reviews: [{author: "Sơn Tùng", rating: 5, comment: "Tuyệt tác!"}] },
    { id: 6, title: "Hoàng Tử Bé", author: "Antoine de Saint-Exupéry", cover: "images/hoang-tu-be.jpg", status: "available", category: "Thiếu nhi", featured: false, description: "Một câu chuyện triết lý sâu sắc dành cho cả trẻ em và người lớn về tình bạn và tình yêu.", excerpts: ["Người ta chỉ nhìn rõ bằng trái tim. Cái cốt lõi vô hình trong mắt trần."], reviews: [] },
    { id: 7, title: "Thép Đã Tôi Thế Đấy", author: "Nikolai Ostrovsky", cover: "images/thep-da-toi-the-day.jpg", status: "available", category: "Văn học", featured: false, description: "Tác phẩm kinh điển về ý chí và nghị lực sống phi thường của thế hệ thanh niên trong thời kỳ cách mạng.", excerpts: [], reviews: [] },
    { id: 8, title: "Rừng Na Uy", author: "Haruki Murakami", cover: "images/rung-na-uy.jpg", status: "borrowed", category: "Văn học", featured: false, description: "Một câu chuyện hoài niệm về tuổi trẻ, tình yêu, và sự mất mát.", excerpts: [], reviews: [] },
    { id: 9, title: "Để Con Được Ốm", author: "BS. Trí Đoàn", cover: "images/de-con-duoc-om.jpg", status: "available", category: "Gia đình", featured: true, description: "Cung cấp kiến thức khoa học giúp cha mẹ chăm sóc con một cách đúng đắn và bình tĩnh.", excerpts: [], reviews: [] },
    { id: 10, title: "Sapiens: Lược Sử Loài Người", author: "Yuval Noah Harari", cover: "images/sapiens.jpg", status: "available", category: "Khoa học", featured: true, description: "Một cái nhìn tổng quan hấp dẫn về lịch sử của loài người từ thời kỳ đồ đá đến nay.", excerpts: [], reviews: [] },
    { id: 11, title: "Người Tù Khổ Sai", author: "Victor Hugo", cover: "images/nguoi-tu-kho-sai.jpg", status: "available", category: "Văn học", featured: false, description: "Tên khác là 'Những người khốn khổ', một bức tranh xã hội Pháp thế kỷ 19 đầy bi tráng.", excerpts: [], reviews: [] },
    { id: 12, title: "Cuốn Theo Chiều Gió", author: "Margaret Mitchell", cover: "images/cuon-theo-chieu-gio.jpg", status: "borrowed", category: "Văn học", featured: false, description: "Câu chuyện tình yêu kinh điển trong bối cảnh Nội chiến Hoa Kỳ.", excerpts: [], reviews: [] },
];

// Hàm khởi tạo hoặc lấy dữ liệu sách từ localStorage
function getBooksData() {
    const storedBooks = localStorage.getItem(STORAGE_KEY);
    if (storedBooks) {
        return JSON.parse(storedBooks);
    }
    // Nếu chưa có, lưu dữ liệu mặc định vào localStorage và trả về
    localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultBooks));
    return defaultBooks;
}