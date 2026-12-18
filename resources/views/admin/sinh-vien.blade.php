@extends('layouts.admin')

@section('title', 'Quản lý Sinh viên - STU Admin')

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
                Quản lý Sinh viên
                <span class="badge bg-primary-subtle text-primary fs-6 ms-2">{{ $sinhViens->total() }} sinh viên</span>
            </h1>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemSV">
            <i class="bi bi-plus-lg me-1"></i> Thêm sinh viên mới
        </button>
    </div>

    <!-- Form Tìm kiếm & Lọc theo Khoa -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.sinh-vien.index') }}" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm theo MSSV, họ tên...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="ma_khoa" class="form-select form-select-sm text-secondary" onchange="this.form.submit()">
                        <option value="">Tất cả Khoa đào tạo</option>
                        @foreach($khoas as $khoa)
                            <option value="{{ $khoa->ma_khoa }}" {{ request('ma_khoa') == $khoa->ma_khoa ? 'selected' : '' }}>{{ $khoa->ten_khoa }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.sinh-vien.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng Danh sách Sinh viên -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">STT</th>
                        <th class="py-3">MSSV</th>
                        <th class="py-3">HỌ TÊN</th>
                        <th class="py-3">GIỚI TÍNH</th>
                        <th class="py-3">NGÀY SINH</th>
                        <th class="py-3">SỐ ĐIỆN THOẠI</th>
                        <th class="py-3">KHOA</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sinhViens as $index => $sv)
                        <tr>
                            <td class="ps-4 text-muted">{{ $sinhViens->firstItem() + $index }}</td>
                            <td class="fw-semibold text-primary">{{ $sv->ma_sinh_vien }}</td>
                            <td class="fw-medium text-dark">{{ $sv->ho_ten }}</td>
                            <td>
                                <span class="badge {{ $sv->gioi_tinh == 'Nam' ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }}">
                                    {{ $sv->gioi_tinh ?? 'Chưa rõ' }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $sv->ngay_sinh ? \Carbon\Carbon::parse($sv->ngay_sinh)->format('d/m/Y') : '' }}</td>
                            <td class="text-secondary">{{ $sv->so_dien_thoai ?? '---' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $sv->khoa->ten_khoa ?? $sv->lopSinhHoat?->khoa?->ten_khoa ?? 'Chưa có khoa' }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaSV{{ $sv->ma_sinh_vien }}" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.sinh-vien.destroy', $sv->ma_sinh_vien) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa sinh viên {{ $sv->ho_ten }}?')">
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
                            <td colspan="8" class="text-center py-4 text-muted">Chưa có dữ liệu sinh viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 px-4">
            {{ $sinhViens->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- ================= MODAL THÊM SINH VIÊN ================= -->
    <div class="modal fade" id="modalThemSV" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.sinh-vien.store') }}" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark">Thêm Sinh viên mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark">Khoa đào tạo *</label>
                        <select name="ma_khoa" class="form-select form-select-sm" required>
                            <option value="">-- Chọn Khoa đào tạo --</option>
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->ma_khoa }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">MSSV *</label>
                        <input type="text" name="ma_sinh_vien" class="form-control form-control-sm"
                            style="text-transform: uppercase;"
                            value="DH"
                            placeholder="VD: DH52200881"
                            pattern="^DH[0-9]{1,9}$"
                            maxlength="11"
                            oninput="this.value = 'DH' + this.value.replace(/^dh/i, '').replace(/[^0-9]/g, '').slice(0, 9)"
                            title="MSSV phải bắt đầu bằng chữ DH và theo sau tối đa 9 chữ số"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Giới tính</label>
                        <select name="gioi_tinh" class="form-select form-select-sm">
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Họ và tên *</label>
                        <input type="text" name="ho_ten" class="form-control form-control-sm chi-nhap-chu"
                            placeholder="VD: Nguyễn Xuân Khánh"
                            pattern="^[a-zA-ZÀ-ỹ\s]+$"
                            title="Họ tên chỉ được nhập chữ cái và khoảng trắng"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Số điện thoại *</label>
                        <input type="text" name="so_dien_thoai" class="form-control form-control-sm"
                            placeholder="VD: 0901234567"
                            pattern="^[0-9]{10}$"
                            maxlength="10"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                            title="Số điện thoại phải đủ 10 chữ số"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: #1e40af;">Lưu sinh viên</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA SINH VIÊN ================= -->
    @foreach($sinhViens as $sv)
        @php
            $khoaHienTai = $sv->ma_khoa ?? $sv->lopSinhHoat?->ma_khoa ?? '';
        @endphp
        <div class="modal fade" id="modalSuaSV{{ $sv->ma_sinh_vien }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.sinh-vien.update', $sv->ma_sinh_vien) }}" method="POST" class="modal-content bg-white shadow border-0">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold text-dark">Cập nhật Sinh viên</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-dark">Khoa đào tạo *</label>
                            <select name="ma_khoa" class="form-select form-select-sm" required>
                                <option value="">-- Chọn Khoa đào tạo --</option>
                                @foreach($khoas as $khoa)
                                    <option value="{{ $khoa->ma_khoa }}" {{ $khoaHienTai == $khoa->ma_khoa ? 'selected' : '' }}>
                                        {{ $khoa->ten_khoa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">MSSV</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ $sv->ma_sinh_vien }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Giới tính</label>
                            <select name="gioi_tinh" class="form-select form-select-sm">
                                <option value="Nam" {{ $sv->gioi_tinh == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ $sv->gioi_tinh == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">Họ và tên *</label>
                            <input type="text" name="ho_ten" class="form-control form-control-sm chi-nhap-chu"
                                value="{{ $sv->ho_ten }}"
                                pattern="^[a-zA-ZÀ-ỹ\s]+$"
                                title="Họ tên chỉ được nhập chữ cái và khoảng trắng"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Số điện thoại *</label>
                            <input type="text" name="so_dien_thoai" class="form-control form-control-sm"
                                value="{{ $sv->so_dien_thoai }}"
                                placeholder="VD: 0901234567"
                                pattern="^[0-9]{10}$"
                                maxlength="10"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                title="Số điện thoại phải đủ 10 chữ số"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Ngày sinh</label>
                            <input type="date" name="ngay_sinh" class="form-control form-control-sm" value="{{ $sv->ngay_sinh }}">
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