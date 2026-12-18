<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STU Portal - Cổng thông tin sinh viên')</title>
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

    <!-- Top Navbar Student -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="bg-primary text-white p-1 rounded me-2 px-2">STU</div> 
                <span>STU Portal</span>
            </a>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted">
                    {{ session('ho_ten_sv', 'Sinh viên STU') }} <small>({{ session('ma_sinh_vien', 'Chưa đăng nhập') }})</small>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Đăng xuất</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Student -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse px-3 py-3">
               <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"
                           href="{{ Route::has('student.dashboard') ? route('student.dashboard') : '#' }}">
                            <i class="bi bi-house-door me-2"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('student.dang-ky-hoc-phan*') ? 'active' : '' }}"
                           href="{{ Route::has('student.dang-ky-hoc-phan.index') ? route('student.dang-ky-hoc-phan.index') : url('/student/dang-ky-hoc-phan') }}">
                            Đăng ký học phần
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('student.ket-qua-hoc-tap') ? 'active' : '' }}"
                           href="{{ route('student.ket-qua-hoc-tap') }}">
                            Kết quả học tập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.thoi-khoa-bieu') }}"
                        class="nav-link {{ request()->routeIs('student.thoi-khoa-bieu') ? 'active' : '' }}">
                             Thời khóa biểu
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
</body>
</html>