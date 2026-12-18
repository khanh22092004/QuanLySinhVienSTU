@extends('layouts.admin')

@section('title', 'Quản lý Năm học & Học kỳ - STU Admin')

@section('content')
    @php
        $activeTab = request('tab') == 'khoa-hoc' || request()->has('keyword_kh') || request()->has('page_kh') ? 'khoa-hoc' : 'hoc-ky';
    @endphp

    <!-- Thông báo thành công / lỗi -->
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

    <!-- Tiêu đề và nút thao tác -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-3">
            <h1 class="h4 fw-bold mb-0 text-dark">Quản lý Năm học & Học kỳ</h1>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #e0e7ff; color: #1d4ed8;">
                Đang hiển thị {{ $hocKys->total() }} học kỳ
            </span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary fw-medium px-3 py-2 shadow-sm bg-white" style="border-radius: 8px; border-color: #1e40af; color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemNamHoc">
                <i class="bi bi-calendar-plus me-1"></i> Thêm Năm học
            </button>
            <button type="button" class="btn text-white fw-medium px-3 py-2 shadow-sm" style="background-color: #1e40af; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalThemHocKy">
                <i class="bi bi-plus-lg me-1"></i> Thêm Học kỳ mới
            </button>
        </div>
    </div>

    <!-- Thanh Tab chuyển đổi -->
    <ul class="nav nav-tabs mb-4" id="namHocTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab == 'hoc-ky' ? 'active' : '' }} fw-semibold px-4" id="tab-hk-btn" data-bs-toggle="tab" data-bs-target="#tab-hoc-ky" type="button" role="tab">
                Năm học & Học kỳ
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab == 'khoa-hoc' ? 'active' : '' }} fw-semibold px-4" id="tab-kh-btn" data-bs-toggle="tab" data-bs-target="#tab-khoa-hoc" type="button" role="tab">
                 Danh mục Khóa học (Niên khóa)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="namHocTabContent">
        <!-- ================= TAB 1: QUẢN LÝ NĂM HỌC & HỌC KỲ ================= -->
        <div class="tab-pane fade {{ $activeTab == 'hoc-ky' ? 'show active' : '' }}" id="tab-hoc-ky" role="tabpanel">
            <!-- Thanh lọc theo Năm học -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('admin.nam-hoc-hoc-ky.index') }}" class="row g-2 align-items-center justify-content-between">
                        <div class="col-md-6 d-flex align-items-center gap-3">
                            <span class="text-muted small fw-medium text-nowrap">Lọc theo Năm học:</span>
                            <select name="ma_nam_hoc" class="form-select form-select-sm text-dark" style="max-width: 260px;" onchange="this.form.submit()">
                                <option value="">Tất cả các năm học</option>
                                @foreach($namHocs as $nh)
                                    <option value="{{ $nh->ma_nam_hoc }}" {{ request('ma_nam_hoc') == $nh->ma_nam_hoc ? 'selected' : '' }}>
                                        Năm học {{ $nh->ten_nam_hoc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDanhSachNamHoc">
                                <i class="bi bi-list-ul me-1"></i> Danh sách Năm học ({{ $namHocs->count() }})
                            </button>
                            <a href="{{ route('admin.nam-hoc-hoc-ky.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                                <i class="bi bi-arrow-clockwise"></i> Làm mới
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bảng danh sách Học kỳ -->
            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <tr class="text-muted small fw-bold text-uppercase">
                                <th class="ps-4 py-3">STT</th>
                                <th class="py-3">MÃ HỌC KỲ</th>
                                <th class="py-3">NĂM HỌC</th>
                                <th class="py-3">HỌC KỲ</th>
                                <th class="py-3">THỜI GIAN BẮT ĐẦU</th>
                                <th class="py-3">THỜI GIAN KẾT THÚC</th>
                                <th class="py-3 text-center">HIỆN HÀNH</th>
                                <th class="text-center pe-4 py-3">THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($hocKys as $index => $hk)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $hocKys->firstItem() + $index }}</td>
                                    <td class="fw-semibold" style="color: #1d4ed8;">{{ $hk->ma_hoc_ky }}</td>
                                    <td class="fw-medium text-dark">{{ $hk->namHoc->ten_nam_hoc ?? $hk->ma_nam_hoc }}</td>
                                    <td>
                                        @if($hk->ten_hoc_ky == 'Học kỳ 1')
                                            <span class="badge px-2 py-1 fw-medium" style="background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;">{{ $hk->ten_hoc_ky }}</span>
                                        @elseif($hk->ten_hoc_ky == 'Học kỳ 2')
                                            <span class="badge px-2 py-1 fw-medium" style="background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">{{ $hk->ten_hoc_ky }}</span>
                                        @else
                                            <span class="badge px-2 py-1 fw-medium" style="background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a;">{{ $hk->ten_hoc_ky }}</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ $hk->ngay_bat_dau ? \Carbon\Carbon::parse($hk->ngay_bat_dau)->format('d/m/Y') : '---' }}</td>
                                    <td class="text-secondary">{{ $hk->ngay_ket_thuc ? \Carbon\Carbon::parse($hk->ngay_ket_thuc)->format('d/m/Y') : '---' }}</td>
                                    <td class="text-center">
                                        @if($hk->is_current)
                                            <span class="badge px-2 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Đang hiện hành
                                            </span>
                                        @else
                                            <form action="{{ route('admin.hoc-ky.set-current', $hk->ma_hoc_ky) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 12px;" title="Đặt làm học kỳ hiện tại của hệ thống">
                                                    Đặt hiện hành
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaHocKy{{ $hk->ma_hoc_ky }}" title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('admin.hoc-ky.destroy', $hk->ma_hoc_ky) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa {{ $hk->ten_hoc_ky }} ({{ $hk->ma_hoc_ky }})?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-1" title="Xóa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Chưa có dữ liệu học kỳ nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Phân trang Học kỳ -->
                <div class="card-footer bg-white border-top py-3 px-4">
                    {{ $hocKys->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        <!-- ================= TAB 2: DANH MỤC KHÓA HỌC (NIÊN KHÓA) ================= -->
        <div class="tab-pane fade {{ $activeTab == 'khoa-hoc' ? 'show active' : '' }}" id="tab-khoa-hoc" role="tabpanel">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('admin.nam-hoc-hoc-ky.index') }}" class="row g-2 align-items-center">
                        <input type="hidden" name="tab" value="khoa-hoc">
                        <div class="col-md-9">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" name="keyword_kh" value="{{ request('keyword_kh') }}" class="form-control border-start-0 ps-0" placeholder="Tìm theo mã khóa học (K22, K23...), tên khóa học hoặc năm nhập học...">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <a href="{{ route('admin.nam-hoc-hoc-ky.index', ['tab' => 'khoa-hoc']) }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-sm text-white w-100" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemKhoaHoc">
                                <i class="bi bi-plus-lg me-1"></i> Thêm Khóa học
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <tr class="text-muted small fw-bold text-uppercase">
                                <th class="ps-4 py-3">STT</th>
                                <th class="py-3">MÃ KHÓA HỌC</th>
                                <th class="py-3">TÊN KHÓA HỌC</th>
                                <th class="py-3">NĂM NHẬP HỌC</th>
                                <th class="text-center pe-4 py-3">THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($khoaHocs as $index => $kh)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $khoaHocs->firstItem() + $index }}</td>
                                    <td class="fw-semibold" style="color: #1d4ed8;">{{ $kh->ma_khoa_hoc }}</td>
                                    <td class="fw-medium text-dark">{{ $kh->ten_khoa_hoc }}</td>
                                    <td><span class="badge bg-light text-dark border fw-normal">Năm {{ $kh->nam_nhap_hoc }}</span></td>
                                    <td class="text-center pe-4">
                                        <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaKhoaHoc{{ $kh->ma_khoa_hoc }}" title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('admin.khoa-hoc.destroy', $kh->ma_khoa_hoc) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa khóa học {{ $kh->ten_khoa_hoc }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-1" title="Xóa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Chưa có dữ liệu khóa học nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-top py-3 px-4">
                    {{ $khoaHocs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL THÊM NĂM HỌC ================= -->
    <div class="modal fade" id="modalThemNamHoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.nam-hoc.store') }}" method="POST" class="modal-content bg-white border-0 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Thêm Năm học mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-medium small">Mã năm học <span class="text-danger">*</span></label>
                            <input type="text" name="ma_nam_hoc" class="form-control form-control-sm"
                                style="text-transform: uppercase;"
                                value="NH"
                                placeholder="VD: NH2627"
                                pattern="^NH[0-9]{4}$"
                                maxlength="6"
                                onblur="this.value = 'NH' + this.value.replace(/^nh/i, '').replace(/[^0-9]/g, '').slice(0, 4)"
                                title="Mã năm học gồm chữ NH và 4 chữ số (VD: NH2627)" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-medium small">Tên năm học <span class="text-danger">*</span></label>
                            <input type="text" name="ten_nam_hoc" class="form-control form-control-sm" placeholder="VD: 2026 - 2027" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Ngày bắt đầu <span class="text-danger">*</span></label>
                            <input type="date" name="ngay_bat_dau" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Ngày kết thúc <span class="text-danger">*</span></label>
                            <input type="date" name="ngay_ket_thuc" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Lưu Năm học</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL DANH SÁCH NĂM HỌC ================= -->
    <div class="modal fade" id="modalDanhSachNamHoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-white border-0 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Danh mục Năm học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #f8fafc;">
                                <tr class="text-muted small fw-bold text-uppercase">
                                    <th class="ps-4 py-2">MÃ NĂM HỌC</th>
                                    <th class="py-2">TÊN NĂM HỌC</th>
                                    <th class="py-2">BẮT ĐẦU</th>
                                    <th class="py-2">KẾT THÚC</th>
                                    <th class="py-2">SỐ HỌC KỲ</th>
                                    <th class="text-center pe-4 py-2">XÓA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($namHocs as $nh)
                                    <tr>
                                        <td class="ps-4 fw-semibold" style="color: #1d4ed8;">{{ $nh->ma_nam_hoc }}</td>
                                        <td class="fw-medium">{{ $nh->ten_nam_hoc }}</td>
                                        <td class="text-secondary">{{ \Carbon\Carbon::parse($nh->ngay_bat_dau)->format('d/m/Y') }}</td>
                                        <td class="text-secondary">{{ \Carbon\Carbon::parse($nh->ngay_ket_thuc)->format('d/m/Y') }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ $nh->hoc_kys_count }} HK</span></td>
                                        <td class="text-center pe-4">
                                            <form action="{{ route('admin.nam-hoc.destroy', $nh->ma_nam_hoc) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa năm học {{ $nh->ten_nam_hoc }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-1"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3 text-muted">Chưa có dữ liệu năm học.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL THÊM HỌC KỲ ================= -->
    <div class="modal fade" id="modalThemHocKy" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.hoc-ky.store') }}" method="POST" class="modal-content bg-white border-0 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Thêm Học kỳ mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-medium small">Mã học kỳ <span class="text-danger">*</span></label>
                            <input type="text" name="ma_hoc_ky" class="form-control form-control-sm"
                                style="text-transform: uppercase;"
                                value="HK"
                                placeholder="VD: HK2_2627"
                                onblur="this.value = 'HK' + this.value.replace(/^hk/i, '').toUpperCase().replace(/[^0-9_]/g, '').slice(0, 6)"
                                maxlength="8" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-medium small">Thuộc Năm học <span class="text-danger">*</span></label>
                            <select name="ma_nam_hoc" class="form-select form-select-sm" required>
                                <option value="">-- Chọn Năm học --</option>
                                @foreach($namHocs as $nh)
                                    <option value="{{ $nh->ma_nam_hoc }}">{{ $nh->ten_nam_hoc }} ({{ $nh->ma_nam_hoc }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Tên học kỳ <span class="text-danger">*</span></label>
                        <select name="ten_hoc_ky" class="form-select form-select-sm">
                            <option value="Học kỳ 1">Học kỳ 1</option>
                            <option value="Học kỳ 2">Học kỳ 2</option>
                            <option value="Học kỳ Hè">Học kỳ Hè</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Thời gian bắt đầu <span class="text-danger">*</span></label>
                            <input type="date" name="ngay_bat_dau" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Thời gian kết thúc <span class="text-danger">*</span></label>
                            <input type="date" name="ngay_ket_thuc" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Lưu Học kỳ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA HỌC KỲ ================= -->
    @foreach($hocKys as $hk)
        <div class="modal fade" id="modalSuaHocKy{{ $hk->ma_hoc_ky }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.hoc-ky.update', $hk->ma_hoc_ky) }}" method="POST" class="modal-content bg-white border-0 shadow">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Cập nhật thông tin Học kỳ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-medium small">Mã học kỳ</label>
                                <input type="text" class="form-control form-control-sm bg-light" value="{{ $hk->ma_hoc_ky }}" readonly>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-medium small">Thuộc Năm học</label>
                                <select name="ma_nam_hoc" class="form-select form-select-sm" required>
                                    @foreach($namHocs as $nh)
                                        <option value="{{ $nh->ma_nam_hoc }}" {{ $hk->ma_nam_hoc == $nh->ma_nam_hoc ? 'selected' : '' }}>
                                            {{ $nh->ten_nam_hoc }} ({{ $nh->ma_nam_hoc }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Tên học kỳ</label>
                            <select name="ten_hoc_ky" class="form-select form-select-sm">
                                <option value="Học kỳ 1" {{ $hk->ten_hoc_ky == 'Học kỳ 1' ? 'selected' : '' }}>Học kỳ 1</option>
                                <option value="Học kỳ 2" {{ $hk->ten_hoc_ky == 'Học kỳ 2' ? 'selected' : '' }}>Học kỳ 2</option>
                                <option value="Học kỳ Hè" {{ $hk->ten_hoc_ky == 'Học kỳ Hè' ? 'selected' : '' }}>Học kỳ Hè</option>
                            </select>
                        </div>
                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Thời gian bắt đầu <span class="text-danger">*</span></label>
                                <input type="date" name="ngay_bat_dau" class="form-control form-control-sm" value="{{ $hk->ngay_bat_dau }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Thời gian kết thúc <span class="text-danger">*</span></label>
                                <input type="date" name="ngay_ket_thuc" class="form-control form-control-sm" value="{{ $hk->ngay_ket_thuc }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- ================= MODAL THÊM KHÓA HỌC (NIÊN KHÓA) ================= -->
    <div class="modal fade" id="modalThemKhoaHoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.khoa-hoc.store') }}" method="POST" class="modal-content bg-white border-0 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Thêm Khóa học (Niên khóa)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Năm nhập học <span class="text-danger">*</span></label>
                            <input type="number" id="add_nam_nhap_hoc" name="nam_nhap_hoc" class="form-control form-control-sm"
                                placeholder="VD: 2025" min="2000" max="2099"
                                oninput="tuDongDienKhoaHoc(this.value)" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Mã khóa học (Tự động) <span class="text-danger">*</span></label>
                            <input type="text" id="add_ma_khoa_hoc" name="ma_khoa_hoc" class="form-control form-control-sm bg-light fw-bold text-primary"
                                placeholder="VD: K25" readonly required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium small">Tên khóa học / Niên khóa (Tự động) <span class="text-danger">*</span></label>
                        <input type="text" id="add_ten_khoa_hoc" name="ten_khoa_hoc" class="form-control form-control-sm"
                            placeholder="VD: Khóa 25 - Niên khóa 2025 - 2029" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Lưu Khóa học</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA KHÓA HỌC (NIÊN KHÓA) ================= -->
    @foreach($khoaHocs as $kh)
        <div class="modal fade" id="modalSuaKhoaHoc{{ $kh->ma_khoa_hoc }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.khoa-hoc.update', $kh->ma_khoa_hoc) }}" method="POST" class="modal-content bg-white border-0 shadow">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Cập nhật Khóa học</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-medium small">Mã khóa học</label>
                                <input type="text" class="form-control form-control-sm bg-light" value="{{ $kh->ma_khoa_hoc }}" readonly>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-medium small">Năm nhập học <span class="text-danger">*</span></label>
                                <input type="number" name="nam_nhap_hoc" class="form-control form-control-sm" value="{{ $kh->nam_nhap_hoc }}" min="2000" max="2099" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-medium small">Tên khóa học <span class="text-danger">*</span></label>
                            <input type="text" name="ten_khoa_hoc" class="form-control form-control-sm" value="{{ $kh->ten_khoa_hoc }}" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        function tuDongDienKhoaHoc(namStr) {
            const inputMa = document.getElementById('add_ma_khoa_hoc');
            const inputTen = document.getElementById('add_ten_khoa_hoc');
            const nam = parseInt(namStr, 10);

            if (namStr.length === 4 && nam >= 2000 && nam <= 2099) {
                const haiSoCuoi = namStr.slice(-2);
                const namRaTruong = nam + 4;

                inputMa.value = 'K' + haiSoCuoi;
                inputTen.value = `Khóa ${haiSoCuoi} - Niên khóa ${nam} - ${namRaTruong}`;
            } else {
                inputMa.value = '';
                inputTen.value = '';
            }
        }
    </script>
@endsection