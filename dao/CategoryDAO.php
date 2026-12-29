<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";

// DAO chỉ thực thi SQL và ánh xạ kết quả vào Model.
// Ngoại lệ (PDOException) được xử lý ở Controller, không xử lý ở đây.
class CategoryDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Ánh xạ 1 dòng dữ liệu thành đối tượng Category
    private function mapRow(array $row): Category
    {
        $category = new Category($row["name"]);
        $category->id = (int)$row["id"];
        $category->slug = $row["slug"];
        $category->description = $row["description"];
        $category->image = $row["image"];
        $category->status = (int)$row["status"];
        $category->createdAt = $row["created_at"];
        $category->updatedAt = $row["updated_at"];
        return $category;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $categories = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = $this->mapRow($row);
        }
        return $categories;
    }

    public function getById(int $id): ?Category
    {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Category $category): bool
    {
        $sql = "INSERT INTO categories (name, slug, description, status)
                VALUES (:name, :slug, :description, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":status" => $category->status,
        ]);
    }

    public function update(Category $category): bool
    {
        $sql = "UPDATE categories
                SET name = :name, slug = :slug, description = :description, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":status" => $category->status,
            ":id" => $category->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute([":id" => $id]);
        // execute() thành công chưa chắc có bản ghi bị xóa, nên kiểm tra rowCount()
        return $stmt->rowCount() > 0;
    }

    // Đếm số danh mục (dùng cho Dashboard)
    public function count(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
