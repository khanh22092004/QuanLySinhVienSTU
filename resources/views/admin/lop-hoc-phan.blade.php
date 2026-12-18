@extends('layouts.admin')

@section('title', 'Quản lý Lớp học phần - STU Admin')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small">{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <!-- Tiêu đề & Nút thao tác -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Quản lý Lớp học phần & Phân công</h1>
            <p class="text-muted small mb-0">Mở lớp theo từng học kỳ, phân công giảng viên và xếp lịch Thứ / Ca học</p>
        </div>

        <div class="d-flex gap-2">
            @if($maHocKyChon)
                <form action="{{ route('admin.lop-hoc-phan.toggle-dot') }}" method="POST">
                    @csrf
                    <input type="hidden" name="ma_hoc_ky" value="{{ $maHocKyChon }}">
                    <button type="submit" class="btn btn-sm px-3 py-2 fw-medium {{ $dangMoDangKy ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $dangMoDangKy ? "Đang mở ĐK ($maHocKyChon)" : "Đang đóng ĐK ($maHocKyChon)" }}
                    </button>
                </form>
            @endif
            <button class="btn text-white btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemLHP">
                Mở Lớp học phần mới
            </button>
        </div>
    </div>

    <!-- Bộ lọc -->
    <form method="GET" action="{{ route('admin.lop-hoc-phan.index') }}" class="card border-0 shadow-sm p-3 mb-4" style="border-radius: 10px;">
        <div class="row g-2">
            <div class="col-md-3">
                <select name="ma_hoc_ky" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($hocKys as $hk)
                        <option value="{{ $hk->ma_hoc_ky }}" {{ $maHocKyChon == $hk->ma_hoc_ky ? 'selected' : '' }}>
                            {{ $hk->ten_hoc_ky }} ({{ $hk->namHoc->ten_nam_hoc ?? '' }}) {{ $hk->is_current ? '★' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="ma_khoa" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả Khoa đào tạo --</option>
                    @foreach($khoas as $k)
                        <option value="{{ $k->ma_khoa }}" {{ request('ma_khoa') == $k->ma_khoa ? 'selected' : '' }}>{{ $k->ten_khoa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Tìm mã LHP, mã môn hoặc tên môn...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Lọc</button>
            </div>
        </div>
    </form>

    <!-- Bảng danh sách -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">STT</th>
                        <th class="py-3">MÃ LHP</th>
                        <th class="py-3">MÔN HỌC & KỲ CT</th>
                        <th class="py-3">KHOA ĐT / KHÓA</th>
                        <th class="py-3">SĨ SỐ</th>
                        <th class="py-3">GIẢNG VIÊN</th>
                        <th class="py-3">THỨ & CA HỌC</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($dsLopHocPhan as $i => $lhp)
                        <tr>
                            <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold" style="color: #1d4ed8;">{{ $lhp->ma_lop_hoc_phan }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc }}</div>
                                <div class="small text-muted">Mã: {{ $lhp->ma_mon_hoc }} ({{ $lhp->monHoc->so_tin_chi ?? 0 }} TC) | <span class="text-primary">HK {{ $lhp->monHoc->hoc_ky_du_kien ?? '-' }}</span></div>
                            </td>
                            <td>
                                <div class="small text-dark">{{ $lhp->khoa->ten_khoa ?? $lhp->ma_khoa }}</div>
                                <span class="badge bg-light text-dark border">Khóa {{ $lhp->ma_khoa_hoc }}</span>
                            </td>
                            <td class="small fw-semibold">{{ $lhp->si_so_hien_tai }} / {{ $lhp->si_so_toi_da }} SV</td>
                            <td class="small fw-medium text-dark">{{ $lhp->giangVien->ho_ten ?? $lhp->ma_giang_vien }}</td>
                            <td class="small">
                                <div class="fw-medium">{{ $lhp->thu }}</div>
                                <span class="badge bg-info-subtle text-info-emphasis border">{{ $lhp->ca_hoc }}</span>
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <a href="{{ route('admin.lop-hoc-phan.sinh-vien', $lhp->ma_lop_hoc_phan) }}" class="btn btn-link text-primary p-1 text-decoration-none small">Sinh viên</a>
                              
                                <button type="button" class="btn btn-link text-secondary p-1 text-decoration-none small"
                                        onclick="moModalSua('{{ route('admin.lop-hoc-phan.update', $lhp->ma_lop_hoc_phan) }}', '{{ $lhp->ma_lop_hoc_phan }}', '{{ $lhp->monHoc->ma_khoa ?? $lhp->ma_khoa }}', '{{ $lhp->ma_giang_vien }}', '{{ $lhp->thu }}', '{{ $lhp->ca_hoc }}', {{ $lhp->si_so_toi_da }}, {{ max(10, $lhp->si_so_hien_tai) }})">
                                    Sửa
                                </button>
                                <form action="{{ route('admin.lop-hoc-phan.destroy', $lhp->ma_lop_hoc_phan) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa lớp học phần {{ $lhp->ma_lop_hoc_phan }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-1 text-decoration-none small">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Chưa có lớp học phần nào trong học kỳ này.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Mở Lớp Học Phần Mới -->
    <div class="modal fade" id="modalThemLHP" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('admin.lop-hoc-phan.store') }}" method="POST" class="modal-content bg-white shadow">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Mở Lớp học phần mới</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Học kỳ hiện hành</label>
                        <input type="text" class="form-control bg-light text-primary fw-semibold"
                               value="{{ $hocKyHienHanh ? $hocKyHienHanh->ten_hoc_ky . ' (' . ($hocKyHienHanh->namHoc->ten_nam_hoc ?? '') . ')' : 'Chưa thiết lập' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Khoa quản lý môn học <span class="text-danger">*</span></label>
                        <select id="themKhoaMon" class="form-select" onchange="locMonTheoKhoa()" required>
                            <option value="">-- Chọn Khoa quản lý --</option>
                            @foreach($khoas as $k)
                                <option value="{{ $k->ma_khoa }}">{{ $k->ten_khoa }} ({{ $k->ma_khoa }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Môn học <span class="text-danger">*</span></label>
                        <input type="text" id="themMonSearch" list="dsMonHocGoiY" class="form-control"
                               placeholder="Chọn khoa quản lý trước..." autocomplete="off"
                               oninput="chonMonHoc()" onchange="chonMonHoc()" disabled required>
                        <input type="hidden" name="ma_mon_hoc" id="themMon">
                        <datalist id="dsMonHocGoiY"></datalist>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Giảng viên phụ trách <span class="text-danger">*</span></label>
                        <select name="ma_giang_vien" id="themGV" class="form-select" required>
                            <option value="">-- Chọn Giảng viên --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Thứ học <span class="text-danger">*</span></label>
                        <select name="thu" class="form-select" required>
                            @foreach(['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'] as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ca học <span class="text-danger">*</span></label>
                        <select name="ca_hoc" class="form-select" required>
                            @foreach(['Ca 1', 'Ca 2', 'Ca 3', 'Ca 4'] as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Sĩ số tối đa <span class="text-danger">*</span></label>
                        <input type="number" name="si_so_toi_da" value="50" min="10" max="200" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm text-white px-4" style="background-color: #1e40af;">Mở lớp</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Cập Nhật Lớp Học Phần -->
    <div class="modal fade" id="modalSuaLHP" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formSuaLHP" method="POST" class="modal-content bg-white shadow">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="tieuDeSuaLHP">Cập nhật Lớp học phần</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold">Giảng viên phụ trách <span class="text-danger">*</span></label>
                        <select name="ma_giang_vien" id="suaGV" class="form-select" required></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Thứ học</label>
                        <select name="thu" id="suaThu" class="form-select" required>
                            @foreach(['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'] as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ca học</label>
                        <select name="ca_hoc" id="suaCa" class="form-select" required>
                            @foreach(['Ca 1', 'Ca 2', 'Ca 3', 'Ca 4'] as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Sĩ số tối đa</label>
                        <input type="number" name="si_so_toi_da" id="suaSiSo" min="10" max="200" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
   // 1. Truyền thêm hoc_ky_du_kien vào mảng tatCaMon
const tatCaMon = {!! json_encode($monHocs->map(fn($mh) => [
    'ma'    => $mh->ma_mon_hoc,
    'label' => $mh->ma_mon_hoc . ' - ' . $mh->ten_mon_hoc . ' (HK' . $mh->hoc_ky_du_kien . ')',
    'khoa'  => trim((string) $mh->ma_khoa),
    'hk'    => (int) $mh->hoc_ky_du_kien
])->values()) !!};

// 2. Xác định học kỳ hiện hành là Lẻ (1), Chẵn (2) hay Hè (0)
const tenHKHienHanh = {!! json_encode(mb_strtolower(($hocKyHienHanh->ma_hoc_ky ?? '') . ' ' . ($hocKyHienHanh->ten_hoc_ky ?? ''))) !!};
let loaiHocKy = 0; // 1 = Lẻ, 2 = Chẵn, 0 = Hè / Khác (hiển thị tất cả)
if (/hk1|học kỳ 1|hoc ky 1/.test(tenHKHienHanh)) {
    loaiHocKy = 1;
} else if (/hk2|học kỳ 2|hoc ky 2/.test(tenHKHienHanh)) {
    loaiHocKy = 2;
}

const tatCaGV = {!! json_encode($giangViens->map(fn($gv) => [
    'val'  => $gv->ma_giang_vien,
    'text' => $gv->ho_ten . ' (' . $gv->ma_giang_vien . ')',
    'khoa' => trim((string) $gv->ma_khoa)
])->values()) !!};

function locMonTheoKhoa() {
    const khoa = (document.getElementById('themKhoaMon').value || '').trim().toLowerCase();
    const inputMon = document.getElementById('themMonSearch');
    const datalist = document.getElementById('dsMonHocGoiY');
    const selGV = document.getElementById('themGV');

    inputMon.value = '';
    document.getElementById('themMon').value = '';
    datalist.innerHTML = '';
    selGV.innerHTML = '<option value="">-- Chọn Giảng viên --</option>';

    if (!khoa) {
        inputMon.disabled = true;
        inputMon.placeholder = 'Chọn khoa quản lý trước...';
        return;
    }

    inputMon.disabled = false;
    inputMon.placeholder = 'Gõ mã môn hoặc tên môn để tìm...';

    tatCaMon.filter(m => {
        if (m.khoa.toLowerCase() !== khoa) return false;
        if (loaiHocKy === 1) return m.hk % 2 === 1; // Chỉ lấy HK1, HK3, HK5, HK7
        if (loaiHocKy === 2) return m.hk % 2 === 0; // Chỉ lấy HK2, HK4, HK6, HK8
        return true; // Học kỳ hè mở cho mọi môn học lại/cải thiện
    }).forEach(m => {
        const opt = document.createElement('option');
        opt.value = m.label;
        opt.dataset.ma = m.ma;
        datalist.appendChild(opt);
    });

    tatCaGV.filter(gv => gv.khoa.toLowerCase() === khoa).forEach(gv => {
        selGV.add(new Option(gv.text, gv.val));
    });
}

        function chonMonHoc() {
            const val = document.getElementById('themMonSearch').value.trim().toLowerCase();
            const opts = document.querySelectorAll('#dsMonHocGoiY option');
            let maMon = '';
            for (const opt of opts) {
                if (opt.value.toLowerCase() === val || opt.dataset.ma.toLowerCase() === val) {
                    maMon = opt.dataset.ma;
                    break;
                }
            }
            document.getElementById('themMon').value = maMon;
        }

        function moModalSua(url, maLHP, maKhoa, maGV, thu, ca, siSo, minSiSo) {
            document.getElementById('formSuaLHP').action = url;
            document.getElementById('tieuDeSuaLHP').textContent = 'Cập nhật Lớp: ' + maLHP;
            document.getElementById('suaThu').value = thu;
            document.getElementById('suaCa').value = ca || 'Ca 1';
            const inputSiSo = document.getElementById('suaSiSo');
            inputSiSo.value = siSo;
            inputSiSo.min = minSiSo;

            const selGV = document.getElementById('suaGV');
            selGV.innerHTML = '';

            const khoaTarget = (maKhoa || '').trim().toLowerCase();
            const gvTheoKhoa = tatCaGV.filter(gv => gv.khoa.toLowerCase() === khoaTarget);
            const dsHienThi = gvTheoKhoa.length > 0 ? gvTheoKhoa : tatCaGV;

            dsHienThi.forEach(gv => {
                selGV.add(new Option(gv.text, gv.val, false, gv.val === maGV));
            });

            new bootstrap.Modal(document.getElementById('modalSuaLHP')).show();
        }
    </script>
@endsection