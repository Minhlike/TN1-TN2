# PHẦN 2: AN TOÀN MẠNG & HỆ THỐNG PHÁT HIỆN/NGĂN CHẶN XÂM NHẬP (IDS / IPS / SNORT)

> **Tài liệu nguồn học thuật chính**:
> - Slide: `Chuong_03_ON_THI_TOT_NGHIEP.pptx`
> - Slide đầy đủ: `CSATTT_SLIDE_FULL.pdf` (Chương 3)
> - Đề thi mẫu: Câu 2

---

## 1. Khái niệm IDS và IPS

### 1.1. Khái niệm IDS (Intrusion Detection System - Hệ thống phát hiện xâm nhập)
- **Định nghĩa**: Là hệ thống phần cứng hoặc phần mềm có chức năng giám sát lưu lượng mạng hoặc hoạt động trên máy chủ, phân tích để phát hiện các dấu hiệu vi phạm chính sách an ninh, hành vi tấn công mạng hoặc hoạt động bất thường, sau đó ghi log và gửi cảnh báo (Alert) tới quản trị viên.
- **Tính chất**: Hoạt động **thụ động (Passive / Out-of-band)**. Thường nhận bản sao lưu lượng mạng qua cổng Switch SPAN (Port Mirroring) hoặc Network TAP.
- **Ưu điểm**: Không làm tăng độ trễ mạng (Latency), nếu IDS bị treo hoặc hỏng thì đường truyền mạng vẫn hoạt động bình thường (Fail-open).
- **Hạn chế**: Không thể tự ngăn chặn cuộc tấn công đang diễn ra trong thời gian thực.

### 1.2. Khái niệm IPS (Intrusion Prevention System - Hệ thống ngăn chặn xâm nhập)
- **Định nghĩa**: Là hệ thống mở rộng từ IDS nhưng hoạt động **chủ động (Active / In-line)**, nằm trực tiếp trên đường truyền lưu lượng mạng (như một thiết bị Gateway/Bridge). Khi phát hiện gói tin độc hại, IPS ngay lập tức thực thi hành động ngăn chặn trước khi gói tin tới được đích.
- **Các biện pháp ngăn chặn của IPS**:
  - Hủy gói tin độc hại (Drop packet).
  - Ngắt kết nối TCP hiện tại (Gửi cờ TCP RST).
  - Tự động thay đổi cấu hình tường lửa (Firewall) để chặn địa chỉ IP nguồn tấn công (IP Block / Blacklist).
- **Hạn chế**: Có thể gây trễ mạng do phải phân tích gói tin trước khi cho qua (Inline latency); nếu cấu hình nhầm có thể gây cảnh báo sai (False Positive) và chặn nhầm dịch vụ hợp pháp của người dùng; nếu IPS bị lỗi có thể làm tê liệt toàn bộ luồng mạng (Fail-closed).

### 1.3. Bảng so sánh chi tiết IDS vs IPS
| Tiêu chí | IDS (Hệ thống phát hiện xâm nhập) | IPS (Hệ thống ngăn chặn xâm nhập) |
| :--- | :--- | :--- |
| **Vị trí đấu nối** | Out-of-band (Qua SPAN/Mirror port hoặc TAP) | In-line (Nằm trực tiếp trên đường dây) |
| **Cơ chế hoạt động** | Thụ động (Passive): Giám sát, phân tích, cảnh báo | Chủ động (Active): Giám sát, phát hiện và ngăn chặn tức thì |
| **Hành động phản ứng** | Gửi cảnh báo (Alert), ghi nhật ký (Log), thông báo admin | Drop gói tin, Reset kết nối, Block IP nguồn |
| **Ảnh hưởng mạng** | Không làm trễ mạng, hệ thống chết mạng vẫn thông | Có độ trễ nhất định, rủi ro làm đứt mạng nếu thiết bị lỗi |
| **Rủi ro cảnh báo sai** | False Positive chỉ tạo cảnh báo rác | False Positive sẽ chặn nhầm người dùng hợp pháp (DoS nhầm) |

---

## 2. Phân loại IDS

### 2.1. Phân loại theo vị trí triển khai (Kiến trúc hệ thống)
Đây là câu hỏi trọng tâm của Đề thi Tốt nghiệp 1:

```mermaid
flowchart TD
    subgraph Kien_Truc_IDS["PHÂN LOẠI IDS THEO VỊ TRÍ TRIỂN KHAI"]
        NIDS["1. NIDS (Network-based IDS)<br>Đặt tại các nút mạng tập trung"]
        HIDS["2. HIDS (Host-based IDS)<br>Cài trực tiếp trên Endpoint/Server"]
        DIDS["3. DIDS (Distributed IDS)<br>Kết hợp phân tán nhiều Sensor + Central"]
    end
```

#### A. NIDS (Network-based Intrusion Detection System - IDS mạng)
- **Vị trí**: Đặt tại các vị trí mạng chiến lược, nơi tập trung nhiều lưu lượng qua lại (ví dụ: ngay sau Tường lửa biên, vùng DMZ, hoặc cổng Switch mạng lõi).
- **Nguyên lý**: Sử dụng card mạng ở chế độ hỗn tạp (Promiscuous mode) để bắt và phân tích toàn bộ các gói tin đi qua phân đoạn mạng đó.
- **Ưu điểm**:
  - Một NIDS có thể bảo vệ và giám sát cho cả một phân đoạn mạng lớn (hàng chục đến hàng trăm host).
  - Độc lập với hệ điều hành của các máy trạm/máy chủ; kẻ tấn công không thể dễ dàng xóa log trên NIDS dù đã chiếm được một máy trạm.
  - Triển khai nhanh, không tiêu tốn tài nguyên CPU/RAM của các máy chủ.
- **Nhược điểm**:
  - Không đọc được dữ liệu đã mã hóa (HTTPS/TLS, SSH, VPN).
  - Có thể bị quá tải và bỏ sót gói tin (Packet drop) khi băng thông mạng quá lớn (10Gbps+).
  - Không biết được cuộc tấn công có thực sự thành công trên máy đích hay không.

#### B. HIDS (Host-based Intrusion Detection System - IDS máy chủ/trạm)
- **Vị trí**: Cài đặt dưới dạng một phần mềm đại lý (Agent) trực tiếp trên từng hệ điều hành máy chủ hoặc máy trạm cần bảo vệ.
- **Nguyên lý**: Giám sát sâu bên trong hệ điều hành: tệp tin nhật ký (System/Application Logs), các lời gọi hàm hệ điều hành (System Calls), tiến trình đang chạy, cổng mạng đang mở, registry (Windows), và tính toàn vẹn của tệp tin hệ thống (File Integrity Monitoring - FIM).
- **Ưu điểm**:
  - Phân tích được nội dung cuộc tấn công ngay cả khi dữ liệu truyền trên mạng bị mã hóa (vì HIDS phân tích tại điểm cuối sau khi đã giải mã).
  - Biết chính xác cuộc tấn công có thành công hay không (nhìn thấy file bị sửa, tiến trình lạ sinh ra).
  - Phát hiện được các hành vi xâm nhập, lạm dụng quyền từ nội bộ (Insider threats).
- **Nhược điểm**:
  - Phải cài đặt và quản lý agent trên từng máy; tiêu tốn tài nguyên CPU/RAM/ổ đĩa của host.
  - Nếu kẻ tấn công chiếm được quyền root/administrator trên máy, chúng có thể vô hiệu hóa hoặc xóa log của HIDS.

