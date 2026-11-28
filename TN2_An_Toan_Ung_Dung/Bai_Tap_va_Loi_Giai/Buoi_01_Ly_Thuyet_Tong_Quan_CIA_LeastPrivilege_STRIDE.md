# TỐT NGHIỆP 2 - BUỔI 01: TỔNG QUAN AN TOÀN ỨNG DỤNG, CIA, LEAST PRIVILEGE & MÔ HÌNH STRIDE

> **Nguồn bài tập**: `Tong_hop_bai_tap_tung_buoi_TN2.docx` (Buổi 1)
> **Slide tham chiếu**: `Bai 1. Tong quan ve an toan ung dung. end.pdf`

---

## Câu 1: Phân tích nguyên tắc "Đặc quyền tối thiểu" (Least Privilege) trong đảm bảo an toàn ứng dụng. Việc vi phạm nguyên tắc này có thể dẫn đến những rủi ro nào?

### 1. Phân tích nguyên tắc Đặc quyền tối thiểu (Principle of Least Privilege - PoLP)
- **Định nghĩa**: Mọi thực thể trong hệ thống (người dùng, tiến trình, ứng dụng, dịch vụ, tài khoản cơ sở dữ liệu) chỉ được cấp **đúng và đủ** các quyền hạn cần thiết tối thiểu để hoàn thành chức năng công việc được giao trong một khoảng thời gian giới hạn cần thiết; không được cấp thừa bất kỳ quyền nào.
- **Bản chất kỹ thuật**:
  - Tách bạch vai trò quản trị (Separation of duties / Least administrative privilege).
  - Không chạy ứng dụng web bằng tài khoản `root` hoặc `Administrator` của hệ điều hành.
  - Ứng dụng web kết nối cơ sở dữ liệu (DBMS) không dùng tài khoản `sa` hoặc `root` của DBMS mà sử dụng tài khoản chuyên biệt với quyền hạn giới hạn (chỉ `SELECT`, `INSERT`, `UPDATE` trên một số bảng nhất định, không có quyền `DROP TABLE`, `GRANT`, `xp_cmdshell`, `INTO OUTFILE`).
  - Hạn chế quyền đọc/ghi trên hệ thống tệp tin: thư mục upload chỉ có quyền ghi/đọc, **cấm quyền thực thi (No Execute)** để chống tải mã độc Web Shell.

### 2. Các rủi ro nghiêm trọng khi vi phạm nguyên tắc Đặc quyền tối thiểu
1. **Thiệt hại lan rộng khi xảy ra lỗ hổng (Blast Radius)**:
   - Nếu ứng dụng web chạy dưới quyền `root`/`SYSTEM`, khi xuất hiện lỗ hổng thực thi mã từ xa (RCE) hoặc Command Injection, kẻ tấn công lập tức chiếm toàn quyền điều khiển toàn bộ máy chủ vật lý, vượt qua mọi giới hạn phân quyền.
2. **Khai thác lỗ hổng SQL Injection gây thảm họa (Database Takeover & OS Execution)**:
   - Nếu tài khoản DB có quyền quản trị tối cao (`DBA/sa`), kẻ tấn công thông qua SQL Injection có thể đọc các bảng dữ liệu của ứng dụng khác trên cùng server, tạo tài khoản quản trị mới, ghi file thực thi tùy ý lên ổ cứng (`SELECT ... INTO OUTFILE`), hoặc gọi thủ tục hệ thống (`xp_cmdshell`) để chiếm quyền điều khiển hệ điều hành.
3. **Leo thang đặc quyền ngang và dọc (Privilege Escalation)**:
   - Người dùng thông thường lạm dụng các quyền thừa để truy cập, sửa đổi dữ liệu của người dùng khác (leo thang ngang) hoặc tự cấp quyền quản trị cho chính mình (leo thang dọc).
4. **Khó kiểm soát và truy vết kiểm toán (Accountability & Audit Failure)**:
   - Khi quá nhiều người dùng hoặc tiến trình dùng chung đặc quyền cao, khi xảy ra sự cố rò rỉ dữ liệu, việc quy trách nhiệm và điều tra nguyên nhân gốc rễ trở nên bất khả thi.

