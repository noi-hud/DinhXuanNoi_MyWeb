<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController extends Controller
{
    private const ROLES = ["admin", "staff", "customer"];
     private const PAGE_SIZE = 10;

    private function uploadDir(): string
    {
        return PROJECT_ROOT . "/uploads/users";
    }
    public function index(): void
    {
        $users = [];
        $error = "";
        $totalRecords = 0;
        $currentPage = 1;
        $totalPages = 0;
        $offset = 0;

        $keyword = trim($_GET["keyword"] ?? "");
        $role = $_GET["role"] ?? "";
        $status = $_GET["status"] ?? "";
        $sort = $_GET["sort"] ?? "id_asc";

        try {
            $userDAO = new UserDAO();
             $totalRecords = $userDAO->countSearch($keyword, $role, $status);
            [$currentPage, $totalPages, $offset] = $this->paginate($totalRecords, self::PAGE_SIZE);
            $users = $userDAO->search($keyword, $role, $status, $sort, self::PAGE_SIZE, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        $this->render("user/index", "Quản lý người dùng", compact(
            "users", "error", "keyword", "role", "status", "sort",
            "totalRecords", "totalPages", "currentPage", "offset"
        ));
    }

    public function create(): void
    {
        $values = [
            "fullname" => "", "username" => "", "email" => "", "phone" => "",
            "address" => "", "role" => "customer", "status" => "1",
        ];
        $this->render("user/create", "Thêm người dùng", ["error" => "", "values" => $values, "user" => null]);
    }

    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $values = $this->readForm();
        $password = $_POST["password"] ?? "";
        $fileName = null;

        $error = $this->validate($values, $password, true);

        if ($error === "") {
            try {
                $fileName = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $user = $this->buildUser($values);
                $user->avatar = $fileName;

                if ((new UserDAO())->insert($user, $password)) {
                    header("Location: index.php?page=user&mess=created");
                    exit;
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể thêm người dùng.";
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            // Thêm thất bại: xóa ảnh vừa upload
            if ($fileName !== null) {
                deleteImage($fileName, $this->uploadDir());
            }
        }

        $this->render("user/create", "Thêm người dùng", ["error" => $error, "values" => $values, "user" => null]);
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $user = null;
        $error = "";

        try {
            $user = (new UserDAO())->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        if ($user === null && $error === "") {
            http_response_code(404);
            echo "Người dùng không tồn tại.";
            return;
        }

        $values = $user !== null ? $this->userToValues($user) : [];
        $this->render("user/edit", "Cập nhật người dùng", compact("user", "values", "error"));
    }

    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $userDAO = new UserDAO();

        try {
            $user = $userDAO->getById($id);
        } catch (PDOException $e) {
            header("Location: index.php?page=user&mess=load_failed");
            exit;
        }
        if ($user === null) {
            header("Location: index.php?page=user&mess=not_found");
            exit;
        }

        $oldAvatar = $user->avatar;
        $newAvatar = null;
        $values = $this->readForm();
        $password = $_POST["password"] ?? "";

        $error = $this->validate($values, $password, false);

        

        if ($error === "") {
            try {
                 $newAvatar = uploadImage($_FILES["image"] ?? [], $this->uploadDir());

                $updated = $this->buildUser($values);
                $updated->id = $id;
                $updated->avatar = $newAvatar !== null ? $newAvatar : $oldAvatar;

                $userDAO->update($updated, $password);

                // Chỉ xóa ảnh cũ sau khi cập nhật CSDL thành công
                if ($newAvatar !== null) {
                    deleteImage($oldAvatar, $this->uploadDir());
                }
                header("Location: index.php?page=user&mess=updated");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể cập nhật người dùng.";
           } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            // Cập nhật thất bại: xóa ảnh mới vừa upload, giữ nguyên ảnh cũ
            if ($newAvatar !== null) {
                deleteImage($newAvatar, $this->uploadDir());
            }
        }

        $this->render("user/edit", "Cập nhật người dùng", compact("user", "values", "error"));
    }

    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $userDAO = new UserDAO();
            $user = $userDAO->getById($id);

            if ($user !== null && $userDAO->delete($id)) {
                deleteImage($user->avatar, $this->uploadDir());
                $mess = "deleted";
            } else {
                $mess = "delete_failed";
            }
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=user&mess=$mess");
        exit;
    }

    private function readForm(): array
    {
        return [
            "fullname" => trim($_POST["fullname"] ?? ""),
            "username" => trim($_POST["username"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "address" => trim($_POST["address"] ?? ""),
            "role" => $_POST["role"] ?? "customer",
            "status" => trim($_POST["status"] ?? "1"),
        ];
    }

    private function userToValues(User $u): array
    {
        return [
            "fullname" => $u->fullname,
            "username" => $u->username,
            "email" => $u->email,
            "phone" => $u->phone ?? "",
            "address" => $u->address ?? "",
            "role" => $u->role,
            "status" => (string)$u->status,
        ];
    }

    // Tạo đối tượng User từ dữ liệu Form
    private function buildUser(array $data): User
    {
        $user = new User($data["fullname"], $data["username"], $data["email"]);
        $user->phone = $data["phone"] !== "" ? $data["phone"] : null;
        $user->address = $data["address"] !== "" ? $data["address"] : null;
        $user->role = $data["role"];
        $user->status = (int)$data["status"];
        return $user;
    }

    private function validate(array $data, string $password, bool $passwordRequired): string
    {
        if ($data["fullname"] === "" || mb_strlen($data["fullname"]) > 100) {
            return "Họ và tên không được để trống và tối đa 100 ký tự.";
        }
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $data["username"])) {
            return "Tên đăng nhập gồm 3 đến 50 ký tự: chữ, số hoặc dấu gạch dưới.";
        }
        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($data["email"]) > 150) {
            return "Email không hợp lệ.";
        }
        if ($passwordRequired && $password === "") {
            return "Mật khẩu không được để trống.";
        }
        if ($password !== "" && mb_strlen($password) < 6) {
            return "Mật khẩu phải có ít nhất 6 ký tự.";
        }
        if ($data["phone"] !== "" && !preg_match('/^[0-9+ ]{8,20}$/', $data["phone"])) {
            return "Số điện thoại không hợp lệ.";
        }
        if (mb_strlen($data["address"]) > 255) {
            return "Địa chỉ tối đa 255 ký tự.";
        }
        if (!in_array($data["role"], self::ROLES, true)) {
            return "Vai trò không hợp lệ.";
        }
        if (!in_array($data["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
