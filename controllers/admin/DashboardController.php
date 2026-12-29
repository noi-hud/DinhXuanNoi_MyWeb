<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";
require_once __DIR__ . "/../../dao/ProductDAO.php";
require_once __DIR__ . "/../../dao/UserDAO.php";

class DashboardController extends Controller
{
    public function index(): void
    {
        $stats = ["categories" => 0, "brands" => 0, "products" => 0, "users" => 0];
        $error = "";

        try {
            $stats["categories"] = (new CategoryDAO())->count();
            $stats["brands"] = (new BrandDAO())->count();
            $stats["products"] = (new ProductDAO())->count();
            $stats["users"] = (new UserDAO())->count();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thống kê. Hãy kiểm tra MySQL và cơ sở dữ liệu myshop.";
        }

        $this->render("dashboard", "Trang tổng quan", compact("stats", "error"));
    }
}