---

## Câu 2: Giải thích mô hình CIA Triad (Confidentiality, Integrity, Availability) và vai trò của từng yếu tố trong việc bảo vệ dữ liệu

```mermaid
flowchart TD
    subgraph CIA["MÔ HÌNH TAM GIÁC AN TOÀN THÔNG TIN (CIA TRIAD)"]
        C["C - Confidentiality<br>(Tính bí mật)"] --- I["I - Integrity<br>(Tính toàn vẹn)"]
        I --- A["A - Availability<br>(Tính khả dụng / Sẵn sàng)"]
        A --- C
    end
```

### 1. Tính bí mật (Confidentiality)
- **Khái niệm**: Đảm bảo rằng thông tin chỉ được tiếp cận và đọc bởi những chủ thể (người dùng, tiến trình) đã được cấp phép hợp lệ; ngăn chặn mọi hành vi nghe lén, tiết lộ hoặc đánh cắp thông tin trái phép.
- **Vai trò trong bảo vệ dữ liệu**: Bảo vệ các thông tin nhạy cảm (mật khẩu, số thẻ tín dụng, hồ sơ bệnh án, bí mật quốc gia, sở hữu trí tuệ).
- **Cơ chế triển khai**: Mã hóa dữ liệu khi lưu trữ (Encryption at rest: AES-256) và khi truyền tải (Encryption in transit: HTTPS/TLS, IPsec VPN), kiểm soát truy cập (Access Control), mặt nạ dữ liệu (Data Masking).

### 2. Tính toàn vẹn (Integrity)
- **Khái niệm**: Đảm bảo rằng dữ liệu luôn chính xác, đầy đủ, nhất quán và không bị sửa đổi, chèn thêm, xóa bỏ hoặc làm sai lệch một cách trái phép (do kẻ tấn công hoặc do lỗi truyền thông).
- **Vai trò trong bảo vệ dữ liệu**: Đảm bảo độ tin cậy của thông tin giao dịch tài chính (số dư tài khoản không bị sửa tùy tiện), tính toàn vẹn của mã nguồn phần mềm, tính xác thực của thông điệp chuyển giao giữa hai bên.
- **Cơ chế triển khai**: Hàm băm mật mã (Cryptographic Hash: SHA-256, SHA-3), mã xác thực thông điệp (HMAC), chữ ký số (Digital Signature), kiểm soát phiên bản và ghi log kiểm toán.

### 3. Tính khả dụng / Sẵn sàng (Availability)
- **Khái niệm**: Đảm bảo rằng dữ liệu, dịch vụ và tài nguyên hệ thống luôn sẵn sàng phục vụ kịp thời và tin cậy bất cứ khi nào người dùng hợp pháp có nhu cầu truy cập.
- **Vai trò trong bảo vệ dữ liệu**: Tránh gián đoạn kinh doanh, duy trì hoạt động liên tục của các hệ thống thiết yếu (ngân hàng điện tử, cổng dịch vụ công, bệnh viện, sàn giao dịch).
- **Cơ chế triển khai**: Cụm máy chủ cân bằng tải (Load Balancing), kiến trúc dự phòng thảm họa (High Availability - HA, Failover), chống tấn công từ chối dịch vụ (DDoS Mitigation, Cloudflare WAF, Rate Limiting), sao lưu dữ liệu định kỳ (Data Backup).

---

## Câu 3: Phân biệt các hướng tấn công "Từ chối dịch vụ" (DoS) và "Leo thang đặc quyền" (Privilege Escalation). Hướng tấn công nào thường gây ra hậu quả nghiêm trọng hơn? Tại sao?

