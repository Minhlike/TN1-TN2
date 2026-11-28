<?php
if(isset($_GET["title"]) && $_GET["title"])
{
    $movies = array("CAPTAIN AMERICA", "IRON MAN", "SPIDER-MAN", "THE INCREDIBLE HULK", "THE WOLVERINE", "THOR", "X-MEN");
    $title = $_GET["title"];
    if(in_array(strtoupper($title), $movies))
        $string = '{"movies":[{"response":"Yes! We have that movie..."}]}';
    else
        // DÒNG LỖI 10: Nối chuỗi trực tiếp vào JSON
        $string = '{"movies":[{"response":"' . $title . '??? Sorry, we don&#039;t have that movie :("}]}';
}
else
{
    $string = '{"movies":[{"response":"HINT: our master really loves Marvel movies :)"}]}';
}
?>
<!DOCTYPE html>
<html>
<head><title>Search Marvel Movies</title></head>
<body>
<div id="main">
    <form action="movies_vulnerable.php" method="GET">
        <p>
            <label for="title">Search for a movie:</label>
            <input type="text" id="title" name="title">
            <button type="submit" name="action" value="search">Search</button>
        </p>
    </form>
    <div id="result"></div>
    <script>
        // DÒNG LỖI 30: In chuỗi JSON trong thẻ script
        var JSONResponseString = '<?php echo $string ?>';
        var JSONResponse = JSON.parse(JSONResponseString);
        // DÒNG LỖI 32: Dùng innerHTML render dữ liệu (DOM XSS Sink)
        document.getElementById("result").innerHTML = JSONResponse.movies[0].response;
    </script>
</div>
</body>
</html>