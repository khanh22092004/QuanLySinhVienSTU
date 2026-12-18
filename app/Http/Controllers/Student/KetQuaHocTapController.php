<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\DangKyHocPhan;
use App\Models\DiemSo;
use App\Models\HocKy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KetQuaHocTapController extends Controller
{
    public function index(Request $request)
    {
        $maSV = session('ma_sinh_vien');
        if (!$maSV) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập cổng sinh viên!');
        }

        $sinhVien = SinhVien::with(['lopSinhHoat.khoa', 'lopSinhHoat.khoaHoc'])
            ->where('ma_sinh_vien', $maSV)
            ->firstOrFail();

        $dsDangKy = DangKyHocPhan::with([
            'lopHocPhan.monHoc',
            'lopHocPhan.hocKy.namHoc',
            'lopHocPhan.giangVien',
        ])
            ->where('ma_sinh_vien', $sinhVien->ma_sinh_vien)
            ->get();

        $dsDiem = DiemSo::where('ma_sinh_vien', $sinhVien->ma_sinh_vien)
            ->get()
            ->keyBy('ma_lop_hoc_phan');

        $maHocKys = $dsDangKy->pluck('lopHocPhan.ma_hoc_ky')->unique()->filter();
        $hocKys = HocKy::with('namHoc')
            ->whereIn('ma_hoc_ky', $maHocKys)
            ->orderBy('ngay_bat_dau', 'desc')
            ->get();

        $maHocKyChon = (string) $request->input('ma_hoc_ky', '');

        $tatCaKetQua = $dsDangKy->map(function ($dk) use ($dsDiem) {
            $lhp = $dk->lopHocPhan;
            $mh = $lhp->monHoc ?? null;
            $diem = $dsDiem->get($lhp->ma_lop_hoc_phan ?? '');

            $tk = $diem->diem_tong_ket ?? null;

            return (object) [
                'ma_hoc_ky'      => $lhp->ma_hoc_ky ?? '',
                'ten_hoc_ky'     => ($lhp->hocKy->ten_hoc_ky ?? '') . ' (' . ($lhp->hocKy->namHoc->ten_nam_hoc ?? '') . ')',
                'ngay_bat_dau'   => $lhp->hocKy->ngay_bat_dau ?? '1970-01-01',
                'ma_lop_hp'      => $lhp->ma_lop_hoc_phan ?? '',
                'ma_mon_hoc'     => $mh->ma_mon_hoc ?? ($lhp->ma_mon_hoc ?? ''),
                'ten_mon_hoc'    => $mh->ten_mon_hoc ?? 'N/A',
                'so_tin_chi'     => (int) ($mh->so_tin_chi ?? 0),
                'trong_so'       => ($mh->trong_so_QT ?? 20) . '/' . ($mh->trong_so_GK ?? 30) . '/' . ($mh->trong_so_CK ?? 50),
                'diem_qua_trinh' => $diem->diem_qua_trinh ?? null,
                'diem_giua_ky'   => $diem->diem_giua_ky ?? null,
                'diem_cuoi_ky'   => $diem->diem_cuoi_ky ?? null,
                'diem_tong_ket'  => $tk,
                'dat'            => $tk !== null ? ($tk >= 4.5) : null,
            ];
        })->sortByDesc('ngay_bat_dau')->values();

        $monDaCoDiem = $tatCaKetQua->filter(fn($item) => $item->diem_tong_ket !== null);
        $monDat = $monDaCoDiem->filter(fn($item) => $item->dat === true);
        $monRot = $monDaCoDiem->filter(fn($item) => $item->dat === false);

        $tongTinChiDaHoc = $monDaCoDiem->sum('so_tin_chi');
        $tinChiTichLuy = $monDat->sum('so_tin_chi');

        $gpaHe10 = $tongTinChiDaHoc > 0
            ? round($monDaCoDiem->sum(fn($m) => $m->diem_tong_ket * $m->so_tin_chi) / $tongTinChiDaHoc, 2)
            : 0;

        $ketQuaHienThi = $maHocKyChon !== ''
        ? $tatCaKetQua->where('ma_hoc_ky', $maHocKyChon)->values()
        : $tatCaKetQua;

        $ketQuaTheoKy = $ketQuaHienThi->groupBy('ten_hoc_ky');

        return view('student.ket-qua-hoc-tap', compact(
            'sinhVien',
            'hocKys',
            'maHocKyChon',
            'ketQuaTheoKy',
            'tongTinChiDaHoc',
            'tinChiTichLuy',
            'gpaHe10',
            'monDat',
            'monRot'
        ));
    }
}