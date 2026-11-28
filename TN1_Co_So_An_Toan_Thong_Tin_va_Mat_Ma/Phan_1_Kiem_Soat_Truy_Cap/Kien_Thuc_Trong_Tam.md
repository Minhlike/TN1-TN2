# PHẦN 1: CƠ SỞ AN TOÀN THÔNG TIN & KIỂM SOÁT TRUY CẬP (ACCESS CONTROL)

> **Tài liệu nguồn học thuật chính**:
> - Slide: `Chuong_01_02_ON_THI_TOT_NGHIEP.pptx`
> - Giáo trình/Slide đầy đủ: `CSATTT_SLIDE_FULL.pdf` (Chương 1 & Chương 2)
> - Đề thi mẫu: Câu 1

---

## 1. Bộ ba khái niệm: Định danh, Xác thực, Cấp quyền (IA&A)

Trong an toàn thông tin, kiểm soát truy cập bao gồm một chuỗi các tiến trình tuần tự, chặt chẽ:

```mermaid
flowchart LR
    A["1. Định danh (Identification)<br>User xưng danh: 'Tôi là ai'"] --> B["2. Xác thực (Authentication)<br>Hệ thống kiểm chứng: 'Chứng minh đi'"]
    B --> C["3. Cấp quyền (Authorization)<br>Hệ thống cho phép: 'Được làm gì'"]
    C --> D["4. Kiểm toán (Accountability/Audit)<br>Ghi nhật ký: 'Đã làm những gì'"]
```

### 1.1. Định danh (Identification)
- **Khái niệm**: Là quá trình chủ thể (người dùng, tiến trình, thiết bị) cung cấp hoặc tuyên bố danh tính của mình cho hệ thống thông tin nhằm phân biệt chủ thể này với các chủ thể khác.
- **Đặc điểm**:
  - Thông tin định danh mang tính công khai hoặc bán công khai.
  - Phải có tính duy nhất (unique) trong không gian danh tính của hệ thống.
- **Ví dụ**: Tên đăng nhập (username), mã số sinh viên, địa chỉ email, số thẻ căn cước công dân, địa chỉ IP/MAC.

### 1.2. Xác thực (Authentication)
- **Khái niệm**: Là quá trình hệ thống tiến hành kiểm tra, xác minh tính chân thực của danh tính mà chủ thể đã tuyên bố; chứng minh rằng chủ thể chính là người sở hữu danh tính đó chứ không phải kẻ giả mạo.
- **Ba nhân tố xác thực truyền thống (Authentication Factors)**:
  1. *Something you know* (Cái bạn biết): Mật khẩu, mã PIN, câu hỏi bảo mật.
  2. *Something you have* (Cái bạn có): Thẻ thông minh (Smart card), token bảo mật (YubiKey), mã OTP gửi qua SMS/Email/Google Authenticator.
  3. *Something you are* (Cái bạn là / Sinh trắc học): Vân tay, mống mắt, khuôn mặt (FaceID), giọng nói.
- **Xác thực đa nhân tố (Multi-Factor Authentication - MFA)**: Kết hợp từ 2 trong 3 nhân tố khác loại trở lên để tăng cường bảo mật.

### 1.3. Cấp quyền (Authorization)
- **Khái niệm**: Là quá trình hệ thống xác định, thiết lập và ban hành các quyền truy cập hợp lệ (quyền đọc, ghi, thực thi, sửa, xóa, quản trị) cho một chủ thể đã được xác thực thành công đối với từng tài nguyên (đối tượng) cụ thể.
- **Nguyên tắc cốt lõi**:
  - *Nguyên tắc đặc quyền tối thiểu (Least Privilege)*: Chỉ cấp đúng và đủ quyền cần thiết để thực hiện công việc.
  - *Nguyên tắc ngầm định từ chối (Default Deny / Implicit Deny)*: Mọi truy cập không được cấp phép tường minh đều mặc định bị ngăn chặn.

---

## 2. Các mô hình kiểm soát truy cập

### 2.1. Kiểm soát truy cập tùy biến (DAC - Discretionary Access Control)
- **Bản chất**: Quyền truy cập đối với tài nguyên do chính chủ sở hữu (Owner/Creator) của tài nguyên đó toàn quyền định đoạt và phân phối cho các chủ thể khác tùy ý.
- **Cơ chế triển khai**:
  - *Ma trận kiểm soát truy cập (Access Control Matrix)*: Hàng là chủ thể (Subjects), cột là đối tượng (Objects), ô giao điểm chứa quyền hạn (Read, Write, Execute).
  - *Danh sách kiểm soát truy cập (ACL - Access Control List)*: Gắn liền với từng đối tượng, liệt kê các chủ thể và quyền tương ứng (ví dụ: NTFS permissions trên Windows, quyền file Linux).
  - *Danh sách năng lực (Capability List - C-List)*: Gắn liền với từng chủ thể, liệt kê các tài nguyên và quyền mà chủ thể được phép truy cập (ví dụ: Vé Kerberos ticket, JSON Web Token).
- **Ưu / Nhược điểm**:
  - *Ưu điểm*: Linh hoạt, dễ triển khai, phù hợp hệ thống thương mại, máy tính cá nhân.
  - *Nhược điểm*: Kém an toàn; chủ sở hữu có thể vô tình hoặc cố ý cấp quyền sai; không chống được tấn công Trojan Horse (Trojan chạy dưới quyền người dùng có thể đọc file và ghi sang file công khai khác).

---

