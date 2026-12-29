# MyWeb - Website bán hàng (Lập trình Web 1 - PHP & MySQL)

- Sinh viên: Đinh Xuân Nội - MSSV 2125110124
- Lab 06: khởi tạo project MyWeb, thiết kế CSDL `myshop`, xây dựng PDO + Model + DAO + trang quản trị (Admin).

## Công nghệ
PHP (PDO), MySQL, Bootstrap 5.3.3 (CDN), mô hình Model - View - Controller kết hợp DAO.

## Cài đặt và chạy
1. Cài XAMPP, bật **Apache** và **MySQL**.
2. Chép thư mục `DinhXuanNoi_MyWeb` vào `C:\xampp\htdocs`.
3. Mở `http://localhost/phpmyadmin`, tab **Import**, chọn `database/myshop.sql` (file tự tạo CSDL `myshop`).
4. Nếu MySQL có mật khẩu khác, sửa trong `config/DatabasePDO.php` (không đưa mật khẩu thật lên GitHub).
5. Mở trang quản trị: `http://localhost/DinhXuanNoi_MyWeb/admin/`

## Tài khoản mẫu (chỉ dùng để thử, mật khẩu được băm bằng `password_hash()`)
| Username | Mật khẩu | Vai trò |
|---|---|---|
| admin | Admin@123 | admin |
| staff | Staff@123 | staff |
| customer | Customer@123 | customer |

(Lab 06 chưa có chức năng đăng nhập; tài khoản dùng để quản lý ở trang Người dùng.)

## Cấu trúc thư mục
```
admin/index.php        Front controller: nhận ?page=...&action=...
config/                DatabasePDO (kết nối CSDL)
models/                Category, Brand, Product, User (lớp chứa dữ liệu)
dao/                   CategoryDAO, BrandDAO, ProductDAO, UserDAO (truy vấn SQL)
controllers/admin/     Controller xử lý yêu cầu
views/admin/           Giao diện (layouts + từng trang)
assets/                css, js, images
uploads/               ảnh upload (chưa dùng ở Lab 06)
database/myshop.sql    CSDL + dữ liệu mẫu
```

## Luồng xử lý một yêu cầu
`admin/index.php?page=category&action=index` -> `index.php` tra bảng `$controllers` để chọn `CategoryController`
-> gọi phương thức `index()` -> Controller gọi `CategoryDAO::getAll()` (PDO prepared statement) lấy danh sách
đối tượng `Category` -> `render()` nạp view bằng Output Buffering vào `$content` -> layout `main.php` in ra trang hoàn chỉnh.

- Các action `store`, `update`, `delete` chỉ nhận **POST** (GET trả mã 405).
- Sau khi thêm/sửa/xóa, Controller chuyển hướng (`header("Location: ...&mess=...")`) để hiện thông báo và tránh gửi lại form.
- DAO không bắt lỗi; Controller dùng `try/catch` để hiển thị thông báo thân thiện.
- Mật khẩu người dùng luôn được băm, giao diện không bao giờ hiển thị mã băm.

## Chức năng
- Dashboard: thống kê số danh mục, thương hiệu, sản phẩm, người dùng.
- Danh mục, Thương hiệu, Người dùng: thêm, sửa, xóa, kiểm tra dữ liệu nhập.
- Sản phẩm: xem danh sách (thêm/sửa/xóa làm ở lab sau).
- `test_buffer.php`: minh họa Output Buffering.
