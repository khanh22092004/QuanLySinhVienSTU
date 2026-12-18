@extends('layouts.admin')

@section('title', 'Quản lý Khoa & Lớp - STU Admin')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tiêu đề & Nút Thêm -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1 text-dark">
                Quản lý Khoa & Lớp
                <span class="badge bg-primary-subtle text-primary fs-6 ms-2">{{ $tongSoKhoa }} Khoa</span>
                <span class="badge bg-secondary-subtle text-secondary fs-6 ms-1">{{ $tongSoLop }} Lớp</span>
            </h1>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemKhoa">
                <i class="bi bi-plus-lg me-1"></i> Thêm Khoa
            </button>
        </div>
    </div>

    <!-- BẢNG DANH SÁCH KHOA -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Danh sách Khoa</span>
            <span class="text-muted small">({{ $khoas->count() }} khoa hiển thị)</span>
        </div>

        <!-- Thanh tìm kiếm & lọc Khoa -->
        <div class="card-body p-3 border-bottom bg-light bg-opacity-50">
            <form method="GET" action="{{ route('admin.khoa-lop.index') }}" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword_khoa" value="{{ request('keyword_khoa') }}" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm theo mã khoa, tên khoa...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="loai_khoa" class="form-select form-select-sm text-secondary" onchange="this.form.submit()">
                        <option value="">Tất cả loại khoa</option>
                        <option value="Khoa đào tạo" {{ request('loai_khoa') == 'Khoa đào tạo' ? 'selected' : '' }}>Khoa đào tạo</option>
                        <option value="Khoa giảng viên" {{ request('loai_khoa') == 'Khoa giảng viên' ? 'selected' : '' }}>Khoa giảng viên</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.khoa-lop.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới bộ lọc Khoa">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">MÃ KHOA</th>
                        <th class="py-3">TÊN KHOA</th>
                        <th class="py-3">LOẠI KHOA</th>
                        <th class="py-3">SỐ LƯỢNG LỚP</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($khoas as $khoa)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $khoa->ma_khoa }}</td>
                            <td class="fw-medium text-dark">{{ $khoa->ten_khoa }}</td>
                            <td>
                                <span class="badge {{ ($khoa->loai_khoa ?? 'Khoa đào tạo') == 'Khoa đào tạo' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' }}">
                                    {{ $khoa->loai_khoa ?? 'Khoa đào tạo' }}
                                </span>
                            </td>
                            <td>
                                @if(($khoa->loai_khoa ?? 'Khoa đào tạo') == 'Khoa đào tạo')
                                    <span class="badge bg-success-subtle text-success px-2 py-1">{{ $khoa->lop_sinh_hoats_count }} lớp</span>
                               
                                @endif
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                @if(($khoa->loai_khoa ?? 'Khoa đào tạo') == 'Khoa đào tạo')
                                    <a href="{{ route('admin.khoa.lop', $khoa->ma_khoa) }}" class="btn btn-sm btn-outline-primary me-1" title="Xem danh sách lớp">
                                        <i class="bi bi-people me-1"></i> Danh sách lớp
                                    </a>
                                @endif
                                <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaKhoa{{ $khoa->ma_khoa }}" title="Sửa Khoa">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.khoa.destroy', $khoa->ma_khoa) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa Khoa {{ $khoa->ten_khoa }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-1" title="Xóa Khoa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Không tìm thấy dữ liệu Khoa phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= MODAL THÊM KHOA ================= -->
    <div class="modal fade" id="modalThemKhoa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.khoa.store') }}" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark">Thêm Khoa mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-dark">Mã khoa *</label>
                        <input type="text" name="ma_khoa" class="form-control form-control-sm"
                            placeholder="VD: CNTT"
                            oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '')"
                            maxlength="10" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-bold text-dark">Loại khoa *</label>
                        <select name="loai_khoa" class="form-select form-select-sm" required>
                            <option value="Khoa đào tạo">Khoa đào tạo</option>
                            <option value="Khoa giảng viên">Khoa giảng viên</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Tên khoa *</label>
                        <input type="text" name="ten_khoa" class="form-control form-control-sm chi-nhap-chu"
                            placeholder="VD: Khoa Công nghệ Thông tin" required>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: #1e40af;">Lưu Khoa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA KHOA ================= -->
    @foreach($khoas as $khoa)
        <div class="modal fade" id="modalSuaKhoa{{ $khoa->ma_khoa }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.khoa.update', $khoa->ma_khoa) }}" method="POST" class="modal-content bg-white shadow border-0">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold text-dark">Cập nhật thông tin Khoa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-dark">Mã khoa</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ $khoa->ma_khoa }}" readonly>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-dark">Loại khoa *</label>
                            <select name="loai_khoa" class="form-select form-select-sm" required>
                                <option value="Khoa đào tạo" {{ $khoa->loai_khoa == 'Khoa đào tạo' ? 'selected' : '' }}>Khoa đào tạo</option>
                                <option value="Khoa giảng viên" {{ $khoa->loai_khoa == 'Khoa giảng viên' ? 'selected' : '' }}>Khoa giảng viên</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Tên khoa *</label>
                            <input type="text" name="ten_khoa" class="form-control form-control-sm chi-nhap-chu" value="{{ $khoa->ten_khoa }}" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-sm btn-primary" style="background-color: #1e40af;">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection