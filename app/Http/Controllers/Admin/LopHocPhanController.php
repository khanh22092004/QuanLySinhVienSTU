<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LopHocPhan;
use App\Models\HocKy;
use App\Models\Khoa;
use App\Models\MonHoc;
use App\Models\GiangVien;
use App\Models\KhoaHoc;
use App\Models\DangKyHocPhan;
use App\Models\DiemSo;
use App\Models\SinhVien;
use Illuminate\Http\Request;

//excel
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class LopHocPhanController extends Controller
{
    public function index(Request $request)
    {
        $hocKys = HocKy::with('namHoc')->orderByDesc('is_current')->orderByDesc('ma_hoc_ky')->get();
        $hocKyHienHanh = $hocKys->firstWhere('is_current', 1) ?? $hocKys->first();
        $maHocKyChon = $request->input('ma_hoc_ky', $hocKyHienHanh?->ma_hoc_ky);
        $hocKyDangXem = $hocKys->firstWhere('ma_hoc_ky', $maHocKyChon);

        $query = LopHocPhan::with(['monHoc', 'khoa', 'khoaHoc', 'giangVien'])
            ->where('ma_hoc_ky', $maHocKyChon);

       if ($request->filled('ma_khoa')) {
            $query->whereHas('monHoc', fn($m) => $m->where('ma_khoa', $request->ma_khoa));
        }
        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(fn($q) => $q->where('ma_lop_hoc_phan', 'like', "%$kw%")
                ->orWhere('ma_mon_hoc', 'like', "%$kw%")
                ->orWhereHas('monHoc', fn($m) => $m->where('ten_mon_hoc', 'like', "%$kw%")));
        }

        return view('admin.lop-hoc-phan', [
            'dsLopHocPhan'   => $query->orderBy('ma_lop_hoc_phan')->get(),
            'hocKys'         => $hocKys,
            'hocKyHienHanh'  => $hocKyHienHanh,
            'hocKyDangXem'   => $hocKyDangXem,
            'maHocKyChon'    => $maHocKyChon,
            'khoas' => Khoa::whereIn('ma_khoa', MonHoc::select('ma_khoa')->distinct())->orderBy('ten_khoa')->get(),
            'monHocs'        => MonHoc::orderBy('hoc_ky_du_kien')->orderBy('ten_mon_hoc')->get(),
            'giangViens'     => GiangVien::orderBy('ho_ten')->get(),
            'dangMoDangKy'   => LopHocPhan::where('ma_hoc_ky', $maHocKyChon)->where('trang_thai_dang_ky', 1)->exists(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ma_mon_hoc'    => 'required|exists:mon_hoc,ma_mon_hoc',
            'ma_giang_vien' => 'required|exists:giang_vien,ma_giang_vien',
            'thu'           => 'required|string|max:20',
            'ca_hoc'        => 'required|string|max:50',
            'si_so_toi_da'  => 'required|integer|min:10|max:200',
        ], ['ma_mon_hoc.required' => 'Vui lòng chọn môn học hợp lệ từ danh sách gợi ý!']);

        $hk = HocKy::with('namHoc')->where('is_current', 1)->first();
        if (!$hk) return back()->withErrors('Chưa có học kỳ hiện hành!');

        $mon = MonHoc::findOrFail($request->ma_mon_hoc);
        $gv  = GiangVien::findOrFail($request->ma_giang_vien);

        if (trim($gv->ma_khoa) !== trim($mon->ma_khoa)) {
            return back()->withErrors('Giảng viên không thuộc khoa quản lý môn học này!');
        }

        // Tự động suy ra Khóa học dựa vào năm bắt đầu của học kỳ và học kỳ dự kiến của môn
        $namBatDauHK = (int) substr($hk->namHoc->ten_nam_hoc ?? date('Y'), 0, 4);
        $namNhapHoc  = $namBatDauHK - intdiv(max(1, (int) $mon->hoc_ky_du_kien) - 1, 2);
        $khoaHoc     = KhoaHoc::where('nam_nhap_hoc', $namNhapHoc)->first()
                       ?? KhoaHoc::where('ma_khoa_hoc', 'K' . substr($namNhapHoc, -2))->first()
                       ?? KhoaHoc::orderByDesc('nam_nhap_hoc')->first();

        if (!$khoaHoc) return back()->withErrors('Không tìm thấy Khóa học tương ứng trong hệ thống!');

        // Kiểm tra trùng lịch giảng viên
        $trungLich = LopHocPhan::where('ma_hoc_ky', $hk->ma_hoc_ky)
            ->where('ma_giang_vien', $gv->ma_giang_vien)
            ->where('thu', $request->thu)
            ->where('ca_hoc', $request->ca_hoc)
            ->exists();
        if ($trungLich) return back()->withErrors("Giảng viên {$gv->ho_ten} đã có lịch dạy vào {$request->thu} ({$request->ca_hoc})!");

        // Sinh mã lớp học phần tự động: HK_KHOA_KHOAHOC_MAMON_STT
        $prefix = "{$hk->ma_hoc_ky}_{$mon->ma_mon_hoc}_";
        $stt    = LopHocPhan::where('ma_lop_hoc_phan', 'like', $prefix . '%')->count() + 1;
        $maLHP  = $prefix . str_pad($stt, 2, '0', STR_PAD_LEFT);

        LopHocPhan::create([
            'ma_lop_hoc_phan'    => $maLHP,
            'ma_hoc_ky'          => $hk->ma_hoc_ky,
            'ma_mon_hoc'         => $mon->ma_mon_hoc,
            'ma_khoa'            => $mon->ma_khoa,
            'ma_khoa_hoc'        => $khoaHoc->ma_khoa_hoc,
            'ma_giang_vien'      => $gv->ma_giang_vien,
            'thu'                => $request->thu,
            'ca_hoc'             => $request->ca_hoc,
            'si_so_hien_tai'     => 0,
            'si_so_toi_da'       => $request->si_so_toi_da,
            'trang_thai_dang_ky' => LopHocPhan::where('ma_hoc_ky', $hk->ma_hoc_ky)->where('trang_thai_dang_ky', 1)->exists() ? 1 : 0,
        ]);

        return redirect()->route('admin.lop-hoc-phan.index', ['ma_hoc_ky' => $hk->ma_hoc_ky])
            ->with('success', "Đã mở lớp học phần {$maLHP}!");
    }

    public function update(Request $request, $ma_lop_hoc_phan)
    {
        $lhp = LopHocPhan::findOrFail($ma_lop_hoc_phan);
        $request->validate([
            'ma_giang_vien' => 'required|exists:giang_vien,ma_giang_vien',
            'thu'           => 'required|string|max:20',
            'ca_hoc'        => 'required|string|max:50',
            'si_so_toi_da'  => 'required|integer|min:' . max(10, $lhp->si_so_hien_tai) . '|max:200',
        ]);

        $trungLich = LopHocPhan::where('ma_hoc_ky', $lhp->ma_hoc_ky)
            ->where('ma_giang_vien', $request->ma_giang_vien)
            ->where('thu', $request->thu)
            ->where('ca_hoc', $request->ca_hoc)
            ->where('ma_lop_hoc_phan', '!=', $ma_lop_hoc_phan)
            ->exists();
        if ($trungLich) return back()->withErrors('Giảng viên bị trùng lịch dạy ở lớp khác!');

        $lhp->update($request->only(['ma_giang_vien', 'thu', 'ca_hoc', 'si_so_toi_da']));
        return back()->with('success', "Đã cập nhật lớp {$ma_lop_hoc_phan}!");
    }

    public function destroy($ma_lop_hoc_phan)
    {
        $lhp = LopHocPhan::findOrFail($ma_lop_hoc_phan);
        if ($lhp->si_so_hien_tai > 0) {
            return back()->withErrors("Không thể xóa lớp {$ma_lop_hoc_phan} vì đã có {$lhp->si_so_hien_tai} sinh viên!");
        }
        $lhp->delete();
        return back()->with('success', "Đã xóa lớp học phần {$ma_lop_hoc_phan}!");
    }

   public function toggleDotDangKy(Request $request)
    {
        $maHK = $request->input('ma_hoc_ky');
        $mo = !LopHocPhan::where('ma_hoc_ky', $maHK)->where('trang_thai_dang_ky', 1)->exists();

        if ($mo) {
            $daCoDiem = DiemSo::whereHas('lopHocPhan', fn($q) => $q->where('ma_hoc_ky', $maHK))->exists();
            if ($daCoDiem) {
                return back()->withErrors("Học kỳ {$maHK} đã có dữ liệu điểm số, không thể mở lại đợt đăng ký!");
            }
        }

        LopHocPhan::where('ma_hoc_ky', $maHK)->update(['trang_thai_dang_ky' => $mo ? 1 : 0]);
        return back()->with('success', $mo ? "Đã MỞ đợt đăng ký cho học kỳ {$maHK}!" : "Đã ĐÓNG đợt đăng ký của học kỳ {$maHK}!");
    }

    public function danhSachSinhVien($ma_lop_hoc_phan)
    {
        $lhp = LopHocPhan::with(['monHoc.khoaDaoTaos', 'giangVien'])->findOrFail($ma_lop_hoc_phan);
        $dsDangKy = DangKyHocPhan::with('sinhVien.lopSinhHoat')->where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->orderBy('ma_sinh_vien')->get();
        $dsMaSVCoDiem = DiemSo::where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->pluck('ma_sinh_vien')->toArray();

        // Lấy danh sách mã khoa đào tạo áp dụng của môn học từ bảng trung gian khoa_mon_hoc
        $dsKhoaApDung = $lhp->monHoc?->khoaDaoTaos->pluck('ma_khoa')->toArray() ?? [];

        // Loại bỏ SV đã có trong lớp này hoặc đã đạt môn này (>= 4.0)
        $daDangKyIds = $dsDangKy->pluck('ma_sinh_vien')->toArray();
        $daDatMonIds = DiemSo::join('lop_hoc_phan', 'diem_so.ma_lop_hoc_phan', '=', 'lop_hoc_phan.ma_lop_hoc_phan')
            ->where('lop_hoc_phan.ma_mon_hoc', $lhp->ma_mon_hoc)
            ->where('diem_so.diem_tong_ket', '>=', 4.5)
            ->pluck('diem_so.ma_sinh_vien')
            ->toArray();

        $dsSinhVienCoTheThem = SinhVien::with('lopSinhHoat')
            ->whereNotIn('ma_sinh_vien', array_unique(array_merge($daDangKyIds, $daDatMonIds)))
            ->when(!empty($dsKhoaApDung), fn($q) => $q->whereHas('lopSinhHoat', fn($l) => $l->whereIn('ma_khoa', $dsKhoaApDung)))
            ->orderBy('ma_sinh_vien')
            ->get();

        return view('admin.lop-hoc-phan-sinh-vien', [
            'lhp'                 => $lhp,
            'dsDangKy'            => $dsDangKy,
            'lopDaCoDiem'         => count($dsMaSVCoDiem) > 0,
            'dsMaSVCoDiem'        => $dsMaSVCoDiem,
            'dsSinhVienCoTheThem' => $dsSinhVienCoTheThem,
        ]);
    }

    public function themSinhVien(Request $request, $ma_lop_hoc_phan)
    {
        $lhp = LopHocPhan::with('monHoc.khoaDaoTaos')->findOrFail($ma_lop_hoc_phan);
        $request->validate(['ma_sinh_vien' => 'required|exists:sinh_vien,ma_sinh_vien']);

        $sv = SinhVien::with('lopSinhHoat')->where('ma_sinh_vien', $request->ma_sinh_vien)->firstOrFail();
        $dsKhoaApDung = $lhp->monHoc?->khoaDaoTaos->pluck('ma_khoa')->toArray() ?? [];

        if (!empty($dsKhoaApDung) && !in_array($sv->lopSinhHoat->ma_khoa ?? '', $dsKhoaApDung)) {
            return back()->withErrors('Sinh viên này không thuộc Khoa đào tạo áp dụng của môn học!');
        }
        if (DiemSo::where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->exists()) return back()->withErrors('Lớp đã có điểm, không thể thêm!');
        if ($lhp->si_so_hien_tai >= $lhp->si_so_toi_da) return back()->withErrors('Lớp đã đủ sĩ số!');
        if (DangKyHocPhan::where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->where('ma_sinh_vien', $sv->ma_sinh_vien)->exists()) {
            return back()->withErrors('Sinh viên đã có trong lớp này!');
        }

        DangKyHocPhan::create([
            'ma_dang_ky'        => 'DK_' . $sv->ma_sinh_vien . '_' . time() . rand(10, 99),
            'ma_sinh_vien'      => $sv->ma_sinh_vien,
            'ma_lop_hoc_phan'   => $ma_lop_hoc_phan,
            'thoi_gian_dang_ky' => now(),
            'trang_thai'        => 'Đã đăng ký',
        ]);
        $lhp->increment('si_so_hien_tai');

        return back()->with('success', "Đã thêm sinh viên {$sv->ma_sinh_vien} vào lớp!");
    }

    public function xoaSinhVien($ma_lop_hoc_phan, $ma_dang_ky)
    {
        $lhp = LopHocPhan::findOrFail($ma_lop_hoc_phan);
        $dk  = DangKyHocPhan::where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->findOrFail($ma_dang_ky);

        if (DiemSo::where('ma_lop_hoc_phan', $ma_lop_hoc_phan)->where('ma_sinh_vien', $dk->ma_sinh_vien)->exists()) {
            return back()->withErrors('Sinh viên đã có điểm, không thể xóa!');
        }

        $dk->delete();
        if ($lhp->si_so_hien_tai > 0) $lhp->decrement('si_so_hien_tai');

        return back()->with('success', 'Đã xóa sinh viên khỏi lớp!');
    }
   public function xuatExcelDiemDanh($ma_lop_hoc_phan)
{
    $lhp = LopHocPhan::with(['monHoc', 'giangVien', 'hocKy.namHoc'])
        ->where('ma_lop_hoc_phan', $ma_lop_hoc_phan)
        ->firstOrFail();

    $dsSinhVien = DangKyHocPhan::with('sinhVien')
        ->where('ma_lop_hoc_phan', $ma_lop_hoc_phan)
        ->orderBy('ma_sinh_vien')
        ->get();

    // 1. Mở file mẫu của bạn
    $templatePath = storage_path('app/templates/diem-danh.xlsx');
    $spreadsheet = IOFactory::load($templatePath);
    $sheet = $spreadsheet->getActiveSheet();

    // 2. Điền thông tin lớp học phần đúng theo tọa độ trong file mẫu
    $sheet->setCellValue('D3', $lhp->ma_lop_hoc_phan);
    $sheet->setCellValue(
        'M3',
        ($lhp->hocKy->ten_hoc_ky ?? $lhp->ma_hoc_ky) . ' (' . ($lhp->hocKy->namHoc->ten_nam_hoc ?? $lhp->hocKy->ma_nam_hoc ?? '') . ')'
    );
    $sheet->setCellValue('D4', $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc);
    $sheet->setCellValue('M4', $lhp->monHoc->so_tin_chi ?? '');
    $sheet->setCellValue('D5', $lhp->giangVien->ho_ten ?? 'Chưa phân công');
    $sheet->setCellValue('M5', trim(($lhp->thu ?? '') . ' - ' . ($lhp->ca_hoc ?? ''), ' -'));
    $sheet->setCellValue('D6', $dsSinhVien->count() . ' sinh viên');

    // 3. Đổ danh sách sinh viên từ dòng 10 trở xuống
    $row = 10;
    foreach ($dsSinhVien as $index => $dk) {
        $sheet->setCellValue("A{$row}", $index + 1);
        $sheet->setCellValue("B{$row}", $dk->sinhVien->ho_ten ?? '');
        $sheet->setCellValueExplicit("C{$row}", (string) $dk->ma_sinh_vien, DataType::TYPE_STRING);
        $sheet->getRowDimension($row)->setRowHeight(22);
        $row++;
    }

    // 4. Kẻ khung & căn lề cho vùng dữ liệu sinh viên
    if ($dsSinhVien->isNotEmpty()) {
        $lastRow = $row - 1;
        $sheet->getStyle("A10:W{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getStyle("A10:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("C10:W{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    // 5. Xuất file .xlsx chuẩn tải về trình duyệt
    $fileName = 'DiemDanh_' . $lhp->ma_lop_hoc_phan . '.xlsx';
    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

    return response()->streamDownload(function () use ($writer) {
        $writer->save('php://output');
    }, $fileName, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Cache-Control' => 'max-age=0',
    ]);
}
}