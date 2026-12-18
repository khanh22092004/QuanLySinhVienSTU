@extends('layouts.admin')

@section('title', 'Quản lý Môn học & Chương trình đào tạo - STU Admin')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tiêu đề và nút thêm -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <h1 class="h4 fw-bold mb-0 text-dark">Quản lý Môn học & Chương trình đào tạo</h1>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #e0e7ff; color: #1d4ed8;">
                {{ $monHocs->total() }} môn học
            </span>
        </div>

        <button type="button" class="btn text-white fw-medium px-3 py-2 shadow-sm" style="background-color: #1e40af; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalThemMonHoc">
            <i class="bi bi-plus-lg me-1"></i> Thêm Môn học mới
        </button>
    </div>

    <!-- Thanh lọc & tìm kiếm -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.mon-hoc.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control border-start-0 ps-0" placeholder="Tìm mã môn học, tên môn học...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="ma_khoa" class="form-select form-select-sm text-secondary" onchange="this.form.submit()">
                        <option value="">Tất cả Khoa phụ trách giảng dạy</option>
                        @foreach($khoaGiangViens as $khoa)
                            <option value="{{ $khoa->ma_khoa }}" {{ request('ma_khoa') == $khoa->ma_khoa ? 'selected' : '' }}>
                                {{ $khoa->ten_khoa }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="hoc_ky_du_kien" class="form-select form-select-sm text-secondary" onchange="this.form.submit()">
                        <option value="">Tất cả Học kỳ dự kiến</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ request('hoc_ky_du_kien') == $i ? 'selected' : '' }}>
                                Học kỳ {{ $i }} ({{ $i % 2 == 1 ? 'Lẻ' : 'Chẵn' }})
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.mon-hoc.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Làm mới">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách Môn học -->
    <div class="card border-0 shadow-sm" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr class="text-muted small fw-bold text-uppercase">
                        <th class="ps-4 py-3">MÃ MÔN</th>
                        <th class="py-3">TÊN MÔN HỌC</th>
                        <th class="py-3">KHOA PHỤ TRÁCH</th>
                        <th class="py-3">KHOA ĐÀO TẠO ÁP DỤNG</th>
                        <th class="py-3 text-center">TC (ĐT/HP)</th>
                        <th class="py-3 text-center">HK DỰ KIẾN</th>
                        <th class="py-3 text-center">TRỌNG SỐ (QT/GK/CK)</th>
                        <th class="text-center pe-4 py-3">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($monHocs as $mh)
                        <tr>
                            <td class="ps-4 fw-semibold" style="color: #1d4ed8;">{{ $mh->ma_mon_hoc }}</td>
                            <td>
                                <div class="fw-medium text-dark">{{ $mh->ten_mon_hoc }}</div>
                                <small class="text-muted">{{ $mh->so_tiet }} tiết</small>
                            </td>
                            <td class="small text-dark">{{ $mh->khoa->ten_khoa ?? $mh->ma_khoa }}</td>
                            <td style="max-width: 220px;">
                                @forelse($mh->khoaDaoTaos as $kdt)
                                    <span class="badge bg-light text-primary border mb-1">{{ $kdt->ten_khoa }}</span>
                                @empty
                                    <span class="text-muted small fst-italic">Chưa gán khoa ĐT</span>
                                @endforelse
                            </td>
                            <td class="text-center fw-medium">{{ $mh->so_tin_chi }} / {{ $mh->so_tin_chi_hp }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-2 py-1" style="background-color: #f1f5f9; color: #334155;">
                                    HK {{ $mh->hoc_ky_du_kien }}
                                </span>
                            </td>
                            <td class="text-center small text-muted">
                                {{ number_format($mh->trong_so_QT, 0) }}% / {{ number_format($mh->trong_so_GK, 0) }}% / {{ number_format($mh->trong_so_CK, 0) }}%
                            </td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-link text-secondary p-1" data-bs-toggle="modal" data-bs-target="#modalSuaMH{{ $mh->ma_mon_hoc }}" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.mon-hoc.destroy', $mh->ma_mon_hoc) }}" method="POST" class="d-inline" onsubmit="return confirm('Xác nhận xóa môn {{ $mh->ten_mon_hoc }}?')">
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
                            <td colspan="8" class="text-center py-4 text-muted">Chưa có dữ liệu môn học nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-top py-3 px-4">
            {{ $monHocs->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- ================= MODAL THÊM MÔN HỌC MỚI ================= -->
    <div class="modal fade" id="modalThemMonHoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form action="{{ route('admin.mon-hoc.store') }}" method="POST" class="modal-content"
                  onsubmit="if((+this.trong_so_QT.value + +this.trong_so_GK.value + +this.trong_so_CK.value) !== 100){ alert('Tổng 3 trọng số (QT + GK + CK) phải bằng đúng 100%!'); return false; }">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Thêm Môn học mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">1. Khoa phụ trách giảng dạy *</label>
                        <select name="ma_khoa" class="form-select form-select-sm" required>
                            <option value="">-- Chọn Khoa giảng viên phụ trách --</option>
                            @foreach($khoaGiangViens as $khoa)
                                <option value="{{ $khoa->ma_khoa }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">2. Áp dụng cho Khoa đào tạo (Sinh viên) *</label>
                        <div class="border rounded p-2 bg-light" style="max-height: 130px; overflow-y: auto;">
                            <div class="row g-2">
                                @foreach($khoaDaoTaos as $kdt)
                                    <div class="col-md-6">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" name="khoa_dao_taos[]"
                                                   value="{{ $kdt->ma_khoa }}" id="add_kdt_{{ $kdt->ma_khoa }}">
                                            <label class="form-check-label small" for="add_kdt_{{ $kdt->ma_khoa }}">
                                                {{ $kdt->ten_khoa }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <small class="text-muted">Chọn 1 khoa nếu là môn chuyên ngành, hoặc chọn nhiều khoa nếu là môn đại cương.</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">3. Mã môn học *</label>
                            <input type="text" name="ma_mon_hoc" class="form-control form-control-sm" style="text-transform: uppercase;" placeholder="VD: LTW123" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">4. Tên môn học *</label>
                            <input type="text" name="ten_mon_hoc" class="form-control form-control-sm" placeholder="VD: Lập trình Web" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số TC đào tạo *</label>
                            <input type="number" name="so_tin_chi" class="form-control form-control-sm" value="3" min="1" max="10" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số TC học phí *</label>
                            <input type="number" name="so_tin_chi_hp" class="form-control form-control-sm" value="3" min="1" max="10" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số tiết *</label>
                            <input type="number" name="so_tiet" class="form-control form-control-sm" value="45" min="15" max="300" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Học kỳ dự kiến *</label>
                            <select name="hoc_ky_du_kien" class="form-select form-select-sm" required>
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}">Học kỳ {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Trọng số quá trình (%) *</label>
                            <input type="number" name="trong_so_QT" class="form-control form-control-sm" value="20" min="0" max="100" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Trọng số giữa kỳ (%) *</label>
                            <input type="number" name="trong_so_GK" class="form-control form-control-sm" value="30" min="0" max="100" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Trọng số cuối kỳ (%) *</label>
                            <input type="number" name="trong_so_CK" class="form-control form-control-sm" value="50" min="0" max="100" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Lưu Môn học</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL SỬA MÔN HỌC ================= -->
    @foreach($monHocs as $mh)
        @php
            $dsKhoaDaGan = $mh->khoaDaoTaos->pluck('ma_khoa')->toArray();
        @endphp
        <div class="modal fade" id="modalSuaMH{{ $mh->ma_mon_hoc }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form action="{{ route('admin.mon-hoc.update', $mh->ma_mon_hoc) }}" method="POST" class="modal-content"
                      onsubmit="if((+this.trong_so_QT.value + +this.trong_so_GK.value + +this.trong_so_CK.value) !== 100){ alert('Tổng 3 trọng số (QT + GK + CK) phải bằng đúng 100%!'); return false; }">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Cập nhật Môn học: {{ $mh->ten_mon_hoc }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Khoa phụ trách giảng dạy *</label>
                            <select name="ma_khoa" class="form-select form-select-sm" required>
                                @foreach($khoaGiangViens as $khoa)
                                    <option value="{{ $khoa->ma_khoa }}" {{ $mh->ma_khoa == $khoa->ma_khoa ? 'selected' : '' }}>
                                        {{ $khoa->ten_khoa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Áp dụng cho Khoa đào tạo (Sinh viên) *</label>
                            <div class="border rounded p-2 bg-light" style="max-height: 130px; overflow-y: auto;">
                                <div class="row g-2">
                                    @foreach($khoaDaoTaos as $kdt)
                                        <div class="col-md-6">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="checkbox" name="khoa_dao_taos[]"
                                                       value="{{ $kdt->ma_khoa }}"
                                                       id="edit_kdt_{{ $mh->ma_mon_hoc }}_{{ $kdt->ma_khoa }}"
                                                       {{ in_array($kdt->ma_khoa, $dsKhoaDaGan) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="edit_kdt_{{ $mh->ma_mon_hoc }}_{{ $kdt->ma_khoa }}">
                                                    {{ $kdt->ten_khoa }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Mã môn học</label>
                                <input type="text" class="form-control form-control-sm bg-light" value="{{ $mh->ma_mon_hoc }}" readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Tên môn học *</label>
                                <input type="text" name="ten_mon_hoc" class="form-control form-control-sm" value="{{ $mh->ten_mon_hoc }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Số TC đào tạo *</label>
                                <input type="number" name="so_tin_chi" class="form-control form-control-sm" value="{{ $mh->so_tin_chi }}" min="1" max="10" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Số TC học phí *</label>
                                <input type="number" name="so_tin_chi_hp" class="form-control form-control-sm" value="{{ $mh->so_tin_chi_hp }}" min="1" max="10" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Số tiết *</label>
                                <input type="number" name="so_tiet" class="form-control form-control-sm" value="{{ $mh->so_tiet }}" min="15" max="300" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Học kỳ dự kiến *</label>
                                <select name="hoc_ky_du_kien" class="form-select form-select-sm" required>
                                    @for($i = 1; $i <= 8; $i++)
                                        <option value="{{ $i }}" {{ $mh->hoc_ky_du_kien == $i ? 'selected' : '' }}>Học kỳ {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Trọng số QT (%) *</label>
                                <input type="number" name="trong_so_QT" class="form-control form-control-sm" value="{{ $mh->trong_so_QT }}" min="0" max="100" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Trọng số GK (%) *</label>
                                <input type="number" name="trong_so_GK" class="form-control form-control-sm" value="{{ $mh->trong_so_GK }}" min="0" max="100" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Trọng số CK (%) *</label>
                                <input type="number" name="trong_so_CK" class="form-control form-control-sm" value="{{ $mh->trong_so_CK }}" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn text-white btn-sm px-3" style="background-color: #1e40af;">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection