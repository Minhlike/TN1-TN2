<!DOCTYPE html>
<html>
<head>
    <title>Web Security - Hello</title>
</head>
<body>
<div id="main">
    <h1>Web Security</h1>
    <p>Nhập họ và tên của bạn:</p>
    <form action="hello_vulnerable.php" method="GET">
        <p><label for="firstname">Họ:</label><br />
        <input type="text" id="firstname" name="firstname"></p>
        <p><label for="lastname">Tên:</label><br />
        <input type="text" id="lastname" name="lastname"></p>
        <button type="submit" name="form" value="submit">Go</button>
    </form>
    <?php
    // Dòng 19: Lấy tham số và kiểm tra
    if(isset($_GET["firstname"]) && isset($_GET["lastname"]))
    {
        // DÒNG LỖI 21, 22: Lấy dữ liệu không lọc
        $firstname = $_GET["firstname"];
        $lastname = $_GET["lastname"];
        
        if($firstname == "" || $lastname == "")
        {
            echo "<p><font color=\"red\">Please enter both fields...</font></p>";
        }
        else
        {
            // DÒNG LỖI 30: Xuất dữ liệu trực tiếp không mã hóa HTML
            echo "<p>Welcome " . $firstname . " " . $lastname . "</p>";
        }
    }
    ?>
</div>
</body>
</html>