<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\HocKy;
use App\Models\KhoaHoc;
use App\Models\LopHocPhan;
use App\Models\DangKyHocPhan;
use App\Models\DiemSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DangKyHocPhanController extends Controller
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

        $hkHienHanh = HocKy::with('namHoc')->where('is_current', 1)->first();

        $maKhoaSV = $sinhVien->lopSinhHoat->ma_khoa ?? null;
        $maKhoaHocSV = $sinhVien->lopSinhHoat->ma_khoa_hoc ?? null;
        $namNhapHocSV = (int) ($sinhVien->lopSinhHoat->khoaHoc->nam_nhap_hoc ?? 0);

        $dsKhoaHocLoc = KhoaHoc::where('nam_nhap_hoc', '>=', $namNhapHocSV)
            ->orderBy('nam_nhap_hoc', 'asc')
            ->get();

        $maKhoaHocChon = $request->get('ma_khoa_hoc', $maKhoaHocSV);
        if (!$dsKhoaHocLoc->contains('ma_khoa_hoc', $maKhoaHocChon)) {
            $maKhoaHocChon = $maKhoaHocSV;
        }
        $dangXemKhoaKhac = ($maKhoaHocChon !== $maKhoaHocSV);

        $namBatDauNH = $hkHienHanh
            ? (int) substr($hkHienHanh->namHoc->ten_nam_hoc ?? date('Y'), 0, 4)
            : (int) date('Y');
        $quaHanDaoTao = ($namNhapHocSV > 0 && ($namBatDauNH - $namNhapHocSV) >= 6);
        $kyHienTaiCuaSV = $this->getHocKyThuCuaSinhVien($namNhapHocSV, $hkHienHanh);

        $dsDaDangKy = collect();
        if ($hkHienHanh) {
            $dsDaDangKy = DangKyHocPhan::with(['lopHocPhan.monHoc', 'lopHocPhan.giangVien'])
                ->where('ma_sinh_vien', $sinhVien->ma_sinh_vien)
                ->whereHas('lopHocPhan', fn($q) => $q->where('ma_hoc_ky', $hkHienHanh->ma_hoc_ky))
                ->get();
        }

        $dsMaMonDaDangKy = $dsDaDangKy->pluck('lopHocPhan.ma_mon_hoc')->filter()->toArray();
        $dsLichDaDangKy = $dsDaDangKy->map(function ($dk) {
            $lhp = $dk->lopHocPhan;
            return $lhp ? ($lhp->thu . '|' . ($lhp->ca_hoc ?? 'Ca 1')) : null;
        })->filter()->toArray();

        $dsMaMonDaDat = DiemSo::join('lop_hoc_phan', 'diem_so.ma_lop_hoc_phan', '=', 'lop_hoc_phan.ma_lop_hoc_phan')
            ->where('diem_so.ma_sinh_vien', $sinhVien->ma_sinh_vien)
            ->where('diem_so.diem_tong_ket', '>=', 4.5)
            ->pluck('lop_hoc_phan.ma_mon_hoc')
            ->unique()
            ->toArray();

        $tongTinChiDaDK = $dsDaDangKy->sum(fn($dk) => (int) ($dk->lopHocPhan->monHoc->so_tin_chi ?? 0));
        $tinChiToiDa = 24;

        $lopMoDangKy = collect();
        if ($hkHienHanh && !$quaHanDaoTao && $maKhoaSV && $maKhoaHocChon) {
            $query = LopHocPhan::with(['monHoc', 'giangVien', 'khoaHoc'])
                ->where('ma_hoc_ky', $hkHienHanh->ma_hoc_ky)
                ->whereHas('monHoc', function ($m) use ($maKhoaSV, $kyHienTaiCuaSV) {
                    $m->whereHas('khoaDaoTaos', fn($q) => $q->where('khoa.ma_khoa', $maKhoaSV))
                      ->where(function ($sub) use ($kyHienTaiCuaSV) {
                          $sub->whereNull('hoc_ky_du_kien')
                              ->orWhere('hoc_ky_du_kien', '<=', $kyHienTaiCuaSV);
                      });
                })
                ->where(function ($q) use ($maKhoaSV) {
                    $q->whereNull('ma_khoa_dao_tao')
                      ->orWhere('ma_khoa_dao_tao', $maKhoaSV);
                })
                ->where('ma_khoa_hoc', $maKhoaHocChon)
                ->where('trang_thai_dang_ky', 1)
                ->whereHas('khoaHoc', fn($q) => $q->where('nam_nhap_hoc', '>=', $namNhapHocSV));

            if ($request->filled('keyword')) {
                $kw = trim($request->keyword);
                $query->where(function ($q) use ($kw) {
                    $q->where('ma_lop_hoc_phan', 'like', "%{$kw}%")
                      ->orWhere('ma_mon_hoc', 'like', "%{$kw}%")
                      ->orWhereHas('monHoc', fn($m) => $m->where('ten_mon_hoc', 'like', "%{$kw}%"));
                });
            }

            $lopMoDangKy = $query->orderBy('ma_mon_hoc')->orderBy('ma_lop_hoc_phan')->get();
        }

        return view('student.dang-ky-hoc-phan', [
            'hkHienHanh'      => $hkHienHanh,
            'dsKhoaHocLoc'    => $dsKhoaHocLoc,
            'maKhoaHocSV'     => $maKhoaHocSV,
            'namNhapHocSV'    => $namNhapHocSV,
            'maKhoaHocChon'   => $maKhoaHocChon,
            'dangXemKhoaKhac' => $dangXemKhoaKhac,
            'quaHanDaoTao'    => $quaHanDaoTao,
            'lopMoDangKy'     => $lopMoDangKy,
            'dsDaDangKy'      => $dsDaDangKy,
            'dsMaMonDaDangKy' => $dsMaMonDaDangKy,
            'dsLichDaDangKy'  => $dsLichDaDangKy,
            'dsMaMonDaDat'    => $dsMaMonDaDat,
            'tongTinChiDaDK'  => $tongTinChiDaDK,
            'tinChiToiDa'     => $tinChiToiDa,
        ]);
    }

    public function dangKy(Request $request, $maLopHocPhan = null)
    {
        $maSV = session('ma_sinh_vien');
        if (!$maSV) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập cổng sinh viên!');
        }

        $maLHP = $maLopHocPhan ?? $request->input('ma_lop_hoc_phan');
        $sinhVien = SinhVien::with(['lopSinhHoat.khoaHoc'])->where('ma_sinh_vien', $maSV)->firstOrFail();
        $lhp = LopHocPhan::with(['monHoc.khoaDaoTaos', 'hocKy.namHoc', 'khoaHoc'])
            ->where('ma_lop_hoc_phan', $maLHP)
            ->firstOrFail();

        if (!$lhp->hocKy || !$lhp->hocKy->is_current) {
            return redirect()->back()->withErrors('Lớp học phần này không thuộc học kỳ đang mở đăng ký!');
        }

        if (!$lhp->trang_thai_dang_ky) {
            return redirect()->back()->withErrors('Cổng đăng ký của lớp học phần này đã đóng!');
        }

        $maKhoaSV = $sinhVien->lopSinhHoat->ma_khoa ?? null;
        $dsKhoaApDung = $lhp->monHoc?->khoaDaoTaos->pluck('ma_khoa')->toArray() ?? [];
        if (!$maKhoaSV || !in_array($maKhoaSV, $dsKhoaApDung) || ($lhp->ma_khoa_dao_tao && $lhp->ma_khoa_dao_tao !== $maKhoaSV)) {
            return redirect()->back()->withErrors('Môn học này không thuộc chương trình đào tạo của khoa bạn!');
        }

        $namNhapHocSV = (int) ($sinhVien->lopSinhHoat->khoaHoc->nam_nhap_hoc ?? 0);
        $namNhapHocLop = (int) ($lhp->khoaHoc->nam_nhap_hoc ?? 0);
        $namBatDauNH = (int) substr($lhp->hocKy->namHoc->ten_nam_hoc ?? date('Y'), 0, 4);

        if ($namNhapHocSV > 0 && ($namBatDauNH - $namNhapHocSV) >= 6) {
            return redirect()->back()->withErrors('Bạn đã vượt quá thời gian đào tạo tối đa (6 năm), không thể đăng ký học phần!');
        }

        if ($namNhapHocLop < $namNhapHocSV) {
            return redirect()->back()->withErrors('Bạn không thể đăng ký lớp học phần mở cho khóa trước khóa của mình!');
        }

        $kyHienTaiCuaSV = $this->getHocKyThuCuaSinhVien($namNhapHocSV, $lhp->hocKy);
        $hocKyDuKienMon = (int) ($lhp->monHoc->hoc_ky_du_kien ?? 1);
        if ($hocKyDuKienMon > $kyHienTaiCuaSV) {
            return redirect()->back()->withErrors(
                "Môn {$lhp->monHoc->ten_mon_hoc} thuộc Học kỳ {$hocKyDuKienMon} của chương trình đào tạo, bạn đang ở Học kỳ {$kyHienTaiCuaSV} nên chưa thể đăng ký!"
            );
        }

        $daDatMon = DiemSo::join('lop_hoc_phan', 'diem_so.ma_lop_hoc_phan', '=', 'lop_hoc_phan.ma_lop_hoc_phan')
            ->where('diem_so.ma_sinh_vien', $sinhVien->ma_sinh_vien)
            ->where('lop_hoc_phan.ma_mon_hoc', $lhp->ma_mon_hoc)
            ->where('diem_so.diem_tong_ket', '>=', 4.5)
            ->exists();

        if ($daDatMon) {
            return redirect()->back()->withErrors("Bạn đã đạt môn {$lhp->monHoc->ten_mon_hoc} (điểm >= 4.0), không thể đăng ký lại!");
        }

        $dsDaDangKyTrongKy = DangKyHocPhan::with('lopHocPhan.monHoc')
            ->where('ma_sinh_vien', $sinhVien->ma_sinh_vien)
            ->whereHas('lopHocPhan', fn($q) => $q->where('ma_hoc_ky', $lhp->ma_hoc_ky))
            ->get();

        foreach ($dsDaDangKyTrongKy as $dkCu) {
            $lhpCu = $dkCu->lopHocPhan;
            if (!$lhpCu) continue;

            if ($lhpCu->ma_mon_hoc === $lhp->ma_mon_hoc) {
                return redirect()->back()->withErrors("Bạn đã đăng ký môn {$lhp->monHoc->ten_mon_hoc} trong học kỳ này rồi!");
            }

            if ($lhpCu->thu === $lhp->thu && ($lhpCu->ca_hoc ?? 'Ca 1') === ($lhp->ca_hoc ?? 'Ca 1')) {
                return redirect()->back()->withErrors(
                    "Trùng lịch học vào {$lhp->thu} ({$lhp->ca_hoc}) với lớp {$lhpCu->ma_lop_hoc_phan} ({$lhpCu->monHoc->ten_mon_hoc})!"
                );
            }
        }

        $tongTinChiHienTai = $dsDaDangKyTrongKy->sum(fn($dk) => (int) ($dk->lopHocPhan->monHoc->so_tin_chi ?? 0));
        $tinChiMonMoi = (int) ($lhp->monHoc->so_tin_chi ?? 0);
        if (($tongTinChiHienTai + $tinChiMonMoi) > 24) {
            return redirect()->back()->withErrors("Vượt quá giới hạn 24 tín chỉ/học kỳ (hiện tại: {$tongTinChiHienTai} TC)!");
        }

        return DB::transaction(function () use ($sinhVien, $lhp) {
            $lhpLocked = LopHocPhan::where('ma_lop_hoc_phan', $lhp->ma_lop_hoc_phan)->lockForUpdate()->first();
            if ($lhpLocked->si_so_hien_tai >= $lhpLocked->si_so_toi_da) {
                return redirect()->back()->withErrors("Lớp {$lhpLocked->ma_lop_hoc_phan} đã đủ sĩ số tối đa!");
            }

            DangKyHocPhan::create([
                'ma_dang_ky'        => 'DK_' . $sinhVien->ma_sinh_vien . '_' . time() . rand(10, 99),
                'ma_sinh_vien'      => $sinhVien->ma_sinh_vien,
                'ma_lop_hoc_phan'   => $lhpLocked->ma_lop_hoc_phan,
                'thoi_gian_dang_ky' => now(),
                'trang_thai'        => 'Đã đăng ký',
            ]);

            $lhpLocked->increment('si_so_hien_tai');

            return redirect()->back()->with('success', "Đăng ký thành công lớp {$lhpLocked->ma_lop_hoc_phan} ({$lhp->monHoc->ten_mon_hoc} - {$lhpLocked->thu}, {$lhpLocked->ca_hoc})!");
        });
    }

    public function huyDangKy($id)
    {
        $maSV = session('ma_sinh_vien');
        if (!$maSV) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập cổng sinh viên!');
        }

        $dangKy = DangKyHocPhan::with(['lopHocPhan.hocKy', 'lopHocPhan.monHoc'])
            ->where('ma_sinh_vien', $maSV)
            ->where(fn($q) => $q->where('ma_dang_ky', $id)->orWhere('id', $id))
            ->firstOrFail();

        $lhp = $dangKy->lopHocPhan;

        if (!$lhp || !$lhp->hocKy || !$lhp->hocKy->is_current || !$lhp->trang_thai_dang_ky) {
            return redirect()->back()->withErrors('Đã hết thời hạn hủy đăng ký cho học phần này!');
        }

        $daCoDiem = DiemSo::where('ma_sinh_vien', $maSV)
            ->where('ma_lop_hoc_phan', $lhp->ma_lop_hoc_phan)
            ->exists();

        if ($daCoDiem) {
            return redirect()->back()->withErrors('Học phần đã có dữ liệu điểm số, không thể hủy đăng ký!');
        }

        DB::transaction(function () use ($dangKy, $lhp) {
            $tenMon = $lhp->monHoc->ten_mon_hoc ?? $lhp->ma_mon_hoc;
            $maLHP = $lhp->ma_lop_hoc_phan;

            $dangKy->delete();

            if ($lhp->si_so_hien_tai > 0) {
                $lhp->decrement('si_so_hien_tai');
            }

            session()->flash('success', "Đã hủy đăng ký lớp {$maLHP} ({$tenMon})!");
        });

        return redirect()->back();
    }

    private function getHocKyThuCuaSinhVien(int $namNhapHocSV, $hocKy): int
    {
        if (!$hocKy) {
            return 1;
        }
        $namBatDauNH = (int) substr($hocKy->namHoc->ten_nam_hoc ?? date('Y'), 0, 4);
        $tenHK = mb_strtolower($hocKy->ten_hoc_ky ?? '');
        $thuTuTrongNam = str_contains($tenHK, '2') ? 2 : 1;

        return max(1, ($namBatDauNH - $namNhapHocSV) * 2 + $thuTuTrongNam);
    }
}