@extends('layouts.student')

@section('title', 'Thời khóa biểu - STU Student')

@section('content')
    <!-- Tiêu đề & Bộ lọc Học kỳ -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Thời khóa biểu theo kỳ</h1>
            <p class="text-muted small mb-0">
                Sinh viên: <strong>{{ $sinhVien->ho_ten }}</strong> ({{ $sinhVien->ma_sinh_vien }})
                @if($hocKyDangXem)
                    | Đang xem: <strong class="text-primary">{{ $hocKyDangXem->ten_hoc_ky }} ({{ $hocKyDangXem->namHoc->ten_nam_hoc ?? $hocKyDangXem->ma_nam_hoc }})</strong>
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('student.thoi-khoa-bieu') }}" class="d-flex align-items-center gap-2">
            <select name="ma_hoc_ky" class="form-select form-select-sm" style="min-width: 260px;" onchange="this.form.submit()">
                @foreach($hocKys as $hk)
                    <option value="{{ $hk->ma_hoc_ky }}" {{ $maHocKyChon == $hk->ma_hoc_ky ? 'selected' : '' }}>
                        {{ $hk->ten_hoc_ky }} ({{ $hk->namHoc->ten_nam_hoc ?? $hk->ma_nam_hoc }})
                        {{ $hk->is_current ? ' - Hiện hành' : '' }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- BẢNG THỜI KHÓA BIỂU THEO KỲ -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Thời khóa biểu theo kỳ</span>
            <span class="badge bg-primary-subtle text-primary">{{ $dsDangKy->count() }} môn học</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="bg-light text-muted text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">STT</th>
                        <th>Mã LHP</th>
                        <th>Tên môn học</th>
                        <th class="text-center">Số TC</th>
                        <th>Giảng viên</th>
                        <th>Thứ</th>
                        <th class="pe-4">Ca học</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dsDangKy as $idx => $dk)
                        <tr>
                            <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                            <td class="fw-semibold text-primary">{{ $dk->ma_lop_hoc_phan }}</td>
                            <td class="fw-medium text-dark">{{ $dk->lopHocPhan->monHoc->ten_mon_hoc ?? '' }}</td>
                            <td class="text-center fw-bold">{{ $dk->lopHocPhan->monHoc->so_tin_chi ?? 0 }}</td>
                            <td>{{ $dk->lopHocPhan->giangVien->ho_ten ?? 'Chưa phân công' }}</td>
                            <td>{{ $dk->lopHocPhan->thu ?? '' }}</td>
                            <td class="pe-4">
                                <span class="badge bg-info-subtle text-info-emphasis border">{{ $dk->lopHocPhan->ca_hoc ?? 'Ca 1' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Bạn chưa đăng ký học phần nào trong học kỳ này.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection