<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController extends Controller
{
    private const ROLES = ["admin", "staff", "customer"];

    public function index(): void
    {
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        $this->render("user/index", "Quản lý người dùng", compact("users", "error"));
    }

    public function create(): void
    {
        $this->render("user/create", "Thêm người dùng", ["error" => "", "old" => []]);
    }

    public function store(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $old = $this->readForm();
        $password = $_POST["password"] ?? "";

        // Thêm mới: bắt buộc nhập mật khẩu
        $error = $this->validate($old, $password, true);

        if ($error === "") {
            try {
                $user = $this->buildUser($old);

                $userDAO = new UserDAO();
                if ($userDAO->insert($user, $password)) {
                    header("Location: index.php?page=user&mess=created");
                    exit;
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể thêm người dùng.";
            }
        }

        $this->render("user/create", "Thêm người dùng", compact("error", "old"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $user = null;
        $error = "";

        try {
            $userDAO = new UserDAO();
            $user = $userDAO->getById($id);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        if ($user === null && $error === "") {
            http_response_code(404);
            echo "Người dùng không tồn tại.";
            return;
        }

        $this->render("user/edit", "Cập nhật người dùng", compact("user", "error"));
    }

    public function update(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $data = $this->readForm();
        $password = $_POST["password"] ?? "";

        $user = $this->buildUser($data);
        $user->id = $id;

        // Cập nhật: để trống mật khẩu nghĩa là giữ nguyên mật khẩu cũ
        $error = $this->validate($data, $password, false);

        if ($error === "") {
            try {
                $userDAO = new UserDAO();
                $userDAO->update($user, $password);
                header("Location: index.php?page=user&mess=updated");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === "23000"
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể cập nhật người dùng.";
            }
        }

        $this->render("user/edit", "Cập nhật người dùng", compact("user", "error"));
    }

    public function delete(): void
    {
        if (!$this->requirePost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $userDAO = new UserDAO();
            $mess = $userDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=user&mess=$mess");
        exit;
    }

    // Đọc dữ liệu Form (trừ mật khẩu)
    private function readForm(): array
    {
        return [
            "fullname" => trim($_POST["fullname"] ?? ""),
            "username" => trim($_POST["username"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "address" => trim($_POST["address"] ?? ""),
            "role" => $_POST["role"] ?? "customer",
            "status" => (int)($_POST["status"] ?? 1),
        ];
    }

    // Tạo đối tượng User từ dữ liệu Form
    private function buildUser(array $data): User
    {
        $user = new User($data["fullname"], $data["username"], $data["email"]);
        $user->phone = $data["phone"] !== "" ? $data["phone"] : null;
        $user->address = $data["address"] !== "" ? $data["address"] : null;
        $user->role = $data["role"];
        $user->status = $data["status"];
        return $user;
    }

    // Kiểm tra dữ liệu đầu vào, trả về chuỗi lỗi (rỗng nếu hợp lệ)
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
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
