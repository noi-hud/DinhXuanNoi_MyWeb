<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController extends Controller
{
    private const PAGE_SIZE = 10;
    private function uploadDir(): string
    {
        return PROJECT_ROOT . "/uploads/brands";
    }

    public function index(): void
    {
        $brands = [];
        $error = "";
        $totalRecords = 0;
        $currentPage = 1;
        $totalPages = 0;
        $offset = 0;
        $keyword = trim($_GET["keyword"] ?? "");
        $status = $_GET["status"] ?? "";
        $sort = $_GET["sort"] ?? "id_asc";
        try {
            $brandDAO = new BrandDAO();
            $totalRecords = $brandDAO->countSearch($keyword, $status);
            [$currentPage, $totalPages, $offset] = $this->paginate($totalRecords, self::PAGE_SIZE);
            $brands = $brandDAO->search($keyword, $status, $sort, self::PAGE_SIZE, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }
            $this->render("brand/index", "Quản lý thương hiệu", compact(
            "brands", "error", "keyword", "status", "sort",
            "totalRecords", "totalPages", "currentPage", "offset"
       ));
     }

    public function create(): void
    {
        $values = ["name" => "", "slug" => "", "description" => "", "status" => "1"];
        $this->render("brand/create", "Thêm thương hiệu", ["error" => "", "values" => $values, "brand" => null]);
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
                 $brand = $this->buildBrand($values);
                 $brand->image = $fileName;

                 if ((new BrandDAO())->insert($brand)) {
                    header("Location: index.php?page=brand&mess=created");
                    exit;
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }


            if ($fileName !== null) {
                deleteImage($fileName, $this->uploadDir());
            }
        }

        $this->render("brand/create", "Thêm thương hiệu", ["error" => $error, "values" => $values, "brand" => null]);
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $brand = null;
        $error = "";

        try {
            $brand = (new BrandDAO())->getById($id); 
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        if ($brand === null && $error === "") {
            http_response_code(404);
            echo "Thương hiệu không tồn tại.";
            return;
        }

        $values = $brand !== null ? $this->brandToValues($brand) : [];
        $this->render("brand/edit", "Cập nhật thương hiệu", compact("brand", "values", "error"));
    }

    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $brandDAO = new BrandDAO();
        try {
            $brand = $brandDAO->getById($id);
        } catch (PDOException $e) {
            header("Location: index.php?page=brand&mess=load_failed");
            exit;
        }
        if ($brand === null) {
            header("Location: index.php?page=brand&mess=not_found");
            exit;
        }

        $oldImage = $brand->image;
        $newImage = null;
        $values = $this->readForm();
        $error = $this->validate($values);

        if ($error === "") {
            try {
                $newImage = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $updated = $this->buildBrand($values);
                $updated->id = $id;
                $updated->image = $newImage !== null ? $newImage : $oldImage;

                if ($brandDAO->update($updated)) {
                    if ($newImage !== null) {
                        deleteImage($oldImage, $this->uploadDir());
                    }
                    header("Location: index.php?page=brand&mess=updated");
                    exit;
                }
                $error = "Cập nhật thương hiệu không thành công.";  
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Slug đã tồn tại, hãy nhập slug khác."
                    : "Không thể cập nhật thương hiệu.";
            }

         catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
            if ($newImage !== null) {
                deleteImage($newImage, $this->uploadDir());
            }
        }

        $this->render("brand/edit", "Cập nhật thương hiệu", compact("brand", "values", "error"));
    }

    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $brand = $brandDAO->getById($id);
            if ($brand !== null && $brandDAO->delete($id)) {
                deleteImage($brand->image, $this->uploadDir());
                $mess = "deleted";
            } else {
                $mess = "delete_failed";
            }
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=brand&mess=$mess");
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

    private function brandToValues(Brand $c): array
    {
        return [
            "name" => $c->name,
            "slug" => $c->slug ?? "",
            "description" => $c->description ?? "",
            "status" => (string)$c->status,
        ];
    }

    private function buildBrand(array $v): Brand
    {
        $brand = new Brand($v["name"]);
        $brand->slug = $v["slug"] !== "" ? $v["slug"] : null;
        $brand->description = $v["description"];
        $brand->status = (int)$v["status"];
        return $brand;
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
        if (!in_array($data["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
