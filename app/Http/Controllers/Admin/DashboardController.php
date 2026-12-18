<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\GiangVien;
use App\Models\LopHocPhan;
use App\Models\MonHoc;
use App\Models\HocKy;

class DashboardController extends Controller
{
    public function index()
    {
        $hkHienHanh = HocKy::with('namHoc')->where('is_current', 1)->first();

        $tongSinhVien = SinhVien::count();
        $tongGiangVien = GiangVien::count();
        $tongMonHoc = MonHoc::count();

        $queryLHP = LopHocPhan::query();
        if ($hkHienHanh) {
            $queryLHP->where('ma_hoc_ky', $hkHienHanh->ma_hoc_ky);
        }
        $tongLopHocPhan = (clone $queryLHP)->count();
        $soLopDangMoDK = (clone $queryLHP)->where('trang_thai_dang_ky', 1)->count();

        return view('admin.dashboard', compact(
            'hkHienHanh',
            'tongSinhVien',
            'tongGiangVien',
            'tongLopHocPhan',
            'soLopDangMoDK',
            'tongMonHoc'
        ));
    }
}