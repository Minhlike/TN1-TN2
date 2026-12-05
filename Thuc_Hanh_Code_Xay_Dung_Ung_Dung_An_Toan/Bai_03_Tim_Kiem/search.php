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
