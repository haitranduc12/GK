<?php 
$pageTitle = "Lịch mượn sách - Thư viện số";
$activePage = "lich-muon";
$isSubpage = true; // Biến này cho biết đây là trang con
include 'header.php'; 
?>
    <main id="main-content">
        <div class="container">
            <div class="history-container">
                <h2>Lịch sử mượn trả sách</h2>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Tên sách</th>
                            <th>Ngày mượn</th>
                            <th>Ngày trả</th>
                            <th>Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody id="history-table-body">
                        <!-- Dữ liệu sẽ được JS chèn vào đây -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>

<!-- Nạp các tệp JS -->
<script>
    // Tạm thời để trống, bạn có thể thêm logic JS cho trang này ở đây
    document.addEventListener('DOMContentLoaded', function() {
        console.log("Trang lịch sử mượn sách đã tải.");
    });
</script>