### 1. Bảng phân biệt chi tiết
| Tiêu chí | Tấn công Từ chối dịch vụ (DoS / DDoS) | Tấn công Leo thang đặc quyền (Privilege Escalation) |
| :--- | :--- | :--- |
| **Bản chất** | Tấn công làm cạn kiệt tài nguyên (CPU, RAM, băng thông, kết nối) khiến hệ thống tê liệt | Lạm dụng lỗ hổng/sai sót cấu hình để giành lấy quyền hạn cao hơn mức được cấp phép |
| **Yếu tố CIA bị phá vỡ** | **Tính khả dụng (Availability)** | **Tính bí mật (Confidentiality) & Tính toàn vẹn (Integrity)** |
| **Phương thức thực hiện** | Gửi lũ lụt gói tin (SYN Flood, UDP Flood), khai thác lỗi gây crash (Buffer Overflow, ReDoS) | Leo thang dọc (từ User thường $\to$ Root/Admin) hoặc ngang (từ User A $\to$ User B) qua IDOR, kernel exploit |
| **Trạng thái hệ thống** | Hệ thống bị gián đoạn, dịch vụ không phản hồi | Hệ thống vẫn chạy bình thường, người dùng và admin không hề hay biết (tàng hình) |
| **Khả năng phục hồi** | Khôi phục ngay khi chặn được nguồn traffic tấn công hoặc khởi động lại dịch vụ | Rất khó khắc phục triệt để; kẻ tấn công có thể đã cài backdoor, xóa sạch log, đánh cắp toàn bộ database |

### 2. Hướng tấn công nào thường gây hậu quả nghiêm trọng hơn? Tại sao?
- **Kết luận**: Tấn công **Leo thang đặc quyền (Privilege Escalation)** thường gây ra hậu quả **nghiêm trọng, nguy hiểm và lâu dài hơn rất nhiều** so với DoS.
- **Lý do phân tích**:
  1. *Tính tàng hình và thời gian tiềm phục (Stealth & Dwell Time)*: DoS là cuộc tấn công "ồn ào", hệ thống bị sập ngay lập tức nên quản trị viên phát hiện tức thì. Ngược lại, Leo thang đặc quyền diễn ra trong âm thầm; kẻ tấn công có thể ẩn náu hàng tháng/hàng năm (APT), cài đặt cửa sau (Backdoor, Rootkit), đánh cắp dần dữ liệu mà không bị phát hiện.
  2. *Quyền kiểm soát toàn diện*: DoS chỉ làm gián đoạn tạm thời dịch vụ (không làm mất dữ liệu gốc). Leo thang đặc quyền giúp kẻ tấn công đạt quyền `root`/`Administrator`, từ đó chúng có thể:
     - Đọc toàn bộ bí mật kinh doanh, dữ liệu cá nhân (phá vỡ Confidentiality).
     - Sửa đổi số dư, chèn mã độc vào phần mềm phát hành (phá vỡ Integrity).
     - Xóa sạch toàn bộ hệ thống hoặc cài Ransomware tống tiền (phá vỡ luôn cả Availability).
  3. *Thiệt hại tài chính và pháp lý không thể khắc phục*: Vụ rò rỉ dữ liệu do chiếm quyền quản trị có thể dẫn đến phá sản doanh nghiệp, mất uy tín thương hiệu vĩnh viễn và các án phạt pháp lý khổng lồ (GDPR, Luật An ninh mạng).

---

## Câu 4: Tại sao việc loại bỏ lỗ hổng an toàn trong giai đoạn Thiết kế (Design phase) lại hiệu quả và tiết kiệm chi phí hơn so với giai đoạn Vận hành (Deployment phase)?

```mermaid
xychart-beta
    title "Chi phí sửa lỗi an toàn qua các giai đoạn phát triển phần mềm (Relative Cost)"
    x-axis ["Yêu cầu (Requirements)", "Thiết kế (Design)", "Lập trình (Coding)", "Kiểm thử (Testing)", "Vận hành (Deployment)"]
    y-axis "Hệ số chi phí (Cost Multiplier)" 0 --> 100
    bar [1, 5, 10, 15, 100]
```

