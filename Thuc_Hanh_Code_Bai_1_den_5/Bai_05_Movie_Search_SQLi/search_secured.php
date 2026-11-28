<?php
$link = mysqli_connect("localhost", "root", "", "bwapp");
?>
<!DOCTYPE html>
<html>
<head><title>Search Movie (Secured)</title></head>
<body>
<div id="main">
    <form action="search_secured.php" method="GET">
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
        $title = trim($_GET["title"]);
        // ĐÃ SỬA: Dùng Prepared Statements tham số hóa mệnh đề LIKE
        $stmt = $link->prepare("SELECT title, release_year, main_character, genre, imdb FROM movies WHERE title LIKE ?");
        $search_term = "%" . $title . "%";
        $stmt->bind_param("s", $search_term);
        $stmt->execute();
        $recordset = $stmt->get_result();
        
        if($recordset && $recordset->num_rows != 0)
        {
            while($row = $recordset->fetch_assoc())
            {
    ?>
        <tr>
            <td><?php echo htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row["release_year"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row["main_character"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row["genre"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><a href="http://www.imdb.com/title/<?php echo htmlspecialchars($row["imdb"], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">Link</a></td>
        </tr>
    <?php
            }
        }
        else
        {
            echo "<tr><td colspan='5'>No movies were found!</td></tr>";
        }
        $stmt->close();
    }
    ?>
    </table>
</div>
</body>
</html>