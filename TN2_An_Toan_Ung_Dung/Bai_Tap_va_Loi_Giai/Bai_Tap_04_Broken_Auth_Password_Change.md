# TỐT NGHIỆP 2 - BÀI TẬP 04: KHAI THÁC LỖ HỔNG ĐỔI MẬT KHẨU (BROKEN AUTHENTICATION & CSRF)

> **Dạng đề thi thực hành**: Phân tích mã nguồn, tìm lỗ hổng, xây dựng kịch bản khai thác và sửa lỗi an toàn.
> **Trọng số điểm thi**: ~2.7 - 3.0 điểm.
> **Nguồn bài tập**: `Tong_hop_bai_tap_tung_buoi_TN2.docx` (Bài tập 04).
> **Đối chiếu giảng viên**: Được chữa chi tiết trong video `Buổi chữa bài tập Tốt nghiệp 2 phần khai thác lỗ hổng`.

---

## 1. Đề bài và Mã nguồn gốc

Cho một trang web có mã nguồn như sau:

```php
<?php 
include("connect_i.php"); 
$message = ""; 
if(isset($_REQUEST["action"]) && isset($_REQUEST["password_new"]) && isset($_REQUEST["password_conf"])) 
{  
    $password_new = $_REQUEST["password_new"]; 
    $password_conf = $_REQUEST["password_conf"];    
    if($password_new == "") 
    { 
        $message = "Please enter a new password...";                
    }else 
    { 
        if($password_new != $password_conf) 
        { 
            $message = "The passwords don't match";        
        }else            
        { 
            $login = $_SESSION["login"];            
            $password_new = mysqli_real_escape_string($link, $password_new); 
            $password_new = hash("sha1", $password_new, false);    
            $sql = "UPDATE users SET password = '" . $password_new . "' WHERE login = '" . $login . "'"; 
            $recordset = $link->query($sql); 
            if(!$recordset) 
            { 
                die("Connect Error: " . $link->error); 
            }             
            $message = "The password has been changed!";                             
        }     
    }    
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
</head> 
<body> 
<div id="main"> 
<p>Change your password.</p> 
<form action="<?php echo($_SERVER["SCRIPT_NAME"]); ?>" method="GET">        
<p><label for="password_new">New password:</label><br /> 
<input type="password" id="password_new" name="password_new"></p> 
<p><label for="password_conf">Re-type new password:</label><br /> 
<input type="password" id="password_conf" name="password_conf"></p>   
<button type="submit" name="action" value="change">Change</button>   
</form> 
<br /> 
<?php    
     echo $message; 
     $link->close(); 
?> 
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
- **Mục đích chức năng**: Cung cấp giao diện và chức năng đổi mật khẩu tài khoản người dùng đang đăng nhập trên hệ thống.
- **Quy trình hoạt động**:
  1. *Giao diện người dùng*:
     - Tiêu đề `<p>Change your password.</p>`.
     - Một biểu mẫu HTML gồm 2 trường nhập mật khẩu:
       - Ô "New password" (`name="password_new"`, `type="password"`).
       - Ô "Re-type new password" (`name="password_conf"`, `type="password"`).
     - Một nút submit có tên `action` với giá trị và nhãn hiển thị là **"Change"**.
     - **Form sử dụng phương thức `GET`** (`method="GET"`) và gửi tới chính trang hiện tại (`$_SERVER["SCRIPT_NAME"]`).
  2. *Quy trình xử lý ở máy chủ (PHP)*:
     - Nhận dữ liệu qua mảng toàn cục `$_REQUEST` (chấp nhận cả GET, POST, COOKIE).
     - Kiểm tra nếu có đủ 3 tham số `action`, `password_new`, `password_conf`.
     - Kiểm tra tính hợp lệ:
       - Nếu mật khẩu mới rỗng: báo thông điệp `"Please enter a new password..."`.
       - Nếu mật khẩu mới không khớp mật khẩu xác nhận: báo `"The passwords don't match"`.
     - Nếu khớp:
       - Lấy tên đăng nhập của người dùng từ biến phiên: `$login = $_SESSION["login"]`.
       - Thoát ký tự đặc biệt bằng `mysqli_real_escape_string()`.
       - Băm mật khẩu mới bằng thuật toán SHA-1: `$password_new = hash("sha1", $password_new, false)`.
       - Thực thi câu lệnh SQL cập nhật: `UPDATE users SET password = '$password_new' WHERE login = '$login'`.
       - Thông báo thành công: `"The password has been changed!"`.

---

### 2.2. Phân tích và tìm các lỗ hổng an toàn
Mã nguồn chứa **4 lỗ hổng bảo mật đặc biệt nghiêm trọng**:

1. **Lỗ hổng 1: Lộ lọt mật khẩu qua phương thức GET (Sensitive Data Exposure in URL - CWE-598)**:
   - Dòng code: `<form action="..." method="GET">` kết hợp với `$_REQUEST`.
   - Khi gửi dữ liệu, mật khẩu mới bị nối trực tiếp lên URL:
     `change_password.php?password_new=MySecret123&password_conf=MySecret123&action=change`
   - **Hậu quả**: Mật khẩu bị lưu dưới dạng bản rõ trong:
     - Lịch sử duyệt web của trình duyệt (Browser History).
     - Nhật ký truy cập của máy chủ web (Web Server Access Logs: Apache access.log).
     - Nhật ký của các máy chủ Proxy/Firewall trung gian.
     - Header `Referer` khi người dùng nhấp vào liên kết ngoài.

2. **Lỗ hổng 2: Giả mạo yêu cầu từ phía người dùng (Cross-Site Request Forgery - CSRF - CWE-352)**:
   - Ứng dụng **hoàn toàn không có mã thông báo chống CSRF (Anti-CSRF Token)**.
   - Yêu cầu đổi mật khẩu chấp nhận phương thức GET/REQUEST đơn giản chỉ phụ thuộc vào Session Cookie tự động gửi kèm của trình duyệt.
   - Kẻ tấn công có thể ép trình duyệt của nạn nhân đổi mật khẩu mà nạn nhân không hề hay biết.

3. **Lỗ hổng 3: Thiếu bước xác thực Mật khẩu hiện tại (Missing Current Password Verification - CWE-306)**:
   - Quy trình đổi mật khẩu an toàn bắt buộc người dùng phải nhập **Mật khẩu cũ (Current/Old Password)**.
   - Ứng dụng này chỉ hỏi mật khẩu mới. Nếu máy tính bị bỏ quên khi chưa khóa màn hình, hoặc nếu kẻ tấn công khai thác qua CSRF/XSS, mật khẩu sẽ bị đổi ngay lập tức mà không gặp bất kỳ rào cản xác thực nào.

4. **Lỗ hổng 4: Sử dụng thuật toán băm yếu, lỗi thời và không có Salt (Weak Cryptographic Hash SHA-1 - CWE-328)**:
   - Dòng code: `hash("sha1", $password_new, false);`
   - Thuật toán SHA-1 đã bị Viện Tiêu chuẩn và Công nghệ Quốc gia Mỹ (NIST) và cộng đồng mật mã học loại bỏ vì không còn an toàn (dễ bị tấn công va chạm).
   - Hơn nữa, việc băm trực tiếp mà **không có Salt (muối ngẫu nhiên)** khiến mật khẩu rất dễ bị tra cứu ngược bằng Bảng băm cầu vồng (Rainbow Table).

---

### 2.3. Kịch bản khai thác lỗ hổng (Exploitation Scenario)

#### Kịch bản khai thác: Tấn công CSRF chiếm đoạt tài khoản (Zero-click Account Takeover)
1. **Mục tiêu của kẻ tấn công**: Đổi mật khẩu của người dùng quản trị viên (`admin`) thành `Attacker@123` mà không cần biết mật khẩu hiện tại.
2. **Xây dựng mã khai thác CSRF**:
   Kẻ tấn công tạo một trang web độc hại tại địa chỉ `http://attacker.com/free_gift.html` có chứa mã nhúng tự động gửi yêu cầu đổi mật khẩu:
   ```html
   <!DOCTYPE html>
   <html>
   <head><title>Nhận quà miễn phí!</title></head>
   <body>
       <h1>Chúc mừng bạn đã trúng thưởng iPhone 16!</h1>
       <!-- Thẻ img ẩn tự động gửi request GET kèm Cookie của nạn nhân -->
       <img src="http://target.com/change_password.php?password_new=Attacker@123&password_conf=Attacker@123&action=change" width="0" height="0" style="display:none;" />
   </body>
   </html>
   ```
