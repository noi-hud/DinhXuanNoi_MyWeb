<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../../dao/ProductDAO.php";

// Lab 06: chỉ có danh sách sản phẩm. Thêm, sửa, xóa và upload hình ảnh làm ở Lab 07.
class ProductController extends Controller
{
    public function index(): void
    {
        $products = [];
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $products = $productDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu sản phẩm.";
        }

        $this->render("product/index", "Quản lý sản phẩm", compact("products", "error"));
    }
}
