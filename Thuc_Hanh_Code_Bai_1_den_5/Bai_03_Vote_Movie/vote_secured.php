<!DOCTYPE html>
<html>
<head><title>Vote for your favorite movie (Secured)</title></head>
<body>
<div id="main">
<?php
$link = mysqli_connect("localhost", "root", "", "bwapp");
$message = "";
if(isset($_GET["name"]) && trim($_GET["name"]) != "")
{
    // ĐÃ SỬA: Mã hóa thực thể HTML khi nhận và in
    $name = htmlspecialchars(trim($_GET["name"]), ENT_QUOTES, 'UTF-8');
    echo "<p>Hello, please vote for your favorite movie</p>";
?>
<table border="1" id="table_yellow">
    <tr bgcolor="#ffb717">
        <th>Title</th><th>Release</th><th>Character</th><th>Genre</th><th>Vote</th>
    </tr>
<?php
    $sql = "SELECT * FROM movies";
    $recordset = mysqli_query($link, $sql);
    if($recordset && mysqli_num_rows($recordset) != 0)
    {
        while($row = mysqli_fetch_array($recordset))
        {
?>
    <tr>
        <td><?php echo htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row["release_year"], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row["main_character"], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row["genre"], ENT_QUOTES, 'UTF-8'); ?></td>
        <!-- ĐÃ SỬA: Đóng dấu nháy kép, ép kiểu số nguyên id và urlencode biến name -->
        <td><a href="vote_secured.php?movie=<?php echo (int)$row['id']; ?>&name=<?php echo urlencode($name); ?>&action=vote">Vote</a></td>
    </tr>
<?php
        }
    }
?>
</table>
<?php
}
else
{
?>
    <form action="vote_secured.php" method="GET">
        <p>In order to vote for your favorite movie, your name must be entered:</p>
        <input type="text" name="name">
        <button type="submit" name="action" value="vote">Continue</button>
    </form>
<?php
}
?>
</div>
</body>
</html>