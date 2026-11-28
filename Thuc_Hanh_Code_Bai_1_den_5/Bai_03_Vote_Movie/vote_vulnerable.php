<!DOCTYPE html>
<html>
<head><title>Vote for your favorite movie</title></head>
<body>
<div id="main">
<?php
$link = mysqli_connect("localhost", "root", "", "bwapp");
$message = "";
if(isset($_GET["name"]) && $_GET["name"] != "")
{
    // DÒNG LỖI: Lấy biến name không lọc
    $name = $_GET["name"];
    $message = "<p>Hello, please vote for your favorite movie</p>";
    echo $message;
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
        <td><?php echo $row["title"]; ?></td>
        <td><?php echo $row["release_year"]; ?></td>
        <td><?php echo $row["main_character"]; ?></td>
        <td><?php echo $row["genre"]; ?></td>
        <!-- DÒNG LỖI: Không bọc nháy kép href và in thẳng biến name không qua htmlspecialchars -->
        <td><a href=vote_vulnerable.php?movie=<?php echo $row["id"]; ?>&name=<?php echo $name;?>&action=vote>Vote</a></td>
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
    <form action="vote_vulnerable.php" method="GET">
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