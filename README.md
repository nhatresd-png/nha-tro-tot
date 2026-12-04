# 🏠 ĐỒ ÁN: XÂY DỰNG WEBSITE TÌM KIẾM VÀ QUẢN LÝ PHÒNG TRỌ "NHÀ TRỌ TỐT"

> **Dành cho Giảng viên & Hội đồng chấm đồ án:** Hướng dẫn mở và chạy thử nghiệm website nhanh chóng trong 1 phút, kèm danh sách tài khoản demo và kịch bản chấm điểm đầy đủ.

---

## ⚡ 1. HƯỚNG DẪN CHẠY NHANH ĐỒ ÁN (3 BƯỚC)

Website được xây dựng chuẩn theo môi trường máy chủ cục bộ **Laragon** (hoặc XAMPP).

### 👉 Bước 1: Khởi động máy chủ
- Mở phần mềm **Laragon**, bấm nút **Start All** (để khởi chạy Apache và MySQL).

### 👉 Bước 2: Nạp cơ sở dữ liệu (Database)
1. Mở trình duyệt, truy cập vào trang quản lý CSDL: `http://localhost/phpmyadmin`
2. Tạo một database mới tên là: `nhatrotot` (bảng mã: `utf8mb4_unicode_ci`).
3. Chọn database `nhatrotot` vừa tạo -> Bấm tab **Import** (Nhập).
4. Chọn tệp SQL đã xuất sẵn có trong thư mục đồ án:
   ```text
   📁 data/nhatrotot.sql
   ```
5. Bấm nút **Import** ở cuối trang. *(CSDL đã nạp sẵn 40 phòng trọ thực tế TP.HCM (chuẩn hóa không trùng lặp) và 3 cấp độ tài khoản)*.

### 👉 Bước 3: Truy cập website
- Mở trình duyệt và truy cập vào đường dẫn:
  👉 **http://nhatrotot.test** *(hoặc chạy lệnh `php artisan serve` rồi vào `http://127.0.0.1:8000`)*.

---

## 🔑 2. TÀI KHOẢN MẪU DÙNG ĐỂ CHẤM ĐỒ ÁN (DEMO ACCOUNTS)

Hệ thống có **3 phân quyền người dùng độc lập**, mỗi vai trò có giao diện và tính năng riêng biệt:

