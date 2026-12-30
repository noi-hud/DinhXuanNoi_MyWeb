<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";


class ProductDAO
{
    private PDO $conn;
     private const SELECT_JOIN = "SELECT p.*,
                c.name AS category_name,
                b.name AS brand_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN brands b ON p.brand_id = b.id";

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Product
    {
        $product = new Product($row["name"]);
        $product->id = (int)$row["id"];
        $product->categoryId = (int)$row["category_id"];
        $product->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $product->sku = $row["sku"];
        $product->slug = $row["slug"];
        $product->price = (float)$row["price"];
        $product->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $product->quantity = (int)$row["quantity"];
        $product->image = $row["image"];
        $product->description = $row["description"];
        $product->isFeatured = (int)$row["is_featured"];
        $product->status = (int)$row["status"];
        $product->createdAt = $row["created_at"];
        $product->updatedAt = $row["updated_at"];
        $product->categoryName = $row["category_name"] ?? null;
        $product->brandName = $row["brand_name"] ?? null;
        return $product;
    }

    public function getAll(): array
    {

        $stmt = $this->conn->query(self::SELECT_JOIN . " ORDER BY p.id ASC");

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }
        return $products;
    }
    public function getById(int $id): ?Product
    {
        $stmt = $this->conn->prepare(self::SELECT_JOIN . " WHERE p.id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Product $product): bool
    {

        $sql = "INSERT INTO products
                    (name, sku, slug, category_id, brand_id, price, sale_price,
                     quantity, image, description, is_featured, status)
                VALUES
                    (:name, :sku, :slug, :category_id, :brand_id, :price, :sale_price,
                     :quantity, :image, :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($this->toParams($product));
    }

    public function update(Product $product): bool
    {
        $sql = "UPDATE products SET
                    name = :name,
                    sku = :sku,
                    slug = :slug,
                    category_id = :category_id,
                    brand_id = :brand_id,
                    price = :price,
                    sale_price = :sale_price,
                    quantity = :quantity,
                    image = :image,
                    description = :description,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $params = $this->toParams($product);
        $params[":id"] = $product->id;
        return $stmt->execute($params);
    }

    private function toParams(Product $product): array
    {
        return [
            ":name" => $product->name,
            ":sku" => $product->sku,
            ":slug" => $product->slug,
            ":category_id" => $product->categoryId,
            ":brand_id" => $product->brandId,
            ":price" => $product->price,
            ":sale_price" => $product->salePrice,
            ":quantity" => $product->quantity,
            ":image" => $product->image,
            ":description" => $product->description,
            ":is_featured" => $product->isFeatured,
            ":status" => $product->status,
        ];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function existsSku(string $sku, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products WHERE sku = :sku AND id <> :id");
        $stmt->execute([":sku" => $sku, ":id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsSlug(string $slug, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products WHERE slug = :slug AND id <> :id");
        $stmt->execute([":slug" => $slug, ":id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function buildWhere(string $keyword, int $categoryId, int $brandId, string $status): array
    {
        $where = " WHERE 1 = 1";
        $params = [];

        if ($keyword !== "") {
            $where .= " AND (p.name LIKE :name OR p.sku LIKE :sku)";
            $params["name"] = "%" . $keyword . "%";
            $params["sku"] = "%" . $keyword . "%";
        }
        // Lọc theo danh mục
        if ($categoryId > 0) {
            $where .= " AND p.category_id = :category_id";
            $params["category_id"] = $categoryId;
        }

        if ($brandId > 0) {
            $where .= " AND p.brand_id = :brand_id";
            $params["brand_id"] = $brandId;
        }
        if (in_array($status, ["0", "1"], true)) {
            $where .= " AND p.status = :status";
            $params["status"] = (int)$status;
        }
        return [$where, $params];
    }

    public function countProducts(
        string $keyword = "",
        int $categoryId = 0,
        int $brandId = 0,
        string $status = ""
    ): int {
        [$where, $params] = $this->buildWhere($keyword, $categoryId, $brandId, $status);

        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products p" . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function search(
        string $keyword = "",
        int $categoryId = 0,
        int $brandId = 0,
        string $status = "",
        string $sort = "id_asc",
        int $limit = 10,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildWhere($keyword, $categoryId, $brandId, $status);

        $sortOptions = [
            "id_asc" => "p.id ASC",
            "newest" => "p.id DESC",
            "name_asc" => "p.name ASC",
            "name_desc" => "p.name DESC",
            "price_asc" => "p.price ASC",
            "price_desc" => "p.price DESC",
            "stock_desc" => "p.quantity DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? "p.id ASC";

        $sql = self::SELECT_JOIN . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }
        return $products;
    }

    public function count(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
}
