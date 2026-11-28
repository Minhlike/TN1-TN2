# PHẦN 3: PHẦN MỀM ĐỘC HẠI & PHÒNG CHỐNG MÃ ĐỘC (MALWARE)

> **Tài liệu nguồn học thuật chính**:
> - Slide: `Chuong_04_ON_THI_TOT_NGHIEP.pptx`
> - Slide đầy đủ: `CSATTT_SLIDE_FULL.pdf` (Chương 4)
> - Đề thi mẫu: Câu 3

---

## 1. Khái niệm và Phân loại Mã độc (Malware)

### 1.1. Khái niệm Mã độc
- **Định nghĩa**: Mã độc (Malware - Malicious Software) là bất kỳ chương trình, đoạn mã hoặc tập lệnh nào được cố ý thiết kế và phát tán nhằm mục đích gây hại cho máy tính, máy chủ, mạng máy tính, hoặc người sử dụng; thực hiện các hành vi trái phép như phá hủy dữ liệu, đánh cắp thông tin, chiếm quyền điều khiển hệ thống hoặc tống tiền.

### 1.2. Phân loại các dạng mã độc chính
1. **Virus**: Đoạn mã độc có khả năng tự sao chép và lây nhiễm bằng cách chèn chính nó vào các tệp tin thực thi hoặc văn bản hợp pháp khác (file vật chủ). Virus chỉ kích hoạt và lây lan khi người dùng thực thi tệp tin bị nhiễm.
2. **Sâu máy tính (Worm)**: Chương trình độc hại độc lập (không cần file vật chủ), có khả năng tự động nhân bản và tự động quét/lây lan qua mạng máy tính bằng cách khai thác các lỗ hổng dịch vụ mạng (ví dụ: WannaCry lây qua cổng SMB 445). Tốc độ lây lan cực nhanh.
3. **Ngựa thành Troy (Trojan Horse)**: Chương trình độc hại ngụy trang dưới dạng một phần mềm hữu ích, vô hại hoặc hợp pháp (tiện ích crack game, phần mềm xem phim, driver) nhằm đánh lừa người dùng tải về và cài đặt. Khi được kích hoạt, Trojan mở cổng hậu (Backdoor) hoặc đánh cắp thông tin bí mật.
4. **Mã độc tống tiền (Ransomware)**: Mã độc xâm nhập vào máy tính và sử dụng các thuật toán mật mã mạnh (như AES kết hợp RSA) để mã hóa toàn bộ dữ liệu quan trọng của nạn nhân, sau đó hiển thị thông báo đòi tiền chuộc (thường bằng tiền ảo Bitcoin) để đổi lấy khóa giải mã.
5. **Phần mềm gián điệp (Spyware)**: Chương trình bí mật theo dõi mọi hoạt động của người dùng (lịch sử duyệt web, vị trí GPS, micro, webcam, ghi nhận thao tác bàn phím - Keylogger) và gửi dữ liệu thu thập được về máy chủ của kẻ tấn công.
6. **Rootkit**: Tập hợp các công cụ tinh vi được thiết kế để ẩn giấu sự tồn tại của các tiến trình hoặc mã độc khác ở mức sâu nhất trong hệ điều hành (Kernel-level / Ring 0), can thiệp vào các bảng API hệ thống, chống lại sự phát hiện của phần mềm diệt virus thông thường.
7. **Botnet**: Mạng lưới các máy tính bị nhiễm mã độc (máy tính ma / Zombie) chịu sự điều khiển tập trung của kẻ tấn công (Botmaster) thông qua máy chủ Command & Control (C&C) để thực hiện các cuộc tấn công DDoS quy mô lớn, phát tán spam hoặc đào tiền ảo trái phép.

---

## 2. Các mục đích của kẻ phát tán mã độc (Exam Core Question)

Trong thực tế các cuộc tấn công mạng hiện đại, kẻ phát tán mã độc hành động vì **5 mục đích cốt lõi** sau:

