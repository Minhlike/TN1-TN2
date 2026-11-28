# HỆ THỐNG ÔN THI TỐT NGHIỆP 1 & TỐT NGHIỆP 2 (KHOA AN TOÀN THÔNG TIN - KMA)

> **Kho lưu trữ chính thức**: [https://github.com/Minhlike/TN1-TN2.git](https://github.com/Minhlike/TN1-TN2.git)  
> **Cập nhật mới nhất**: Tháng 11/2026  
> **Định dạng đề thi**: Chuẩn cấu trúc 4 câu tự luận mới nhất, tích hợp tri thức tinh lọc từ bài giảng và video recording chữa bài thi thực tế.

---

## 1. Bản đồ Tri thức & Cấu trúc Thư mục Hệ thống

```
D:\ON_THI_TN1\
│
├── TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/           # HỌC PHẦN TỐT NGHIỆP 1 (4 PHẦN CHUẨN ĐỀ THI)
│   ├── De_Thi_Mau_va_Ma_Tran/
│   │   ├── CAU_TRUC_DE_THI_TN1_MOI.md               # Phân tích chi tiết ma trận 4 câu, barem điểm, chiến lược làm bài
│   │   ├── De_thi_tot_nghiep_1_Mau.docx             # File đề thi tốt nghiệp 1 mẫu chuẩn mới nhất (Đề số 01)
│   │   ├── Cau_hoi_on_tap_TN1_kem_dap_an.docx       # Bộ 21 câu hỏi tự luận trọng tâm kèm lời giải chi tiết
│   │   ├── De_cuong_HPTTN1.pdf                      # Đề cương học phần tốt nghiệp 1 chính thức
│   │   ├── Giai_de_cuong.docx                       # Bản giải đề cương chi tiết
│   │   └── Thong_tu_09_2020_TT_NHNN.pdf             # Quy định an toàn hệ thống thông tin ngành ngân hàng
│   ├── Phan_1_Kiem_Soat_Truy_Cap/
│   │   ├── Kien_Thuc_Trong_Tam.md                   # Khái niệm Định danh, Xác thực, Cấp quyền; DAC, MAC, tính chất *-property
│   │   ├── Chuong_01_02_ON_THI_TOT_NGHIEP.pptx      # Slide bài giảng ôn thi Chương 1 & 2
│   │   └── CSATTT_SLIDE_FULL.pdf                    # Slide Cơ sở an toàn thông tin đầy đủ
│   ├── Phan_2_An_Toan_Mang_IDS_IPS/
│   │   ├── Kien_Thuc_Trong_Tam.md                   # Khái niệm IDS vs IPS, phân loại HIDS/NIDS/DIDS, cú pháp & luật Snort
│   │   └── Chuong_03_ON_THI_TOT_NGHIEP.pptx         # Slide bài giảng ôn thi Chương 3
│   ├── Phan_3_Ma_Doc_va_Phong_Chong/
│   │   ├── Kien_Thuc_Trong_Tam.md                   # Phân loại mã độc, 5 mục đích kẻ tấn công, 7 con đường lây nhiễm, phòng vệ
│   │   └── Chuong_04_ON_THI_TOT_NGHIEP.pptx         # Slide bài giảng ôn thi Chương 4
│   └── Phan_4_Co_So_Mat_Ma_Hoc/
│       ├── Huong_Dan_Giai_Bai_Toan_ECC_Chi_Tiet.md  # Lý thuyết đường cong Elliptic, thuật toán tìm điểm, tính bội điểm, mã hóa ElGamal
│       ├── Chuong_05_ON_THI_TOT_NGHIEP.pptx         # Slide ôn thi Mật mã & Giao thức trao đổi khóa ECDH
│       ├── Chuong_03_NMMMH.pdf                      # Giáo trình Nhập môn Mật mã học - Hệ mật khóa công khai
│       └── Chuong_04_NMMMH.pdf                      # Giáo trình Nhập môn Mật mã học - Chữ ký số & Đường cong Elliptic
│
├── TN2_An_Toan_Ung_Dung/                            # HỌC PHẦN TỐT NGHIỆP 2 (ĐANG HỌC NỬA LỘ TRÌNH)
│   ├── Slides/
│   │   └── Bai_1_Tong_quan_ve_an_toan_ung_dung.pdf  # Slide bài giảng Tổng quan an toàn ứng dụng
│   ├── Bai_Tap_va_Loi_Giai/
│   │   ├── Tong_hop_bai_tap_tung_buoi_TN2.docx      # Bản tổng hợp đề bài tất cả các buổi học
│   │   ├── Buoi_01_Ly_Thuyet_Tong_Quan_CIA_LeastPrivilege_STRIDE.md # Lý thuyết Buổi 1: Least Privilege, CIA, DoS, Boehm, STRIDE
│   │   ├── Buoi_02_Ky_Thuat_Phat_Hien_OWASP_Top_10_2025.md         # Lý thuyết Buổi 2: Kỹ thuật phát hiện, OWASP Top 10
│   │   ├── Buoi_03_Quy_Trinh_Khai_Thac_CVSS_SAST_DAST_Fuzzing.md   # Lý thuyết Buổi 3: Quy trình khai thác, CVSS, SAST/DAST, Fuzzing
│   │   ├── Bai_Tap_01_XSS_Reflected_HelloPHP.md     # Bài tập 01: Reflected XSS trong hello.php (Đầy đủ 4 bước chuẩn barem thi)
│   │   ├── Bai_Tap_02_XSS_JSON_Movies.md            # Bài tập 02: Reflected & DOM XSS trong ngữ cảnh JSON (Search Marvel)
│   │   ├── Bai_Tap_03_SQLi_Vote_Movie.md            # Bài tập 03: XSS trong thẻ <a> và SQL Injection chức năng Vote
│   │   ├── Bai_Tap_04_Broken_Auth_Password_Change.md# Bài tập 04: Lỗ hổng Đổi mật khẩu (Truyền qua GET, thiếu CSRF, thiếu Pass cũ)
│   │   └── Bai_Tap_05_SQLi_Search_Movies.md         # Bài tập 05: SQL Injection trong mệnh đề LIKE và bẫy lỗi mysql_error()
│   └── Loi_Dan_Co_Giao_va_Transcript/
│       ├── TONG_HOP_LOI_DAN_CO_GIAO_VA_DAN_DO_THI_TN2.md # Tổng hợp dặn dò thi, barem điểm, 4 bước làm bài ra giấy
│       ├── Keyframes/                               # 236 hình ảnh chụp slide, code, LMS trích xuất từ 4 video meeting
│       │   ├── buoi_1/                              # 13 ảnh trích xuất từ video Buổi 1
│       │   ├── buoi_3/                              # 21 ảnh trích xuất từ video Buổi 3
│       │   ├── buoi_5/                              # 16 ảnh trích xuất từ video Buổi 5
│       │   └── buoi_chua_bai/                       # 186 ảnh trích xuất từ Buổi chữa bài tập ngày 27/11/2026
│       └── Transcripts/                             # Toàn bộ văn bản chuyển từ giọng nói (Speech-to-Text) có dấu thời gian
│           ├── buoi_1.md & buoi_1.json              # Bản ghi âm Buổi 1 (11.5 phút)
│           ├── buoi_3.md & buoi_3.json              # Bản ghi âm Buổi 3 (29.4 phút)
│           ├── buoi_5.md & buoi_5.json              # Bản ghi âm Buổi 5 (48.9 phút)
│           └── buoi_chua_bai.md & buoi_chua_bai.json# Bản ghi âm Buổi chữa bài tập (112.4 phút)
│
└── Tổng hợp tài liệu/                               # Thư mục gốc lưu trữ các tệp thô chắt lọc ban đầu
    ├── OneDrive_1_11-28-2026.zip                    # File nén chứa 4 video recording cuộc họp Teams
    └── ...                                          # Các tệp docx, pptx, pdf gốc
```

---

## 2. Ma trận So sánh Đề thi TN1 vs TN2

| Đặc điểm | Môn Tốt nghiệp 1 (TN1) | Môn Tốt nghiệp 2 (TN2) |
| :--- | :--- | :--- |
| **Cấu trúc đề thi** | **4 câu tự luận** tương ứng 4 phần học thuật | **4 câu tự luận** (2 câu lý thuyết + 2 câu bài tập) |
| **Phần 1 / Câu 1** | **Kiểm soát truy cập (Access Control)**: Định danh, Xác thực, Cấp quyền; mô hình DAC, MAC, tính chất $\ast$-property (no write down) trong BLP. | **Lý thuyết Thiết kế an toàn & Nền tảng**: Nguyên tắc Least Privilege, mô hình CIA, mô hình hiểm họa STRIDE, so sánh DoS vs Privilege Escalation, mô hình Boehm (chi phí sửa lỗi qua các pha). |
| **Phần 2 / Câu 2** | **An toàn mạng & Giám sát (IDS / IPS)**: Phân loại theo vị trí triển khai (HIDS, NIDS, DIDS); phân tích cấu trúc luật Snort Rule và giải thích ví dụ thực tế. | **Lý thuyết Kiểm thử & Đánh giá**: 10 lỗ hổng OWASP Top 10 (2025/2021); thang điểm và rating của CVSS v3.1/v4.0; so sánh SAST vs DAST; kỹ thuật Fuzzing Testing (Fault Injection). |
| **Phần 3 / Câu 3** | **Phần mềm độc hại (Malware)**: 5 mục đích của kẻ phát tán mã độc; 7 con đường lây nhiễm vào máy tính; kỹ thuật phòng chống đa tầng. | **Bài tập Thực hành 1 (~3.0 đ)**: Phân tích mã nguồn PHP web (bWAPP), tìm lỗ hổng an toàn (XSS reflected/DOM), mô tả kịch bản khai thác PoC và đánh cắp Cookie, sửa mã nguồn an toàn. |
| **Phần 4 / Câu 4** | **Cơ sở Mật mã học (Toán ECC)**: Xác định tất cả các điểm trên đường cong $E(\mathbb{F}_p)$; tính bảng bội điểm $k\alpha$; mã hóa thông điệp bằng ElGamal trên ECC. | **Bài tập Thực hành 2 (~3.0 đ)**: Phân tích mã nguồn web, tìm lỗ hổng (SQL Injection trong mệnh đề LIKE, hoặc Đổi mật khẩu qua GET/CSRF), kịch bản khai thác UNION trích xuất mật khẩu, sửa mã nguồn bằng Prepared Statements. |
| **Hình thức thi** | Tự luận viết tay ra giấy thi (90 phút) | Tự luận viết tay ra giấy thi (90 phút) |

---

## 3. Hướng dẫn Ôn tập Đạt Điểm Tuyệt Đối

1. **Đối với Tốt nghiệp 1 (TN1)**:
   - Đọc kỹ [CAU_TRUC_DE_THI_TN1_MOI.md](file:///d:/ON_THI_TN1/TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/De_Thi_Mau_va_Ma_Tran/CAU_TRUC_DE_THI_TN1_MOI.md) để nắm chắc barem từng câu.
   - Học kỹ 3 phần lý thuyết: [Kiểm soát truy cập](file:///d:/ON_THI_TN1/TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/Phan_1_Kiem_Soat_Truy_Cap/Kien_Thuc_Trong_Tam.md), [IDS/IPS & Snort Rule](file:///d:/ON_THI_TN1/TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/Phan_2_An_Toan_Mang_IDS_IPS/Kien_Thuc_Trong_Tam.md), và [Mã độc](file:///d:/ON_THI_TN1/TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/Phan_3_Ma_Doc_va_Phong_Chong/Kien_Thuc_Trong_Tam.md).
   - Luyện tập giải toán mật mã đường cong Elliptic từng bước theo hướng dẫn tại [Huong_Dan_Giai_Bai_Toan_ECC_Chi_Tiet.md](file:///d:/ON_THI_TN1/TN1_Co_So_An_Toan_Thong_Tin_va_Mat_Ma/Phan_4_Co_So_Mat_Ma_Hoc/Huong_Dan_Giai_Bai_Toan_ECC_Chi_Tiet.md). Chú ý tính đối xứng $y$ và $p-y$ để rút ngắn thời gian làm bài.

2. **Đối với Tốt nghiệp 2 (TN2)**:
   - Đọc kỹ [TONG_HOP_LOI_DAN_CO_GIAO_VA_DAN_DO_THI_TN2.md](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Loi_Dan_Co_Giao_va_Transcript/TONG_HOP_LOI_DAN_CO_GIAO_VA_DAN_DO_THI_TN2.md) để nắm bắt quy chế làm bài và barem chấm điểm của cô giáo.
   - Nắm vững 3 bài lý thuyết trọng tâm: [Buổi 1](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Buoi_01_Ly_Thuyet_Tong_Quan_CIA_LeastPrivilege_STRIDE.md), [Buổi 2](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Buoi_02_Ky_Thuat_Phat_Hien_OWASP_Top_10_2025.md), [Buổi 3](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Buoi_03_Quy_Trinh_Khai_Thac_CVSS_SAST_DAST_Fuzzing.md).
   - Luyện tập thành thạo 4 bước giải cho cả 5 bài tập thực hành:
     - [Bài 01 - Reflected XSS hello.php](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Bai_Tap_01_XSS_Reflected_HelloPHP.md)
     - [Bài 02 - XSS JSON Marvel Search](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Bai_Tap_02_XSS_JSON_Movies.md)
     - [Bài 03 - SQLi & XSS Vote Movie](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Bai_Tap_03_SQLi_Vote_Movie.md)
     - [Bài 04 - Broken Auth & CSRF Password Change](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Bai_Tap_04_Broken_Auth_Password_Change.md)
     - [Bài 05 - SQLi Search Movie LIKE](file:///d:/ON_THI_TN1/TN2_An_Toan_Ung_Dung/Bai_Tap_va_Loi_Giai/Bai_Tap_05_SQLi_Search_Movies.md)
