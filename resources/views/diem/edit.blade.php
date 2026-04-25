<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa điểm - {{ $diem->sinhVien->ho_ten }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <header>
            <h1>Sửa Điểm Môn Học</h1>
            <p class="subtitle">Sinh viên: {{ $diem->sinhVien->ho_ten }}</p>
        </header>

        <div class="student-card">
            <form action="{{ route('diem.update', $diem->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="mon_hoc">Tên môn học</label>
                    <input type="text" name="mon_hoc" id="mon_hoc" class="form-control" required value="{{ $diem->mon_hoc }}">
                </div>
                <div class="form-group">
                    <label for="diem_so">Điểm số (0 - 10)</label>
                    <input type="number" step="0.1" name="diem_so" id="diem_so" class="form-control" required min="0" max="10" value="{{ $diem->diem_so }}">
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