```mermaid
mindmap
  root((MỤC ĐÍCH PHÁT TÁN MÃ ĐỘC))
    1. Trục lợi tài chính
      Tống tiền Ransomware
      Trộm tài khoản ngân hàng, ví crypto
      Đào tiền mã hóa lậu (Cryptojacking)
    2. Đánh cắp thông tin & Gián điệp
      Đánh cắp bí mật kinh doanh, sở hữu trí tuệ
      Gián điệp nhà nước, chính trị, quân sự (APT)
      Thu thập thông tin cá nhân (PII) bán chợ đen
    3. Chiếm dụng tài nguyên hệ thống
      Xây dựng mạng Botnet
      Phát động tấn công DDoS
      Phát tán thư rác (Spam proxy)
    4. Phá hoại & Gây tê liệt
      Xóa sạch dữ liệu (Wiper)
      Phá hủy hệ thống hạ tầng trọng yếu (SCADA/ICS)
      Bôi nhọ uy tín, làm sập dịch vụ đối thủ
    5. Thiết lập cửa sau & Duy trì quyền kiểm soát
      Cài đặt Backdoor / Web Shell
      Duy trì kết nối bí mật lâu dài (Persistence)
      Tạo bàn đạp tấn công leo thang nội bộ
```

### 2.1. Trục lợi tài chính (Financial Gain) - Mục đích phổ biến nhất
- **Tống tiền trực tiếp**: Sử dụng Ransomware mã hóa dữ liệu cơ quan, bệnh viện, doanh nghiệp rồi đòi tiền chuộc hàng trăm ngàn đến hàng triệu USD.
- **Trộm cắp thông tin tài chính**: Sử dụng Banking Trojan, Keylogger, Infostealer để đánh cắp thông tin thẻ tín dụng, tài khoản ngân hàng điện tử (e-banking), ví tiền mã hóa (crypto wallets).
- **Khai thác tài nguyên đào tiền ảo (Cryptojacking)**: Bí mật cài mã độc đào coin (Monero) vào hàng triệu máy tính để kẻ tấn công thu lợi nhuận mà không tốn chi phí điện năng hay phần cứng.

### 2.2. Đánh cắp dữ liệu & Gián điệp mạng (Cyber Espionage & Data Theft)
- **Đánh cắp sở hữu trí tuệ & bí mật kinh doanh**: Thu thập các bản thiết kế, công thức chế tạo, chiến lược định giá, danh sách khách hàng của đối thủ cạnh tranh.
- **Gián điệp chính trị, quân sự (Tấn công APT)**: Do các nhóm hacker được bảo trợ bởi quốc gia (Nation-state actors) thực hiện nhằm do thám bí mật nhà nước, tài liệu ngoại giao, an ninh quốc phòng.
- **Đánh cắp thông tin định danh cá nhân (PII)**: Thu thập số CCCD, hồ sơ bệnh án, số điện thoại để bán trên các diễn đàn ngầm (Dark Web) phục vụ các chiến dịch lừa đảo tiếp theo.

### 2.3. Chiếm đoạt tài nguyên và xây dựng mạng máy tính ma (Botnet Creation)
- Biến hàng trăm ngàn máy tính của người dùng vô tội thành các "zombie bot".
- Lợi dụng sức mạnh tính toán và băng thông của botnet để:
  - Tiến hành tấn công từ chối dịch vụ phân tán (DDoS) làm tê liệt các cổng thông tin, trang web thương mại điện tử lớn.
  - Sử dụng làm máy chủ trung gian (Proxy/Relay) để ẩn danh hóa hành vi phạm tội hoặc gửi hàng tỷ email rác (Spam) mỗi ngày.

### 2.4. Phá hoại hệ thống và chiến tranh mạng (Sabotage & Cyber Warfare)
- Không nhằm đòi tiền mà chủ đích phá hủy hoàn toàn dữ liệu và hạ tầng: Sử dụng mã độc xóa đĩa (Wiper như NotPetya, Shamoon) xóa sạch master boot record (MBR).
- Phá hoại cơ sở hạ tầng trọng yếu (Critical Infrastructure): Tấn công hệ thống điều khiển công nghiệp SCADA/ICS của nhà máy điện, lưới điện quốc gia, hệ thống cấp nước, giao thông hàng không (ví dụ sâu Stuxnet phá hủy máy ly tâm hạt nhân, mã độc Industroyer đánh sập lưới điện Ukraine).

