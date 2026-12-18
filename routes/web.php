<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SinhVienController;
use App\Http\Controllers\Admin\GiangVienController;
use App\Http\Controllers\Admin\KhoaLopController;
use App\Http\Controllers\Admin\NamHocHocKyController;
use App\Http\Controllers\Admin\MonHocController;
use App\Http\Controllers\Admin\LopHocPhanController;
use App\Http\Controllers\Admin\DiemSoController;

use App\Http\Controllers\Student\DangKyHocPhanController;
use App\Http\Controllers\Student\KetQuaHocTapController;
use App\Http\Controllers\Student\ThoiKhoaBieuController;

use App\Http\Controllers\AuthController;

// Trang chủ & Xác thực đăng nhập
Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Nhóm Route Admin
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    // 0. Dashboard (Hỗ trợ cả /admin và /admin/dashboard)
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Quản lý Sinh viên
    Route::get('/sinh-vien', [SinhVienController::class, 'index'])->name('sinh-vien.index');
    Route::post('/sinh-vien', [SinhVienController::class, 'store'])->name('sinh-vien.store');
    Route::put('/sinh-vien/{ma_sinh_vien}', [SinhVienController::class, 'update'])->name('sinh-vien.update');
    Route::delete('/sinh-vien/{ma_sinh_vien}', [SinhVienController::class, 'destroy'])->name('sinh-vien.destroy');

    // 2. Quản lý Giảng viên
    Route::get('/giang-vien', [GiangVienController::class, 'index'])->name('giang-vien.index');
    Route::post('/giang-vien', [GiangVienController::class, 'store'])->name('giang-vien.store');
    Route::put('/giang-vien/{ma_giang_vien}', [GiangVienController::class, 'update'])->name('giang-vien.update');
    Route::delete('/giang-vien/{ma_giang_vien}', [GiangVienController::class, 'destroy'])->name('giang-vien.destroy');

    // 3. Quản lý Khoa & Lớp sinh hoạt
    Route::get('/khoa-lop', [KhoaLopController::class, 'index'])->name('khoa-lop.index');
    Route::post('/khoa', [KhoaLopController::class, 'storeKhoa'])->name('khoa.store');
    Route::put('/khoa/{ma_khoa}', [KhoaLopController::class, 'updateKhoa'])->name('khoa.update');
    Route::delete('/khoa/{ma_khoa}', [KhoaLopController::class, 'destroyKhoa'])->name('khoa.destroy');

    // Xem danh sách lớp theo từng Khoa & Xem danh sách sinh viên theo từng Lớp sinh hoạt
    Route::get('/khoa/{ma_khoa}/lop', [KhoaLopController::class, 'danhSachLopTheoKhoa'])->name('khoa.lop');
    Route::get('/lop/{ma_lop}/sinh-vien', [KhoaLopController::class, 'danhSachSinhVienTheoLop'])->name('lop.sinh-vien');

    Route::post('/lop', [KhoaLopController::class, 'storeLop'])->name('lop.store');
    Route::put('/lop/{ma_lop}', [KhoaLopController::class, 'updateLop'])->name('lop.update');
    Route::delete('/lop/{ma_lop}', [KhoaLopController::class, 'destroyLop'])->name('lop.destroy');
    Route::post('/lop/{ma_lop}/sinh-vien/gan', [KhoaLopController::class, 'ganSinhVienVaoLop'])->name('lop.sinh-vien.gan');
    Route::delete('/lop/{ma_lop}/sinh-vien/{ma_sinh_vien}/go', [KhoaLopController::class, 'goSinhVienKhoiLop'])->name('lop.sinh-vien.go');

    // 4. Quản lý Năm học, Học kỳ & Khóa học
    Route::get('/nam-hoc', [NamHocHocKyController::class, 'index'])->name('nam-hoc-hoc-ky.index');
    Route::post('/nam-hoc', [NamHocHocKyController::class, 'storeNamHoc'])->name('nam-hoc.store');
    Route::delete('/nam-hoc/{ma_nam_hoc}', [NamHocHocKyController::class, 'destroyNamHoc'])->name('nam-hoc.destroy');

    Route::post('/hoc-ky', [NamHocHocKyController::class, 'storeHocKy'])->name('hoc-ky.store');
    Route::put('/hoc-ky/{ma_hoc_ky}', [NamHocHocKyController::class, 'updateHocKy'])->name('hoc-ky.update');
    Route::delete('/hoc-ky/{ma_hoc_ky}', [NamHocHocKyController::class, 'destroyHocKy'])->name('hoc-ky.destroy');
    Route::patch('/hoc-ky/{ma_hoc_ky}/set-current', [NamHocHocKyController::class, 'setCurrentHocKy'])->name('hoc-ky.set-current');

    Route::post('/khoa-hoc', [NamHocHocKyController::class, 'storeKhoaHoc'])->name('khoa-hoc.store');
    Route::put('/khoa-hoc/{ma_khoa_hoc}', [NamHocHocKyController::class, 'updateKhoaHoc'])->name('khoa-hoc.update');
    Route::delete('/khoa-hoc/{ma_khoa_hoc}', [NamHocHocKyController::class, 'destroyKhoaHoc'])->name('khoa-hoc.destroy');

    // 5. Quản lý Môn học
    Route::get('/mon-hoc', [MonHocController::class, 'index'])->name('mon-hoc.index');
    Route::post('/mon-hoc', [MonHocController::class, 'store'])->name('mon-hoc.store');
    Route::put('/mon-hoc/{ma_mon_hoc}', [MonHocController::class, 'update'])->name('mon-hoc.update');
    Route::delete('/mon-hoc/{ma_mon_hoc}', [MonHocController::class, 'destroy'])->name('mon-hoc.destroy');

    // 6. Quản lý Lớp học phần
    Route::get('/lop-hoc-phan', [LopHocPhanController::class, 'index'])->name('lop-hoc-phan.index');
    Route::post('/lop-hoc-phan', [LopHocPhanController::class, 'store'])->name('lop-hoc-phan.store');
    Route::post('/lop-hoc-phan/toggle-dot-dang-ky', [LopHocPhanController::class, 'toggleDotDangKy'])->name('lop-hoc-phan.toggle-dot');
    Route::put('/lop-hoc-phan/{ma_lop_hoc_phan}', [LopHocPhanController::class, 'update'])->name('lop-hoc-phan.update');
    Route::delete('/lop-hoc-phan/{ma_lop_hoc_phan}', [LopHocPhanController::class, 'destroy'])->name('lop-hoc-phan.destroy');

    // Quản lý Sinh viên trong từng Lớp học phần
    Route::get('/lop-hoc-phan/{ma_lop_hoc_phan}/sinh-vien', [LopHocPhanController::class, 'danhSachSinhVien'])->name('lop-hoc-phan.sinh-vien');
    Route::post('/lop-hoc-phan/{ma_lop_hoc_phan}/sinh-vien', [LopHocPhanController::class, 'themSinhVien'])->name('lop-hoc-phan.them-sinh-vien');
    Route::delete('/lop-hoc-phan/{ma_lop_hoc_phan}/sinh-vien/{ma_dang_ky}', [LopHocPhanController::class, 'xoaSinhVien'])->name('lop-hoc-phan.xoa-sinh-vien');

    // 7. Quản lý Điểm số
    Route::get('/diem-so', [DiemSoController::class, 'index'])->name('diem-so.index');
    Route::post('/diem-so/luu-tat-ca', [DiemSoController::class, 'luuTatCa'])->name('diem-so.luu-tat-ca');
    Route::post('/diem-so/luu-mot-sv', [DiemSoController::class, 'luuMotSinhVien'])->name('diem-so.luu-mot');

    //exel
    Route::get('/lop-hoc-phan/{ma_lop_hoc_phan}/xuat-diem-danh', [LopHocPhanController::class, 'xuatExcelDiemDanh'])
    ->name('lop-hoc-phan.xuat-diem-danh');
});

// Nhóm Route Sinh viên
Route::prefix('student')->name('student.')->middleware('role:student')->group(function () {
    Route::get('/dang-ky-hoc-phan', [DangKyHocPhanController::class, 'index'])->name('dang-ky.index');
    Route::post('/dang-ky-hoc-phan/{ma_lop_hoc_phan}', [DangKyHocPhanController::class, 'dangKy'])->name('dang-ky.store');
    Route::delete('/dang-ky-hoc-phan/{ma_dang_ky}', [DangKyHocPhanController::class, 'huyDangKy'])->name('dang-ky.destroy');

    Route::get('/ket-qua-hoc-tap', [KetQuaHocTapController::class, 'index'])->name('ket-qua-hoc-tap');

    Route::get('/thoi-khoa-bieu', [ThoiKhoaBieuController::class, 'index'])->name('thoi-khoa-bieu');
});