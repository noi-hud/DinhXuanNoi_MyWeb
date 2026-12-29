<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController extends Controller
{
    // Hiển thị danh sách (Read)
    public function index(): void
    {
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        $this->render("category/index", "Quản lý danh mục", compact("categories", "error"));
    }

    // Hiển thị Form thêm mới
    public function create(): void
    {
        $this->render("category/create", "Thêm danh mục", ["error" => "", "old" => []]);
    }

    // Xử lý thêm mới (Create)
    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        // Tiếp nhận dữ liệu từ Form
        $old = [
            "name" => trim($_POST["name"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => (int)($_POST["status"] ?? 1),
        ];

        // Kiểm tra dữ liệu đầu vào
        $error = $this->validate($old);

        if ($error === "") {
            try {
                $category = new Category($old["name"]);
                $category->slug = $old["slug"] !== "" ? $old["slug"] : null;
                $category->description = $old["description"];
                $category->status = $old["status"];

                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    header("Location: index.php?page=category&mess=created");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                // Mã 23000: vi phạm ràng buộc UNIQUE (trùng slug)
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể thêm danh mục.";
            }
        }

        // Có lỗi: hiển thị lại Form cùng dữ liệu đã nhập
        $this->render("category/create", "Thêm danh mục", compact("error", "old"));
    }

    // Hiển thị Form cập nhật
    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $category = null;
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        if ($category === null && $error === "") {
            http_response_code(404);
            echo "Danh mục không tồn tại.";
            return;
        }

        $this->render("category/edit", "Cập nhật danh mục", compact("category", "error"));
    }

    // Xử lý cập nhật (Update)
    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $data = [
            "name" => trim($_POST["name"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => (int)($_POST["status"] ?? 1),
        ];

        $category = new Category($data["name"]);
        $category->id = $id;
        $category->slug = $data["slug"] !== "" ? $data["slug"] : null;
        $category->description = $data["description"];
        $category->status = $data["status"];

        $error = $this->validate($data);

        if ($error === "") {
            try {
                $categoryDAO = new CategoryDAO();
                $categoryDAO->update($category);
                header("Location: index.php?page=category&mess=updated");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể cập nhật danh mục.";
            }
        }

        $this->render("category/edit", "Cập nhật danh mục", compact("category", "error"));
    }

    // Xử lý xóa (Delete)
    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $mess = $categoryDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Ví dụ: danh mục đang có sản phẩm (ràng buộc khóa ngoại)
            $mess = "delete_failed";
        }

        header("Location: index.php?page=category&mess=$mess");
        exit;
    }

    // Kiểm tra dữ liệu đầu vào, trả về chuỗi lỗi (rỗng nếu hợp lệ)
    private function validate(array $data): string
    {
        if ($data["name"] === "") {
            return "Tên danh mục không được để trống.";
        }
        if (mb_strlen($data["name"]) > 100 || mb_strlen($data["slug"]) > 150) {
            return "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        }
        if ($data["slug"] !== "" && !preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $data["slug"])) {
            return "Slug chỉ gồm chữ thường không dấu, số và dấu gạch ngang (ví dụ: dien-thoai).";
        }
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
