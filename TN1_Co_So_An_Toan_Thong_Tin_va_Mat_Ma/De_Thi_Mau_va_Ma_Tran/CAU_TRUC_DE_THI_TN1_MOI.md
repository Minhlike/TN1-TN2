# PHÂN TÍCH CẤU TRÚC ĐỀ THI TỐT NGHIỆP 1 (TN1) - ĐỀ MỚI 4 CÂU

## 1. Tổng quan ma trận đề thi 4 câu mới

Theo định dạng đề thi mới nhất (đối chiếu trực tiếp với file `De_thi_tot_nghiep_1_Mau.docx`), đề thi môn Tốt nghiệp 1 bao gồm **4 câu hỏi tự luận**, tương ứng chuẩn xác với **4 phần kiến thức trọng tâm** đã học trong toàn bộ chương trình:

| Câu | Trọng tâm kiến thức | Nội dung kiểm tra tiêu biểu | Slide & Tài liệu đối chiếu |
| :---: | :--- | :--- | :--- |
| **Câu 1** | **Cơ sở ATTT & Kiểm soát truy cập (Access Control)** | • Khái niệm Định danh (Identification), Xác thực (Authentication), Cấp quyền (Authorization).<br>• Các mô hình: DAC, MAC, RBAC.<br>• Phân tích tính chất $\ast$-property (no write down / cấm ghi xuống) trong MAC / Bell-LaPadula. | • `Chuong_01_02_ON_THI_TOT_NGHIEP.pptx`<br>• `CSATTT_SLIDE_FULL.pdf` (trang 50-130) |
| **Câu 2** | **An toàn mạng & Giám sát an ninh (IDS / IPS / Snort)** | • Khái niệm IDS và IPS, so sánh cơ chế hoạt động.<br>• Phân loại IDS theo vị trí triển khai (HIDS, NIDS, DIDS).<br>• Cú pháp luật Snort (Rule Header + Rule Options), ví dụ luật thực tế và giải thích chi tiết. | • `Chuong_03_ON_THI_TOT_NGHIEP.pptx`<br>• `CSATTT_SLIDE_FULL.pdf` |
| **Câu 3** | **Phần mềm độc hại & Phòng chống (Malware)** | • Mục đích của kẻ phát tán mã độc (5 mục đích cốt lõi).<br>• Các con đường lây nhiễm mã độc vào máy tính (7 con đường chính).<br>• Kỹ thuật lẩn tránh & giải pháp phòng chống đa tầng. | • `Chuong_04_ON_THI_TOT_NGHIEP.pptx`<br>• `CSATTT_SLIDE_FULL.pdf` |
| **Câu 4** | **Cơ sở mật mã học & Mật mã đường cong Elliptic (ECC)** | • Tìm tất cả các điểm trên đường cong $E(\mathbb{F}_p): y^2 \equiv x^3 + ax + b \pmod p$.<br>• Tính bảng bội điểm $k\alpha$ ($1 < k < n$).<br>• Giao thức mã hóa/giải mã ElGamal trên đường cong Elliptic hoặc trao đổi khóa ECDH. | • `Chuong_05_ON_THI_TOT_NGHIEP.pptx`<br>• `Chuong 03_NMMMH.pdf`<br>• `Chuong 04_NMMMH.pdf` |

---

## 2. Chi tiết Đề thi Mẫu số 01 (Bản gốc)

> **ĐỀ SỐ 01**
>
> **Câu 1:**  
> Anh/chị hãy trình bày các khái niệm "định danh" (identification), "xác thực" (authentication) và "cấp quyền" (authorization). Trình bày mô hình kiểm soát truy cập DAC, MAC và giải thích tính chất $\ast$ (cấm ghi xuống) trong MAC?
>
> **Câu 2:**  
> Anh/chị hãy trình bày khái niệm IDS và IPS, phân loại IDS theo vị trí triển khai. Lấy ví dụ về một luật cho IDS Snort và giải thích luật đó?
>
> **Câu 3:**  
> Anh/chị hãy trình bày các mục đích của kẻ phát tán mã độc và các con đường lây nhiễm mã độc vào máy tính?
>
> **Câu 4:**  
> Cho đường cong $E = \{(x,y) : y^2 \equiv x^3 + x + 6 \pmod{11}\}$
> 1. Xác định tất cả các điểm của đường cong.
> 2. Tính tất cả các giá trị của $k\alpha$ với $1 < k < 14$, trong đó $\alpha = (2,7)$.
> 3. Với khóa bí mật của người nhận là 7. Tham số ngẫu nhiên là 3. Hãy mã hóa thông điệp $m = 10$.

---

## 3. Chiến lược phân bổ thời gian & Phương pháp làm bài đạt điểm tối đa

1. **Phân bổ thời gian (Tổng 90 phút)**:
   - **Câu 1 (Lý thuyết Access Control - 20 phút)**: Trình bày định nghĩa rõ ràng, nêu bật mối quan hệ tuần tự (Định danh $\to$ Xác thực $\to$ Cấp quyền). Khi giải thích $\ast$-property, phải vẽ hoặc nêu kịch bản Trojan chống rò rỉ thông tin từ cấp cao xuống cấp thấp.
   - **Câu 2 (An toàn mạng & Snort - 20 phút)**: Nêu bảng so sánh IDS vs IPS. Phân biệt rõ HIDS và NIDS. Viết đúng cú pháp Snort Rule chuẩn, giải thích từng trường: Action, Protocol, Source IP/Port, Direction, Dest IP/Port, và các Options (`msg`, `content`, `nocase`, `sid`, `rev`).
   - **Câu 3 (Mã độc - 20 phút)**: Trình bày mạch lạc theo gạch đầu dòng có hệ thống: Mục đích (Tài chính, Gián điệp, Chiếm dụng tài nguyên, Phá hoại, Duy trì cửa sau); Con đường lây nhiễm (Email Phishing, Drive-by download, Lỗ hổng dịch vụ, USB, Phần mềm lậu, Chuỗi cung ứng, Lây lan qua mạng LAN).
   - **Câu 4 (Bài tập Toán Mật mã ECC - 30 phút)**:
     - Làm cẩn thận bảng tìm điểm $x \in \{0..10\}$, lập bảng bình phương $y^2 \pmod{11}$. Đừng quên điểm vô cực $\mathcal{O}$.
     - Tính $k\alpha$ lần lượt theo công thức tiếp tuyến (khi nhân đôi) và cát tuyến (khi cộng hai điểm khác nhau). Kiểm tra đối xứng $y$ và $(-y) \pmod{11}$.
     - Áp dụng đúng công thức mã hóa ElGamal trên ECC, ghi rõ quy ước sử dụng để tránh bị trừ điểm.