### 1. Luật chi phí lũy tiến theo chu kỳ phát triển phần mềm (Boehm's Curve)
- Theo nghiên cứu của IBM và NIST, chi phí để sửa chữa một lỗ hổng an ninh tăng theo cấp số nhân qua từng giai đoạn của vòng đời phát triển phần mềm (SDLC):
  - Giai đoạn Thiết kế: Chi phí cơ sở $\approx 1\times - 5\times$.
  - Giai đoạn Lập trình: Chi phí tăng $\approx 10\times$.
  - Giai đoạn Kiểm thử: Chi phí tăng $\approx 15\times$.
  - Giai đoạn Vận hành (Deployment / Production): **Chi phí tăng vọt lên $30\times - 100\times$** (thậm chí hàng ngàn lần nếu xảy ra sự cố thực tế).

### 2. Các nguyên nhân cốt lõi
1. **Lỗi kiến trúc (Architectural Flaws) không thể vá bằng vài dòng code**:
   - Nếu lỗ hổng xuất phát từ giai đoạn thiết kế (ví dụ: thiết kế cơ chế xác thực không hỗ trợ MFA, lưu trữ mật khẩu bằng MD5 không muối, kiến trúc mạng phẳng không phân tách vùng tin cậy), việc sửa đổi ở giai đoạn vận hành đồng nghĩa với việc phải đập đi xây lại toàn bộ kiến trúc lõi của hệ thống, viết lại hàng trăm nghìn dòng code và thay đổi cơ sở dữ liệu.
2. **Chi phí ngừng hoạt động hệ thống (Downtime) và phát hành bản vá khẩn cấp**:
   - Khi phát hiện lỗ hổng ở giai đoạn thiết kế, kỹ sư chỉ cần chỉnh sửa bản vẽ sơ đồ hoặc tài liệu đặc tả kiến trúc.
   - Khi đã đưa vào vận hành (Production), việc sửa lỗi đòi hỏi phải lên lịch bảo trì khẩn cấp, dừng hệ thống, kiểm thử hồi quy (Regression testing) để đảm bảo bản vá không làm hỏng các tính năng nghiệp vụ đang chạy, phân phối bản vá cho hàng triệu khách hàng/máy chủ.
3. **Thiệt hại thực tế do tấn công mạng**:
   - Lỗ hổng ở giai đoạn vận hành có nguy cơ đã bị hacker phát hiện và khai thác trước khi đội ngũ an ninh kịp vá (lỗ hổng Zero-day). Doanh nghiệp phải gánh chịu thiệt hại mất cắp dữ liệu, tiền chuộc ransomware, chi phí thuê chuyên gia điều tra số (Forensics), bồi thường khách hàng và mất thị phần.
4. **Triết lý "Bảo mật ngay từ đầu" (Security by Design / Shift Left)**:
   - Đưa an toàn thông tin vào từ pha thiết kế (Threat Modeling, Security Architecture Review) giúp xây dựng phần mềm có sức đề kháng tự nhiên, giảm thiểu tối đa các đợt "chữa cháy" tốn kém sau này.

---

## Câu 5: Mô hình STRIDE là gì? Hãy áp dụng mô hình này để phân tích các hiểm họa tiềm ẩn trong một ứng dụng đặt vé máy bay trực tuyến

### 1. Khái niệm Mô hình STRIDE
Mô hình STRIDE do hãng Microsoft phát triển, là một phương pháp luận chuẩn mực dùng trong **Mô hình hóa hiểm họa (Threat Modeling)** để xác định các mối đe dọa an ninh đối với hệ thống phần mềm dựa trên 6 khía cạnh:

