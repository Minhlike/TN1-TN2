# TỐT NGHIỆP 2 - BÀI TẬP 02: KHAI THÁC LỖ HỔNG XSS TRONG NGỮ CẢNH JSON & DOM (SEARCH MOVIES)

> **Dạng đề thi thực hành**: Phân tích mã nguồn, tìm lỗ hổng, xây dựng kịch bản khai thác và sửa lỗi an toàn.
> **Trọng số điểm thi**: ~2.7 - 3.0 điểm.
> **Nguồn bài tập**: `Tong_hop_bai_tap_tung_buoi_TN2.docx` (Bài tập 02).

---

## 1. Đề bài và Mã nguồn gốc

Cho một trang web có mã nguồn như sau:

```php
<?php 
if(isset($_GET["title"]) and $_GET["title"]) 
{ 
    $movies = array("CAPTAIN AMERICA", "IRON MAN", "SPIDER-MAN", "THE INCREDIBLE HULK", "THE WOLVERINE", "THOR", "X-MEN"); 
    $title = $_GET["title"]; 
    if(in_array(strtoupper($title), $movies)) 
        $string = '{"movies":[{"response":"Yes! We have that movie..."}]}'; 
    else 
        $string = '{"movies":[{"response":"' . $title . '??? Sorry, we don&#039;t have that movie :("}]}'; 
} 
else 
{ 
    $string = '{"movies":[{"response":"HINT: our master really loves Marvel movies :)"}]}'; 
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
</head> 
<body> 
<div id="main"> 
<form action="<?php echo($_SERVER["SCRIPT_NAME"]); ?>" method="GET"> 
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
    document.getElementById("result").innerHTML = JSONResponse.movies[0].response; 
</script> 
</div> 
</body> 
</html> 
```

**Yêu cầu**:
1. Mô tả hoạt động của trang web.
2. Phân tích, tìm lỗ hổng an toàn trong mã nguồn.
3. Thực hiện kịch bản khai thác lỗ hổng an toàn đã tìm được.
4. Chỉnh sửa mã nguồn để đảm bảo an toàn cho chức năng này.

---

## 2. Lời giải chi tiết chuẩn bài thi tốt nghiệp

### 2.1. Mô tả hoạt động của trang web
- **Mục đích**: Trang web cho phép người dùng tìm kiếm xem một bộ phim của hãng Marvel có trong danh sách của hệ thống hay không.
- **Quy trình hoạt động**:
  1. *Giao diện người dùng*:
     - Gồm một form nhập liệu chứa ô input có tên `title`, một nút submit có tên `action` với giá trị `search` và nhãn hiển thị là **"Search"**.
     - Một thẻ `div` trống có `id="result"` dùng để hiển thị kết quả tìm kiếm.
     - Dữ liệu gửi đi bằng phương thức `GET` tới chính kịch bản hiện tại (`$_SERVER["SCRIPT_NAME"]`).
  2. *Xử lý ở phía máy chủ (PHP)*:
     - Khởi tạo danh sách phim Marvel cố định: `CAPTAIN AMERICA`, `IRON MAN`, `SPIDER-MAN`, `THE INCREDIBLE HULK`, `THE WOLVERINE`, `THOR`, `X-MEN`.
     - Nếu người dùng chưa gửi tham số `title` (lần đầu truy cập), máy chủ khởi tạo chuỗi JSON gợi ý:
       `{"movies":[{"response":"HINT: our master really loves Marvel movies :)"}]}`
     - Nếu người dùng có gửi tham số `title`:
       - Chuyển chuỗi tìm kiếm thành chữ in hoa (`strtoupper($title)`) và kiểm tra xem có nằm trong mảng `$movies` hay không bằng hàm `in_array()`.
       - Nếu có: gán chuỗi JSON thông báo thành công:
         `{"movies":[{"response":"Yes! We have that movie..."}]}`
       - Nếu không có: máy chủ nối trực tiếp biến `$title` vào chuỗi JSON thông báo thất bại:
         `'{"movies":[{"response":"' . $title . '??? Sorry, we don&#039;t have that movie :("}]}'`
  3. *Hiển thị ở phía client (JavaScript)*:
     - Đoạn mã PHP nhúng biến `$string` vào biến JavaScript:
       `var JSONResponseString = '<?php echo $string ?>';`
     - Trình duyệt phân tích chuỗi JSON thành đối tượng:
       `var JSONResponse = JSON.parse(JSONResponseString);`
     - Trích xuất trường `response` và gán vào thuộc tính `innerHTML` của phần tử `result`:
       `document.getElementById("result").innerHTML = JSONResponse.movies[0].response;`

---

### 2.2. Phân tích và tìm lỗ hổng an toàn
Trang web có **2 lỗ hổng XSS nghiêm trọng** trong cả ngữ cảnh Server (Reflected XSS) và Client (DOM-based XSS):

1. **Lỗ hổng 1: Phá vỡ ngữ cảnh thẻ `<script>` (Context Breaking Reflected XSS)**:
   - Dòng code gây lỗi:
     ```php
     var JSONResponseString = '<?php echo $string ?>';
     ```
   - Trong tiêu chuẩn HTML, trình phân tích cú pháp HTML (HTML Parser) có độ ưu tiên cao hơn trình thông dịch JavaScript. Khi gặp ký tự `</script>`, trình duyệt lập tức đóng thẻ script hiện tại bất chấp nó đang nằm trong chuỗi nháy đơn của JavaScript.
   - Do biến `$title` được nối trực tiếp vào `$string` mà không qua lọc ký tự, kẻ tấn công có thể chèn `</script>` để thoát khỏi khối mã script và mở thẻ HTML/script mới tùy ý.

2. **Lỗ hổng 2: Lỗ hổng DOM-based XSS qua thuộc tính `innerHTML`**:
   - Dòng code gây lỗi:
     ```javascript
     document.getElementById("result").innerHTML = JSONResponse.movies[0].response;
     ```
   - Thuộc tính `innerHTML` là một **DOM Sink nguy hiểm**. Dù JSON có parse thành công, nếu nội dung trường `response` chứa các thẻ HTML như `<img src=x onerror=...>`, trình duyệt vẫn sẽ render và thực thi mã script khi gán vào `innerHTML`.

---

### 2.3. Kịch bản khai thác lỗ hổng (Exploitation Scenario)

#### Kịch bản 1: Phá vỡ thẻ `<script>` (Tag-breaking payload) - Hiệu quả 100%
1. **Payload nhập vào ô `title`**:
   ```html
   </script><script>alert('XSS_JSON_EXPLOITED');</script>
   ```
2. **URL khai thác**:
   ```
   http://target.com/movie_search.php?title=%3C%2Fscript%3E%3Cscript%3Ealert(%27XSS_JSON_EXPLOITED%27)%3B%3C%2Fscript%3E&action=search
   ```
3. **Mã HTML sinh ra trên trình duyệt**:
   ```html
   <script> 
       var JSONResponseString = '{"movies":[{"response":"</script><script>alert('XSS_JSON_EXPLOITED');</script>??? Sorry, we don&#039;t have that movie :("}]}'; 
       var JSONResponse = JSON.parse(JSONResponseString); 
       document.getElementById("result").innerHTML = JSONResponse.movies[0].response; 
   </script>
   ```
4. **Cơ chế thực thi**: Trình duyệt gặp thẻ `</script>` đầu tiên liền đóng ngay khối script thứ nhất, sau đó gặp `<script>alert('XSS_JSON_EXPLOITED');</script>` và thực thi ngay lập tức hộp thoại cảnh báo!

---

#### Kịch bản 2: Khai thác DOM XSS qua `innerHTML`
Nếu kẻ tấn công muốn chuỗi JSON vẫn hợp lệ để đi qua `JSON.parse()`:
1. **Payload**:
   ```html
   <img src=x onerror=alert(document.cookie)>
   ```
2. **Cơ chế**:
   - Chuỗi JSON hợp lệ:
     `{"movies":[{"response":"<img src=x onerror=alert(document.cookie)>??? Sorry..."}]}`
   - `JSON.parse()` parse thành công object.
   - Khi dòng lệnh `document.getElementById("result").innerHTML = ...` được gọi, trình duyệt tải ảnh từ nguồn `x` bị lỗi và kích hoạt sự kiện `onerror`, chạy hàm `alert(document.cookie)` để đánh cắp phiên!

---

### 2.4. Chỉnh sửa mã nguồn để đảm bảo an toàn

#### Biện pháp khắc phục chuẩn mực:
1. **Ở phía Server (PHP)**:
   - Tuyệt đối không tự nối chuỗi JSON thủ công bằng tay. Sử dụng hàm chuẩn **`json_encode()`** của PHP kết hợp với các cờ an toàn:
     - `JSON_HEX_TAG`: Chuyển `<` và `>` thành `\u003C` và `\u003E` (ngăn đóng thẻ `</script>`).
     - `JSON_HEX_APOS`: Chuyển `'` thành `\u0027`.
     - `JSON_HEX_QUOT`: Chuyển `"` thành `\u0022`.
     - `JSON_HEX_AMP`: Chuyển `&` thành `\u0026`.
2. **Ở phía Client (JavaScript)**:
   - Thay thế DOM Sink nguy hiểm `innerHTML` bằng **`textContent`** (hoặc `innerText`). `textContent` chỉ ghi nhận văn bản thuần túy, vô hiệu hóa hoàn toàn mọi thẻ HTML độc hại.

#### Mã nguồn sau khi sửa đổi an toàn tuyệt đối:

```php
<?php 
if(isset($_GET["title"]) && trim($_GET["title"]) !== "") 
{ 
    $movies = array("CAPTAIN AMERICA", "IRON MAN", "SPIDER-MAN", "THE INCREDIBLE HULK", "THE WOLVERINE", "THOR", "X-MEN"); 
    $title = trim($_GET["title"]); 
    
    if(in_array(strtoupper($title), $movies)) 
    {
        $data = array("movies" => array(array("response" => "Yes! We have that movie...")));
    }
    else 
    {
        $data = array("movies" => array(array("response" => $title . "??? Sorry, we don't have that movie :(")));
    }
} 
else 
{ 
    $data = array("movies" => array(array("response" => "HINT: our master really loves Marvel movies :)")));
} 

// Sử dụng json_encode với các cờ chống XSS trong ngữ cảnh thẻ script
$json_safe = json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <meta charset="UTF-8">
    <title>Movie Search - Safe</title>
</head> 
<body> 
<div id="main"> 
<form action="<?php echo htmlspecialchars($_SERVER["SCRIPT_NAME"], ENT_QUOTES, 'UTF-8'); ?>" method="GET"> 
<p> 
<label for="title">Search for a movie:</label> 
<input type="text" id="title" name="title">     
<button type="submit" name="action" value="search">Search</button> 
</p> 
</form> 
<div id="result"></div> 
<script> 
    // Nhúng chuỗi JSON an toàn đã qua json_encode
    var JSONResponseString = '<?php echo $json_safe; ?>'; 
    try {
        var JSONResponse = JSON.parse(JSONResponseString); 
        // Dùng textContent thay cho innerHTML để triệt tiêu DOM XSS
        document.getElementById("result").textContent = JSONResponse.movies[0].response; 
    } catch(e) {
        console.error("Lỗi phân tích JSON", e);
    }
</script> 
</div> 
</body> 
</html>
```
