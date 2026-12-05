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
