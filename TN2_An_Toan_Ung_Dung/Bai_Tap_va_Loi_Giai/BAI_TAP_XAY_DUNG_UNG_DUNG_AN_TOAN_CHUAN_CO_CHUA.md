# Bài tập xây dựng ứng dụng an toàn – buổi chữa 04/12/2026

Nguồn: video buổi chữa, [bản chép lời tự động](../Loi_Dan_Co_Giao_va_Transcript/Transcripts/buoi_chua_bai_xay_dung_ung_dung_an_toan.md) và ảnh trong `Keyframes/buoi_chua_bai_xay_dung_ung_dung_an_toan/`. Bản chép lời có thể sai: đối chiếu video trước khi trích dẫn. Các yêu cầu dưới đây dựa trên slide; mã PHP là **bài làm minh họa được biên soạn lại**, không phải mã chép nguyên văn hay cam kết trùng 100% lời cô. Cô chữa chi tiết bài đầu và rút gọn các bài sau [00:01].

Cả ba bài đều là xây dựng chức năng theo đề, không phải đề yêu cầu khai thác một đoạn mã có lỗi cụ thể. Các đoạn mã dưới đây dùng PHP 8, PDO, truy vấn tham số, mã hóa HTML và CSRF; phần kiểm tra hợp lệ, mã hóa và tổ chức file được bổ sung để ví dụ rõ và thực hành an toàn hơn.

## Thang điểm được trình bày cho bài thêm sản phẩm [10:55]

| Thành phần | Điểm |
|---|---:|
| Kết nối phiên | 0,25 |
| Xác thực vai trò | 0,25 |
| Kết nối CSDL đúng cú pháp | 0,25 |
| Kết nối CSDL đúng tham số | 0,25 |
| Truy vấn danh mục sản phẩm | 0,25 |
| Hiển thị danh sách danh mục | 0,25 |
| Lấy dữ liệu từ form | 0,25 |
| Insert CSDL | 0,5 |
| Điều hướng | 0,25 |
| Cơ chế chống SQL injection, XSS, CSRF | 0,5 |

Cộng 3 điểm; cô nói làm đến đâu có điểm phần đó [11:08–12:40]. Với bài đã cung cấp form, cần chỉ rõ thêm hoặc sửa tại dòng nào; không cần chép lại phần đề đã cho để lấy điểm [14:19–14:56]. Kiểm tra chính xác tên vai trò, biến phiên, cơ sở dữ liệu và các tên trường theo từng đề [16:36–17:57].

## Phần dùng chung cho các ví dụ thực hành

Giả sử hệ thống đã xác thực và lưu vai trò trong phiên. `session_start` khôi phục phiên; `requireRole` chặn yêu cầu không đúng vai trò; `database` tạo kết nối PDO cấu hình UTF-8 và prepared statement thực; `e` mã hóa dữ liệu trước khi đặt vào HTML; token ngẫu nhiên được lưu trong phiên và đối chiếu bằng `hash_equals` trước khi ghi dữ liệu. `productValues` kiểm tra tên, giá và mã danh mục ở phía máy chủ. Truy vấn danh mục chỉ đọc dữ liệu, còn INSERT/UPDATE nhận dữ liệu từ người dùng qua tham số.

Tệp `common.php`:

```php
<?php
declare(strict_types=1);

// Bài thực hành giả định ứng dụng đã đăng nhập và thiết lập vai trò trong phiên.
session_start();
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function requireRole(string $key, string $role): void {
    if (!isset($_SESSION[$key]) || $_SESSION[$key] !== $role) {
        http_response_code(403);
        exit('Không có quyền truy cập');
    }
}
function database(string $database, string $user, string $password): PDO {
    return new PDO("mysql:host=localhost;dbname=$database;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
function csrfToken(): string {
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}
function checkCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit('CSRF token không hợp lệ');
    }
}
function productValues(array $data, string $prefix): array {
    $name = trim((string)($data[$prefix . 'name'] ?? ''));
    $price = trim((string)($data[$prefix . 'price'] ?? ''));
    $description = trim((string)($data[$prefix . 'description'] ?? ''));
    $category = filter_var($data['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($name === '' || strlen($name) > 255 || !preg_match('/^(?:0|[1-9][0-9]{0,7})(?:\.[0-9]{1,2})?$/D', $price) || $category === false || $category === null) {
        throw new InvalidArgumentException('Dữ liệu sản phẩm không hợp lệ');
    }
    return [$name, $price, $description, $category];
}

```

## 1. Thêm sản phẩm – new.php [00:55, 09:05]

Đề cho form POST với tên, giá, mô tả, danh mục; chỉ `Stocker` trong biến phiên `role` được truy cập. Máy chủ và MySQL cùng máy; CSDL `SP`, tài khoản `CNWAT`. Bảng `products` có `name`, `price`, `description`, `category_id` liên kết `categories(id)`; bảng danh mục có `category_name`. Sau khi thêm thành công hiển thị “Successful!” và chuyển `list.php` đã có. Cô hướng dẫn đặt mã PHP trước dòng 1, chèn token sau dòng 9, cập nhật vùng danh sách danh mục quanh dòng 18 [13:55, 28:15].

Theo luồng xử lý: khôi phục phiên, kiểm tra vai trò, kết nối CSDL; khi POST thì kiểm tra token, đọc và kiểm tra đầu vào, INSERT bằng câu lệnh tham số, lưu thông báo rồi chuyển hướng; khi hiển thị thì SELECT danh mục và mã hóa từng giá trị trước khi đưa vào `<option>`. `list.php` phải đọc, hiển thị an toàn và xóa thông báo phiên. Đây là cách thực hiện bổ sung cho yêu cầu vừa có thông báo vừa chuyển hướng.

```php
<?php
declare(strict_types=1);
require __DIR__ . '/../common.php';
requireRole('role', 'Stocker');
$db = database('SP', 'CNWAT', 'abc@1234'); // Thông số trong đề; thực tế dùng cấu hình bí mật.
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    try {
        [$name, $price, $description, $category] = productValues($_POST, 'product_');
        $stmt = $db->prepare('INSERT INTO products (name, price, description, category_id) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $price, $description, $category]);
        $_SESSION['flash'] = 'Successful!';
        header('Location: list.php', true, 303);
        exit;
    } catch (InvalidArgumentException $ex) {
        $error = $ex->getMessage();
    }
}
$categories = $db->query('SELECT id, category_name FROM categories ORDER BY category_name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="vi"><meta charset="utf-8"><title>Thêm sản phẩm</title>
<h1>Thêm sản phẩm mới</h1><p><?= e($error) ?></p>
<form method="post" action="new.php">
  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
  <label>Tên sản phẩm <input name="product_name" required></label><br>
  <label>Giá sản phẩm <input name="product_price" required></label><br>
  <label>Mô tả sản phẩm <textarea name="product_description"></textarea></label><br>
  <label>Danh mục <select name="category_id" required><option value="">Chọn danh mục</option>
  <?php foreach ($categories as $category): ?><option value="<?= e($category['id']) ?>"><?= e($category['category_name']) ?></option><?php endforeach; ?>
  </select></label><br><button>Thêm sản phẩm</button>
</form></html>

```

## 2. Sửa sản phẩm – update.php [35:40, 42:05]

Đề cho form POST `update.php`; CSDL `SP1`, tài khoản `CNWAT1`; chỉ vai trò `Store` trong biến phiên `VT123`. Nhận `productID` qua POST để lấy dữ liệu sản phẩm và hiển thị tên, giá, mô tả, danh mục; khi cập nhật lưu lại CSDL, thông báo và chuyển `list.php`. Slide chỉ ra mã xử lý trước dòng 1, token sau dòng 9 và điền dữ liệu an toàn vào các dòng 11, 13, 15 [40:25, 46:20].

Khi mở form, kiểm tra quyền và mã sản phẩm rồi SELECT bằng tham số. Khi gửi cập nhật, kiểm tra CSRF, xác thực trường, UPDATE theo ID bằng tham số. Giá trị từ CSDL phải đi qua `htmlspecialchars` cả trong thuộc tính lẫn textarea; chọn đúng danh mục hiện tại. Mã minh họa gửi lại `productID` bằng trường ẩn, nên endpoint phải luôn kiểm tra quyền và tính hợp lệ phía server.

```php
<?php
declare(strict_types=1);
require __DIR__ . '/../common.php';
requireRole('VT123', 'Store');
$db = database('SP1', 'CNWAT1', 'cnwat@123');
// Cả yêu cầu mở form và yêu cầu lưu đều gửi productID qua POST như đề bài.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Yêu cầu POST'); }
$id = filter_var($_POST['productID'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) { http_response_code(400); exit('Mã sản phẩm không hợp lệ'); }
$stmt = $db->prepare('SELECT id, name, price, description, category_id FROM products WHERE id=?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) { http_response_code(404); exit('Không tìm thấy sản phẩm'); }
$error = '';
if (isset($_POST['pname'])) {
    checkCsrf();
    try {
        [$name, $price, $description, $category] = productValues($_POST, 'p');
        $stmt = $db->prepare('UPDATE products SET name=?, price=?, description=?, category_id=? WHERE id=?');
        $stmt->execute([$name, $price, $description, $category, $id]);
        $_SESSION['flash'] = 'Successful!';
        header('Location: list.php', true, 303);
        exit;
    } catch (InvalidArgumentException $ex) { $error = $ex->getMessage(); }
}
$categories = $db->query('SELECT id, category_name FROM categories ORDER BY category_name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="vi"><meta charset="utf-8"><title>Sửa sản phẩm</title>
<h1>Sửa sản phẩm</h1><p><?= e($error) ?></p><form method="post" action="update.php">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="productID" value="<?= e($id) ?>">
<label>Tên <input name="pname" value="<?= e($product['name']) ?>" required></label><br>
<label>Giá <input name="pprice" value="<?= e($product['price']) ?>" required></label><br>
<label>Mô tả <textarea name="pdescription"><?= e($product['description']) ?></textarea></label><br>
<label>Danh mục <select name="category_id" required><?php foreach ($categories as $category): ?>
<option value="<?= e($category['id']) ?>" <?= (int)$category['id'] === (int)$product['category_id'] ? 'selected' : '' ?>><?= e($category['category_name']) ?></option>
<?php endforeach; ?></select></label><br><button>Cập nhật sản phẩm</button></form></html>

```

## 3. Tìm kiếm sản phẩm – search.php [49:00, 55:20]

Đề có form GET `keyword`, CSDL `SP2`, tài khoản `CNWAT2`; chỉ vai trò `Admin` lưu trong `role_id`. Tìm theo tên sản phẩm, hiển thị kết quả và các thao tác sửa, xóa. Cô phân biệt khi chưa có `keyword` thì hiển thị form, khi có thì truy vấn và hiển thị bảng [55:20].

Slide trình bày bảng kết quả có “Loại sản phẩm” nhưng lược đồ `products` trên cùng slide chỉ có `id`, `name`, `price`, `description` [49:00]; chưa đủ thông tin xác định cách lấy loại. Cô dặn vẫn giữ cột loại, có thể để trống hoặc ghi giá trị giả định [52:13–53:11]. Ví dụ giữ cột nhưng để trống, chỉ truy vấn các cột đã được cho, không tự bịa lược đồ danh mục. Từ khóa được bind qua `LIKE`; các ký tự đại diện được escape để tìm chuỗi nhập. Dữ liệu được mã hóa khi xuất HTML. Thao tác xóa gửi POST kèm CSRF; `delete.php` phải tự kiểm tra token và quyền. Liên kết cập nhật là theo đề bài tìm kiếm, không mặc định dùng chung với bài sửa ở CSDL khác; cần thống nhất giao thức nếu tích hợp hai bài.

```php
<?php
declare(strict_types=1);
require __DIR__ . '/../common.php';
requireRole('role_id', 'Admin');
$db = database('SP2', 'CNWAT2', 'cnwat@1234');
$keyword = trim((string)($_GET['keyword'] ?? ''));
$products = [];
if (isset($_GET['keyword']) && $keyword !== '') {
    // Escape ký tự đại diện để tìm đúng chuỗi nhập, đồng thời vẫn dùng tham số.
    $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword) . '%';
    $stmt = $db->prepare("SELECT id, name, price, description FROM products WHERE name LIKE ? ESCAPE '!'");
    $stmt->execute([$pattern]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html><html lang="vi"><meta charset="utf-8"><title>Tìm kiếm sản phẩm</title>
<h1>Tìm kiếm sản phẩm</h1><form method="get" action="search.php">
<label>Tên sản phẩm <input name="keyword" value="<?= e($keyword) ?>" required></label><button>Tìm kiếm</button></form>
<?php if ($keyword !== ''): ?><table><thead><tr><th>ID</th><th>Tên</th><th>Giá</th><th>Mô tả</th><th>Loại sản phẩm</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach ($products as $product): ?><tr><td><?= e($product['id']) ?></td><td><?= e($product['name']) ?></td><td><?= e($product['price']) ?></td><td><?= e($product['description']) ?></td><td></td><td>
<a href="update.php?id=<?= rawurlencode((string)$product['id']) ?>">Cập nhật</a>
<!-- Xóa là thao tác thay đổi dữ liệu: endpoint delete.php phải kiểm tra quyền và CSRF. -->
<form method="post" action="delete.php"><input type="hidden" name="id" value="<?= e($product['id']) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button>Xóa</button></form>
</td></tr><?php endforeach; ?></tbody></table><?php endif; ?></html>

```

Các file thực hành và giới hạn triển khai: [README](../../Thuc_Hanh_Code_Xay_Dung_Ung_Dung_An_Toan/README.md). Không nên coi bất kỳ ví dụ ngắn nào là “an toàn tuyệt đối”; cần xác thực đầu cuối, kiểm thử tích hợp và cấu hình an toàn cho môi trường thực tế.