### 2.5. Duy trì sự hiện diện và làm bàn đạp xâm nhập sâu (Persistence & Lateral Movement)
- Cài đặt các Backdoor, Rootkit để duy trì quyền kiểm soát bí mật máy chủ qua nhiều tháng/năm.
- Sử dụng máy chủ bị nhiễm đầu tiên làm bàn đạp (Pivot / Bastion host) để quét mạng nội bộ, đánh cắp mật khẩu quản trị viên miền (Active Directory), lây lan sang các máy chủ dữ liệu tuyệt mật nằm sâu trong vùng an ninh.

---

## 3. Các con đường lây nhiễm mã độc vào máy tính (Exam Core Question)

Mã độc có thể thâm nhập vào hệ thống thông qua **7 con đường lây nhiễm chính**:

```mermaid
flowchart TD
    subgraph Con_Duong["7 CON ĐƯỜNG LÂY NHIỄM MÃ ĐỘC VÀO MÁY TÍNH"]
        C1["1. Email lừa đảo (Phishing) & Tệp đính kèm độc hại"]
        C2["2. Trang web độc hại & Tải tự động (Drive-by Download)"]
        C3["3. Khai thác lỗ hổng phần mềm & Dịch vụ mạng chưa vá"]
        C4["4. Thiết bị lưu trữ ngoài (USB / Thẻ nhớ / Ổ cứng ngoài)"]
        C5["5. Phần mềm bẻ khóa, lậu, nguồn tải không rõ nguồn gốc"]
        C6["6. Tấn công chuỗi cung ứng phần mềm (Supply Chain)"]
        C7["7. Lây lan nội bộ mạng (Lateral Movement qua LAN/SMB/RDP)"]
    end
```

### 3.1. Email lừa đảo (Phishing Email) và Tệp đính kèm độc hại
- **Cơ chế**: Kẻ tấn công gửi email mạo danh các tổ chức uy tín (Ngân hàng, Cơ quan thuế, Lãnh đạo công ty, Đơn vị vận chuyển) kèm tệp đính kèm độc hại:
  - Tệp văn bản Office (.doc, .xls) chứa macro độc hại: lừa người dùng bấm "Enable Content" để chạy script tải payload.
  - Tệp nén hoặc file ảnh đĩa (.zip, .rar, .iso, .7z) chứa các file thực thi ngụy trang (.exe, .scr, .vbs, .bat, .lnk).
- **Mức độ phổ biến**: Chiếm hơn 80% các cuộc tấn công ban đầu trong doanh nghiệp.

### 3.2. Truy cập trang web độc hại & Kỹ thuật tải tự động (Drive-by Download / Malvertising)
- **Cơ chế**: Người dùng truy cập vào các trang web bị kẻ xấu chiếm đoạt, trang web đen hoặc nhấp vào các mẩu quảng cáo độc hại (Malvertising) trên các trang web lớn.
- Mã độc tự động quét trình duyệt và các plugin (Flash, PDF Reader, Java) của người dùng để tìm lỗ hổng; nếu có lỗ hổng, mã độc tự động tải và kích hoạt ngầm trên máy nạn nhân mà người dùng không cần nhấp chuột tải file.

### 3.3. Khai thác lỗ hổng phần mềm và dịch vụ mạng chưa được vá (Unpatched Vulnerabilities)
- **Cơ chế**: Các máy tính kết nối Internet hoặc mạng nội bộ nhưng mở các cổng dịch vụ mạng có lỗ hổng bảo mật nghiêm trọng (đặc biệt là lỗ hổng Zero-day hoặc lỗi thực thi mã từ xa RCE):
  - Lỗ hổng SMBv1 EternalBlue (MS17-010) cho phép sâu WannaCry tự động lây nhiễm qua cổng 445 mà không cần người dùng thao tác.
  - Lỗ hổng trong các máy chủ Web (Apache, Nginx, IIS), dịch vụ cơ sở dữ liệu (MySQL, MSSQL), giao thức điều khiển từ xa (RDP cổng 3389).

### 3.4. Thiết bị lưu trữ di động (USB, thẻ nhớ, ổ cứng ngoài)
- **Cơ chế**: Khi cắm USB đã bị nhiễm mã độc vào máy tính:
  - Lợi dụng tính năng tự động chạy (AutoRun / AutoPlay) của hệ điều hành.
  - Sử dụng kỹ thuật Shortcut (.LNK) độc hại: ẩn toàn bộ thư mục thật của người dùng và tạo các shortcut giả mạo có icon thư mục trỏ đến mã độc thực thi.

