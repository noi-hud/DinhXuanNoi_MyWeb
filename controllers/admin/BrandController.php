<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController extends Controller
{
    public function index(): void
    {
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        $this->render("brand/index", "Quản lý thương hiệu", compact("brands", "error"));
    }

    public function create(): void
    {
        $this->render("brand/create", "Thêm thương hiệu", ["error" => "", "old" => []]);
    }

    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $old = [
            "name" => trim($_POST["name"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => (int)($_POST["status"] ?? 1),
        ];

        $error = $this->validate($old);

        if ($error === "") {
            try {
                $brand = new Brand($old["name"]);
                $brand->slug = $old["slug"] !== "" ? $old["slug"] : null;
                $brand->description = $old["description"];
                $brand->status = $old["status"];

                $brandDAO = new BrandDAO();
                if ($brandDAO->insert($brand)) {
                    header("Location: index.php?page=brand&mess=created");
                    exit;
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể thêm thương hiệu.";
            }
        }

        $this->render("brand/create", "Thêm thương hiệu", compact("error", "old"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $brand = null;
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brand = $brandDAO->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        if ($brand === null && $error === "") {
            http_response_code(404);
            echo "Thương hiệu không tồn tại.";
            return;
        }

        $this->render("brand/edit", "Cập nhật thương hiệu", compact("brand", "error"));
    }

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

        $brand = new Brand($data["name"]);
        $brand->id = $id;
        $brand->slug = $data["slug"] !== "" ? $data["slug"] : null;
        $brand->description = $data["description"];
        $brand->status = $data["status"];

        $error = $this->validate($data);

        if ($error === "") {
            try {
                $brandDAO = new BrandDAO();
                $brandDAO->update($brand);
                header("Location: index.php?page=brand&mess=updated");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể cập nhật thương hiệu.";
            }
        }

        $this->render("brand/edit", "Cập nhật thương hiệu", compact("brand", "error"));
    }

    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $mess = $brandDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Ví dụ: thương hiệu đang được sản phẩm sử dụng
            $mess = "delete_failed";
        }

        header("Location: index.php?page=brand&mess=$mess");
        exit;
    }

    private function validate(array $data): string
    {
        if ($data["name"] === "") {
            return "Tên thương hiệu không được để trống.";
        }
        if (mb_strlen($data["name"]) > 100 || mb_strlen($data["slug"]) > 150) {
            return "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        }
        if ($data["slug"] !== "" && !preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $data["slug"])) {
            return "Slug chỉ gồm chữ thường không dấu, số và dấu gạch ngang (ví dụ: dell).";
        }
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
