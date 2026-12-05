# Thực hành xây dựng ứng dụng an toàn

Ba bài độc lập mô phỏng phần xây dựng chức năng cô chữa ngày 04/12/2026: thêm, sửa và tìm kiếm sản phẩm. Các file là ví dụ bổ sung để chạy và ôn tập, không phải bản chép nguyên văn mã trên slide.

Mở thư mục này trong VS Code. Cần PHP 8.0 trở lên, PDO MySQL, MySQL và dữ liệu phù hợp lược đồ trên slide. Các tài khoản, mật khẩu và tên CSDL trong mã là thông số của đề; với hệ thống thực tế, đặt chúng trong cấu hình bí mật bên ngoài mã nguồn và cấp quyền tối thiểu.

Ứng dụng xung quanh phải xác thực người dùng và đặt đúng vai trò vào phiên ở phía máy chủ: `role = Stocker` cho bài thêm, `VT123 = Store` cho bài sửa, `role_id = Admin` cho bài tìm kiếm. Các ví dụ không tự tạo đăng nhập hoặc tự cấp vai trò. Cần có `list.php` nhận `$_SESSION['flash']`, hiển thị thông báo bằng mã hóa HTML rồi xóa biến phiên. Bài tìm kiếm tham chiếu `update.php` và `delete.php` thuộc ứng dụng quản lý sản phẩm tương ứng; endpoint xóa phải tự xác thực vai trò và xác minh CSRF trước khi xóa. Chúng không được cung cấp trong đề này.

Bài sửa nhận `productID` qua POST khi mở và lưu biểu mẫu; bài tìm kiếm trên slide sử dụng liên kết tới trang cập nhật của bài riêng. Không giả định hai đề dùng cùng giao thức hoặc cùng CSDL. Nếu kết nối hai bài, cần thống nhất lại giao thức và quyền ở cả hai đầu.

Slide tìm kiếm hiển thị cột loại sản phẩm nhưng lược đồ `products` trên slide chỉ gồm `id`, `name`, `price`, `description`. Cô dặn vẫn giữ cột loại, có thể để trống hoặc ghi giá trị giả định [52:13–53:11]. Ví dụ để trống, chỉ truy vấn các cột đã được cung cấp; trong thực tế cần xác định lược đồ đúng trước khi hiển thị loại. Các ví dụ cần thêm kiểm soát lỗi, cấu hình phiên an toàn, logging và kiểm thử tích hợp trước khi sử dụng trong hệ thống thực tế.
