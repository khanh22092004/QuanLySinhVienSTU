<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HocKy;
use App\Models\Khoa;
use App\Models\LopHocPhan;
use App\Models\DangKyHocPhan;
use App\Models\DiemSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiemSoController extends Controller
{
    public function index(Request $request)
    {
        $hocKys = HocKy::with('namHoc')->orderBy('ngay_bat_dau', 'desc')->get();
        $hkHienHanh = HocKy::where('is_current', 1)->first();
        $maHocKy = $request->get('ma_hoc_ky', $hkHienHanh->ma_hoc_ky ?? ($hocKys->first()->ma_hoc_ky ?? ''));
        $khoaDaoTaos = Khoa::where('loai_khoa', 'Khoa đào tạo')->orderBy('ten_khoa')->get();

        $dsLopTrongKy = LopHocPhan::with(['monHoc.khoaDaoTaos', 'khoaHoc', 'giangVien'])
            ->where('ma_hoc_ky', $maHocKy)
            ->orderBy('ma_lop_hoc_phan')
            ->get();

        $maKhoaChon = (string) $request->get('ma_khoa', '');
        $maMonChon  = (string) $request->get('ma_mon_hoc', '');
        $keyword    = trim((string) $request->get('keyword', ''));
        $maLHPChon  = (string) $request->get('ma_lop_hoc_phan', '');

        $lhpDangChon    = null;
        $dsSinhVienDiem = collect();
        $dsLopPhanTrang = null;
        $tsQT = 20;
        $tsGK = 30;
        $tsCK = 50;

        if ($maLHPChon !== '') {
            $lhpDangChon = LopHocPhan::with(['monHoc.khoaDaoTaos', 'khoaHoc', 'giangVien', 'hocKy.namHoc'])->find($maLHPChon);

            if ($lhpDangChon) {
                if ($maKhoaChon === '') {
                    $maKhoaChon = $lhpDangChon->monHoc?->khoaDaoTaos->first()?->ma_khoa ?? '';
                }
                $maMonChon = $lhpDangChon->ma_mon_hoc;

                $mh   = $lhpDangChon->monHoc;
                $tsQT = (int) ($mh->trong_so_QT ?? 20);
                $tsGK = (int) ($mh->trong_so_GK ?? 30);
                $tsCK = (int) ($mh->trong_so_CK ?? 50);

                $dsDangKy = DangKyHocPhan::with('sinhVien')
                    ->where('ma_lop_hoc_phan', $lhpDangChon->ma_lop_hoc_phan)
                    ->orderBy('ma_sinh_vien')
                    ->get();

                $dsDiemHienCo = DiemSo::where('ma_lop_hoc_phan', $lhpDangChon->ma_lop_hoc_phan)
                    ->get()
                    ->keyBy('ma_sinh_vien');

                $dsSinhVienDiem = $dsDangKy->map(function ($dk) use ($dsDiemHienCo) {
                    $diem = $dsDiemHienCo->get($dk->ma_sinh_vien);
                    return (object) [
                        'ma_sinh_vien'   => $dk->ma_sinh_vien,
                        'ho_ten'         => $dk->sinhVien->ho_ten ?? 'N/A',
                        'ma_lop'         => $dk->sinhVien->ma_lop ?? 'N/A',
                        'diem_qua_trinh' => $diem->diem_qua_trinh ?? null,
                        'diem_giua_ky'   => $diem->diem_giua_ky ?? null,
                        'diem_cuoi_ky'   => $diem->diem_cuoi_ky ?? null,
                        'diem_tong_ket'  => $diem->diem_tong_ket ?? null,
                    ];
                });
            }
        } else {
            $queryLop = LopHocPhan::with(['monHoc.khoaDaoTaos', 'khoaHoc', 'giangVien'])
                ->where('ma_hoc_ky', $maHocKy);

            if ($request->filled('ma_khoa')) {
                $queryLop->whereHas('monHoc.khoaDaoTaos', function ($q) use ($maKhoaChon) {
                    $q->where('khoa.ma_khoa', $maKhoaChon);
                });
            }

            if ($request->filled('ma_mon_hoc')) {
                $queryLop->where('ma_mon_hoc', $maMonChon);
            }

            if ($request->filled('keyword')) {
                $queryLop->where('ma_lop_hoc_phan', 'like', "%{$keyword}%");
            }

            $dsLopPhanTrang = $queryLop->orderBy('ma_lop_hoc_phan')
                ->paginate(10)
                ->withQueryString();
        }

        $duLieuLoc = $dsLopTrongKy->map(fn($lhp) => [
            'ma_khoas' => $lhp->monHoc?->khoaDaoTaos->pluck('ma_khoa')->values()->toArray() ?? [],
            'ma_mon'   => $lhp->ma_mon_hoc,
            'ten_mon'  => $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc,
        ])->values();

        return view('admin.diem-so', compact(
            'hocKys', 'maHocKy', 'khoaDaoTaos', 'maKhoaChon', 'maMonChon', 'keyword',
            'maLHPChon', 'lhpDangChon', 'dsSinhVienDiem', 'dsLopPhanTrang',
            'duLieuLoc', 'tsQT', 'tsGK', 'tsCK'
        ));
    }

    public function luuMotSinhVien(Request $request)
    {
        $request->validate([
            'ma_lop_hoc_phan' => 'required|exists:lop_hoc_phan,ma_lop_hoc_phan',
            'ma_sinh_vien'    => 'required|exists:sinh_vien,ma_sinh_vien',
            'diem_qua_trinh'  => 'nullable|numeric|min:0|max:10',
            'diem_giua_ky'    => 'nullable|numeric|min:0|max:10',
            'diem_cuoi_ky'    => 'nullable|numeric|min:0|max:10',
        ]);

        $lhp = LopHocPhan::with('monHoc')->findOrFail($request->ma_lop_hoc_phan);
        if ($lhp->trang_thai_dang_ky) {
            return back()->withErrors('Lớp học phần đang mở đăng ký, vui lòng ĐÓNG đợt đăng ký trước khi nhập điểm!');
        }

        $this->capNhatHoacTaoDiem($lhp, $request->ma_sinh_vien, $request->diem_qua_trinh, $request->diem_giua_ky, $request->diem_cuoi_ky);
        return back()->with('success', "Đã lưu điểm cho sinh viên {$request->ma_sinh_vien}!");
    }

    public function luuTatCa(Request $request)
    {
        $request->validate([
            'ma_lop_hoc_phan'       => 'required|exists:lop_hoc_phan,ma_lop_hoc_phan',
            'diem'                  => 'required|array',
            'diem.*.diem_qua_trinh' => 'nullable|numeric|min:0|max:10',
            'diem.*.diem_giua_ky'   => 'nullable|numeric|min:0|max:10',
            'diem.*.diem_cuoi_ky'   => 'nullable|numeric|min:0|max:10',
        ]);

        $lhp = LopHocPhan::with('monHoc')->findOrFail($request->ma_lop_hoc_phan);
        if ($lhp->trang_thai_dang_ky) {
            return back()->withErrors('Lớp học phần đang mở đăng ký, vui lòng ĐÓNG đợt đăng ký trước khi nhập điểm!');
        }

        DB::transaction(function () use ($lhp, $request) {
            foreach ($request->diem as $maSV => $d) {
                $qt = $d['diem_qua_trinh'] ?? null;
                $gk = $d['diem_giua_ky'] ?? null;
                $ck = $d['diem_cuoi_ky'] ?? null;
                if ($qt === null && $gk === null && $ck === null) continue;
                $this->capNhatHoacTaoDiem($lhp, $maSV, $qt, $gk, $ck);
            }
        });

        return back()->with('success', "Đã lưu toàn bộ bảng điểm lớp {$lhp->ma_lop_hoc_phan}!");
    }

    private function capNhatHoacTaoDiem(LopHocPhan $lhp, string $maSV, $qt, $gk, $ck): void
    {
        $mh = $lhp->monHoc;
        $tsQT = (float) ($mh->trong_so_QT ?? 20);
        $tsGK = (float) ($mh->trong_so_GK ?? 30);
        $tsCK = (float) ($mh->trong_so_CK ?? 50);

        $diemQT = ($qt !== null && $qt !== '') ? round((float) $qt, 1) : null;
        $diemGK = ($gk !== null && $gk !== '') ? round((float) $gk, 1) : null;
        $diemCK = ($ck !== null && $ck !== '') ? round((float) $ck, 1) : null;

        $diemTK = null;
        if ($diemQT !== null && $diemGK !== null && $diemCK !== null) {
            $tongTS = ($tsQT + $tsGK + $tsCK) ?: 100;
            $diemTK = round((($diemQT * $tsQT) + ($diemGK * $tsGK) + ($diemCK * $tsCK)) / $tongTS, 1);
        }

        $banGhi = DiemSo::where('ma_lop_hoc_phan', $lhp->ma_lop_hoc_phan)->where('ma_sinh_vien', $maSV)->first();
        $data = [
            'diem_qua_trinh' => $diemQT,
            'diem_giua_ky'   => $diemGK,
            'diem_cuoi_ky'   => $diemCK,
            'diem_tong_ket'  => $diemTK,
        ];

        $banGhi ? $banGhi->update($data) : DiemSo::create(array_merge($data, [
            'ma_diem'         => 'DIEM_' . $maSV . '_' . time() . rand(10, 99),
            'ma_sinh_vien'    => $maSV,
            'ma_lop_hoc_phan' => $lhp->ma_lop_hoc_phan,
        ]));
    }
}