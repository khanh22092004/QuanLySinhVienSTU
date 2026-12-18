@extends('layouts.admin')

@section('title', 'Quản lý Giảng viên - STU Admin')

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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1 text-dark">
                Quản lý Giảng viên 
                <span class="badge bg-primary-subtle text-primary fs-6 ms-2">{{ $giangViens->total() }} giảng viên</span>
            </h1>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemGV">
            <i class="bi bi-plus-lg me-1"></i> Thêm giảng viên mới
        </button>
    </div>

    <!-- Tìm kiếm & Lọc -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.giang-vien.index') }}" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm theo mã GV, họ tên...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="ma_khoa" class="form-select form-select-sm text-secondary" onchange="this.form.submit()">
                        <option value="">Tất cả các Khoa</option>
                        @foreach($khoas as $khoa)
                            <option value="{{ $khoa->ma_khoa }}" {{ request('ma_khoa') == $khoa->ma_khoa ? 'selected' : '' }}>{{ $khoa->ten_khoa }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.giang-vien.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng Danh sách Giảng viên -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">STT</th>
                        <th class="py-3">MÃ GV</th>
                        <th class="py-3">HỌ TÊN</th>
                        <th class="py-3">HỌC VỊ</th>
                        <th class="py-3">EMAIL</th>
                        <th class="py-3">SỐ ĐIỆN THOẠI</th>
                        <th class="py-3">KHOA</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($giangViens as $index => $gv)
                        <tr>
                            <td class="ps-4 text-muted">{{ $giangViens->firstItem() + $index }}</td>
                            <td class="fw-semibold text-primary">{{ $gv->ma_giang_vien }}</td>
                            <td class="fw-medium text-dark">{{ $gv->ho_ten }}</td>
                            <td>
                                <span class="badge {{ $gv->hoc_vi == 'Tiến sĩ' ? 'bg-info-subtle text-info' : 'bg-primary-subtle text-primary' }}">
                                    {{ $gv->hoc_vi }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $gv->email }}</td>
                            <td class="text-secondary">{{ $gv->so_dien_thoai }}</td>
                            <td class="text-dark">{{ $gv->khoa->ten_khoa ?? $gv->ma_khoa }}</td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaGV{{ $gv->ma_giang_vien }}" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.giang-vien.destroy', $gv->ma_giang_vien) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa giảng viên {{ $gv->ho_ten }}?')">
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
                            <td colspan="8" class="text-center py-4 text-muted">Chưa có dữ liệu giảng viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 px-4">
            {{ $giangViens->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- Modal Thêm Giảng viên -->
    <div class="modal fade" id="modalThemGV" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.giang-vien.store') }}" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark">Thêm Giảng viên mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Mã giảng viên *</label>
                        <input type="text" name="ma_giang_vien" class="form-control form-control-sm" 
                            value="GV" 
                            placeholder="VD: GV0102" 
                            pattern="^GV[0-9]{1,4}$" 
                            maxlength="6" 
                            oninput="this.value = 'GV' + this.value.replace(/^gv/i, '').replace(/[^0-9]/g, '').slice(0, 4)"
                            title="Mã giảng viên phải bắt đầu bằng GV và theo sau tối đa 4 chữ số" 
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Học vị *</label>
                        <select name="hoc_vi" class="form-select form-select-sm" required>
                            <option value="Thạc sĩ">Thạc sĩ</option>
                            <option value="Tiến sĩ">Tiến sĩ</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Họ và tên *</label>
                        <input type="text" name="ho_ten" class="form-control form-control-sm chi-nhap-chu" 
                            placeholder="VD: Hà Anh Vũ" 
                            pattern="^[a-zA-ZÀ-ỹ\s]+$" 
                            title="Họ tên chỉ được nhập chữ cái và khoảng trắng" 
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Email *</label>
                        <input type="email" name="email" class="form-control form-control-sm" 
                            placeholder="VD: vu.ha@stu.edu.vn" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Số điện thoại *</label>
                        <input type="text" name="so_dien_thoai" class="form-control form-control-sm" 
                            placeholder="VD: 0901234567" 
                            pattern="^[0-9]{10}$" 
                            maxlength="10" 
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                            title="Số điện thoại chỉ được nhập số và phải đủ 10 chữ số" 
                            required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Khoa công tác *</label>
                        <select name="ma_khoa" class="form-select form-select-sm" required>
                            <option value="">-- Chọn Khoa --</option>
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->ma_khoa }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: #1e40af;">Lưu giảng viên</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Sửa Giảng viên (Đặt ngoài bảng) -->
    @foreach($giangViens as $gv)
        <div class="modal fade" id="modalSuaGV{{ $gv->ma_giang_vien }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.giang-vien.update', $gv->ma_giang_vien) }}" method="POST" class="modal-content bg-white shadow border-0">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold text-dark">Cập nhật Giảng viên</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Mã giảng viên</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ $gv->ma_giang_vien }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Học vị *</label>
                            <select name="hoc_vi" class="form-select form-select-sm" required>
                                <option value="Thạc sĩ" {{ $gv->hoc_vi == 'Thạc sĩ' ? 'selected' : '' }}>Thạc sĩ</option>
                                <option value="Tiến sĩ" {{ $gv->hoc_vi == 'Tiến sĩ' ? 'selected' : '' }}>Tiến sĩ</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Họ và tên *</label>
                            <input type="text" name="ho_ten" class="form-control form-control-sm chi-nhap-chu" 
                                value="{{ $gv->ho_ten }}" 
                                pattern="^[a-zA-ZÀ-ỹ\s]+$" 
                                title="Họ tên chỉ được nhập chữ cái và khoảng trắng" 
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Email *</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ $gv->email }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Số điện thoại *</label>
                            <input type="text" name="so_dien_thoai" class="form-control form-control-sm" 
                                value="{{ $gv->so_dien_thoai }}" 
                                pattern="^[0-9]{10}$" 
                                maxlength="10" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                title="Số điện thoại chỉ được nhập số và phải đủ 10 chữ số" 
                                required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Khoa công tác *</label>
                            <select name="ma_khoa" class="form-select form-select-sm" required>
                                @foreach($khoas as $khoa)
                                    <option value="{{ $khoa->ma_khoa }}" {{ $gv->ma_khoa == $khoa->ma_khoa ? 'selected' : '' }}>{{ $khoa->ten_khoa }}</option>
                                @endforeach
                            </select>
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