<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): User
    {
        $user = new User($row["fullname"], $row["username"], $row["email"]);
        $user->id = (int)$row["id"];
        $user->passwordHash = $row["password_hash"];
        $user->phone = $row["phone"];
        $user->address = $row["address"];
        $user->avatar = $row["avatar"];
        $user->role = $row["role"];
        $user->status = (int)$row["status"];
        $user->createdAt = $row["created_at"];
        $user->updatedAt = $row["updated_at"];
        return $user;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = $this->mapRow($row);
        }
        return $users;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    // Thêm người dùng: mật khẩu gốc được băm bằng password_hash() trước khi lưu
    public function insert(User $user, string $plainPassword): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":fullname" => $user->fullname,
            ":username" => $user->username,
            ":email" => $user->email,
            ":password_hash" => password_hash($plainPassword, PASSWORD_DEFAULT),
            ":phone" => $user->phone,
            ":address" => $user->address,
            ":role" => $user->role,
            ":status" => $user->status,
        ]);
    }

    // Cập nhật người dùng: chỉ đổi mật khẩu khi $newPassword có giá trị
    public function update(User $user, ?string $newPassword = null): bool
    {
        $params = [
            ":fullname" => $user->fullname,
            ":username" => $user->username,
            ":email" => $user->email,
            ":phone" => $user->phone,
            ":address" => $user->address,
            ":role" => $user->role,
            ":status" => $user->status,
            ":id" => $user->id,
        ];

        $passwordSql = "";
        if ($newPassword !== null && $newPassword !== "") {
            $passwordSql = ", password_hash = :password_hash";
            $params[":password_hash"] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $sql = "UPDATE users
                SET fullname = :fullname, username = :username, email = :email,
                    phone = :phone, address = :address, role = :role, status = :status
                    $passwordSql
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}
