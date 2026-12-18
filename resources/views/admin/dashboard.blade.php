@extends('layouts.admin')

@section('title', 'Trang chủ - STU Admin')

@section('content')
    <!-- Tiêu đề chào mừng & Học kỳ hiện hành -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Trang chủ Quản trị hệ thống</h1>
            <p class="text-muted small mb-0">Hệ thống Quản lý Sinh viên Trường Đại học Công nghệ Sài Gòn (STU)</p>
        </div>

        @if($hkHienHanh)
            <div class="bg-white border rounded-3 px-3 py-2 shadow-sm d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">
                    <i class="bi bi-calendar-check me-1"></i>Học kỳ hiện hành
                </span>
                <span class="fw-bold text-primary small">
                    {{ $hkHienHanh->ten_hoc_ky }} ({{ $hkHienHanh->namHoc->ten_nam_hoc ?? $hkHienHanh->ma_nam_hoc }})
                </span>
            </div>
        @else
            <a href="{{ route('admin.nam-hoc-hoc-ky.index') }}" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-exclamation-triangle me-1"></i> Chưa thiết lập Học kỳ hiện hành
            </a>
        @endif
    </div>

    <!-- 4 Thẻ thống kê dữ liệu thật -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold">Tổng số Sinh viên</div>
                    <div class="h3 fw-bold text-dark mt-2 mb-1">{{ number_format($tongSinhVien) }}</div>
                    <a href="{{ route('admin.sinh-vien.index') }}" class="small text-primary text-decoration-none">
                        Quản lý sinh viên <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold">Tổng số Giảng viên</div>
                    <div class="h3 fw-bold text-dark mt-2 mb-1">{{ number_format($tongGiangVien) }}</div>
                    <a href="{{ route('admin.giang-vien.index') }}" class="small text-success text-decoration-none">
                        Đang công tác tại các Khoa <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold">Lớp học phần ({{ $hkHienHanh->ma_hoc_ky ?? 'HK' }})</div>
                    <div class="h3 fw-bold text-dark mt-2 mb-1">{{ number_format($tongLopHocPhan) }}</div>
                    @if($soLopDangMoDK > 0)
                        <small class="text-success fw-medium">
                            <i class="bi bi-unlock-fill me-1"></i>{{ $soLopDangMoDK }} lớp đang mở đăng ký
                        </small>
                    @else
                        <small class="text-muted">
                            <i class="bi bi-lock-fill me-1"></i>Đang đóng cổng đăng ký
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold">Danh mục Môn học</div>
                    <div class="h3 fw-bold text-dark mt-2 mb-1">{{ number_format($tongMonHoc) }}</div>
                    <a href="{{ route('admin.mon-hoc.index') }}" class="small text-info text-decoration-none">
                        Trong chương trình đào tạo <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection