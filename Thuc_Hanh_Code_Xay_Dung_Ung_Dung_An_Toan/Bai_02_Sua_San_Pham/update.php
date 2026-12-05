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
