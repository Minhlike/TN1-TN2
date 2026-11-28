# PHẦN 4: HƯỚNG DẪN GIẢI CHI TIẾT BÀI TOÁN MẬT MÃ ĐƯỜNG CONG ELLIPTIC (ECC)

> **Tài liệu nguồn học thuật**:
> - Slide: `Chuong_05_ON_THI_TOT_NGHIEP.pptx` (Slide 13-16 về ECC / ECDH)
> - Giáo trình: `Chuong 03_NMMMH.pdf` & `Chuong 04_NMMMH.pdf`
> - Đề thi mẫu: Câu 4 (Đề số 01)

---

## 1. Cơ sở lý thuyết Đường cong Elliptic trên trường hữu hạn $\mathbb{F}_p$

### 1.1. Phương trình Weierstrass
Đường cong Elliptic $E$ trên trường hữu hạn $\mathbb{F}_p$ (với $p > 3$ là số nguyên tố) là tập hợp các điểm $(x, y) \in \mathbb{F}_p \times \mathbb{F}_p$ thỏa mãn phương trình đồng dư:
$$y^2 \equiv x^3 + ax + b \pmod p$$
cùng với một điểm đặc biệt gọi là **điểm ở vô cực** (Point at infinity), ký hiệu là $\mathcal{O}$.

- **Điều kiện không suy biến**:
  $$4a^3 + 27b^2 \not\equiv 0 \pmod p$$
  Điều kiện này đảm bảo đường cong không có điểm kỳ dị (không tự cắt và không có điểm lùi/cusp).

---

### 1.2. Luật cộng điểm trên đường cong Elliptic
Cho hai điểm $P = (x_1, y_1)$ và $Q = (x_2, y_2)$ thuộc $E(\mathbb{F}_p)$:

1. **Phần tử trung hòa $\mathcal{O}$**:
   $$P + \mathcal{O} = \mathcal{O} + P = P \quad \forall P \in E(\mathbb{F}_p)$$
2. **Điểm đối xứng (Phần tử nghịch đảo)**:
   Nếu $P = (x_1, y_1)$ thì điểm đối xứng là $-P = (x_1, -y_1 \pmod p) = (x_1, p - y_1)$.
   $$P + (-P) = \mathcal{O}$$
3. **Phép cộng hai điểm khác nhau ($P \neq Q$ và $x_1 \neq x_2$)**:
   Hệ số góc cát tuyến $\lambda$:
   $$\lambda = \frac{y_2 - y_1}{x_2 - x_1} \pmod p = (y_2 - y_1) \cdot (x_2 - x_1)^{-1} \pmod p$$
   Tọa độ điểm tổng $R = P + Q = (x_3, y_3)$:
   $$x_3 = \lambda^2 - x_1 - x_2 \pmod p$$
   $$y_3 = \lambda(x_1 - x_3) - y_1 \pmod p$$
4. **Phép nhân đôi một điểm ($P = Q$ và $y_1 \neq 0$)**:
   Hệ số góc tiếp tuyến $\lambda$:
   $$\lambda = \frac{3x_1^2 + a}{2y_1} \pmod p = (3x_1^2 + a) \cdot (2y_1)^{-1} \pmod p$$
   Tọa độ điểm nhân đôi $2P = (x_3, y_3)$:
   $$x_3 = \lambda^2 - 2x_1 \pmod p$$
   $$y_3 = \lambda(x_1 - x_3) - y_1 \pmod p$$
   *(Nếu $y_1 = 0$ thì $2P = \mathcal{O}$)*.

---

## 2. Lời giải chi tiết Đề thi Mẫu số 01 (Câu 4)

### Đề bài:
Cho đường cong $E = \{(x,y) : y^2 \equiv x^3 + x + 6 \pmod{11}\}$
1. Xác định tất cả các điểm của đường cong.
2. Tính tất cả các giá trị của $k\alpha$ với $1 < k < 14$, trong đó $\alpha = (2,7)$.
3. Với khóa bí mật của người nhận là 7. Tham số ngẫu nhiên là 3. Hãy mã hóa thông điệp $m = 10$.