| Vai trò | Đường dẫn đăng nhập | Email | Mật khẩu | Tính năng chính trải nghiệm |
| :--- | :--- | :--- | :--- | :--- |
| 🛡️ **Quản trị viên (Admin)** | [http://nhatrotot.test/admin/login](http://nhatrotot.test/admin/login) | `admin@nhatrotot.test` | `password` | • Duyệt tin phòng trọ mới<br>• Xử lý báo cáo lừa đảo, trừ điểm uy tín<br>• Xem biểu đồ thống kê doanh thu gói VIP |
| 🏠 **Chủ trọ (Landlord)** | [http://nhatrotot.test/landlord/login](http://nhatrotot.test/landlord/login) | `chutro@nhatrotot.test` | `password` | • Đăng tin phòng, chỉnh sửa, ẩn/hiện tin<br>• Ví tiền ảo (có sẵn **500.000đ**)<br>• Mua gói VIP 1, 2, 3 và đẩy tin lên TOP |
| 👤 **Khách thuê (Tenant)** | [http://nhatrotot.test/dang-nhap](http://nhatrotot.test/dang-nhap) | `nguoithue@nhatrotot.test` | `password` | • Tìm kiếm phòng theo bộ lọc, bản đồ số<br>• Bấm tim lưu phòng yêu thích<br>• Gửi báo cáo tin giả, chat hỏi phòng |

---

## 🎯 3. KỊCH BẢN CHẤM ĐIỂM CÁC TÍNH NĂNG NỔI BẬT

### 🌟 1. Bản đồ số Leaflet & Đo khoảng cách trường Đại học
- **Vào trang:** Menu **Tìm phòng** (`http://nhatrotot.test/tim-phong`)
- **Trải nghiệm:**
  - Nhấp vào từng ghim phòng trên bản đồ để xem ảnh đại diện, giá tiền và địa chỉ.
  - Chọn bộ lọc theo Quận/Huyện TP.HCM (Quận 1, Quận 5, Quận 6, Quận 10, Bình Thạnh, Thủ Đức...).
  - Vào xem chi tiết một phòng: Xem bán kính tiện ích xung quanh (chợ, siêu thị, bệnh viện) và khoảng cách chính xác tính bằng km đến các trường đại học lân cận.

### 🌟 2. Mô hình AI chấm điểm rủi ro tin giả & Bẫy cọc (Risk Scoring)
- **Cơ chế:** Khi chủ trọ đăng bài, hệ thống tự động quét nội dung:
  - Nếu giá thuê quá thấp bất thường so với diện tích và khu vực -> Tăng điểm rủi ro.
  - Nếu xuất hiện từ khóa giục cọc như *"chuyển khoản giữ chỗ"*, *"đang có nhiều người hỏi cọc ngay"* -> Đánh dấu cảnh báo màu đỏ/cam.
  - Khách thuê đăng nhập có thể bấm nút **Báo cáo tin này** nếu phát hiện dấu hiệu lừa đảo. Khi Admin phê duyệt báo cáo, chủ trọ bị trừ điểm uy tín và bài viết bị gỡ bỏ.

### 🌟 3. Hệ thống 3 gói VIP & Nhận diện màu sắc viền
Chủ trọ có thể nâng cấp tin đăng để tăng khả năng tiếp cận người thuê:
- 💎 **VIP 3 (VIP Kim Cương - 🌟 Phòng Tuyển Chọn):**
  - Viền thẻ phòng màu **Xanh Ngọc Lục Bảo (`#14b8a6`)**.
  - Luôn được ghim ở vị trí ưu tiên cao nhất trên trang chủ và đầu trang tìm kiếm.
- 🥇 **VIP 2 (VIP Vàng - 🔥 Đang Được Quan Tâm):**
  - Viền thẻ phòng màu **Vàng Ánh Kim (`#f59e0b`)**.
  - Hiển thị nổi bật ở khu vực giữa trang.
- 🥈 **VIP 1 (VIP Bạc - 🛡️ Đã Thẩm Định):**
  - Viền thẻ phòng màu **Xám Bạc Tinh Tế (`#64748b`)**.
  - Tăng độ tin cậy và thẩm định cho khách thuê.
- 📄 **Tin thường:** Viền mỏng mặc định, xếp sau các tin VIP.

### 🌟 4. Tính năng Phòng yêu thích (User-Scoped Favorite)
- Khách vãng lai (chưa đăng nhập) bấm vào biểu tượng trái tim: Hệ thống sẽ hiển thị thông báo yêu cầu đăng nhập, không cho phép lưu ảo.
- Khi đăng nhập vào tài khoản Khách thuê (`nguoithue@nhatrotot.test`): Danh sách phòng yêu thích được lưu riêng biệt vào cơ sở dữ liệu theo ID người dùng, đăng xuất ra đăng nhập tài khoản khác sẽ không bị lẫn lộn dữ liệu.

### 🌟 5. Nhắn tin nội bộ an toàn (In-App Chat)
- Người thuê và Chủ trọ có thể nhắn tin trực tiếp với nhau về từng phòng trọ cụ thể.
- Hệ thống tích hợp **bộ lọc chặn số điện thoại và nền tảng bên ngoài (Zalo, chuyển cọc ngoài)** nhằm bảo vệ người dùng tránh khỏi các thủ đoạn lừa đảo cọc qua mạng.

---

## 📁 4. CẤU TRÚC THƯ MỤC NỘP ĐỒ ÁN

```text
Nhóm 6_Xây dựng website tìm kiếm và quản lý phòng trọ Nhà Trọ Tốt/
│
├── 📂 data/                                  # Chứa cơ sở dữ liệu MySQL đã xuất
│   └── 📄 nhatrotot.sql                      # File CSDL chính thức (đã có 40 phòng trọ mẫu chuẩn hóa không trùng lặp)
│
├── 📂 báo cáo/                               # Tài liệu học tập và thuyết minh đồ án
│   ├── 📄 Báo cáo đồ án Nhà Trọ Tốt.docx     # Quyển báo cáo chi tiết
│   └── 📄 Slide thuyết trình bảo vệ.pptx     # Slide báo cáo trước hội đồng
│
├── 📂 project/                               # Toàn bộ mã nguồn website Laravel
│   ├── app/                                  # Controllers, Models, Thuật toán AI
│   ├── database/migrations/                  # 18 file cấu trúc CSDL
│   ├── database/seeders/                     # Seeder dữ liệu mẫu TP.HCM
│   ├── resources/views/                      # Giao diện Blade (Admin, Chủ trọ, Khách thuê)
│   ├── routes/web.php                        # Toàn bộ đường dẫn URL hệ thống
│   ├── .env                                  # Cấu hình kết nối MySQL và môi trường
│   └── README.md                             # Bản hướng dẫn đồ án này
│
└── 📄 README.md                              # Bản hướng dẫn nhanh ở thư mục gốc
```

---

## 🛠️ 5. XỬ LÝ SỰ CỐ NHANH (NẾU GẶP LỖI)

1. **Lỗi `Unknown database 'nhatrotot'`:**
   - Mở `http://localhost/phpmyadmin`, tạo CSDL có tên `nhatrotot` rồi import file `data/nhatrotot.sql`.
2. **Lỗi ảnh đại diện phòng không hiển thị:**
   - Mở cửa sổ dòng lệnh (Terminal/cmd) tại thư mục dự án và chạy:
     ```bash
     php artisan storage:link
     ```
3. **Lỗi bộ nhớ đệm (Cache):**
   - Chạy lệnh:
     ```bash
     php artisan optimize:clear
     ```

---
*Chúc Thầy/Cô và các bạn có trải nghiệm tốt khi kiểm tra và chấm điểm đồ án **Nhà Trọ Tốt**!*
