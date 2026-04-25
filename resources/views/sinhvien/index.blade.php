<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm sinh viên</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header-actions">
            <div>
                <h1>Hệ thống Quản lý Điểm</h1>
                <p class="subtitle">Hiển thị kết quả học tập của sinh viên</p>
            </div>
            <a href="{{ route('sinhvien.create') }}" class="btn btn-primary">
                Thêm sinh viên
            </a>
        </header>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="student-list">
            @foreach($sinhViens as $sv)
                <div class="student-card">
                    <div class="student-header">
                        <div class="student-info">
                            <span class="student-code">{{ $sv->ma_sv }}</span>
                            <h2>{{ $sv->ho_ten }}</h2>
                        </div>
                        <div class="actions">
                            <a href="{{ route('sinhvien.edit', $sv->id) }}" class="btn btn-edit">Sửa</a>
                            <form action="{{ route('sinhvien.destroy', $sv->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                            </form>
                        </div>
                    </div>

                    <div class="grade-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="font-size: 1rem; color: var(--text-muted);">Bảng điểm</h3>
                        <a href="{{ route('diem.create', $sv->id) }}" class="btn btn-edit" style="font-size: 0.8rem; padding: 4px 10px;">+ Thêm điểm</a>
                    </div>

                    <table class="grade-table">
                        <thead>
                            <tr>
                                <th>Môn học</th>
                                <th style="text-align: right;">Điểm số</th>
                                <th style="text-align: right; width: 100px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sv->diems as $diem)
                                <tr class="grade-row">
                                    <td>{{ $diem->mon_hoc }}</td>
                                    <td style="text-align: right;">
                                        <span class="score {{ $diem->diem_so >= 8 ? 'score-high' : 'score-medium' }}">
                                            {{ number_format($diem->diem_so, 1) }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <div class="actions" style="justify-content: flex-end; gap: 5px;">
                                            <a href="{{ route('diem.edit', $diem->id) }}" style="color: var(--warning); text-decoration: none; font-size: 0.8rem;">Sửa</a>
                                            <form action="{{ route('diem.destroy', $diem->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-size: 0.8rem;" onclick="return confirm('Xóa điểm này?')">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>

        <footer>
            <p>&copy; 2026 Student Management System | Bonus Assignment</p>
        </footer>
    </div>
</body>
</html>
