<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/ProductDAO.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";
class ProductController extends Controller
{
    private const PAGE_SIZE = 10;
 
    private function uploadDir(): string
    {
        return PROJECT_ROOT . "/uploads/products";
    }
    public function index(): void
    {
        $products = [];
        $categories = [];
        $brands = [];
        $error = "";

        $totalRecords = 0;
       
        $keyword = trim($_GET["keyword"] ?? "");
        $categoryId = (int)($_GET["category_id"] ?? 0);
        $brandId = (int)($_GET["brand_id"] ?? 0);
        $status = $_GET["status"] ?? "";
        $sort = $_GET["sort"] ?? "id_asc";

        $currentPage = 1;
        $totalPages = 0;
        $offset = 0;

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
            $productDAO = new ProductDAO();
            
            $totalRecords = $productDAO->countProducts($keyword, $categoryId, $brandId, $status);
            [$currentPage, $totalPages, $offset] = $this->paginate($totalRecords, self::PAGE_SIZE);

            // 3. Lấy sản phẩm của trang hiện tại
            $products = $productDAO->search(
                $keyword, $categoryId, $brandId, $status, $sort, self::PAGE_SIZE, $offset
            );
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }

        $this->render("product/index", "Quản lý sản phẩm", compact(
            "products", "categories", "brands", "error", "keyword", "categoryId", "brandId",
            "status", "sort", "totalRecords", "totalPages", "currentPage", "offset"
        ));
    }

    public function create(): void
    {
        $this->renderForm("product/create", "Thêm sản phẩm", $this->defaultValues(), null, "");
    }

    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $values = $this->readForm();
        $error = "";
        $fileName = null;

        try {
            $error = $this->validate($values, 0);

            if ($error === "") {
                $fileName = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $product = $this->buildProduct($values);
                $product->image = $fileName;

                if ((new ProductDAO())->insert($product)) {
                    header("Location: index.php?page=product&mess=created");
                    exit;
                }
                $error = "Thêm sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000"
                ? "SKU hoặc Slug đã tồn tại."
                : "Không thể lưu sản phẩm vào CSDL.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        if ($fileName !== null) {
            deleteImage($fileName, $this->uploadDir());
        }

        $this->renderForm("product/create", "Thêm sản phẩm", $values, null, $error);
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=product");
            exit;
        }

        try {
            $product = (new ProductDAO())->getById($id);
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=load_failed");
            exit;
        }

        if ($product === null) {
            header("Location: index.php?page=product&mess=not_found");
            exit;
        }

        $this->renderForm("product/edit", "Cập nhật sản phẩm", $this->productToValues($product), $product, "");
    }

    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $productDAO = new ProductDAO();

        try {
            $product = $productDAO->getById($id);
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=load_failed");
            exit;
        }
        if ($product === null) {
            header("Location: index.php?page=product&mess=not_found");
            exit;
        }

        $oldImage = $product->image;
        $newImage = null;
        $values = $this->readForm();
        $error = "";

        try {
            $error = $this->validate($values, $id);

            if ($error === "") {
                $newImage = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $updated = $this->buildProduct($values);
                $updated->id = $id;
                $updated->image = $newImage !== null ? $newImage : $oldImage;

                if ($productDAO->update($updated)) {
                    // Chỉ xóa ảnh cũ sau khi cập nhật CSDL thành công
                    if ($newImage !== null) {
                        deleteImage($oldImage, $this->uploadDir());
                    }
                    header("Location: index.php?page=product&mess=updated");
                    exit;
                }
                $error = "Cập nhật sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000"
                ? "SKU hoặc Slug đã tồn tại."
                : "Không thể cập nhật dữ liệu.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        if ($newImage !== null) {
            deleteImage($newImage, $this->uploadDir());
        }

        $this->renderForm("product/edit", "Cập nhật sản phẩm", $values, $product, $error);
    }

    // Xử lý xóa (Delete)
    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);

            if ($product !== null && $productDAO->delete($id)) {
                deleteImage($product->image, $this->uploadDir());
                $mess = "deleted";
            } else {
                $mess = "delete_failed";
            }
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=product&mess=$mess");
        exit;
    }

    private function renderForm(string $view, string $title, array $values, ?Product $product, string $error): void
    {
        $categories = [];
        $brands = [];

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = trim($error . " Không thể tải dữ liệu danh mục, thương hiệu.");
        }

        $this->render($view, $title, compact("values", "product", "categories", "brands", "error"));
    }

    private function defaultValues(): array
    {
        return [
            "name" => "", "sku" => "", "slug" => "", "category_id" => "", "brand_id" => "",
            "price" => "", "sale_price" => "", "quantity" => "0", "description" => "",
            "is_featured" => 0, "status" => "1",
        ];
    }

    private function readForm(): array
    {
        return [
            "name" => trim($_POST["name"] ?? ""),
            "sku" => trim($_POST["sku"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "category_id" => trim($_POST["category_id"] ?? ""),
            "brand_id" => trim($_POST["brand_id"] ?? ""),
            "price" => trim($_POST["price"] ?? ""),
            "sale_price" => trim($_POST["sale_price"] ?? ""),
            "quantity" => trim($_POST["quantity"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "is_featured" => isset($_POST["is_featured"]) ? 1 : 0, // Checkbox không chọn thì không gửi lên
            "status" => trim($_POST["status"] ?? "1"),
        ];
    }

    private function productToValues(Product $p): array
    {
        return [
            "name" => $p->name,
            "sku" => $p->sku ?? "",
            "slug" => $p->slug ?? "",
            "category_id" => (string)$p->categoryId,
            "brand_id" => $p->brandId !== null ? (string)$p->brandId : "",
            "price" => rtrim(rtrim(number_format($p->price, 2, ".", ""), "0"), "."),
            "sale_price" => $p->salePrice !== null
                ? rtrim(rtrim(number_format($p->salePrice, 2, ".", ""), "0"), ".")
                : "",
            "quantity" => (string)$p->quantity,
            "description" => $p->description ?? "",
            "is_featured" => $p->isFeatured,
            "status" => (string)$p->status,
        ];
    }

    private function buildProduct(array $v): Product
    {
        $product = new Product($v["name"]);
        $product->sku = $v["sku"] !== "" ? $v["sku"] : null;
        $product->slug = $v["slug"] !== "" ? $v["slug"] : null;
        $product->categoryId = (int)$v["category_id"];
        $product->brandId = $v["brand_id"] !== "" ? (int)$v["brand_id"] : null;
        $product->price = (float)$v["price"];
        $product->salePrice = $v["sale_price"] !== "" ? (float)$v["sale_price"] : null;
        $product->quantity = (int)$v["quantity"];
        $product->description = $v["description"] !== "" ? $v["description"] : null;
        $product->isFeatured = (int)$v["is_featured"];
        $product->status = (int)$v["status"];
        return $product;
    }

    private function validate(array $v, int $excludeId): string
    {

    }
}
