<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên - Quản lý điểm</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <h1>Thêm Sinh Viên</h1>
            <p class="subtitle">Nhập thông tin sinh viên mới</p>
        </header>

        <div class="student-card">
            <form action="{{ route('sinhvien.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="ho_ten">Họ và tên</label>
                    <input type="text" name="ho_ten" id="ho_ten" class="form-control" required placeholder="Ví dụ: Tạ Anh Tuấn">
                </div>
                <div class="form-group">
                    <label for="ma_sv">Mã sinh viên</label>
                    <input type="text" name="ma_sv" id="ma_sv" class="form-control" required placeholder="Ví dụ: SV001">
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">Lưu thông tin</button>
                    <a href="{{ route('sinhvien.index') }}" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-main);">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
