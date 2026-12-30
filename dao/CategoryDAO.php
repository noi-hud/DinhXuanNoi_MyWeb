<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";


class CategoryDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

  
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
        $sql = "SELECT * FROM categories ORDER BY id ASC";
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
        $sql = "INSERT INTO categories (name, slug, description, image, status)
                VALUES (:name, :slug, :description, :image, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":image" => $category->image,
            ":status" => $category->status,
        ]);
    }

    public function update(Category $category): bool
    {
        $sql = "UPDATE categories
                SET name = :name, slug = :slug, description = :description,
                    image = :image, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":image" => $category->image,
            ":status" => $category->status,
            ":id" => $category->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;
    }
    private function buildWhere(string $keyword, string $status): array
    {
        $where = " WHERE 1 = 1";
        $params = [];

        if ($keyword !== "") {
            $where .= " AND (name LIKE :name OR slug LIKE :slug)";
            $params["name"] = "%" . $keyword . "%";
            $params["slug"] = "%" . $keyword . "%";
        }

        if (in_array($status, ["0", "1"], true)) {
            $where .= " AND status = :status";
            $params["status"] = (int)$status;
        }
        return [$where, $params];
    }

    public function countSearch(string $keyword = "", string $status = ""): int
    {
        [$where, $params] = $this->buildWhere($keyword, $status);
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM categories" . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function search(
        string $keyword = "",
        string $status = "",
        string $sort = "id_asc",
        int $limit = 10,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildWhere($keyword, $status);

        $sortOptions = [
            "id_asc" => "id ASC",
            "newest" => "id DESC",
            "name_asc" => "name ASC",
            "name_desc" => "name DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? "id ASC";

        $sql = "SELECT * FROM categories" . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $categories = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = $this->mapRow($row);
        }
        return $categories;
    }

    public function count(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
