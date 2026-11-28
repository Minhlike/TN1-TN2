<?php
$link = mysqli_connect("localhost", "root", "", "bwapp");
?>
<!DOCTYPE html>
<html>
<head><title>Search Movie</title></head>
<body>
<div id="main">
    <form action="search_vulnerable.php" method="GET">
        <p>
            <label for="title">Search for a movie:</label>
            <input type="text" id="title" name="title" size="25">
            <button type="submit" name="action" value="search">Search</button>
        </p>
    </form>
    <table border="1" id="table_yellow">
        <tr height="30" align="center">
            <th>Title</th><th>Release</th><th>Character</th><th>Genre</th><th>IMDb</th>
        </tr>
    <?php
    if(isset($_GET["title"]))
    {
        $title = $_GET["title"];
        // DÒNG LỖI: Nối trực tiếp biến người dùng vào mệnh đề LIKE
        $sql = "SELECT * FROM movies WHERE title LIKE '%" . $title . "%'";
        $recordset = mysqli_query($link, $sql);
        if(!$recordset)
        {
            // DÒNG LỖI: In lỗi CSDL ra màn hình
            die("Error: " . mysqli_error($link));
        }
        if(mysqli_num_rows($recordset) != 0)
        {
            while($row = mysqli_fetch_array($recordset))
            {
    ?>
        <tr>
            <td><?php echo $row["title"]; ?></td>
            <td><?php echo $row["release_year"]; ?></td>
            <td><?php echo $row["main_character"]; ?></td>
            <td><?php echo $row["genre"]; ?></td>
            <td><a href="http://www.imdb.com/title/<?php echo $row["imdb"]; ?>" target="_blank">Link</a></td>
        </tr>
    <?php
            }
        }
        else
        {
            echo "<tr><td colspan='5'>No movies were found!</td></tr>";
        }
    }
    ?>
    </table>
</div>
</body>
</html>