### 3.5. Tải phần mềm bẻ khóa, không rõ nguồn gốc (Pirated Software, Cracks, Keygens)
- **Cơ chế**: Người dùng tải các bản cài đặt Windows lậu, phần mềm Adobe crack, game bẻ khóa, công cụ kích hoạt bản quyền (KMS activator) từ các trang web chia sẻ file, diễn đàn, link torrent.
- Kẻ phát tán đã đóng gói kèm sẵn trojan, keylogger hoặc ransomware vào trình cài đặt; khi chạy setup, phần mềm crack vẫn hoạt động nhưng mã độc đồng thời chiếm quyền quản trị viên cao nhất.

### 3.6. Tấn công chuỗi cung ứng phần mềm (Supply Chain Attack)
- **Cơ chế**: Kẻ tấn công không tấn công trực tiếp vào nạn nhân mà tấn công vào nhà phát triển phần mềm mà nạn nhân tin tưởng:
  - Xâm nhập vào máy chủ build của nhà cung cấp, chèn mã độc vào bản cập nhật phần mềm chính thức có chữ ký số hợp lệ (ví dụ vụ SolarWinds Orion, vụ CCleaner).
  - Khi người dùng cập nhật phần mềm chính thống, mã độc được tự động cài đặt và vượt qua mọi phần mềm diệt virus.

### 3.7. Lây lan nội bộ trong mạng (Lateral Movement qua LAN / Shared Folders / RDP)
- **Cơ chế**: Khi một máy tính trong mạng nội bộ đã bị nhiễm:
  - Mã độc quét dải mạng LAN, dò quét các thư mục chia sẻ không có mật khẩu (Open Network Shares) và sao chép chính nó vào đó.
  - Tấn công vét cạn (Brute-force) hoặc đánh cắp hàm băm mật khẩu (Pass-the-Hash) qua các giao thức NTLM, Kerberos, RDP, SSH để chiếm quyền điều khiển các máy tính khác trong cùng mạng.

---

## 4. Các giải pháp phòng chống mã độc đa tầng (Defense in Depth)

1. **Phòng vệ tại máy trạm và máy chủ (Endpoint Security)**:
   - Cài đặt giải pháp diệt virus / EDR (Endpoint Detection and Response) có bản quyền, bật tính năng bảo vệ thời gian thực (Real-time protection) và cập nhật cơ sở dữ liệu nhận dạng thường xuyên.
   - Bật tường lửa cá nhân (Host-based Firewall), tắt các tính năng nguy hiểm như AutoRun/AutoPlay cho USB, tắt Macro mặc định trên bộ Office.
2. **Quản lý vá lỗi định kỳ (Patch Management)**:
   - Cập nhật hệ điều hành và toàn bộ phần mềm ứng dụng ngay khi nhà sản xuất phát hành bản vá bảo mật.
3. **Kiểm soát truy cập & Phân tách mạng (Network Segmentation & Least Privilege)**:
   - Áp dụng nguyên tắc đặc quyền tối thiểu: Người dùng thông thường không được cấp quyền Administrator/Root.
   - Phân chia mạng nội bộ thành các vùng mạng độc lập (VLAN), đặt Firewall/IPS giữa các vùng để ngăn mã độc lây lan diện rộng.
4. **Chiến lược sao lưu dự phòng an toàn (Data Backup - Quy tắc 3-2-1)**:
   - 3 bản sao dữ liệu, trên 2 loại phương tiện lưu trữ khác nhau, trong đó có ít nhất 1 bản sao lưu ngoại tuyến / cách ly hoàn toàn (Air-gapped / Offline Backup) để phục hồi khi bị Ransomware mã hóa.
5. **Nâng cao nhận thức người dùng (Security Awareness Training)**:
   - Đào tạo người dùng cảnh giác trước các email lạ, không bấm vào link nghi vấn, không mở tệp đính kèm không rõ nguồn gốc, không sử dụng phần mềm bẻ khóa lậu.
