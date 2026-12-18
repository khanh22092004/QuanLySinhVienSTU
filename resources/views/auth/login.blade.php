<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Hệ thống Đào tạo - STU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card border-0 shadow-sm p-4" style="max-width: 400px; width: 100%; border-radius: 12px;">
        <div class="text-center mb-4">
            <h5 class="fw-bold text-primary mb-1">CỔNG THÔNG TIN ĐÀO TẠO</h5>
            <p class="text-muted small mb-0">Đăng nhập dành cho Quản trị viên & Sinh viên</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold">Tài khoản / Mã sinh viên</label>
                <input type="text" name="tai_khoan" value="{{ old('tai_khoan') }}" class="form-control"
                       placeholder="Nhập email Admin hoặc MSSV..." required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Mật khẩu</label>
                <input type="password" name="mat_khau" class="form-control" placeholder="Nhập mật khẩu..." required>
            </div>
            <button type="submit" class="btn text-white w-100 py-2 fw-medium" style="background-color: #1e40af;">
                Đăng nhập
            </button>
        </form>
    </div>
</body>
</html>