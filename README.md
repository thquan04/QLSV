# Hệ thống Quản lý Điểm Sinh viên (Laravel)

Dự án này là một ứng dụng web đơn giản được xây dựng bằng framework Laravel để quản lý thông tin sinh viên và điểm số môn học. Đây là bài làm cho "Bài nâng điểm" với giao diện hiện đại và chức năng đầy đủ.

## 🚀 Chức năng chính

- **Quản lý Sinh viên (Full CRUD)**:
  - Xem danh sách sinh viên.
  - Thêm sinh viên mới.
  - Sửa thông tin sinh viên (Họ tên, Mã SV).
  - Xóa sinh viên (tự động xóa các điểm liên quan).
- **Quản lý Điểm số (Full CRUD)**:
  - Thêm điểm môn học cho từng sinh viên.
  - Sửa tên môn học và điểm số.
  - Xóa điểm môn học.
- **Giao diện Premium**:
  - Phong cách Light Mode sạch sẽ, chuyên nghiệp.
  - Hiệu ứng đổ bóng mềm, bo góc hiện đại.
  - Responsive (hiển thị tốt trên nhiều thiết bị).

## 🛠 Công nghệ sử dụng

- **Backend**: Laravel 12.x, PHP 8.2+
- **Database**: SQLite (đơn giản, không cần cài đặt SQL Server)
- **Frontend**: Blade Template, Vanilla CSS (Premium Design)

## 📋 Hướng dẫn cài đặt và chạy

### 1. Cài đặt các thư viện
Mở terminal tại thư mục gốc và chạy:
```bash
composer install
```

### 2. Thiết lập môi trường
Sao chép file `.env.example` thành `.env` (nếu chưa có):
```bash
cp .env.example .env
```

Tạo key cho ứng dụng:
```bash
php artisan key:generate
```

### 3. Thiết lập cơ sở dữ liệu (SQLite)
Tạo file database trống:
```powershell
# Windows PowerShell
New-Item -Path "database\database.sqlite" -ItemType File
```

Chạy migration để tạo bảng và nạp dữ liệu mẫu:
```bash
php artisan migrate:fresh --seed
```

### 4. Khởi chạy ứng dụng
```bash
php artisan serve
```
Truy cập: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## 📁 Cấu trúc quan trọng

- **Models**:
  - `app/Models/tanganhtuan.php`: Model Sinh viên (được đặt tên theo yêu cầu bài tập).
  - `app/Models/Diem.php`: Model Điểm số.
- **Controllers**:
  - `app/Http/Controllers/SinhVienController.php`: Xử lý logic sinh viên.
  - `app/Http/Controllers/DiemController.php`: Xử lý logic điểm số.
- **Views**:
  - `resources/views/sinhvien/`: Giao diện danh sách, thêm, sửa sinh viên.
  - `resources/views/diem/`: Giao diện thêm, sửa điểm.
- **Styling**:
  - `public/css/style.css`: Toàn bộ giao diện của ứng dụng.

---
**Hạn nộp bài**: 12h00 hôm nay.
**Ghi chú**: Project sử dụng SQLite làm DB_CONNECTION mặc định để giảng viên có thể chấm bài nhanh chóng mà không cần cấu hình MySQL.