#### C. DIDS (Distributed Intrusion Detection System - IDS phân tán)
- **Vị trí & Cơ chế**: Kết hợp nhiều cảm biến NIDS (Sensor) đặt ở các nhánh mạng khác nhau và các agent HIDS trên các máy chủ quan trọng, toàn bộ dữ liệu log/cảnh báo được mã hóa gửi về một Hệ thống Phân tích Trung tâm (Central Management & Correlation Engine / SIEM).
- **Ưu điểm**: Cung cấp bức tranh toàn cảnh về an ninh mạng của toàn tổ chức, phân tích được các cuộc tấn công diện rộng có phối hợp.

---

### 2.2. Phân loại theo phương pháp phát hiện
1. **Phát hiện dựa trên dấu hiệu (Signature-based / Misuse Detection)**:
   - So sánh gói tin/dữ liệu với cơ sở dữ liệu các mẫu tấn công đã biết (Signatures / Rules).
   - *Ưu*: Độ chính xác rất cao với tấn công đã biết, tỷ lệ cảnh báo sai (False Positive) rất thấp.
   - *Nhược*: Hoàn toàn bất lực trước tấn công mới (Zero-day) hoặc mã độc bị biến hình (Polymorphic).
2. **Phát hiện dựa trên bất thường (Anomaly-based Detection)**:
   - Xây dựng mô hình hành vi bình thường (Baseline) của hệ thống/mạng (lưu lượng, băng thông, thời gian truy cập). Mọi hoạt động sai lệch quá ngưỡng bình thường đều bị coi là xâm nhập.
   - *Ưu*: Có khả năng phát hiện các cuộc tấn công mới chưa từng thấy (Zero-day).
   - *Nhược*: Tỷ lệ cảnh báo nhầm (False Positive) rất cao; hành vi bình thường mới (ví dụ đột biến mua sắm Black Friday) dễ bị coi là tấn công.

---

## 3. Cấu trúc luật Snort và Ví dụ chi tiết

Snort là hệ thống NIDS mã nguồn mở phổ biến nhất thế giới. Cấu trúc của một luật Snort chia làm hai phần rõ rệt:

```
[RULE HEADER] ([RULE OPTIONS])
```

```mermaid
flowchart LR
    subgraph Header["RULE HEADER (Phần đầu)"]
        H1["Action (alert/drop)"] --> H2["Protocol (tcp/udp)"]
        H2 --> H3["Src IP / Port"]
        H3 --> H4["Direction (->)"]
        H4 --> H5["Dst IP / Port"]
    end
    subgraph Options["RULE OPTIONS (Tùy chọn)"]
        O1["msg: Thông báo"]
        O2["content: Mẫu chuỗi"]
        O3["nocase: Không phân biệt hoa thường"]
        O4["sid: Mã định danh luật"]
        O5["rev: Phiên bản luật"]
    end
    Header --> Options
```

### 3.1. Cú pháp Rule Header
$$\text{action} \quad \text{protocol} \quad \text{src\_ip} \quad \text{src\_port} \quad \text{direction} \quad \text{dst\_ip} \quad \text{dst\_port}$$

1. **action**: Hành động khi luật khớp:
   - `alert`: Sinh cảnh báo và ghi log.
   - `log`: Chỉ ghi log gói tin.
   - `pass`: Bỏ qua gói tin (cho phép đi tiếp).
   - `drop` / `reject`: Hủy gói tin (khi Snort chạy chế độ IPS).
2. **protocol**: Giao thức mạng cần kiểm tra (`tcp`, `udp`, `icmp`, `ip`).
3. **src_ip / dst_ip**: Địa chỉ IP nguồn / đích. Có thể là IP đơn (`192.168.1.50`), dải mạng CIDR (`192.168.1.0/24`), danh sách (`[192.168.1.1, 10.0.0.1]`), hoặc biến (`$HOME_NET`, `$EXTERNAL_NET`), hoặc phủ định (`!192.168.1.1`), hoặc `any` (bất kỳ).
4. **src_port / dst_port**: Cổng nguồn / đích. Có thể là cổng đơn (`80`), dải cổng (`1:1024`), danh sách hoặc `any`.
5. **direction**: Hướng lưu lượng:
   - `->`: Chiều một hướng từ nguồn sang đích.
   - `<>`: Chiều hai hướng (cả gửi và nhận).

