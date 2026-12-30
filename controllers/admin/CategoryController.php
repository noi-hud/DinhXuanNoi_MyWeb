<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController extends Controller
{
     private const PAGE_SIZE = 10;
    private function uploadDir(): string
    {
        return PROJECT_ROOT . "/uploads/categories";
    }
    public function index(): void
    {
        $categories = [];
        $error = "";
        $totalRecords = 0;
        $currentPage = 1;
        $totalPages = 0;
        $offset = 0;

        $keyword = trim($_GET["keyword"] ?? "");
        $status = $_GET["status"] ?? "";
        $sort = $_GET["sort"] ?? "id_asc";
        try {
            $categoryDAO = new CategoryDAO();
            $totalRecords = $categoryDAO->countSearch($keyword, $status);
            [$currentPage, $totalPages, $offset] = $this->paginate($totalRecords, self::PAGE_SIZE);
            $categories = $categoryDAO->search($keyword, $status, $sort, self::PAGE_SIZE, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

         $this->render("category/index", "Quản lý danh mục", compact(
            "categories", "error", "keyword", "status", "sort",
            "totalRecords", "totalPages", "currentPage", "offset"
        ));
    }

    public function create(): void
    {
        $values = ["name" => "", "slug" => "", "description" => "", "status" => "1"];
        $this->render("category/create", "Thêm danh mục", ["error" => "", "values" => $values, "category" => null]);
    }

    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $values = $this->readForm();
        $error = $this->validate($values);
        $fileName = null;

        if ($error === "") {
            try {
                $fileName = uploadImage($_FILES["image"] ?? [], $this->uploadDir());
                $category = $this->buildCategory($values);
                $category->image = $fileName;

                if ((new CategoryDAO())->insert($category)) {
                    header("Location: index.php?page=category&mess=created");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể thêm danh mục.";
         } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            if ($fileName !== null) {
                deleteImage($fileName, $this->uploadDir());
            }
        }

        $this->render("category/create", "Thêm danh mục", ["error" => $error, "values" => $values, "category" => null]);   
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $category = null;
        $error = "";

        try {
            $category = (new CategoryDAO())->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        if ($category === null && $error === "") {
            http_response_code(404);
            echo "Danh mục không tồn tại.";
            return;
        }
        $values = $category !== null ? $this->categoryToValues($category) : [];
        $this->render("category/edit", "Cập nhật danh mục", compact("category", "values", "error"));
        
    }


    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $categoryDAO = new CategoryDAO();

        try {
            $category = $categoryDAO->getById($id);
        } catch (PDOException $e) {
            header("Location: index.php?page=category&mess=load_failed");
            exit;
        }
        if ($category === null) {
            header("Location: index.php?page=category&mess=not_found");
            exit;
        }

        $oldImage = $category->image;
        $newImage = null;
        $values = $this->readForm();
        $error = $this->validate($values);

        if ($error === "") {
            try {
                $newImage = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $updated = $this->buildCategory($values);
                $updated->id = $id;
                $updated->image = $newImage !== null ? $newImage : $oldImage;

                if ($categoryDAO->update($updated)) {
                    if ($newImage !== null) {
                        deleteImage($oldImage, $this->uploadDir());
                    }
                    header("Location: index.php?page=category&mess=updated");
                    exit;
                }
                $error = "Cập nhật danh mục không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể cập nhật danh mục.";
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
            if ($newImage !== null) {
                deleteImage($newImage, $this->uploadDir());
            }
        }

        $this->render("category/edit", "Cập nhật danh mục", compact("category", "values", "error"));
    }

    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);

            if ($category !== null && $categoryDAO->delete($id)) {
                deleteImage($category->image, $this->uploadDir());
                $mess = "deleted";
            } else {
                $mess = "delete_failed";
            }
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=category&mess=$mess");
        exit;
    }
    
    private function readForm(): array
    {
        return [
            "name" => trim($_POST["name"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => trim($_POST["status"] ?? "1"),
        ];
    }

    private function categoryToValues(Category $c): array
    {
        return [
            "name" => $c->name,
            "slug" => $c->slug ?? "",
            "description" => $c->description ?? "",
            "status" => (string)$c->status,
        ];
    }

    private function buildCategory(array $v): Category
    {
        $category = new Category($v["name"]);
        $category->slug = $v["slug"] !== "" ? $v["slug"] : null;
        $category->description = $v["description"];
        $category->status = (int)$v["status"];
        return $category;
    }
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
        if (!in_array($data["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
