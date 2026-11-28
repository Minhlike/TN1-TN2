# TỐT NGHIỆP 2 - BUỔI 03: QUY TRÌNH KHAI THÁC LỖ HỔNG, CVSS, SAST/DAST & FUZZING TESTING

> **Nguồn bài tập**: `Tong_hop_bai_tap_tung_buoi_TN2.docx` (Buổi 3)
> **Slide tham chiếu**: `Bai 1. Tong quan ve an toan ung dung. end.pdf`

---

## Câu 1: Anh/Chị hãy trình bày các bước khai thác lỗ hổng và minh họa với ví dụ cụ thể

Quy trình khai thác lỗ hổng an toàn ứng dụng chuẩn mực bao gồm **5 bước tuần tự**:

```mermaid
flowchart TD
    B1["Bước 1: Thu thập thông tin (Reconnaissance)<br>Xác định công nghệ, URL, tham số, form input"] --> B2["Bước 2: Phân tích & Phát hiện điểm yếu (Vulnerability Detection)<br>Thăm dò injection, phân tích code/response"]
    B2 --> B3["Bước 3: Xây dựng Payload khai thác (Weaponization)<br>Tạo chuỗi khai thác bypass bộ lọc"]
    B3 --> B4["Bước 4: Thực thi khai thác (Exploitation Execution)<br>Gửi payload, kích hoạt lỗ hổng, xác nhận PoC"]
    B4 --> B5["Bước 5: Khai thác hậu kỳ & Báo cáo (Post-Exploitation & Reporting)<br>Thu thập bằng chứng, đánh giá tác động, đề xuất vá lỗi"]
```

### 1. Chi tiết 5 bước khai thác
1. **Bước 1: Thu thập thông tin (Reconnaissance & Footprinting)**:
   - Xác định mục tiêu, các chức năng của ứng dụng (đăng nhập, tìm kiếm, sửa hồ sơ).
   - Xác định ngăn xếp công nghệ (Tech Stack): Ngôn ngữ lập trình (PHP/Python/Java), máy chủ Web (Apache/Nginx/IIS), hệ quản trị CSDL (MySQL/PostgreSQL/MSSQL).
   - Lập danh sách các điểm tiếp nhận dữ liệu đầu vào (Input Attack Surfaces): tham số GET query trên URL, trường Form POST, Cookie, HTTP Headers.
2. **Bước 2: Phân tích và phát hiện điểm yếu (Vulnerability Detection / Probing)**:
   - Gửi các ký tự kiểm tra đặc biệt vào tham số để xem phản ứng của ứng dụng:
     - Thử SQLi: Ký tự `'`, `"`, `\`, `1' OR '1'='1`.
     - Thử XSS: Ký tự `<`, `>`, `"><script>`, `"'><img src=x onerror=alert(1)>`.
   - Quan sát phản hồi (Response): Nếu trang web trả về lỗi cơ sở dữ liệu (`SQL syntax error`), in nguyên vẹn ký tự `<script>` ra HTML, hoặc có độ trễ bất thường $\implies$ Lỗ hổng tiềm năng tồn tại.
3. **Bước 3: Xây dựng Payload khai thác (Weaponization / Crafting Payload)**:
   - Dựa trên phản hồi ở bước 2, tinh chỉnh payload để vượt qua các bộ lọc (Filter Evasion):
     - Bypass ký tự bị cấm, mã hóa URL, sử dụng kỹ thuật trích xuất dữ liệu phù hợp (Error-based, Union-based, Blind, Time-based).
4. **Bước 4: Thực thi khai thác (Exploitation Execution & Proof of Concept)**:
   - Gửi payload hoàn chỉnh lên ứng dụng.
   - Xác nhận khai thác thành công (Bằng chứng PoC): Hộp thoại cảnh báo XSS bật lên; hoặc bảng dữ liệu `users` chứa mật khẩu hiện ra trên trang web.
