<?php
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
        extract($data); 

        ob_start();                                             
        require __DIR__ . "/../../views/admin/$view.php";       
        $content = ob_get_clean();                               

        require __DIR__ . "/../../views/admin/layouts/main.php"; 
    }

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
