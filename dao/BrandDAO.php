<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Brand
    {
        $brand = new Brand($row["name"]);
        $brand->id = (int)$row["id"];
        $brand->slug = $row["slug"];
        $brand->description = $row["description"];
        $brand->image = $row["image"];
        $brand->status = (int)$row["status"];
        $brand->createdAt = $row["created_at"];
        $brand->updatedAt = $row["updated_at"];
        return $brand;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM brands ORDER BY id ASC");
        $brands = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $brands[] = $this->mapRow($row);
        }
        return $brands;
    }

    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands (name, slug, description, image, status)
                VALUES (:name, :slug, :description, :image, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $brand->name,
            ":slug" => $brand->slug,
            ":description" => $brand->description,
            ":image" => $brand->image,
            ":status" => $brand->status,
        ]);
    }

    public function update(Brand $brand): bool
    {
        $sql = "UPDATE brands
                SET name = :name, slug = :slug, description = :description,
                    image = :image, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $brand->name,
            ":slug" => $brand->slug,
            ":description" => $brand->description,
            ":image" => $brand->image,
            ":status" => $brand->status,
            ":id" => $brand->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "SELECT * FROM brands ORDER BY id ASC";
        $stmt = $this->conn->query($sql);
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
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM brands" . $where);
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

        // Chỉ nhận các tiêu chí sắp xếp nằm trong danh sách
        $sortOptions = [
            "id_asc" => "id ASC",
            "newest" => "id DESC",
            "name_asc" => "name ASC",
            "name_desc" => "name DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? "id ASC";

        $sql = "SELECT * FROM brands" . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $brands = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $brands[] = $this->mapRow($row);
        }
        return $brands;
    }
    public function count(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM brands")->fetchColumn();
    }
}