5. **Bước 5: Khai thác hậu kỳ và Báo cáo khắc phục (Post-Exploitation & Remediation)**:
   - Xác định mức độ ảnh hưởng thực tế (Impact): Có thể leo thang đặc quyền hay đọc file hệ thống không?
   - Lập báo cáo chi tiết: mô tả lỗ hổng, các bước tái hiện (Reproduction Steps) và hướng dẫn viết lại mã nguồn an toàn để vá lỗi.

---

### 2. Ví dụ minh họa cụ thể: Khai thác lỗ hổng SQL Injection trên chức năng Tìm kiếm sản phẩm
- **Kịch bản**: Ứng dụng web bán hàng có chức năng tìm kiếm sản phẩm theo tên qua URL:
  `http://example.com/search.php?keyword=laptop`
- **Mã nguồn bị lỗi phía server**:
  ```php
  $kw = $_GET['keyword'];
  $query = "SELECT id, name, price, description FROM products WHERE name LIKE '%" . $kw . "%'";
  $result = mysqli_query($conn, $query);
  ```

- **Thực hiện theo 5 bước**:
  1. *Bước 1 (Thu thập)*: Xác định tham số `keyword` gửi qua phương thức GET, cơ sở dữ liệu backend là MySQL.
  2. *Bước 2 (Thăm dò)*: Gửi `keyword=laptop'`. Trang web trả về thông báo lỗi: `You have an error in your SQL syntax near '%'' at line 1`. Xác nhận dấu nháy đơn `'` đã phá vỡ cấu trúc câu lệnh SQL.
  3. *Bước 3 (Xây dựng Payload Union-based)*:
     - Xác định số cột bằng lệnh `ORDER BY`: `laptop%' ORDER BY 4 -- ` (thành công), `laptop%' ORDER BY 5 -- ` (báo lỗi) $\implies$ Bảng kết quả có **4 cột**.
     - Tìm cột hiển thị được chuỗi: `laptop%' UNION SELECT 1, 2, 3, 4 -- `
     - Xây dựng payload trích xuất danh sách tài khoản:
       `' UNION SELECT 1, username, password, 4 FROM users -- `
  4. *Bước 4 (Thực thi)*:
     - Gửi request:
       `http://example.com/search.php?keyword=%27+UNION+SELECT+1%2C+username%2C+password%2C+4+FROM+users+--+`
     - Câu lệnh SQL thực thi trên MySQL trở thành:
       `SELECT id, name, price, description FROM products WHERE name LIKE '%' UNION SELECT 1, username, password, 4 FROM users -- %'`
     - Kết quả trả về: Toàn bộ danh sách tài khoản và mật khẩu của bảng `users` được in ra ngay trên bảng danh sách sản phẩm của giao diện web!
  5. *Bước 5 (Báo cáo & Vá lỗi)*:
     - Khuyến nghị nhà phát triển thay thế nối chuỗi bằng `Prepared Statements` (xem chi tiết ở phần bài tập thực hành).

---

## Câu 2: Trình bày sự khác biệt giữa phương pháp định tính và định lượng khi phân loại lỗ hổng theo mức độ nguy hiểm. Điểm số CVSS được chia thành các mức đánh giá (rating) nào để đo lường mức độ nghiêm trọng của lỗ hổng?

### 1. Phân biệt phương pháp Định tính và Định lượng
| Tiêu chí | Phương pháp Định tính (Qualitative) | Phương pháp Định lượng (Quantitative) |
| :--- | :--- | :--- |
| **Bản chất** | Đánh giá dựa trên nhận định chuyên gia, cảm quan và thang đo mô tả (Cao, Trung bình, Thấp) | Đánh giá dựa trên các công thức toán học, trọng số số học và thang điểm cụ thể ($0.0 \to 10.0$) |
| **Độ chính xác** | Mang tính chủ quan, có thể chênh lệch giữa các chuyên gia đánh giá khác nhau | Khách quan, chuẩn hóa toàn cầu, có thể lặp lại và so sánh nhất quán |
| **Thang đo tiêu biểu** | Matrix Ma trận rủi ro: Nghiêm trọng (Critical) - Cao (High) - Trung bình (Medium) - Thấp (Low) | **Hệ thống chấm điểm CVSS (Common Vulnerability Scoring System)** |
| **Ưu điểm** | Nhanh chóng, trực quan, dễ hiểu đối với lãnh đạo quản lý | Chuẩn xác, chi tiết, phục vụ tự động hóa và tích hợp vào quy trình DevSecOps |
| **Nhược điểm** | Khó đo lường mức độ ưu tiên chính xác khi có hàng trăm lỗ hổng cùng mức "High" | Đòi hỏi nhiều thông số kỹ thuật phức tạp (Attack Vector, Privileges Required, Impact metrics) |

