# Thư mục Lưu trữ Dữ liệu Gốc (Raw Resources)

Thư mục này lưu trữ các tệp tin tài liệu gốc, đề cương ban đầu và file nén ghi âm/video từ giảng viên được tiếp nhận từ sinh viên.

---

## 🧭 Bản đồ Điều hướng Hệ thống Tri thức Đã Tinh Lọc

Toàn bộ tài liệu, slide, đề cương, bài tập và bản ghi video trong thư mục này đã được **chuẩn hóa, giải mã, trích xuất toàn bộ Keyframes (236 ảnh) + Transcripts (4 buổi học)** và cấu trúc thành 2 chuyên mục chuyên sâu:

1. **[TN1 - Cơ sở An toàn Thông tin & Mật mã](../TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/README.md)**:
   - **Cấu trúc Đề thi Mẫu 4 câu**:
     - *Phần 1*: Kiểm soát truy cập (Identification, Authentication, Authorization, DAC, MAC, Bell-LaPadula $\ast$-property, Biba).
     - *Phần 2*: An toàn mạng & Hệ thống IDS/IPS, phân loại HIDS/NIDS, luật Snort Rule chi tiết.
     - *Phần 3*: Mã độc, 5 mục đích kẻ phát tán, 7 con đường lây nhiễm, kỹ thuật phòng vệ đa tầng.
     - *Phần 4*: Cơ sở mật mã học & Mật mã đường cong Elliptic (ECC): Tìm 12 điểm hữu hạn trên $y^2 = x^3 + x + 6 \pmod{11}$, tính $k\alpha$, mã hóa ElGamal chuẩn KMA và Menezes-Vanstone.

2. **[TN2 - An toàn Ứng dụng](../TN2_An_Toan_Ung_Dung/README.md)**:
   - **Lý thuyết nền tảng & Ngân hàng câu hỏi (Buổi 1, 2, 3)**: CIA Triad, Least Privilege, STRIDE app máy bay, SAST vs DAST vs IAST, OWASP Top 10 (2025/2021), CVSS v3.1, Fuzzing.
   - **Bài tập Thực hành Phân tích Lỗ hổng & Vá lỗi Chuẩn Barem 4 Bước**:
     - *Bài 1*: Reflected XSS (`hello.php`) - Khai thác chiếm cookie `document.cookie`, vá bằng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
     - *Bài 2*: JSON Reflected XSS (`movies.php`) - Breakout chuỗi JSON trong thẻ `<script>`, vá bằng `json_encode(..., JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)`.
     - *Bài 3*: SQL Injection In-Band UNION (`vote.php`) - Tham số số nguyên không bọc dấu nháy, UNION SELECT 1..7 trích xuất bảng/cột/mật khẩu, vá bằng Prepared Statements `bind_param("i", ...)`.
     - *Bài 4*: Broken Authentication & CSRF Đổi mật khẩu - GET password change không xác thực mật khẩu cũ và thiếu token chống CSRF, vá bằng POST + `password_verify()` + CSRF token + BCRYPT `password_hash()`.
     - *Bài 5*: SQL Injection mệnh đề LIKE Search Movie (`search.php`) - Bẻ ngoặc nháy đơn `%...%'`, trích xuất thông tin, vá bằng Prepared Statements `bind_param("s", ...)`.
   - **Kho Lời dặn cô giáo & Đồ họa**:
     - `TONG_HOP_LOI_DAN_CO_GIAO_VA_DAN_DO_THI_TN2.md`: Cấu trúc đề 4 câu (2 lý thuyết + 2 bài tập), 4 bước bắt buộc khi viết bài thi, barem điểm chi tiết.
     - `Keyframes/`: 236 ảnh chụp màn hình slide, bảng viết, mã nguồn minh họa từ 4 video meeting.
     - `Transcripts/`: File văn bản Speech-to-Text độ chính xác cao của cả 4 buổi (Buổi 1, Buổi 3, Buổi 5 và Buổi chữa bài 112 phút).
