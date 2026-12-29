
 Mở trang quản trị: `http://localhost/DinhXuanNoi_MyWeb/admin/`

## Tài khoản mẫu (chỉ dùng để thử, mật khẩu được băm bằng `password_hash()`)
| Username | Mật khẩu | Vai trò |
| admin    | Admin@123| admin |
| staff    | Staff@123| staff |
| customer | Customer@123| customer |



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