---

### 2. Thang đánh giá mức độ nghiêm trọng theo Điểm số CVSS (CVSS v3.1 / v4.0 Severity Ratings)
Hệ thống CVSS chấm điểm lỗ hổng theo thang điểm số thực từ **0.0 đến 10.0**, được phân chia thành **5 mức đánh giá (Qualitative Severity Rating Scale)** chuẩn mực của FIRST:

| Điểm số CVSS (Base Score) | Mức độ nghiêm trọng (Severity Rating) | Ý nghĩa kỹ thuật & Mức độ ưu tiên xử lý |
| :---: | :---: | :--- |
| **0.0** | **None** (Không có) | Không có rủi ro bảo mật nào được ghi nhận. |
| **0.1 – 3.9** | **Low** (Thấp) | Tác động tối thiểu; đòi hỏi kẻ tấn công phải có quyền truy cập vật lý hoặc quyền người dùng nội bộ cấp cao; kịch bản khai thác rất khó xảy ra. Ưu tiên vá theo lịch trình bảo trì thông thường. |
| **4.0 – 6.9** | **Medium** (Trung bình) | Lỗ hổng đòi hỏi điều kiện tiên quyết (ví dụ nạn nhân phải nhấp vào link lừa đảo trong Stored/Reflected XSS, hoặc cần tài khoản người dùng thông thường). Cần lên kế hoạch vá trong kỳ release tiếp theo. |
| **7.0 – 8.9** | **High** (Cao) | Khai thác từ xa không cần quyền hạn đặc biệt, có thể dẫn đến rò rỉ toàn bộ cơ sở dữ liệu hoặc leo thang đặc quyền nghiêm trọng (ví dụ SQL Injection, IDOR diện rộng). **Cần vá ngay lập tức**. |
| **9.0 – 10.0** | **Critical** (Nghiêm trọng) | Lỗ hổng có mức độ tàn phá tối đa: Thực thi mã từ xa không cần xác thực (Unauthenticated RCE), sâu mạng tự lây lan, chiếm quyền điều khiển máy chủ hoàn toàn mà không cần tương tác của người dùng. **Phải xử lý khẩn cấp trong vòng 24 giờ**. |

---

## Câu 3: So sánh phương pháp phân tích tĩnh (Static Analysis) và phân tích động (Dynamic Analysis) trong việc phát hiện lỗ hổng phần mềm. Tại sao phân tích tĩnh thường có tỷ lệ cảnh báo nhầm cao và người ta thường kết hợp công nghệ gì để giảm thiểu vấn đề này?

### 1. Bảng so sánh chi tiết SAST vs DAST
| Tiêu chí | Phân tích tĩnh (Static Analysis - SAST) | Phân tích động (Dynamic Analysis - DAST) |
| :--- | :--- | :--- |
| **Giai đoạn tiếp cận** | Pha Lập trình (Coding / Build) - Shift Left | Pha Kiểm thử / Vận hành (Testing / Production) |
| **Yêu cầu đầu vào** | Mã nguồn (Source Code), Bytecode | Ứng dụng đã triển khai và đang chạy (Running App) |
| **Phương thức kiểm thử** | Hộp trắng (White-box) | Hộp đen (Black-box) |
| **Độ bao phủ mã nguồn** | Rất cao ($100\%$ các luồng code có thể quét) | Thấp đến trung bình (chỉ quét được các URL/Form tiếp cận được) |
| **Chỉ vị trí lỗi** | Chỉ rõ chính xác file, tên hàm và số dòng code | Chỉ chỉ ra được URL và tham số có lỗ hổng |
| **Tỷ lệ cảnh báo nhầm (FP)** | **Rất cao (High False Positives)** | **Rất thấp (Low False Positives)** |
| **Lỗ hổng thế mạnh** | SQLi, XSS, lỗi tràn bộ đệm, hàm cấm | Lỗi cấu hình web server, lỗi xác thực, phân quyền |

---

### 2. Tại sao phân tích tĩnh (SAST) thường có tỷ lệ cảnh báo nhầm (False Positive) cao?
Phân tích tĩnh có tỷ lệ cảnh báo nhầm cao bắt nguồn từ **4 nguyên nhân kỹ thuật cốt lõi**:
1. **Thiếu ngữ cảnh thực thi thời gian thực (Lack of Runtime Context)**:
   - Công cụ SAST chỉ đọc text mã nguồn, không biết được luồng dữ liệu thực tế khi chạy. Ví dụ: Dữ liệu người dùng đi vào câu SQL nhưng trước đó đã được lọc qua một hàm kiểm duyệt nghiệp vụ tùy biến phức tạp; SAST không nhận diện được hàm lọc đó nên vẫn báo lỗi "SQL Injection".
2. **Không nhận biết được các lớp phòng vệ vòng ngoài (External Defenses)**:
   - Ứng dụng có thể được bảo vệ bởi Tường lửa ứng dụng web (WAF), bộ lọc Gateway API, hoặc cấu hình HTTPS/HSTS; SAST chỉ soi code nên không thấy các cơ chế phòng vệ này.
3. **Mã chết (Dead Code / Unreachable Code)**:
   - SAST quét toàn bộ các thư viện và hàm trong project, kể cả những đoạn code không bao giờ được gọi tới trong luồng chạy thực tế.
4. **Vấn đề luồng điều khiển phức tạp (State & Pointer Aliasing)**:
   - Trong các ngôn ngữ hướng đối tượng hoặc có con trỏ, việc phân tích tĩnh tất cả các nhánh điều khiển dẫn đến hiện tượng bùng nổ tổ hợp (Combinatorial Explosion), công cụ buộc phải giả định trường hợp xấu nhất $\implies$ sinh cảnh báo nhầm.

---

### 3. Người ta thường kết hợp công nghệ gì để giảm thiểu cảnh báo nhầm của SAST?
Để khắc phục hạn chế của SAST, ngành công nghiệp an toàn thông tin áp dụng các giải pháp kết hợp sau:
1. **Kết hợp công nghệ IAST (Interactive Application Security Testing)**:
   - Cài Agent vào runtime để xác thực trực tiếp xem cảnh báo của SAST có thực sự kích hoạt được trong môi trường chạy hay không.
2. **Tương quan kết quả SAST + DAST (Correlation Engine / Hybrid Analysis)**:
   - Một lỗ hổng chỉ được xác nhận là thực sự nguy hiểm khi cả SAST (nhìn thấy trong code) và DAST (khai thác thành công qua HTTP) cùng đồng thuận.
3. **Phân tích thành phần phần mềm (SCA - Software Composition Analysis)**:
   - Tách riêng việc quét mã tự viết (Custom code) và mã thư viện bên thứ ba (Dependencies) để tránh cảnh báo rác từ thư viện ngoài.
4. **Áp dụng Trí tuệ nhân tạo & Máy học (AI / ML Triage)**:
   - Sử dụng các mô hình học máy được huấn luyện trên lịch sử sửa lỗi của lập trình viên để tự động lọc bỏ các cảnh báo sai phổ biến.

---

## Câu 4: Fuzzing Testing là gì và tại sao nó được coi là một trường hợp riêng của phương pháp Fault Injection? Hãy nêu những ưu điểm nổi bật của Fuzzing Testing khi kiểm thử ứng dụng mà không có mã nguồn

### 1. Fuzzing Testing là gì?
- **Định nghĩa**: Fuzzing (hoặc Fuzz Testing) là kỹ thuật kiểm thử bảo mật tự động bằng cách liên tục tạo ra và đưa vào các tập dữ liệu đầu vào bất thường, ngẫu nhiên, dị dạng hoặc không hợp lệ (gọi là "Fuzz inputs / Mutations") vào các giao diện của chương trình (file input, network packets, API parameters, CLI args), đồng thời theo dõi giám sát hành vi của ứng dụng để phát hiện các dấu hiệu bất thường như: treo (Hang), sập (Crash), rò rỉ bộ nhớ (Memory Leak), hoặc vi phạm phân đoạn (Segmentation Fault).

---

### 2. Tại sao Fuzzing được coi là một trường hợp riêng của phương pháp Fault Injection (Tiêm lỗi)?
- **Phương pháp Fault Injection (Tiêm lỗi)**: Là phương pháp kiểm thử độ tin cậy và an toàn bằng cách **chủ động đưa lỗi vào hệ thống** để quan sát khả năng chống chịu và phục hồi của hệ thống. Lỗi có thể được đưa vào ở nhiều tầng:
  - *Tầng phần cứng*: Thay đổi điện áp, làm nhiễu bức xạ (Fault-based cryptanalysis).
  - *Tầng môi trường/mạng*: Làm rớt gói tin mạng, giả lập hết ổ cứng, ngắt kết nối database.
  - *Tầng giao diện dữ liệu đầu vào (Input Interface)*.
- **Mối quan hệ**: **Fuzzing chính là phương pháp Fault Injection thực hiện chuyên biệt ở tầng dữ liệu đầu vào (Input-based Fault Injection)**:
  - Thay vì can thiệp vào phần cứng hay môi trường, Fuzzing "tiêm" các giá trị lỗi, giá trị biên cực đại, chuỗi format string (`%s%n`), chuỗi độ dài vượt kích thước bộ đệm (Buffer Overflow) trực tiếp vào các tham số đầu vào của ứng dụng để ép ứng dụng rơi vào các trạng thái lỗi không lường trước.

---

### 3. Ưu điểm nổi bật của Fuzzing Testing khi kiểm thử ứng dụng mà KHÔNG CÓ MÃ NGUỒN (Black-box Fuzzing)
1. **Hoàn toàn độc lập với mã nguồn và công nghệ phát triển (Zero Code Dependency)**:
   - Fuzzer chỉ tương tác với các giao diện đầu vào/đầu ra công khai của ứng dụng (cổng mạng, file format, API). Có thể kiểm thử cả các phần mềm độc quyền (Proprietary software), firmware của thiết bị IoT, tệp nhị phân đã bị làm rối (Obfuscated binaries) mà không cần mã nguồn.
2. **Tự động hóa hoàn toàn và khả năng mở rộng quy mô lớn (High Automation & Scalability)**:
   - Có thể chạy tự động $24/7$ trên các cụm máy chủ phân tán; tự động sinh hàng triệu test cases mỗi giờ mà không tốn công sức con người; tự động lưu lại payload gây crash để phục vụ phân tích.
3. **Phát hiện các lỗ hổng bộ nhớ nghiêm trọng nhất (Memory Corruption Bugs)**:
   - Rất xuất sắc trong việc tìm ra các lỗi tràn bộ đệm (Buffer Overflow), Use-After-Free, Double Free, Integer Overflow, Format String - những lỗ hổng dẫn đến thực thi mã từ xa (RCE) nguy hiểm nhất.
4. **Tỷ lệ cảnh báo sai bằng 0 (Zero False Positives)**:
   - Mọi lỗi do Fuzzer báo cáo đều đi kèm một bằng chứng thực tế: chương trình bị crash hoặc treo thật sự. Kiểm thử viên có thể lập tức tái hiện lỗi bằng chính file input đó.
5. **Tìm ra các trường hợp biên dị biệt (Edge Cases) mà con người không nghĩ tới**:
   - Tư duy của con người (developer và tester) thường chỉ kiểm thử các trường hợp logic thông thường. Các thuật toán biến dị ngẫu nhiên và di truyền (Genetic Algorithm trong AFL, libFuzzer) có khả năng tạo ra các tổ hợp byte kỳ dị vượt qua mọi suy đoán logic của con người.
