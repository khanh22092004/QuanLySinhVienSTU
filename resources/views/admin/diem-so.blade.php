@extends('layouts.admin')

@section('title', 'Quản lý Điểm số - STU Admin')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small">{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1 text-dark">Quản lý Điểm số Sinh viên</h1>
        <p class="text-muted small mb-0">Tra cứu và nhập điểm theo Học kỳ, Khoa, Môn học và Mã lớp học phần</p>
    </div>

    <!-- Thanh lọc & Tìm kiếm theo mã lớp -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.diem-so.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="ma_hoc_ky" class="form-select form-select-sm" onchange="document.getElementById('selectKhoa').value=''; document.getElementById('selectMonHoc').value=''; this.form.submit();">
                        @foreach($hocKys as $hk)
                            <option value="{{ $hk->ma_hoc_ky }}" {{ $maHocKy == $hk->ma_hoc_ky ? 'selected' : '' }}>
                                {{ $hk->ten_hoc_ky }} ({{ $hk->namHoc->ten_nam_hoc ?? $hk->ma_nam_hoc }}) {{ $hk->is_current ? '★' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="ma_khoa" id="selectKhoa" class="form-select form-select-sm" onchange="document.getElementById('selectMonHoc').value=''; this.form.submit();">
                        <option value="">-- Tất cả Khoa đào tạo --</option>
                        @foreach($khoaDaoTaos as $k)
                            <option value="{{ $k->ma_khoa }}" {{ $maKhoaChon == $k->ma_khoa ? 'selected' : '' }}>{{ $k->ten_khoa }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="ma_mon_hoc" id="selectMonHoc" class="form-select form-select-sm" onchange="this.form.submit();">
                        <option value="">-- Tất cả Môn học --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" class="form-control border-start-0 ps-0" placeholder="Tìm theo mã lớp học phần...">
                    </div>
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100" style="background-color: #1e40af;">Lọc</button>
                </div>
            </form>
        </div>
    </div>

    @if($lhpDangChon)
        <!-- ==================== BẢNG ĐIỂM CỦA LỚP HỌC PHẦN ĐANG CHỌN ==================== -->
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <div>
                    <span class="fw-bold text-dark small">
                        Bảng điểm lớp học phần:
                        <span class="text-primary">{{ $lhpDangChon->ma_lop_hoc_phan }} - {{ $lhpDangChon->monHoc->ten_mon_hoc ?? '' }}</span>
                    </span>
                    <div class="text-muted small mt-1">
                        Giảng viên: <strong>{{ $lhpDangChon->giangVien->ho_ten ?? 'N/A' }}</strong> |
                        Trọng số: <strong>QT {{ $tsQT }}% - GK {{ $tsGK }}% - CK {{ $tsCK }}%</strong> |
                        Sĩ số: <strong>{{ $dsSinhVienDiem->count() }} sinh viên</strong>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('admin.diem-so.index', ['ma_hoc_ky' => $maHocKy, 'ma_khoa' => $maKhoaChon, 'ma_mon_hoc' => $maMonChon, 'keyword' => $keyword]) }}"
                       class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách lớp
                    </a>

                    @if($dsSinhVienDiem->isNotEmpty())
                        <input type="text" id="inputTimKiemSV" class="form-control form-control-sm" style="width: 200px;" placeholder="Tìm MSSV hoặc họ tên...">
                        @if($lhpDangChon->trang_thai_dang_ky)
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle py-2 px-3">
                                Đang mở đăng ký — Cần đóng ĐK để nhập điểm
                            </span>
                        @else
                            <button type="submit" form="formLuuTatCaDiem" class="btn btn-sm text-white fw-medium px-3" style="background-color: #1e40af;">
                                Lưu toàn bộ bảng điểm
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            <form action="{{ route('admin.diem-so.luu-tat-ca') }}" method="POST" id="formLuuTatCaDiem">
                @csrf
                <input type="hidden" name="ma_lop_hoc_phan" value="{{ $lhpDangChon->ma_lop_hoc_phan }}">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <tr class="text-muted small fw-bold text-uppercase">
                                <th class="ps-4 py-3" style="width: 6%;">STT</th>
                                <th class="py-3" style="width: 13%;">MSSV</th>
                                <th class="py-3" style="width: 24%;">HỌ VÀ TÊN</th>
                                <th class="py-3" style="width: 12%;">LỚP SH</th>
                                <th class="py-3 text-center" style="width: 11%;">Đ.QUÁ TRÌNH ({{ $tsQT }}%)</th>
                                <th class="py-3 text-center" style="width: 11%;">Đ.GIỮA KỲ ({{ $tsGK }}%)</th>
                                <th class="py-3 text-center" style="width: 11%;">Đ.CUỐI KỲ ({{ $tsCK }}%)</th>
                                <th class="py-3 text-center" style="width: 12%;">Đ.TỔNG KẾT</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($dsSinhVienDiem as $idx => $sv)
                                @php
                                    $tk = $sv->diem_tong_ket;
                                    $mauDiem = $tk === null ? 'text-muted' : ($tk >= 4.5 ? 'text-success' : 'text-danger');
                                @endphp
                                <tr class="dong-sinh-vien" data-search="{{ strtolower($sv->ma_sinh_vien . ' ' . $sv->ho_ten) }}">
                                    <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                    <td class="fw-semibold text-primary">{{ $sv->ma_sinh_vien }}</td>
                                    <td class="fw-medium text-dark">{{ $sv->ho_ten }}</td>
                                    <td class="text-secondary">{{ $sv->ma_lop }}</td>
                                    <td class="text-center">
                                        <input type="number" step="0.1" min="0" max="10" name="diem[{{ $sv->ma_sinh_vien }}][diem_qua_trinh]" value="{{ $sv->diem_qua_trinh }}" class="form-control form-control-sm text-center mx-auto diem-qt" style="width: 72px;">
                                    </td>
                                    <td class="text-center">
                                        <input type="number" step="0.1" min="0" max="10" name="diem[{{ $sv->ma_sinh_vien }}][diem_giua_ky]" value="{{ $sv->diem_giua_ky }}" class="form-control form-control-sm text-center mx-auto diem-gk" style="width: 72px;">
                                    </td>
                                    <td class="text-center">
                                        <input type="number" step="0.1" min="0" max="10" name="diem[{{ $sv->ma_sinh_vien }}][diem_cuoi_ky]" value="{{ $sv->diem_cuoi_ky }}" class="form-control form-control-sm text-center mx-auto diem-ck" style="width: 72px;">
                                    </td>
                                    <td class="text-center fw-bold o-tong-ket {{ $mauDiem }}">
                                        {{ $tk !== null ? number_format($tk, 1) : '--' }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center py-4 text-muted">Lớp học phần này chưa có sinh viên đăng ký.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    @else
        <!-- ==================== DANH SÁCH TẤT CẢ LỚP HỌC PHẦN (10 LỚP / TRANG) ==================== -->
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <span class="fw-bold text-dark small">
                    Danh sách Lớp học phần
                    <span class="badge bg-primary-subtle text-primary ms-2">{{ $dsLopPhanTrang->total() }} lớp</span>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-muted small fw-bold text-uppercase">
                            <th class="ps-4 py-3">STT</th>
                            <th class="py-3">MÃ LỚP HỌC PHẦN</th>
                            <th class="py-3">MÔN HỌC</th>
                            <th class="py-3">GIẢNG VIÊN</th>
                            <th class="py-3">LỊCH HỌC</th>
                            <th class="py-3 text-center">SĨ SỐ</th>
                            
                            <th class="text-center pe-4 py-3">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($dsLopPhanTrang as $idx => $lhp)
                            <tr>
                                <td class="ps-4 text-muted">{{ $dsLopPhanTrang->firstItem() + $idx }}</td>
                                <td class="fw-semibold text-primary">{{ $lhp->ma_lop_hoc_phan }}</td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc }}</div>
                                    <div class="small text-muted">{{ $lhp->ma_mon_hoc }} ({{ $lhp->monHoc->so_tin_chi ?? 0 }} TC)</div>
                                </td>
                                <td class="small text-dark">{{ $lhp->giangVien->ho_ten ?? 'Chưa phân công' }}</td>
                                <td class="small">
                                    {{ $lhp->thu }} -
                                    <span class="badge bg-info-subtle text-info-emphasis border">{{ $lhp->ca_hoc ?? 'Ca 1' }}</span>
                                </td>
                                <td class="text-center small fw-semibold">{{ $lhp->si_so_hien_tai }} / {{ $lhp->si_so_toi_da }}</td>
                                
                                <td class="text-center pe-4">
                                    <a href="{{ route('admin.diem-so.index', ['ma_hoc_ky' => $maHocKy, 'ma_khoa' => $maKhoaChon, 'ma_mon_hoc' => $maMonChon, 'keyword' => $keyword, 'ma_lop_hoc_phan' => $lhp->ma_lop_hoc_phan]) }}"
                                       class="btn btn-sm btn-outline-primary px-3">
                                        Xem / Nhập điểm
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Không tìm thấy lớp học phần nào phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white py-3 px-4">
                {{ $dsLopPhanTrang->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif

    <script>
        (function () {
            const duLieuLoc = @json($duLieuLoc);
            const maKhoaBanDau = @json($maKhoaChon);
            const maMonBanDau = @json($maMonChon);
            const tsQT = {{ $tsQT }}, tsGK = {{ $tsGK }}, tsCK = {{ $tsCK }};

            const selectKhoa = document.getElementById('selectKhoa');
            const selectMon = document.getElementById('selectMonHoc');

            function doDanhSachMon(maKhoa, chonSanMon) {
                selectMon.innerHTML = '<option value="">-- Tất cả Môn học --</option>';
                const mapMon = new Map();
                duLieuLoc.forEach(item => {
                    if ((!maKhoa || item.ma_khoas.includes(maKhoa)) && !mapMon.has(item.ma_mon)) {
                        mapMon.set(item.ma_mon, item.ten_mon);
                    }
                });
                mapMon.forEach((tenMon, maMon) => {
                    selectMon.add(new Option(`${tenMon} (${maMon})`, maMon, false, maMon === chonSanMon));
                });
            }

            selectKhoa.addEventListener('change', () => doDanhSachMon(selectKhoa.value, ''));
            doDanhSachMon(maKhoaBanDau, maMonBanDau);

            document.querySelectorAll('.dong-sinh-vien').forEach(row => {
                const [iQT, iGK, iCK] = ['.diem-qt', '.diem-gk', '.diem-ck'].map(c => row.querySelector(c));
                const cellTK = row.querySelector('.o-tong-ket');
                const tinh = () => {
                    const [qt, gk, ck] = [parseFloat(iQT.value), parseFloat(iGK.value), parseFloat(iCK.value)];
                    if ([qt, gk, ck].some(isNaN)) {
                        cellTK.textContent = '--';
                        cellTK.className = 'text-center fw-bold o-tong-ket text-muted';
                        return;
                    }
                    const tk = Math.round(((qt * tsQT + gk * tsGK + ck * tsCK) / ((tsQT + tsGK + tsCK) || 100)) * 10) / 10;
                    cellTK.textContent = tk.toFixed(1);
                    cellTK.className = 'text-center fw-bold o-tong-ket ' + (tk >= 4.5 ? 'text-success' : 'text-danger');
                };
                [iQT, iGK, iCK].forEach(inp => inp.addEventListener('input', tinh));
            });

            document.getElementById('inputTimKiemSV')?.addEventListener('input', function () {
                const kw = this.value.trim().toLowerCase();
                document.querySelectorAll('.dong-sinh-vien').forEach(row => {
                    row.style.display = (row.dataset.search || '').includes(kw) ? '' : 'none';
                });
            });
        })();
    </script>
@endsection