@extends('layouts.student')

@section('title', 'Đăng ký học phần - STU Student')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Thông tin Sinh viên & Học kỳ hiện hành -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h5 fw-bold text-dark mb-1">Đăng ký học phần trực tuyến</h1>
               
            </div>

            @if($hkHienHanh)
                <div class="text-end">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 fw-semibold">
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $hkHienHanh->ten_hoc_ky }} ({{ $hkHienHanh->namHoc->ten_nam_hoc ?? $hkHienHanh->ma_nam_hoc }})
                    </span>
                </div>
            @endif
        </div>
    </div>

    @if(!$hkHienHanh)
        <div class="alert alert-warning small">Hệ thống hiện chưa kích hoạt Học kỳ hiện hành.</div>
    @elseif($quaHanDaoTao)
        <div class="alert alert-danger small">
            Tài khoản của bạn đã vượt quá thời gian đào tạo tối đa (6 năm), cổng đăng ký học phần đã bị khóa.
        </div>
    @else
        <!-- THANH LỌC KHÓA HỌC, MÃ MÔN & TÊN MÔN -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 10px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('student.dang-ky.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">
                        Lọc theo Khóa học
                        </label>
                        <select name="ma_khoa_hoc" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($dsKhoaHocLoc as $kh)
                                <option value="{{ $kh->ma_khoa_hoc }}" {{ $maKhoaHocChon == $kh->ma_khoa_hoc ? 'selected' : '' }}>
                                    {{ $kh->ten_khoa_hoc }} 
                                    {{ $kh->ma_khoa_hoc == $maKhoaHocSV ? '- Khóa của bạn' : '- Khóa sau (Học lại)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted mb-1">
                            Tìm theo Mã môn hoặc Tên môn học
                        </label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm"
                               placeholder="Nhập mã môn (VD: LTW123) hoặc tên môn học...">
                    </div>

                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-funnel me-1"></i>Lọc
                        </button>
                        @if($dangXemKhoaKhac || request('keyword'))
                            <a href="{{ route('student.dang-ky.index') }}" class="btn btn-sm btn-outline-secondary" title="Về khóa của bạn">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- PHẦN 1: DANH SÁCH LỚP HỌC PHẦN ĐANG MỞ -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0 text-dark">
                    
                    Danh sách Lớp học phần mở đăng ký
                    <span class="badge bg-primary-subtle text-primary ms-1">Khóa {{ $maKhoaHocChon }}</span>
                </h6>
                
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="bg-light text-muted text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 py-3">Mã LHP</th>
                            <th>Môn học</th>
                            <th class="text-center">Số TC</th>
                            <th>Khóa lớp</th>
                            <th>Giảng viên</th>
                            <th>Lịch học</th>
                            <th class="text-center">Sĩ số</th>
                            <th class="text-center pe-4">Đăng ký</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lopMoDangKy as $lhp)
                            @php
                                $namLop = (int) ($lhp->khoaHoc->nam_nhap_hoc ?? $namNhapHocSV);
                                $laLopHocLai = $namLop > $namNhapHocSV;
                                $soTCMon = (int) ($lhp->monHoc->so_tin_chi ?? 0);
                                $daDKMon = in_array($lhp->ma_mon_hoc, $dsMaMonDaDangKy);
                                $daDat = in_array($lhp->ma_mon_hoc, $dsMaMonDaDat);
                                $vuotTinChi = !$daDKMon && (($tongTinChiDaDK + $soTCMon) > $tinChiToiDa);
                                $trungLich = !$daDKMon && in_array($lhp->thu . '|' . $lhp->ca_hoc, $dsLichDaDangKy);
                                $dayLop = $lhp->si_so_hien_tai >= $lhp->si_so_toi_da;
                            @endphp
                            <tr>
                                <td class="ps-4 fw-semibold text-primary">{{ $lhp->ma_lop_hoc_phan }}</td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc }}</div>
                                    <span class="text-muted" style="font-size: 11px;">Mã môn: {{ $lhp->ma_mon_hoc }}</span>
                                    @if($laLopHocLai)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border ms-1">Lớp khóa sau (Học lại)</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold">{{ $soTCMon }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $lhp->ma_khoa_hoc }}</span></td>
                                <td>{{ $lhp->giangVien->ho_ten ?? $lhp->ma_giang_vien }}</td>
                                <td class="fw-medium">
                                    <div>{{ $lhp->thu }}</div>
                                    <span class="badge bg-info-subtle text-info-emphasis border">{{ $lhp->ca_hoc ?? 'Ca 1' }}</span>
                                </td>
                                <td class="text-center fw-semibold {{ $dayLop ? 'text-danger' : 'text-success' }}">
                                    {{ $lhp->si_so_hien_tai }}/{{ $lhp->si_so_toi_da }}
                                </td>
                                <td class="text-center pe-4">
                                    @if($daDKMon)
                                        <span class="badge bg-success-subtle text-success px-2 py-1">Đã đăng ký</span>
                                    @elseif($daDat)
                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1" title="Điểm tổng kết >= 4.0">Đã đạt môn</span>
                                    @elseif($dayLop)
                                        <span class="badge bg-danger-subtle text-danger px-2 py-1">Đã đầy lớp</span>
                                    @elseif($vuotTinChi)
                                        <span class="badge bg-danger-subtle text-danger px-2 py-1" title="Vượt tối đa {{ $tinChiToiDa }} tín chỉ/kỳ">Vượt quá {{ $tinChiToiDa }} TC</span>
                                    @elseif($trungLich)
                                        <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1" title="Trùng lịch {{ $lhp->thu }} - {{ $lhp->ca_hoc }}">Trùng lịch</span>
                                    @else
                                        <form action="{{ route('student.dang-ky.store', $lhp->ma_lop_hoc_phan) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm text-white px-3" style="background-color: #1e40af;">
                                                Đăng ký
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Hiện không có lớp học phần nào mở đăng ký cho khóa <strong>{{ $maKhoaHocChon }}</strong> khớp điều kiện tìm kiếm.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PHẦN 2: DANH SÁCH HỌC PHẦN ĐÃ ĐĂNG KÝ TRONG KỲ -->
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">
                    Học phần đã đăng ký trong học kỳ này
                </h6>
                <span class="badge {{ $tongTinChiDaDK >= $tinChiToiDa ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} px-3 py-2 fw-bold">
                    Tổng tín chỉ đã đăng ký: {{ $tongTinChiDaDK }} / {{ $tinChiToiDa }} TC
                </span>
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
                            <th>Lịch học</th>
                            <th>Thời gian ĐK</th>
                            <th class="text-center pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dsDaDangKy as $idx => $dk)
                            <tr>
                                <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                <td class="fw-semibold text-primary">{{ $dk->ma_lop_hoc_phan }}</td>
                                <td class="fw-medium text-dark">{{ $dk->lopHocPhan->monHoc->ten_mon_hoc ?? '' }}</td>
                                <td class="text-center fw-bold">{{ $dk->lopHocPhan->monHoc->so_tin_chi ?? 0 }}</td>
                                <td>{{ $dk->lopHocPhan->giangVien->ho_ten ?? '' }}</td>
                                <td>
                                    <div class="fw-medium">{{ $dk->lopHocPhan->thu ?? '' }}</div>
                                    <span class="badge bg-info-subtle text-info-emphasis border">{{ $dk->lopHocPhan->ca_hoc ?? 'Ca 1' }}</span>
                                </td>
                                <td class="text-muted">{{ \Carbon\Carbon::parse($dk->thoi_gian_dang_ky)->format('d/m/Y H:i') }}</td>
                                <td class="text-center pe-4">
                                    @if($dk->lopHocPhan && $dk->lopHocPhan->trang_thai_dang_ky)
                                                                    <td class="text-center pe-4">
                                    @if($dk->lopHocPhan && $dk->lopHocPhan->trang_thai_dang_ky)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger px-2 py-1"
                                                onclick="moModalHuyDK('{{ route('student.dang-ky.destroy', $dk->ma_dang_ky) }}', '{{ $dk->lopHocPhan->monHoc->ten_mon_hoc ?? '' }}', '{{ $dk->ma_lop_hoc_phan }}')">
                                            <i class="bi bi-x-circle me-1"></i>Hủy ĐK
                                        </button>
                                    @else
                                        <span class="badge bg-light text-muted border">Đã khóa sổ</span>
                                    @endif
                                </td>
                                    @else
                                        <span class="badge bg-light text-muted border">Đã khóa sổ</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Bạn chưa đăng ký lớp học phần nào trong học kỳ này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Modal Xác nhận Hủy Đăng ký -->
    <div class="modal fade" id="modalHuyDangKy" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <form id="formHuyDangKy" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                @method('DELETE')
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Xác nhận hủy học phần
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small text-secondary pt-2">
                    Bạn có chắc chắn muốn hủy đăng ký môn <strong id="tenMonHuy" class="text-dark"></strong> (<span id="maLHPHuy" class="text-primary fw-semibold"></span>)?
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3">Đồng ý hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function moModalHuyDK(url, tenMon, maLHP) {
            document.getElementById('formHuyDangKy').action = url;
            document.getElementById('tenMonHuy').textContent = tenMon;
            document.getElementById('maLHPHuy').textContent = maLHP;
            new bootstrap.Modal(document.getElementById('modalHuyDangKy')).show();
        }
    </script>

    @endif
@endsection