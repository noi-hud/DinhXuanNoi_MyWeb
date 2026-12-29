<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

// Lab 06: mới có getAll() và count(). CRUD đầy đủ sẽ hoàn thiện ở Lab 07.
class ProductDAO
{
    private PDO $conn;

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
        // JOIN để lấy tên danh mục và tên thương hiệu hiển thị trên danh sách
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                ORDER BY p.id DESC";
        $stmt = $this->conn->query($sql);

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
