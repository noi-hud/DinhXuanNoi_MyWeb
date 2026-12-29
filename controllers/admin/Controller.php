<?php
// Lớp cha của các Controller Admin: gom đoạn mã dùng Output Buffering để khỏi viết lặp lại.
class Controller
{
    /**
     * Nạp View vào Layout chính.
     *
     * @param string $view  Đường dẫn View, tính từ views/admin/ (ví dụ "category/index")
     * @param string $title Tiêu đề trang (biến $title trong layout)
     * @param array  $data  Dữ liệu truyền cho View (ví dụ ["categories" => $categories])
     */
    protected function render(string $view, string $title, array $data = []): void
    {
        extract($data); // biến hóa các phần tử của $data thành biến riêng cho View

        ob_start();                                              // bắt đầu lưu nội dung vào bộ đệm
        require __DIR__ . "/../../views/admin/$view.php";        // View không xuất ra trình duyệt ngay
        $content = ob_get_clean();                               // lấy nội dung View vào biến $content

        require __DIR__ . "/../../views/admin/layouts/main.php"; // Layout in ra $title và $content
    }

    // Trả lỗi 405 nếu không phải phương thức POST. Trả true nếu hợp lệ.
    protected function requirePost(): bool
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return false;
        }
        return true;
    }
}
