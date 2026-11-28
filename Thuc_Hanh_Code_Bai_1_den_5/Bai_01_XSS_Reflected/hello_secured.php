<!DOCTYPE html>
<html>
<head>
    <title>Web Security - Hello (Secured)</title>
</head>
<body>
<div id="main">
    <h1>Web Security</h1>
    <p>Nhập họ và tên của bạn:</p>
    <form action="hello_secured.php" method="GET">
        <p><label for="firstname">Họ:</label><br />
        <input type="text" id="firstname" name="firstname"></p>
        <p><label for="lastname">Tên:</label><br />
        <input type="text" id="lastname" name="lastname"></p>
        <button type="submit" name="form" value="submit">Go</button>
    </form>
    <?php
    if(isset($_GET["firstname"]) && isset($_GET["lastname"]))
    {
        // ĐÃ SỬA: Dùng htmlspecialchars chuyển đổi thực thể HTML
        $firstname = htmlspecialchars(trim($_GET["firstname"]), ENT_QUOTES, 'UTF-8');
        $lastname  = htmlspecialchars(trim($_GET["lastname"]), ENT_QUOTES, 'UTF-8');
        
        if($firstname == "" || $lastname == "")
        {
            echo "<p><font color=\"red\">Please enter both fields...</font></p>";
        }
        else
        {
            echo "<p>Welcome " . $firstname . " " . $lastname . "</p>";
        }
    }
    ?>
</div>
</body>
</html>