| Ký tự | Hiểm họa (Threat) | Định nghĩa | Mục tiêu an ninh bị vi phạm |
| :---: | :--- | :--- | :--- |
| **S** | **Spoofing** (Giả mạo danh tính) | Kẻ tấn công giả mạo là một người dùng, tiến trình hoặc máy chủ hợp pháp | Authentication (Tính xác thực) |
| **T** | **Tampering** (Làm sai lệch dữ liệu) | Can thiệp, sửa đổi dữ liệu trái phép khi lưu trữ hoặc khi truyền trên mạng | Integrity (Tính toàn vẹn) |
| **R** | **Repudiation** (Chối bỏ trách nhiệm) | Chủ thể thực hiện hành vi nhưng chối bỏ, hệ thống không có bằng chứng chứng minh | Non-repudiation (Chống chối bỏ) |
| **I** | **Information Disclosure** (Lộ lọt thông tin) | Tiết lộ thông tin nhạy cảm cho những đối tượng không có quyền truy cập | Confidentiality (Tính bí mật) |
| **D** | **Denial of Service** (Từ chối dịch vụ) | Làm cạn kiệt tài nguyên khiến người dùng hợp pháp không thể sử dụng dịch vụ | Availability (Tính khả dụng) |
| **E** | **Elevation of Privilege** (Leo thang đặc quyền) | Người dùng đạt được quyền hạn cao hơn mức được cấp phép | Authorization (Tính cấp quyền) |

---

### 2. Áp dụng STRIDE phân tích ứng dụng Đặt vé máy bay trực tuyến (Online Flight Booking)

```mermaid
flowchart LR
    KhachHang["Khách hàng (Web/App)"] -- "1. Tìm kiếm & Đặt vé" --> WebServer["Web/App Server"]
    WebServer -- "2. Lưu trữ đặt chỗ" --> DB["Cơ sở dữ liệu Đặt vé"]
    WebServer -- "3. Xử lý thanh toán" --> CổngThanhToan["Cổng thanh toán Ngân hàng"]
```

#### 1. S - Spoofing (Giả mạo danh tính)
- **Hiểm họa cụ thể**:
  - Kẻ tấn công đánh cắp phiên làm việc (Session Hijacking / Session Fixation) hoặc tấn công Brute-force mật khẩu để đăng nhập giả mạo tài khoản của hành khách khác.
  - Kẻ tấn công tạo trang web/email lừa đảo giả mạo hãng hàng không (Phishing) để đánh cắp tài khoản dặm bay (Loyalty miles) và thông tin thẻ thanh toán của hành khách.
- **Biện pháp giảm thiểu**:
  - Áp dụng xác thực đa nhân tố (MFA / OTP qua điện thoại khi đăng nhập từ thiết bị lạ).
  - Sử dụng HTTPS bắt buộc (HSTS), cờ cookie bảo mật (`HttpOnly`, `Secure`, `SameSite=Strict`).

#### 2. T - Tampering (Làm sai lệch dữ liệu)
- **Hiểm họa cụ thể**:
  - Hành khách chặn bắt và sửa đổi gói tin HTTP request khi gửi đi (Parameter Tampering): Sửa giá vé máy bay từ `5.000.000 VNĐ` thành `5.000 VNĐ` trước khi gửi sang cổng thanh toán.
  - Kẻ tấn công khai thác lỗ hổng SQL Injection trên chức năng tìm kiếm chuyến bay để sửa đổi trạng thái vé từ "Chưa thanh toán" thành "Đã thanh toán" hoặc đổi tên hành khách trên vé.
- **Biện pháp giảm thiểu**:
  - Tuyệt đối không tin tưởng dữ liệu từ client gửi lên; giá vé phải được tra cứu và kiểm tra lại trực tiếp từ Database ở phía Server.
  - Sử dụng Prepared Statements (Parameterized Queries) để triệt tiêu SQL Injection; sử dụng chữ ký điện tử HMAC kiểm tra tính toàn vẹn của dữ liệu giao dịch gửi sang cổng thanh toán.

#### 3. R - Repudiation (Chối bỏ trách nhiệm)
- **Hiểm họa cụ thể**:
  - Khách hàng sau khi đặt vé và thanh toán thành công, đến ngày bay lại khiếu nại ngân hàng yêu cầu hoàn tiền (Chargeback) với lý do "Tôi không hề đặt vé này, ai đó đã thao tác", trong khi hệ thống không lưu log chi tiết để đối chứng.
  - Nhân viên hãng hàng không lén hủy vé của khách để nhượng cho người quen nhưng hệ thống không ghi lại ai đã thực hiện thao tác đó.
