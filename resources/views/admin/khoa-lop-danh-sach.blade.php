@extends('layouts.admin')

@section('title', 'Danh sách Lớp - ' . $khoa->ten_khoa)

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

    <!-- Tiêu đề & Nút thao tác -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1 text-dark">
                Danh sách Lớp sinh hoạt - {{ $khoa->ten_khoa }}
                <span class="badge bg-primary-subtle text-primary fs-6 ms-2">{{ $lops->total() }} Lớp</span>
            </h1>
            <p class="text-muted small mb-0">Mã khoa: <strong>{{ $khoa->ma_khoa }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.khoa-lop.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-medium bg-white">
                <i class="bi bi-arrow-left me-1"></i> Quay lại Danh sách Khoa
            </a>
            <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" style="background-color: #1e40af;" data-bs-toggle="modal" data-bs-target="#modalThemLop">
                <i class="bi bi-plus-lg me-1"></i> Thêm Lớp sinh hoạt
            </button>
        </div>
    </div>

    <!-- BẢNG DANH SÁCH LỚP SINH HOẠT CỦA KHOA -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="card-body p-3 border-bottom bg-light bg-opacity-50">
            <form method="GET" action="{{ route('admin.khoa.lop', $khoa->ma_khoa) }}" class="row g-2 align-items-center">
                <div class="col-md-11">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm lớp sinh hoạt theo mã hoặc tên...">
                    </div>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.khoa.lop', $khoa->ma_khoa) }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới">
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
                        <th class="py-3">MÃ LỚP</th>
                        <th class="py-3">TÊN LỚP</th>
                        <th class="py-3">KHÓA HỌC</th>
                        <th class="py-3">CỐ VẤN HỌC TẬP</th>
                        <th class="py-3">SĨ SỐ</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lops as $index => $lop)
                        <tr>
                            <td class="ps-4 text-muted">{{ $lops->firstItem() + $index }}</td>
                            <td class="fw-bold text-primary">{{ $lop->ma_lop }}</td>
                            <td class="fw-medium text-dark">{{ $lop->ten_lop }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $lop->ma_khoa_hoc }}</span></td>
                            <td class="text-secondary">
                                @if($lop->giangVien)
                                    {{ $lop->giangVien->hoc_vi == 'Tiến sĩ' ? 'TS.' : 'ThS.' }} {{ $lop->giangVien->ho_ten }}
                                @else
                                    <span class="text-muted fst-italic">Chưa phân công</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $lop->sinh_viens_count }} SV</span>
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <a href="{{ route('admin.lop.sinh-vien', $lop->ma_lop) }}" class="btn btn-sm btn-outline-primary me-1" title="Xem danh sách sinh viên">
                                    <i class="bi bi-person-lines-fill me-1"></i> Sinh viên
                                </a>
                                <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaLop{{ $lop->ma_lop }}" title="Sửa Lớp">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.lop.destroy', $lop->ma_lop) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa lớp sinh hoạt {{ $lop->ma_lop }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-1" title="Xóa Lớp">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Khoa này hiện chưa có Lớp sinh hoạt nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 px-4">
            {{ $lops->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- ================= MODAL THÊM LỚP SINH HOẠT ================= -->
    <div class="modal fade" id="modalThemLop" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.lop.store') }}" method="POST" class="modal-content bg-white shadow border-0">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark">Thêm Lớp sinh hoạt mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark">1. Khoa đào tạo *</label>
                        <select name="ma_khoa" class="form-select form-select-sm" required>
                            @foreach($khoaDaoTaos as $k)
                                <option value="{{ $k->ma_khoa }}" {{ $k->ma_khoa == $khoa->ma_khoa ? 'selected' : '' }}>{{ $k->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark">2. Khóa học (Niên khóa) *</label>
                        <select name="ma_khoa_hoc" class="form-select form-select-sm" required>
                            <option value="">-- Chọn Khóa học --</option>
                            @foreach($khoaHocs as $kh)
                                <option value="{{ $kh->ma_khoa_hoc }}">{{ $kh->ma_khoa_hoc }} - {{ $kh->ten_khoa_hoc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">3. Mã lớp *</label>
                        <input type="text" id="them_ma_lop" name="ma_lop" class="form-control form-control-sm"
                            style="text-transform: uppercase;"
                            placeholder="VD: D22_TH01"
                            onblur="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_]/g, '')"
                            oninput="document.getElementById('them_ten_lop').value = this.value.toUpperCase();"
                            maxlength="15" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Tên lớp *</label>
                        <input type="text" id="them_ten_lop" name="ten_lop" class="form-control form-control-sm bg-light" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark">4. Cố vấn học tập (Giảng viên)</label>
                        <select name="ma_giang_vien" class="form-select form-select-sm">
                            <option value="">-- Chưa phân công --</option>
                            @foreach($giangViens as $gv)
                                <option value="{{ $gv->ma_giang_vien }}">{{ $gv->ma_giang_vien }} - {{ $gv->ho_ten }} ({{ $gv->ma_khoa }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: #1e40af;">Lưu Lớp</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA LỚP SINH HOẠT ================= -->
    @foreach($lops as $lop)
        <div class="modal fade" id="modalSuaLop{{ $lop->ma_lop }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('admin.lop.update', $lop->ma_lop) }}" method="POST" class="modal-content bg-white shadow border-0">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold text-dark">Cập nhật Lớp sinh hoạt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-dark">1. Khoa đào tạo *</label>
                            <select name="ma_khoa" class="form-select form-select-sm" required>
                                @foreach($khoaDaoTaos as $k)
                                    <option value="{{ $k->ma_khoa }}" {{ $lop->ma_khoa == $k->ma_khoa ? 'selected' : '' }}>{{ $k->ten_khoa }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-dark">2. Khóa học (Niên khóa) *</label>
                            <select name="ma_khoa_hoc" class="form-select form-select-sm" required>
                                @foreach($khoaHocs as $kh)
                                    <option value="{{ $kh->ma_khoa_hoc }}" {{ $lop->ma_khoa_hoc == $kh->ma_khoa_hoc ? 'selected' : '' }}>{{ $kh->ma_khoa_hoc }} - {{ $kh->ten_khoa_hoc }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">3. Mã lớp</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ $lop->ma_lop }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Tên lớp *</label>
                            <input type="text" name="ten_lop" class="form-control form-control-sm" value="{{ $lop->ten_lop }}" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-dark">4. Cố vấn học tập</label>
                            <select name="ma_giang_vien" class="form-select form-select-sm">
                                <option value="">-- Chưa phân công --</option>
                                @foreach($giangViens as $gv)
                                    <option value="{{ $gv->ma_giang_vien }}" {{ $lop->ma_giang_vien == $gv->ma_giang_vien ? 'selected' : '' }}>
                                        {{ $gv->ma_giang_vien }} - {{ $gv->ho_ten }}
                                    </option>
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