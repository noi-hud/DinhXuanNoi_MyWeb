<?php
 require_once __DIR__ . "/../../helpers/upload.php";
 require_once __DIR__ . "/../../helpers/pagination.php";
class Controller
{
    /**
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


 protected function paginate(int $totalRecords, int $pageSize): array
    {
        $currentPage = max(1, (int)($_GET["p"] ?? 1));
        $totalPages = (int)ceil($totalRecords / $pageSize);

        $currentPage = min($currentPage, max(1, $totalPages));
        $offset = ($currentPage - 1) * $pageSize;

        return [$currentPage, $totalPages, $offset];
    }
}