- **Biện pháp giảm thiểu**:
  - Triển khai hệ thống ghi nhật ký kiểm toán bất biến (Audit Logging): Ghi lại rõ ràng Timestamp, User ID, IP Address, Device Fingerprint, chi tiết giao dịch.
  - Gửi mã xác nhận OTP qua SMS/Email trước khi trừ tiền hoặc đổi vé làm bằng chứng giao dịch có sự đồng thuận của chủ thẻ.

#### 4. I - Information Disclosure (Lộ lọt thông tin)
- **Hiểm họa cụ thể**:
  - Khai thác lỗ hổng IDOR (Insecure Direct Object References): Hành khách thay đổi tham số mã đặt chỗ trên URL (ví dụ `booking?id=1001` thành `booking?id=1002`) để xem toàn bộ thông tin cá nhân của người khác (Họ tên, ngày sinh, số hộ chiếu/CCCD, lịch trình bay, số điện thoại).
  - Lộ lọt dữ liệu thẻ tín dụng (PAN, CVV) do lưu trữ dạng bản rõ (plaintext) trong cơ sở dữ liệu hoặc trong file log của máy chủ web.
- **Biện pháp giảm thiểu**:
  - Kiểm tra quyền sở hữu (Authorization check) trên server trước khi trả về chi tiết đơn đặt vé: đảm bảo `user_id` trong phiên trùng khớp với người đặt vé đó.
  - Tuân thủ tiêu chuẩn bảo mật thanh toán PCI-DSS: Mã hóa dữ liệu lưu trữ, tuyệt đối không lưu mã CVV/CVC, che giấu số thẻ (Masking: chỉ hiển thị 4 số cuối).

#### 5. D - Denial of Service (Từ chối dịch vụ)
- **Hiểm họa cụ thể**:
  - Kẻ xấu hoặc đại lý vé máy bay không chính thống sử dụng bot tự động gửi hàng triệu yêu cầu tìm kiếm vé giá rẻ trong đợt mở bán khuyến mãi, làm sập hệ thống đặt vé trực tuyến.
  - Tấn công "Giữ chỗ ảo" (Inventory Exhaustion): Kẻ tấn công tạo hàng ngàn tài khoản tự động chọn tất cả ghế trên chuyến bay và dừng lại ở bước thanh toán (giữ ghế trong 15 phút), khiến khách hàng thật không thể chọn vé và hãng chịu thiệt hại nặng nề.
- **Biện pháp giảm thiểu**:
  - Triển khai giải pháp chống bot và DDoS (Cloudflare, Rate Limiting: giới hạn số lượt request/IP/phút).
  - Tích hợp CAPTCHA (Turnstile / reCAPTCHA) tại bước tìm kiếm và đặt vé; rút ngắn thời gian giữ chỗ tạm thời xuống mức hợp lý và tự động giải phóng ghế nếu không thanh toán.

#### 6. E - Elevation of Privilege (Leo thang đặc quyền)
- **Hiểm họa cụ thể**:
  - Tài khoản khách hàng thông thường lợi dụng lỗ hổng phân quyền (Broken Function Level Authorization) truy cập vào các API nội bộ của nhân viên quầy vé hoặc trang quản trị (`/admin/cancel-flight`, `/api/agent/discount`) để phát hành vé miễn phí hoặc can thiệp hệ thống.
  - Lỗ hổng tràn bộ đệm hoặc File Upload trên cổng tuyển dụng/khiếu nại của web hãng bay cho phép tải lên Web Shell và chiếm quyền điều khiển server.
- **Biện pháp giảm thiểu**:
  - Kiểm soát truy cập nghiêm ngặt dựa trên vai trò (RBAC) trên từng Endpoint API ở phía backend.
  - Tách biệt hoàn toàn cổng dịch vụ khách hàng (Public Internet) và cổng quản trị nội bộ (Admin/Intranet - chỉ truy cập qua mạng nội bộ hoặc VPN có chứng chỉ bảo mật).