### 2.2. Kiểm soát truy cập bắt buộc (MAC - Mandatory Access Control)
- **Bản chất**: Quyền truy cập được quy định tập trung bởi chính sách bảo mật toàn hệ thống (System Security Policy) do quản trị viên cấp cao thiết lập. Người dùng hay chủ sở hữu tài nguyên **không có quyền** tự ý thay đổi hoặc cấp quyền cho người khác.
- **Cơ chế hoạt động**:
  - Dựa trên nhãn bảo mật (Security Labels):
    - *Mức bảo mật của đối tượng (Classification)*: Ví dụ theo chuẩn quân sự: Tuyệt mật (Top Secret - TS) > Mật (Secret - S) > Bảo mật (Confidential - C) > Không mật (Unclassified - U).
    - *Mức độ cho phép của chủ thể (Security Clearance)*: Quyền hạn được cơ quan cấp (ví dụ nhân viên cấp Secret chỉ được làm việc với tài liệu Secret trở xuống).

---

## 3. Phân tích tính chất $\ast$-property (Cấm ghi xuống) trong MAC / Bell-LaPadula

### 3.1. Mô hình bảo mật Bell-LaPadula (BLP)
Mô hình Bell-LaPadula là mô hình trạng thái đa mức bảo mật chính thức được thiết kế để bảo vệ **tính bí mật (Confidentiality)** của thông tin.

Mô hình đưa ra hai quy tắc bắt buộc:
1. **Thuộc tính bảo mật đơn giản (Simple Security Property - ss-property / "No Read Up - Cấm đọc lên")**:
   $$\text{Subject } S \text{ được đọc Object } O \iff \text{Clearance}(S) \ge \text{Classification}(O)$$
   Chủ thể chỉ được phép đọc các tài liệu có mức bảo mật bằng hoặc thấp hơn mức bảo mật của mình. Không được đọc tài liệu ở cấp cao hơn.
2. **Thuộc tính sao ($\ast$-property / Star Property / "No Write Down - Cấm ghi xuống")**:
   $$\text{Subject } S \text{ được ghi Object } O \iff \text{Clearance}(S) \le \text{Classification}(O)$$
   Chủ thể chỉ được phép ghi dữ liệu vào các tài liệu có mức bảo mật bằng hoặc cao hơn mức bảo mật của mình. **Tuyệt đối không được ghi dữ liệu vào đối tượng ở cấp bảo mật thấp hơn**.

```mermaid
flowchart TD
    subgraph Cap_Cao["Mức bảo mật CAO (Top Secret)"]
        O_High["File Tuyệt mật"]
    end
    subgraph Cap_Thap["Mức bảo mật THẤP (Unclassified)"]
        O_Low["File Công khai"]
    end
    User["Người dùng / Tiến trình<br>(Clearance: Top Secret)"]
    
    User -- "Đọc hợp lệ (No read up)" --> O_High
    User -. "CẤM GHI XUỐNG (*-property)<br>Ngăn Trojan rò rỉ dữ liệu mật" .-x O_Low
```

### 3.2. Tại sao cần có tính chất $\ast$ (Cấm ghi xuống)? Giải thích bản chất
1. **Chống rò rỉ luồng thông tin từ cấp cao xuống cấp thấp (Information Confinement)**:
   - Nếu không có tính chất $\ast$, một người dùng có mức bảo mật cao (Top Secret) sau khi đọc thông tin mật có thể vô tình hoặc cố ý sao chép nội dung đó rồi ghi (write/append) vào một tài liệu công khai (Unclassified), khiến người ở cấp thấp đọc được bí mật.
2. **Ngăn chặn tấn công bằng mã độc Trojan Horse / Kênh ngầm (Covert Channel)**:
   - Giả sử kẻ tấn công lừa người dùng cấp cao chạy một chương trình chứa Trojan. Trojan này thừa hưởng đặc quyền Top Secret của người dùng nên đọc được các tài liệu tuyệt mật.
   - Nếu hệ thống cho phép ghi xuống, con Trojan sẽ tự động đọc tài liệu tuyệt mật và ghi đè/chép sang một file công khai (Unclassified) trong hệ thống. Kẻ tấn công (chỉ có quyền Unclassified) sẽ dễ dàng đọc được file công khai đó và đánh cắp bí mật quốc gia/doanh nghiệp.
   - Nhờ có **$\ast$-property**, hệ thống MAC chặn đứng mọi thao tác ghi xuống cấp thấp hơn, vô hiệu hóa khả năng rò rỉ thông tin của Trojan Horse.

### 3.3. So sánh đối nghịch với mô hình Biba (Bảo vệ tính toàn vẹn)
| Tiêu chí | Mô hình Bell-LaPadula (Bí mật) | Mô hình Biba (Toàn vẹn) |
| :--- | :--- | :--- |
| **Mục tiêu chính** | Bảo vệ tính bí mật (Confidentiality) | Bảo vệ tính toàn vẹn (Integrity) |
| **Quy tắc Đọc** | No Read Up (Cấm đọc lên mức bí mật hơn) | No Read Down (Cấm đọc xuống dữ liệu rác/kém tin cậy) |
| **Quy tắc Ghi** | **$\ast$-property: No Write Down (Cấm ghi xuống)** | **$\ast$-property: No Write Up (Cấm ghi lên mức tin cậy cao hơn)** |
| **Mục đích của $\ast$** | Ngăn bí mật chảy từ cấp cao xuống thấp | Ngăn dữ liệu sai lệch làm hỏng hệ thống cấp cao |
