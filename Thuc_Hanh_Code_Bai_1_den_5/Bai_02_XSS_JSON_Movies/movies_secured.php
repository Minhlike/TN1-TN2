<?php
if(isset($_GET["title"]) && $_GET["title"])
{
    $movies = array("CAPTAIN AMERICA", "IRON MAN", "SPIDER-MAN", "THE INCREDIBLE HULK", "THE WOLVERINE", "THOR", "X-MEN");
    $title = trim($_GET["title"]);
    if(in_array(strtoupper($title), $movies))
    {
        $data = array("movies" => array(array("response" => "Yes! We have that movie...")));
    }
    else
    {
        // ĐÃ SỬA: Tạo mảng PHP chuẩn
        $data = array("movies" => array(array("response" => $title . "??? Sorry, we don't have that movie :(")));
    }
    // ĐÃ SỬA: Dùng json_encode với cờ JSON_HEX_TAG triệt tiêu thẻ </script>
    $string = json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
}
else
{
    $data = array("movies" => array(array("response" => "HINT: our master really loves Marvel movies :)")));
    $string = json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
}
?>
<!DOCTYPE html>
<html>
<head><title>Search Marvel Movies (Secured)</title></head>
<body>
<div id="main">
    <form action="movies_secured.php" method="GET">
        <p>
            <label for="title">Search for a movie:</label>
            <input type="text" id="title" name="title">
            <button type="submit" name="action" value="search">Search</button>
        </p>
    </form>
    <div id="result"></div>
    <script>
        var JSONResponseString = '<?php echo $string ?>';
        var JSONResponse = JSON.parse(JSONResponseString);
        // ĐÃ SỬA: Dùng textContent thay vì innerHTML
        document.getElementById("result").textContent = JSONResponse.movies[0].response;
    </script>
</div>
</body>
</html>