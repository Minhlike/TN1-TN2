<?php
session_start();
$_SESSION["login"] = "bee"; // giả lập phiên đăng nhập
$link = mysqli_connect("localhost", "root", "", "bwapp");
$message = "";

// DÒNG LỖI: Nhận request qua GET/POST không phân biệt, không kiểm tra mật khẩu cũ
if(isset($_REQUEST["action"]) && isset($_REQUEST["password_new"]) && isset($_REQUEST["password_conf"]))
{
    $password_new = $_REQUEST["password_new"];
    $password_conf = $_REQUEST["password_conf"];
    if($password_new == "")
    {
        $message = "Please enter a new password...";
    }
    else
    {
        if($password_new != $password_conf)
        {
            $message = "The passwords don't match";
        }
        else
        {
            $login = $_SESSION["login"];
            $password_new = mysqli_real_escape_string($link, $password_new);
            // DÒNG LỖI: Băm SHA1 không có muối, dễ tra rainbow table
            $password_new = hash("sha1", $password_new, false);
            $sql = "UPDATE users SET password = '" . $password_new . "' WHERE login = '" . $login . "'";
            $recordset = $link->query($sql);
            if(!$recordset) die("Connect Error: " . $link->error);
            $message = "The password has been changed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Change Password</title></head>
<body>
<div id="main">
    <p>Change your password.</p>
    <!-- DÒNG LỖI: Dùng method GET và thiếu Anti-CSRF Token -->
    <form action="password_change_vulnerable.php" method="GET">
        <p><label for="password_new">New password:</label><br />
        <input type="password" id="password_new" name="password_new"></p>
        <p><label for="password_conf">Re-type new password:</label><br />
        <input type="password" id="password_conf" name="password_conf"></p>
        <button type="submit" name="action" value="change">Change</button>
    </form>
    <br />
    <?php echo $message; ?>
</div>
</body>
</html>