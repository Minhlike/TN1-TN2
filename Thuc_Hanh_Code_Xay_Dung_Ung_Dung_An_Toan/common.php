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
