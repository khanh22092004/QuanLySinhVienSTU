@extends('layouts.admin')

@section('title', 'Sinh viên lớp ' . $lop->ten_lop . ' - STU Admin')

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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1 text-dark">
                Danh sách Sinh viên - Lớp {{ $lop->ten_lop }}
                <span class="badge bg-primary-subtle text-primary fs-6 ms-2">{{ $sinhViens->count() }} Sinh viên</span>
            </h1>
            <p class="text-muted small mb-0">
                Khoa: <strong>{{ $lop->khoa->ten_khoa ?? $lop->ma_khoa }}</strong> |
                Khóa: <strong>{{ $lop->ma_khoa_hoc }}</strong> |
                CVHT: <strong>
                    @if($lop->giangVien)
                        {{ $lop->giangVien->hoc_vi == 'Tiến sĩ' ? 'TS.' : 'ThS.' }} {{ $lop->giangVien->ho_ten }}
                    @else
                        Chưa phân công
                    @endif
                </strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.khoa.lop', $lop->ma_khoa) }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-medium bg-white">
                <i class="bi bi-arrow-left me-1"></i> Quay lại Danh sách Lớp
            </a>
            <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemSVVaoLop">
                <i class="bi bi-person-plus me-1"></i> Thêm sinh viên vào lớp
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="card-body p-3 border-bottom bg-light bg-opacity-50">
            <form method="GET" action="{{ route('admin.lop.sinh-vien', $lop->ma_lop) }}" class="row g-2 align-items-center">
                <div class="col-md-11">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm sinh viên theo mã số hoặc họ tên...">
                    </div>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.lop.sinh-vien', $lop->ma_lop) }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">STT</th>
                        <th class="py-3">MSSV</th>
                        <th class="py-3">HỌ VÀ TÊN</th>
                        <th class="py-3">GIỚI TÍNH</th>
                        <th class="py-3">NGÀY SINH</th>
                        <th class="py-3">SỐ ĐIỆN THOẠI</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sinhViens as $index => $sv)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold text-primary">{{ $sv->ma_sinh_vien }}</td>
                            <td class="fw-medium text-dark">{{ $sv->ho_ten }}</td>
                            <td>
                                <span class="badge {{ $sv->gioi_tinh == 'Nam' ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }}">
                                    {{ $sv->gioi_tinh ?? 'Chưa rõ' }}
                                </span>
                            </td>
                            <td class="small">{{ $sv->ngay_sinh ? \Carbon\Carbon::parse($sv->ngay_sinh)->format('d/m/Y') : '-' }}</td>
                            <td class="small text-muted">{{ $sv->so_dien_thoai ?? '---' }}</td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-link text-danger p-1" title="Gỡ khỏi lớp"
                                        onclick="moModalGoSV('{{ route('admin.lop.sinh-vien.go', [$lop->ma_lop, $sv->ma_sinh_vien]) }}', '{{ $sv->ho_ten }}', '{{ $sv->ma_sinh_vien }}')">
                                    <i class="bi bi-person-dash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Lớp sinh hoạt này hiện chưa có sinh viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Thêm nhiều sinh viên chưa xếp lớp của Khoa vào Lớp -->
    <div class="modal fade" id="modalThemSVVaoLop" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <form action="{{ route('admin.lop.sinh-vien.gan', $lop->ma_lop) }}" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold text-dark">Thêm sinh viên vào lớp {{ $lop->ma_lop }}</h5>
                        
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-3">
                    @if($sinhVienChuaXepLop->isEmpty())
                        <div class="alert alert-light border small text-muted text-center mb-0 py-4">
                            Hiện không có sinh viên nào của khoa này đang chưa xếp lớp.
                        </div>
                    @else
                        <!-- Thanh tìm kiếm nhanh + đếm số lượng đã chọn -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="input-group input-group-sm" style="max-width: 320px;">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" id="timSVChuaXepLop" class="form-control border-start-0 ps-0" placeholder="Tìm nhanh theo MSSV hoặc họ tên...">
                            </div>
                            <span class="badge bg-primary-subtle text-primary px-2 py-2">
                                Đã chọn: <strong id="demSVDaChon">0</strong> sinh viên
                            </span>
                        </div>

                        <!-- Bảng checkbox có cuộn -->
                        <div class="table-responsive border rounded" style="max-height: 360px;">
                            <table class="table table-hover table-sm align-middle mb-0 small">
                                <thead class="bg-light sticky-top">
                                    <tr class="text-muted text-uppercase">
                                        <th class="ps-3 py-2" style="width: 45px;">
                                            <input type="checkbox" class="form-check-input" id="chonTatCaSV" title="Chọn tất cả đang hiển thị">
                                        </th>
                                        <th class="py-2">MSSV</th>
                                        <th class="py-2">Họ và tên</th>
                                        <th class="py-2">Giới tính</th>
                                        <th class="py-2 pe-3">Ngày sinh</th>
                                    </tr>
                                </thead>
                                <tbody id="danhSachSVChuaXepLop">
                                    @foreach($sinhVienChuaXepLop as $sv)
                                        <tr class="dong-sv-modal" style="cursor: pointer;">
                                            <td class="ps-3">
                                                <input type="checkbox" name="ma_sinh_viens[]" value="{{ $sv->ma_sinh_vien }}" class="form-check-input check-sv-item">
                                            </td>
                                            <td class="fw-bold text-primary">{{ $sv->ma_sinh_vien }}</td>
                                            <td class="fw-medium text-dark">{{ $sv->ho_ten }}</td>
                                            <td>{{ $sv->gioi_tinh ?? 'Chưa rõ' }}</td>
                                            <td class="pe-3 text-muted">{{ $sv->ngay_sinh ? \Carbon\Carbon::parse($sv->ngay_sinh)->format('d/m/Y') : '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    @if($sinhVienChuaXepLop->isNotEmpty())
                        <button type="submit" class="btn btn-sm btn-primary px-3" style="background-color: #1e40af;">
                            <i class="bi bi-check2-circle me-1"></i> Thêm sinh viên đã chọn
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Xác nhận Gỡ sinh viên khỏi lớp -->
    <div class="modal fade" id="modalGoSV" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <form id="formGoSV" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                @method('DELETE')
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Gỡ sinh viên khỏi lớp
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small text-secondary pt-2">
                    Gỡ <strong id="tenSVGo" class="text-dark"></strong> (<span id="maSVGo" class="text-primary fw-semibold"></span>) khỏi lớp {{ $lop->ma_lop }}?
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3">Đồng ý gỡ</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function moModalGoSV(url, tenSV, maSV) {
            document.getElementById('formGoSV').action = url;
            document.getElementById('tenSVGo').textContent = tenSV;
            document.getElementById('maSVGo').textContent = maSV;
            new bootstrap.Modal(document.getElementById('modalGoSV')).show();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const inputTim   = document.getElementById('timSVChuaXepLop');
            const chonTatCa  = document.getElementById('chonTatCaSV');
            const demDaChon  = document.getElementById('demSVDaChon');
            const cacDongSV  = document.querySelectorAll('#danhSachSVChuaXepLop .dong-sv-modal');

            function capNhatSoLuong() {
                if (!demDaChon) return;
                const soChon = document.querySelectorAll('.check-sv-item:checked').length;
                demDaChon.textContent = soChon;
            }

            cacDongSV.forEach(row => {
                row.addEventListener('click', function (e) {
                    if (e.target.tagName !== 'INPUT') {
                        const cb = row.querySelector('.check-sv-item');
                        cb.checked = !cb.checked;
                        capNhatSoLuong();
                    }
                });
                const cb = row.querySelector('.check-sv-item');
                if (cb) cb.addEventListener('change', capNhatSoLuong);
            });

            if (inputTim) {
                inputTim.addEventListener('input', function () {
                    const kw = this.value.trim().toLowerCase();
                    cacDongSV.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(kw) ? '' : 'none';
                    });
                    if (chonTatCa) chonTatCa.checked = false;
                });
            }

            if (chonTatCa) {
                chonTatCa.addEventListener('change', function () {
                    const isChecked = this.checked;
                    cacDongSV.forEach(row => {
                        if (row.style.display !== 'none') {
                            const cb = row.querySelector('.check-sv-item');
                            if (cb) cb.checked = isChecked;
                        }
                    });
                    capNhatSoLuong();
                });
            }
        });
    </script>
@endsection