<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STU Admin - Hệ thống Quản lý Đào tạo')</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-size: 0.9rem; }
        .sidebar { background-color: #ffffff; min-height: calc(100vh - 56px); border-right: 1px solid #dee2e6; }
        .sidebar .nav-link { color: #333; padding: 10px 15px; margin-bottom: 4px; border-radius: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e9ecef; color: #0d6efd; font-weight: 500; }
        .navbar-brand { font-weight: bold; color: #0d6efd !important; }
    </style>
</head>
<body>

    <!-- Top Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="bg-primary text-white p-1 rounded me-2 px-2">STU</div> 
                <span>STU Admin</span>
            </a>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted">Quản trị viên: <strong>Nguyễn Văn Quản Trị</strong></span>
                <a href="#" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Admin (Đã tích hợp active tự động) -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse px-3 py-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            <i class="bi bi-house-door me-2"></i> Trang chủ
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/nam-hoc*') ? 'active' : '' }}" href="/admin/nam-hoc">
                            Quản lý Năm học & HK
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/khoa-lop*') ? 'active' : '' }}" href="/admin/khoa-lop">
                            Quản lý Khoa & Lớp
                        </a>
                    </li>   
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/sinh-vien*') ? 'active' : '' }}" href="/admin/sinh-vien">
                            Quản lý Sinh viên
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/giang-vien*') ? 'active' : '' }}" href="/admin/giang-vien">
                             Quản lý Giảng viên
                        </a>
                    </li>
                    
                   
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/mon-hoc*') ? 'active' : '' }}" href="/admin/mon-hoc">
                           Quản lý Môn học
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/lop-hoc-phan*') ? 'active' : '' }}" href="/admin/lop-hoc-phan">
                             Quản lý Lớp học phần
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/diem-so*') ? 'active' : '' }}" href="/admin/diem-so">
                            Quản lý Điểm số
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Tìm tất cả các ô input tìm kiếm nằm trong form method="GET"
    const searchInputs = document.querySelectorAll('form[method="GET"] input[type="text"]');

    searchInputs.forEach(input => {
        // Nếu ô đang có từ khóa từ lần lọc trước -> tự động focus và đưa con trỏ về cuối dòng
        if (input.value.trim() !== '') {
            input.focus();
            const len = input.value.length;
            input.setSelectionRange(len, len);
        }

        let typingTimer;
        input.addEventListener('input', function () {
            clearTimeout(typingTimer);
            const form = this.closest('form');
            if (!form) return;

            // Đợi 400ms sau khi ngừng gõ thì tự động submit form để lọc
            typingTimer = setTimeout(() => {
                form.submit();
            }, 400);
        });
    });
});
</script>
</body>
</html>