---

### 3.2. Cú pháp Rule Options
Nằm trong dấu ngoặc đơn `(...)`, chứa các chỉ thị dạng `keyword:value;` kết thúc bằng dấu chấm phẩy:
- `msg:"<text>";`: Chuỗi thông điệp in ra màn hình cảnh báo hoặc log.
- `content:"<pattern>";`: Chuỗi văn bản hoặc hex (`|00 01 02|`) cần tìm trong payload của gói tin.
- `nocase;`: Không phân biệt chữ hoa, chữ thường khi so khớp chuỗi `content`.
- `offset:<n>;`: Vị trí byte bắt đầu tìm kiếm trong payload.
- `depth:<n>;`: Số byte tối đa tính từ offset để tìm chuỗi.
- `sid:<id>;` (Snort Rule ID): Số định danh duy nhất cho luật:
  - `sid < 100`: Dành riêng cho hệ thống Snort.
  - `100 <= sid < 1,000,000`: Dành cho các luật chính thức của Sourcefire / Cisco Talos.
  - `sid >= 1,000,000`: Dành cho luật do người dùng tự định nghĩa (Custom Rules).
- `rev:<version>;`: Số phiên bản sửa đổi của luật.
- `classtype:<classification>;`: Phân loại nhóm tấn công (ví dụ: `web-application-attack`, `attempted-admin`).

---

### 3.3. Ví dụ mẫu chuẩn để trình bày trong bài thi & Giải thích tường tận từng trường

> **Ví dụ luật Snort**:
> ```snort
> alert tcp $EXTERNAL_NET any -> $HTTP_SERVERS 80 (msg:"Phat hien tan cong SQL Injection UNION SELECT"; content:"UNION"; nocase; content:"SELECT"; nocase; classtype:web-application-attack; sid:1000001; rev:1;)
> ```

**Giải thích chi tiết từng trường trong luật trên**:
1. `alert`: Hành động sinh cảnh báo và ghi thông tin vào log khi gói tin thỏa mãn luật.
2. `tcp`: Giao thức tầng vận chuyển cần kiểm tra là TCP.
3. `$EXTERNAL_NET`: Địa chỉ IP nguồn là mạng bên ngoài (mạng Internet / kẻ tấn công).
4. `any`: Cổng nguồn bất kỳ (vì client thường dùng cổng ngẫu nhiên $1024-65535$).
5. `->`: Hướng gói tin đi từ mạng ngoài vào máy chủ Web.
6. `$HTTP_SERVERS`: Địa chỉ IP đích là máy chủ Web nội bộ cần bảo vệ.
7. `80`: Cổng đích là cổng 80 (cổng HTTP tiêu chuẩn).
8. `msg:"Phat hien tan cong SQL Injection UNION SELECT"`: Thông điệp cảnh báo hiển thị trên giao diện quản trị viên khi phát hiện tấn công.
9. `content:"UNION"; nocase;`: Tìm chuỗi "UNION" trong nội dung gói tin, `nocase` chỉ định không phân biệt chữ hoa hay chữ thường (khớp cả `union`, `Union`, `UNION`).
10. `content:"SELECT"; nocase;`: Tiếp tục tìm chuỗi "SELECT" trong gói tin (kết hợp với "UNION" tạo thành cú pháp tấn công SQLi dạng Union-based điển hình).
11. `classtype:web-application-attack`: Phân loại sự cố thuộc nhóm tấn công ứng dụng web.
12. `sid:1000001`: Mã định danh số của luật là $1000001$ (thuộc dải số $\ge 1000000$ dành cho luật tùy biến của người dùng).
13. `rev:1`: Phiên bản sửa đổi thứ 1 của luật này.
