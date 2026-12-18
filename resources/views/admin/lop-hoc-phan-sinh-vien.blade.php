@extends('layouts.admin')

@section('title', 'Danh sách Sinh viên Lớp học phần - STU Admin')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small">{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <!-- Tiêu đề & Nút quay lại -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h1 class="h4 fw-bold text-dark mb-0">Danh sách Sinh viên Lớp học phần</h1>
                <span class="badge bg-primary-subtle text-primary border">{{ $lhp->ma_lop_hoc_phan }}</span>
            </div>
            <p class="text-muted small mb-0">
                Môn: <strong class="text-dark">{{ $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc }}</strong> |
                Giảng viên: <strong class="text-dark">{{ $lhp->giangVien->ho_ten ?? $lhp->ma_giang_vien }}</strong> |
                Lịch: <strong class="text-dark">{{ $lhp->thu }} ({{ $lhp->ca_hoc }})</strong> |
                Sĩ số: <strong class="text-primary">{{ $lhp->si_so_hien_tai }}/{{ $lhp->si_so_toi_da }}</strong>
            </p>
        </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.lop-hoc-phan.xuat-diem-danh', $lhp->ma_lop_hoc_phan) }}"
        class="btn btn-success btn-sm px-3 py-2 fw-medium">
            <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel điểm danh
        </a>
        <a href="{{ route('admin.lop-hoc-phan.index') }}"
        class="btn btn-outline-secondary btn-sm px-3 py-2 fw-medium bg-white">
            Quay lại danh sách lớp
        </a>
    </div>
    </div>

    <!-- Form thêm sinh viên vào lớp (Chỉ hiện khi lớp chưa có điểm và còn chỗ trống) -->
    @if($lopDaCoDiem)
        <div class="alert alert-warning small mb-4">
            Lớp học phần này đã có dữ liệu điểm số nên đã khóa chức năng thêm và xóa sinh viên.
        </div>
    @elseif($lhp->si_so_hien_tai >= $lhp->si_so_toi_da)
        <div class="alert alert-info small mb-4">
            Lớp học phần đã đạt sĩ số tối đa ({{ $lhp->si_so_toi_da }} sinh viên).
        </div>
    @else
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-body p-3">
                <form action="{{ route('admin.lop-hoc-phan.them-sinh-vien', $lhp->ma_lop_hoc_phan) }}" method="POST" class="row g-2 align-items-center">
                    @csrf
                    <div class="col-md-9">
                        <input type="text" name="ma_sinh_vien" list="dsSinhVienGoiY" class="form-control form-control-sm"
                               placeholder="Nhập mã sinh viên hoặc gõ tên để tìm ({{ $dsSinhVienCoTheThem->count() }} SV đủ điều kiện)..."
                               autocomplete="off" required>
                        <datalist id="dsSinhVienGoiY">
                            @foreach($dsSinhVienCoTheThem as $sv)
                                <option value="{{ $sv->ma_sinh_vien }}">
                                    {{ $sv->ho_ten }} - Lớp {{ $sv->lopSinhHoat->ten_lop ?? $sv->ma_lop_sinh_hoat }} (Khóa {{ $sv->lopSinhHoat->ma_khoa_hoc ?? '' }})
                                </option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm text-white w-100 fw-medium" style="background-color: #1e40af;">
                            Thêm vào lớp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Bảng danh sách sinh viên đã đăng ký -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">STT</th>
                        <th class="py-3">MÃ SINH VIÊN</th>
                        <th class="py-3">HỌ VÀ TÊN</th>
                        <th class="py-3">LỚP SINH HOẠT</th>
                        <th class="py-3">THỜI GIAN ĐĂNG KÝ</th>
                        <th class="py-3 text-center">TRẠNG THÁI</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($dsDangKy as $index => $dk)
                        @php
                            $coDiem = in_array($dk->ma_sinh_vien, $dsMaSVCoDiem);
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-semibold" style="color: #1d4ed8;">{{ $dk->ma_sinh_vien }}</td>
                            <td class="fw-medium text-dark">{{ $dk->sinhVien->ho_ten ?? 'Không rõ' }}</td>
                            <td class="small text-secondary">
                                {{ $dk->sinhVien->lopSinhHoat->ten_lop ?? ($dk->sinhVien->ma_lop_sinh_hoat ?? '-') }}
                            </td>
                            <td class="small text-muted">
                                {{ $dk->thoi_gian_dang_ky ? \Carbon\Carbon::parse($dk->thoi_gian_dang_ky)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-center">
                                @if($coDiem)
                                    <span class="badge bg-success-subtle text-success-emphasis border">Đã có điểm</span>
                                @else
                                    <span class="badge bg-light text-dark border">{{ $dk->trang_thai ?? 'Đã đăng ký' }}</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                @if(!$lopDaCoDiem && !$coDiem)
                                    <form action="{{ route('admin.lop-hoc-phan.xoa-sinh-vien', [$lhp->ma_lop_hoc_phan, $dk->ma_dang_ky]) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Xác nhận xóa sinh viên {{ $dk->sinhVien->ho_ten ?? $dk->ma_sinh_vien }} khỏi lớp?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-1 text-decoration-none small">Xóa</button>
                                    </form>
                                @else
                                    <span class="text-muted small fst-italic">Đã khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Chưa có sinh viên nào trong lớp học phần này.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection