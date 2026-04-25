<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sinh viên - Quản lý điểm</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <h1>Sửa Thông Tin</h1>
            <p class="subtitle">Cập nhật thông tin sinh viên: {{ $sinhVien->ho_ten }}</p>
        </header>

        <div class="student-card">
            <form action="{{ route('sinhvien.update', $sinhVien->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="ho_ten">Họ và tên</label>
                    <input type="text" name="ho_ten" id="ho_ten" class="form-control" required value="{{ $sinhVien->ho_ten }}">
                </div>
                <div class="form-group">
                    <label for="ma_sv">Mã sinh viên</label>
                    <input type="text" name="ma_sv" id="ma_sv" class="form-control" required value="{{ $sinhVien->ma_sv }}">
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="{{ route('sinhvien.index') }}" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-main);">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