3. **Tiến hành phát tán**:
   - Kẻ tấn công gửi link `http://attacker.com/free_gift.html` cho nạn nhân (qua Skype, Email, Zalo).
4. **Cơ chế thực thi**:
   - Nạn nhân đang đăng nhập tài khoản trên `target.com` (phiên `$_SESSION["login"]` đang hoạt động).
   - Nạn nhân nhấp chuột mở trang `free_gift.html`.
   - Trình duyệt của nạn nhân cố gắng tải bức ảnh từ địa chỉ `src="http://target.com/change_password.php?..."`.
   - Vì yêu cầu gửi tới domain `target.com`, trình duyệt **tự động đính kèm Cookie phiên** của nạn nhân.
   - Máy chủ `target.com` nhận request, thấy có đầy đủ Session hợp lệ, xử lý và cập nhật mật khẩu mới của nạn nhân thành `Attacker@123`.
5. **Hậu quả**: Nạn nhân bị đăng xuất khỏi hệ thống; kẻ tấn công dùng mật khẩu `Attacker@123` đăng nhập và chiếm quyền tài khoản vĩnh viễn!

---

### 2.4. Chỉnh sửa mã nguồn để đảm bảo an toàn

#### Biện pháp khắc phục toàn diện:
1. **Chuyển toàn bộ phương thức từ GET sang POST** và đọc dữ liệu từ `$_POST` (loại bỏ `$_REQUEST`).
2. **Thêm trường kiểm tra Mật khẩu hiện tại (Current password)**: Phải xác minh đúng mật khẩu cũ mới cho phép đổi mật khẩu mới.
3. **Triển khai Anti-CSRF Token**:
   - Sinh token ngẫu nhiên bảo mật bằng `bin2hex(random_bytes(32))` lưu trong `$_SESSION["csrf_token"]`.
   - Nhúng token vào form ẩn `<input type="hidden" name="csrf_token" value="...">` và kiểm tra nghiêm ngặt bằng hàm `hash_equals()` khi nhận request.
