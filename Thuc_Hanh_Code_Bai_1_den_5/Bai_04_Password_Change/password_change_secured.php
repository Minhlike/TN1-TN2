<?php
session_start();
$_SESSION["login"] = "bee";
if(empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$link = mysqli_connect("localhost", "root", "", "bwapp");
$message = "";

// ĐÃ SỬA 1: Chỉ chấp nhận method POST
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]))
{
    // ĐÃ SỬA 2: Kiểm tra Anti-CSRF Token
    if(!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    {
        die("CSRF Token validation failed!");
    }
    
    $password_old  = $_POST["password_old"] ?? "";
    $password_new  = $_POST["password_new"] ?? "";
    $password_conf = $_POST["password_conf"] ?? "";
    
    // ĐÃ SỬA 3: Xác thực mật khẩu cũ bằng password_verify
    $stmt = $link->prepare("SELECT password FROM users WHERE login = ?");
    $stmt->bind_param("s", $_SESSION["login"]);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if(!$user || !password_verify($password_old, $user["password"]))
    {
        $message = "Mật khẩu cũ không chính xác!";
    }
    elseif($password_new === "" || strlen($password_new) < 8)
    {
        $message = "Mật khẩu mới phải từ 8 ký tự trở lên!";
    }
    elseif($password_new !== $password_conf)
    {
        $message = "Mật khẩu mới không khớp!";
    }
    else
    {
        // ĐÃ SỬA 4: Băm BCRYPT với salt tự động
        $hash_new = password_hash($password_new, PASSWORD_BCRYPT);
        // ĐÃ SỬA 5: Dùng Prepared Statements
        $up = $link->prepare("UPDATE users SET password = ? WHERE login = ?");
        $up->bind_param("ss", $hash_new, $_SESSION["login"]);
        $up->execute();
        $message = "Đổi mật khẩu thành công!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Change Password (Secured)</title></head>
<body>
<div id="main">
    <p>Change your password.</p>
    <!-- ĐÃ SỬA: Method POST và có hidden Anti-CSRF Token -->
    <form action="password_change_secured.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <p><label for="password_old">Current password:</label><br />
        <input type="password" id="password_old" name="password_old" required></p>
        <p><label for="password_new">New password:</label><br />
        <input type="password" id="password_new" name="password_new" required></p>
        <p><label for="password_conf">Re-type new password:</label><br />
        <input type="password" id="password_conf" name="password_conf" required></p>
        <button type="submit" name="action" value="change">Change</button>
    </form>
    <br />
    <?php echo htmlspecialchars($message); ?>
</div>
</body>
</html>