---

### Ý 1: Xác định tất cả các điểm của đường cong $E(\mathbb{F}_{11})$

Đường cong có các tham số: $p = 11$, $a = 1$, $b = 6$.
Phương trình: $y^2 \equiv x^3 + x + 6 \pmod{11}$.

- **Bước 1**: Lập bảng các giá trị bình phương trong $\mathbb{F}_{11}$ (Thặng dư bình phương):
  | $y$ | 0 | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 |
  | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
  | $y^2 \pmod{11}$ | **0** | **1** | **4** | **9** | **5** | **3** | **3** | **5** | **9** | **4** | **1** |

  Các giá trị thặng dư bình phương khả dĩ của $y^2 \in \{0, 1, 3, 4, 5, 9\}$.

- **Bước 2**: Xét từng giá trị $x \in \{0, 1, 2, \dots, 10\}$, tính vế phải $z = x^3 + x + 6 \pmod{11}$ và tìm $y$:
  1. $x = 0 \implies z = 0 + 0 + 6 = 6$ (6 không là số chính phương mod 11) $\implies$ Không có điểm.
  2. $x = 1 \implies z = 1 + 1 + 6 = 8$ (8 không là số chính phương mod 11) $\implies$ Không có điểm.
  3. $x = 2 \implies z = 8 + 2 + 6 = 16 \equiv 5 \pmod{11}$. Tra bảng $y^2 = 5 \implies y = 4$ hoặc $y = 7$.
     $\to$ Có 2 điểm: **$(2, 4)$**, **$(2, 7)$**.
  4. $x = 3 \implies z = 27 + 3 + 6 = 36 \equiv 3 \pmod{11}$. Tra bảng $y^2 = 3 \implies y = 5$ hoặc $y = 6$.
     $\to$ Có 2 điểm: **$(3, 5)$**, **$(3, 6)$**.
  5. $x = 4 \implies z = 64 + 4 + 6 = 74 \equiv 8 \pmod{11} \implies$ Không có điểm.
  6. $x = 5 \implies z = 125 + 5 + 6 = 136 \equiv 4 \pmod{11}$. Tra bảng $y^2 = 4 \implies y = 2$ hoặc $y = 9$.
     $\to$ Có 2 điểm: **$(5, 2)$**, **$(5, 9)$**.
  7. $x = 6 \implies z = 216 + 6 + 6 = 228 \equiv 8 \pmod{11} \implies$ Không có điểm.
  8. $x = 7 \implies z = 343 + 7 + 6 = 356 \equiv 4 \pmod{11}$. Tra bảng $y^2 = 4 \implies y = 2$ hoặc $y = 9$.
     $\to$ Có 2 điểm: **$(7, 2)$**, **$(7, 9)$**.
  9. $x = 8 \implies z = 512 + 8 + 6 = 526 \equiv 9 \pmod{11}$. Tra bảng $y^2 = 9 \implies y = 3$ hoặc $y = 8$.
     $\to$ Có 2 điểm: **$(8, 3)$**, **$(8, 8)$**.
  10. $x = 9 \implies z = 729 + 9 + 6 = 744 \equiv 7 \pmod{11} \implies$ Không có điểm.
  11. $x = 10 \implies z = 1000 + 10 + 6 = 1016 \equiv 4 \pmod{11}$. Tra bảng $y^2 = 4 \implies y = 2$ hoặc $y = 9$.
      $\to$ Có 2 điểm: **$(10, 2)$**, **$(10, 9)$**.

- **Kết luận Ý 1**:
  Tập hợp tất cả các điểm của đường cong $E(\mathbb{F}_{11})$ bao gồm **12 điểm hữu hạn** và **1 điểm vô cực $\mathcal{O}$**:
  $$E(\mathbb{F}_{11}) = \{(2,4), (2,7), (3,5), (3,6), (5,2), (5,9), (7,2), (7,9), (8,3), (8,8), (10,2), (10,9), \mathcal{O}\}$$
  Tổng số điểm (Bậc của nhóm đường cong) là:
  $$\#E(\mathbb{F}_{11}) = 12 + 1 = 13$$
  *(13 là số nguyên tố, do đó nhóm $E(\mathbb{F}_{11})$ là nhóm xyclic bậc 13, mọi điểm khác $\mathcal{O}$ đều là phần tử sinh!)*

---

### Ý 2: Tính tất cả các giá trị của $k\alpha$ với $1 < k < 14$, với $\alpha = (2, 7)$

Ta có $\alpha = (x_1, y_1) = (2, 7)$. Vì $\#E = 13$ là số nguyên tố nên bậc của $\alpha$ bằng 13, tức là $13\alpha = \mathcal{O}$.

*Lưu ý tính chất đối xứng*: Nếu $k\alpha = (x, y)$ thì $(13 - k)\alpha = (x, -y \pmod{11}) = (x, 11 - y)$.

1. **Với $k = 1$**:
   $$1\alpha = (2, 7)$$
2. **Với $k = 2$**: Tính $2\alpha = \alpha + \alpha$:
   - Nhân đôi điểm $P = (2, 7)$, $a = 1$:
     $$\lambda = \frac{3x_1^2 + a}{2y_1} = \frac{3(2^2) + 1}{2 \cdot 7} = \frac{13}{14} \equiv \frac{2}{3} \pmod{11}$$
     Nghịch đảo của $3 \pmod{11}$ là $4$ (vì $3 \times 4 = 12 \equiv 1$).
     $$\lambda \equiv 2 \times 4 = 8 \pmod{11}$$
   - Tính tọa độ $(x_3, y_3)$:
     $$x_3 = \lambda^2 - 2x_1 = 8^2 - 2(2) = 64 - 4 = 60 \equiv 5 \pmod{11}$$
     $$y_3 = \lambda(x_1 - x_3) - y_1 = 8(2 - 5) - 7 = 8(-3) - 7 = -24 - 7 = -31 \equiv 2 \pmod{11}$$
     $$\implies \mathbf{2\alpha = (5, 2)}$$
3. **Với $k = 3$**: Tính $3\alpha = 2\alpha + \alpha = (5, 2) + (2, 7)$:
   - Hai điểm khác nhau: $P = (5, 2)$, $Q = (2, 7)$:
     $$\lambda = \frac{y_2 - y_1}{x_2 - x_1} = \frac{7 - 2}{2 - 5} = \frac{5}{-3} \equiv \frac{5}{8} \pmod{11}$$
     Nghịch đảo của $8 \pmod{11}$ là $7$ (vì $8 \times 7 = 56 \equiv 1$).
     $$\lambda \equiv 5 \times 7 = 35 \equiv 2 \pmod{11}$$
   - Tính tọa độ:
     $$x_3 = \lambda^2 - x_1 - x_2 = 2^2 - 5 - 2 = 4 - 7 = -3 \equiv 8 \pmod{11}$$
     $$y_3 = \lambda(x_1 - x_3) - y_1 = 2(5 - 8) - 2 = 2(-3) - 2 = -8 \equiv 3 \pmod{11}$$
     $$\implies \mathbf{3\alpha = (8, 3)}$$
4. **Với $k = 4$**: Tính $4\alpha = 2(2\alpha) = 2(5, 2)$:
   - Nhân đôi điểm $(5, 2)$:
     $$\lambda = \frac{3(5^2) + 1}{2(2)} = \frac{76}{4} = 19 \equiv 8 \pmod{11}$$
     $$x_3 = 8^2 - 2(5) = 64 - 10 = 54 \equiv 10 \pmod{11}$$
     $$y_3 = 8(5 - 10) - 2 = 8(-5) - 2 = -42 \equiv 2 \pmod{11}$$
     $$\implies \mathbf{4\alpha = (10, 2)}$$
5. **Với $k = 5$**: Tính $5\alpha = 4\alpha + \alpha = (10, 2) + (2, 7)$:
   $$\lambda = \frac{7 - 2}{2 - 10} = \frac{5}{-8} \equiv \frac{5}{3} \equiv 5 \times 4 = 20 \equiv 9 \pmod{11}$$
   $$x_3 = 9^2 - 10 - 2 = 81 - 12 = 69 \equiv 3 \pmod{11}$$
   $$y_3 = 9(10 - 3) - 2 = 9(7) - 2 = 63 - 2 = 61 \equiv 6 \pmod{11}$$
   $$\implies \mathbf{5\alpha = (3, 6)}$$
6. **Với $k = 6$**: Tính $6\alpha = 2(3\alpha) = 2(8, 3)$:
   $$\lambda = \frac{3(8^2) + 1}{2(3)} = \frac{193}{6} \equiv \frac{6}{6} = 1 \pmod{11}$$
   $$x_3 = 1^2 - 2(8) = 1 - 16 = -15 \equiv 7 \pmod{11}$$
   $$y_3 = 1(8 - 7) - 3 = 1 - 3 = -2 \equiv 9 \pmod{11}$$
   $$\implies \mathbf{6\alpha = (7, 9)}$$
7. **Với $k = 7$ đến $k = 13$**: Sử dụng tính chất đối xứng $k\alpha = -(13 - k)\alpha$:
   - $7\alpha = -6\alpha = -(7, 9) = (7, 11 - 9) = \mathbf{(7, 2)}$
   - $8\alpha = -5\alpha = -(3, 6) = (3, 11 - 6) = \mathbf{(3, 5)}$
   - $9\alpha = -4\alpha = -(10, 2) = (10, 11 - 2) = \mathbf{(10, 9)}$
   - $10\alpha = -3\alpha = -(8, 3) = (8, 11 - 3) = \mathbf{(8, 8)}$
   - $11\alpha = -2\alpha = -(5, 2) = (5, 11 - 2) = \mathbf{(5, 9)}$
   - $12\alpha = -1\alpha = -(2, 7) = (2, 11 - 7) = \mathbf{(2, 4)}$
   - $13\alpha = \mathbf{\mathcal{O}}$ (Điểm vô cực)
   - $14\alpha = 13\alpha + \alpha = \mathcal{O} + \alpha = \mathbf{(2, 7)}$

#### BẢNG TỔNG KẾT GIÁ TRỊ $k\alpha$ VỚI $1 < k < 14$:
| $k$ | Điểm $k\alpha$ |
| :---: | :---: |
| **$k = 2$** | **$(5, 2)$** |
| **$k = 3$** | **$(8, 3)$** |
| **$k = 4$** | **$(10, 2)$** |
| **$k = 5$** | **$(3, 6)$** |
| **$k = 6$** | **$(7, 9)$** |
| **$k = 7$** | **$(7, 2)$** |
| **$k = 8$** | **$(3, 5)$** |
| **$k = 9$** | **$(10, 9)$** |
| **$k = 10$** | **$(8, 8)$** |
| **$k = 11$** | **$(5, 9)$** |
| **$k = 12$** | **$(2, 4)$** |
| **$k = 13$** | **$\mathcal{O}$ (Điểm vô cực)** |
| **$k = 14$** | **$(2, 7)$** |

---

### Ý 3: Mã hóa thông điệp $m = 10$

- **Dữ kiện đề bài**:
  - Khóa bí mật của người nhận (Bob): $d_B = 7$.
  - Tham số ngẫu nhiên của người gửi (Alice): $k = 3$.
  - Thông điệp cần mã hóa: $m = 10$.
  - Phần tử sinh cơ sở: $\alpha = (2, 7)$.

- **Bước 1: Tính khóa công khai của người nhận ($Q_B$)**:
  $$Q_B = d_B \cdot \alpha = 7\alpha$$
  Tra bảng ở Ý 2: $7\alpha = \mathbf{(7, 2)}$. Vậy khóa công khai của Bob là $Q_B = (7, 2)$.

- **Bước 2: Tính thành phần bản mã thứ nhất ($C_1$)**:
  $$C_1 = k \cdot \alpha = 3\alpha$$
  Tra bảng ở Ý 2: $3\alpha = \mathbf{(8, 3)}$.
  $$\implies C_1 = (8, 3)$$

- **Bước 3: Tính điểm bí mật dùng chung ($S$)**:
  $$S = k \cdot Q_B = 3 \cdot (7, 2) = 3 \cdot (7\alpha) = 21\alpha$$
  Vì $\alpha$ có bậc là $13$, nên $21 \equiv 21 \pmod{13} = 8$.
  Do đó:
  $$S = 8\alpha = \mathbf{(3, 5)}$$
  Tọa độ điểm bí mật chung là $x_S = 3, y_S = 5$.

- **Bước 4: Tính thành phần bản mã thứ hai ($C_2$)**:
  *(Trình bày cả 2 quy ước chuẩn của học phần để đảm bảo 100% điểm dù giáo viên chấm theo barem nào)*:

  #### Quy ước 1: Quy ước ánh xạ $M = m\alpha$ (Quy ước chuẩn theo Đề cương KMA):
  - Ánh xạ số nguyên $m = 10$ thành điểm $M$ trên đường cong:
    $$M = m \cdot \alpha = 10\alpha = \mathbf{(8, 8)}$$
  - Mã hóa theo phép cộng điểm ElGamal:
    $$C_2 = M + kQ_B = M + S = 10\alpha + 8\alpha = 18\alpha$$
    Vì $18 \equiv 18 \pmod{13} = 5$, nên:
    $$C_2 = 5\alpha = \mathbf{(3, 6)}$$
  - **Bản mã gửi đi**:
    $$(C_1, C_2) = \Big( (8, 3), (3, 6) \Big)$$
  - *Kiểm tra giải mã*: Bob nhận $(C_1, C_2)$, tính:
    $$M = C_2 - d_B C_1 = 5\alpha - 7(3\alpha) = 5\alpha - 21\alpha = 5\alpha - 8\alpha = -3\alpha = 10\alpha = (8, 8)$$
    Từ $M = (8, 8) = 10\alpha \implies m = 10$ (Giải mã chính xác!).

  ---

  #### Quy ước 2: Quy ước nhân tọa độ hoành độ Menezes-Vanstone:
  - Sử dụng hoành độ $x_S = 3$ của điểm chung $S = (3, 5)$ làm mặt nạ nhân:
    $$C_2 = m \cdot x_S \pmod p = 10 \cdot 3 \pmod{11} = 30 \pmod{11} = 8$$
  - **Bản mã gửi đi**:
    $$(C_1, C_2) = \Big( (8, 3), 8 \Big)$$
  - *Kiểm tra giải mã*: Bob tính $S = d_B C_1 = 7(8, 3) = 8\alpha = (3, 5) \implies x_S = 3$.
    Nghịch đảo của $3 \pmod{11}$ là $4$.
    $$m = C_2 \cdot x_S^{-1} = 8 \cdot 4 = 32 \equiv 10 \pmod{11} \implies m = 10 \quad \text{(Giải mã chính xác!)}$$

---

### KẾT LUẬN CÂU 4 ĐỂ GHI VÀO BÀI THI:
- Tập điểm của $E(\mathbb{F}_{11})$ có 13 điểm: $\{(2,4), (2,7), (3,5), (3,6), (5,2), (5,9), (7,2), (7,9), (8,3), (8,8), (10,2), (10,9), \mathcal{O}\}$.
- Các giá trị $k\alpha$ cho bởi bảng tra ở Ý 2.
- Bản mã ElGamal của $m = 10$ là:
  $$\mathbf{C = (C_1, C_2) = \Big( (8, 3), (3, 6) \Big)} \quad (\text{với } M = 10\alpha)$$
  hoặc $(C_1, C_2) = ((8, 3), 8)$ (với phép nhân hoành độ).
