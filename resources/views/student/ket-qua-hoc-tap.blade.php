@extends('layouts.student')

@section('title', 'Kết quả học tập - Cổng Sinh viên STU')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Kết quả học tập & Bảng điểm</h1>
            <p class="text-muted small mb-0">
                Sinh viên: <strong>{{ $sinhVien->ho_ten }}</strong> ({{ $sinhVien->ma_sinh_vien }}) |
                Lớp: <strong>{{ $sinhVien->ma_lop }}</strong>
            </p>
        </div>

        <form method="GET" action="{{ route('student.ket-qua-hoc-tap') }}" class="d-flex align-items-center gap-2">
            <select name="ma_hoc_ky" class="form-select form-select-sm" style="min-width: 240px;" onchange="this.form.submit()">
                <option value="">-- Tất cả học kỳ --</option>
                @foreach($hocKys as $hk)
                    <option value="{{ $hk->ma_hoc_ky }}" {{ $maHocKyChon == $hk->ma_hoc_ky ? 'selected' : '' }}>
                        {{ $hk->ten_hoc_ky }} ({{ $hk->namHoc->ten_nam_hoc ?? $hk->ma_nam_hoc }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    

    @forelse($ketQuaTheoKy as $tenHocKy => $dsMonTrongKy)
        @php
            $monCoDiemKy = $dsMonTrongKy->filter(fn($m) => $m->diem_tong_ket !== null);
            $tcKy = $monCoDiemKy->sum('so_tin_chi');
            $tbKy10 = $tcKy > 0 ? round($monCoDiemKy->sum(fn($m) => $m->diem_tong_ket * $m->so_tin_chi) / $tcKy, 2) : null;
        @endphp

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <span class="fw-bold text-dark">{{ $tenHocKy }}</span>
                <div class="small text-muted">
                    @if($tbKy10 !== null)
                        Điểm TB học kỳ: <strong class="text-primary">{{ number_format($tbKy10, 2) }}</strong>
                    @else
                        Chưa có điểm tổng kết học kỳ
                    @endif
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-muted small fw-bold text-uppercase">
                            <th class="ps-4 py-3" style="width: 6%;">STT</th>
                            <th class="py-3" style="width: 14%;">MÃ MÔN</th>
                            <th class="py-3" style="width: 34%;">TÊN MÔN HỌC</th>
                            <th class="py-3 text-center" style="width: 9%;">Đ.QT</th>
                            <th class="py-3 text-center" style="width: 9%;">Đ.GK</th>
                            <th class="py-3 text-center" style="width: 9%;">Đ.CK</th>
                            <th class="py-3 text-center" style="width: 9%;">TỔNG KẾT</th>
                            <th class="text-center pe-4 py-3" style="width: 10%;">KẾT QUẢ</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @foreach($dsMonTrongKy as $idx => $mon)
                            <tr>
                                <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                <td class="fw-semibold text-primary">{{ $mon->ma_mon_hoc }}</td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $mon->ten_mon_hoc }}</div>
                                    <small class="text-muted">{{ $mon->ma_lop_hp }}</small>
                                </td>
                                <td class="text-center">{{ $mon->diem_qua_trinh !== null ? number_format($mon->diem_qua_trinh, 1) : '--' }}</td>
                                <td class="text-center">{{ $mon->diem_giua_ky !== null ? number_format($mon->diem_giua_ky, 1) : '--' }}</td>
                                <td class="text-center">{{ $mon->diem_cuoi_ky !== null ? number_format($mon->diem_cuoi_ky, 1) : '--' }}</td>
                                <td class="text-center fw-bold {{ $mon->diem_tong_ket === null ? 'text-muted' : ($mon->dat ? 'text-success' : 'text-danger') }}">
                                    {{ $mon->diem_tong_ket !== null ? number_format($mon->diem_tong_ket, 1) : '--' }}
                                </td>
                                <td class="text-center pe-4">
                                    @if($mon->dat === null)
                                        <span class="badge bg-light text-secondary border">Chưa có điểm</span>
                                    @elseif($mon->dat)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Đạt</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rớt</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-body py-5 text-center text-muted small">
                Bạn chưa đăng ký học phần nào hoặc chưa có dữ liệu điểm số trong học kỳ này.
            </div>
        </div>
    @endforelse
@endsection