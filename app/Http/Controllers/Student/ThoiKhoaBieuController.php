<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\HocKy;
use App\Models\DangKyHocPhan;
use Illuminate\Http\Request;

class ThoiKhoaBieuController extends Controller
{
    public function index(Request $request)
    {
        $maSV = session('ma_sinh_vien');
        if (!$maSV) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập cổng sinh viên!');
        }

        $sinhVien = SinhVien::with(['lopSinhHoat.khoa'])->where('ma_sinh_vien', $maSV)->firstOrFail();

        // Lấy danh sách học kỳ (ưu tiên học kỳ hiện hành lên đầu)
        $hocKys = HocKy::with('namHoc')
            ->orderByDesc('is_current')
            ->orderByDesc('ngay_bat_dau')
            ->get();

        $hkHienHanh = $hocKys->firstWhere('is_current', 1) ?? $hocKys->first();
        $maHocKyChon = $request->input('ma_hoc_ky', $hkHienHanh->ma_hoc_ky ?? '');
        $hocKyDangXem = $hocKys->firstWhere('ma_hoc_ky', $maHocKyChon);

        $dsDangKy = collect();
        if ($maHocKyChon) {
            $dsDangKy = DangKyHocPhan::with(['lopHocPhan.monHoc', 'lopHocPhan.giangVien'])
                ->where('ma_sinh_vien', $sinhVien->ma_sinh_vien)
                ->whereHas('lopHocPhan', fn($q) => $q->where('ma_hoc_ky', $maHocKyChon))
                ->get();
        }

        return view('student.thoi-khoa-bieu', compact(
            'sinhVien',
            'hocKys',
            'hocKyDangXem',
            'maHocKyChon',
            'dsDangKy'
        ));
    }
}