4. **Nâng cấp thuật toán băm mật khẩu**:
   - Sử dụng hàm chuẩn hiện đại của PHP: **`password_hash($password, PASSWORD_BCRYPT)`** (tự động tạo salt ngẫu nhiên và chống vét cạn GPU) và kiểm tra bằng **`password_verify()`**.
5. **Sử dụng Prepared Statements** để cập nhật dữ liệu vào cơ sở dữ liệu.

#### Mã nguồn sau khi sửa đổi an toàn tuyệt đối:

```php
<?php 
// Khởi tạo phiên làm việc an toàn
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("connect_i.php"); 

// Kiểm tra trạng thái đăng nhập
if(!isset($_SESSION["login"])) {
    die("Bạn cần đăng nhập để thực hiện chức năng này!");
}

$message = ""; 

// 1. Sinh CSRF Token nếu chưa tồn tại
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// 2. Chỉ xử lý khi dữ liệu gửi bằng phương thức POST
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "change") 
{  
    // 3. Kiểm tra tính hợp lệ của CSRF Token
    if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        die("Phát hiện yêu cầu CSRF không hợp lệ!");
    }

    $password_curr = $_POST["password_curr"] ?? "";
    $password_new  = $_POST["password_new"] ?? ""; 
    $password_conf = $_POST["password_conf"] ?? "";    

    if(empty($password_curr) || empty($password_new) || empty($password_conf)) 
    { 
        $message = "<font color='red'>Vui lòng điền đầy đủ tất cả các trường!</font>";                
    }
    elseif($password_new !== $password_conf) 
    { 
        $message = "<font color='red'>Mật khẩu mới và mật khẩu xác nhận không khớp!</font>";        
    }
    elseif(strlen($password_new) < 8) 
    {
        $message = "<font color='red'>Mật khẩu mới phải có độ dài tối thiểu 8 ký tự!</font>";
    }
    else            
    { 
        $login = $_SESSION["login"];            

        // 4. Xác minh mật khẩu hiện tại trong Database bằng Prepared Statement
        $stmt_check = $link->prepare("SELECT password FROM users WHERE login = ?");
        $stmt_check->bind_param("s", $login);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if($row = $res_check->fetch_assoc()) 
        {
            $db_password_hash = $row["password"];
            
            // Kiểm tra mật khẩu cũ (hỗ trợ cả password_verify chuẩn và hash cũ)
            if(!password_verify($password_curr, $db_password_hash) && hash("sha1", $password_curr) !== $db_password_hash) 
            {
                $message = "<font color='red'>Mật khẩu hiện tại không chính xác!</font>";
            }
            else 
            {
                // 5. Băm mật khẩu mới bằng thuật toán BCRYPT an toàn
                $new_hash = password_hash($password_new, PASSWORD_BCRYPT, ["cost" => 12]);
                
                // 6. Cập nhật mật khẩu bằng Prepared Statement
                $stmt_up = $link->prepare("UPDATE users SET password = ? WHERE login = ?");
                $stmt_up->bind_param("ss", $new_hash, $login);
                
                if($stmt_up->execute()) {
                    $message = "<font color='green'>Đổi mật khẩu thành công!</font>";
                    // Đổi mới CSRF token sau khi thực hiện hành động nhạy cảm
                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
                } else {
                    $message = "<font color='red'>Lỗi hệ thống khi cập nhật mật khẩu!</font>";
                }
                $stmt_up->close();
            }
        }
        $stmt_check->close();
    }    
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <meta charset="UTF-8">
    <title>Change Password - Safe</title>
</head> 
<body> 
<div id="main"> 
<h2>Đổi mật khẩu tài khoản</h2> 
<!-- Form gửi bằng phương thức POST an toàn -->
<form action="<?php echo htmlspecialchars($_SERVER["SCRIPT_NAME"], ENT_QUOTES, 'UTF-8'); ?>" method="POST">        
    <!-- Trường CSRF Token ẩn -->
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">

    <p><label for="password_curr">Mật khẩu hiện tại:</label><br /> 
    <input type="password" id="password_curr" name="password_curr" required></p> 

    <p><label for="password_new">Mật khẩu mới:</label><br /> 
    <input type="password" id="password_new" name="password_new" required></p> 

    <p><label for="password_conf">Nhập lại mật khẩu mới:</label><br /> 
    <input type="password" id="password_conf" name="password_conf" required></p>   

    <button type="submit" name="action" value="change">Đổi mật khẩu</button>   
</form> 
<br /> 
<?php    
    echo $message; 
    $link->close(); 
?> 
</div> 
</body> 
</html>
```
