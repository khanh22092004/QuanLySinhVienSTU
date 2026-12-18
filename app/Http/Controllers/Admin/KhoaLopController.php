<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Khoa;
use App\Models\LopSinhHoat;
use App\Models\KhoaHoc;
use App\Models\GiangVien;
use App\Models\SinhVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KhoaLopController extends Controller
{
    // 1. Trang chính: Chỉ hiển thị Danh sách Khoa
    public function index(Request $request)
    {
        $queryKhoa = Khoa::withCount('lopSinhHoats');

        if ($request->filled('keyword_khoa')) {
            $kwKhoa = $request->keyword_khoa;
            $queryKhoa->where(function ($q) use ($kwKhoa) {
                $q->where('ma_khoa', 'like', "%$kwKhoa%")
                  ->orWhere('ten_khoa', 'like', "%$kwKhoa%");
            });
        }

        if ($request->filled('loai_khoa')) {
            $queryKhoa->where('loai_khoa', $request->loai_khoa);
        }

        $khoas = $queryKhoa->get();
        $tongSoKhoa = Khoa::count();
        $tongSoLop  = LopSinhHoat::count();

        return view('admin.khoa-lop', compact(
            'khoas',
            'tongSoKhoa',
            'tongSoLop'
        ));
    }

    // 2. Trang xem danh sách Lớp sinh hoạt của từng Khoa
    public function danhSachLopTheoKhoa(Request $request, $ma_khoa)
    {
        $khoa = Khoa::findOrFail($ma_khoa);

        $queryLop = LopSinhHoat::with(['khoa', 'khoaHoc', 'giangVien'])
            ->withCount('sinhViens')
            ->where('ma_khoa', $ma_khoa);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $queryLop->where(function ($q) use ($kw) {
                $q->where('ma_lop', 'like', "%$kw%")
                  ->orWhere('ten_lop', 'like', "%$kw%");
            });
        }

        $lops        = $queryLop->orderBy('ma_lop')->paginate(10)->withQueryString();
        $khoaDaoTaos = Khoa::where('loai_khoa', 'Khoa đào tạo')->get();
        $khoaHocs    = KhoaHoc::all();
        $giangViens  = GiangVien::all();

        return view('admin.khoa-lop-danh-sach', compact(
            'khoa',
            'lops',
            'khoaDaoTaos',
            'khoaHocs',
            'giangViens'
        ));
    }

    // 3. Trang xem danh sách Sinh viên của từng Lớp sinh hoạt
 public function danhSachSinhVienTheoLop(Request $request, $ma_lop)
{
    $lop = LopSinhHoat::with(['khoa', 'khoaHoc', 'giangVien'])->findOrFail($ma_lop);

    $querySV = SinhVien::where('ma_lop', $ma_lop);

    if ($request->filled('keyword')) {
        $kw = $request->keyword;
        $querySV->where(function ($q) use ($kw) {
            $q->where('ma_sinh_vien', 'like', "%$kw%")
              ->orWhere('ho_ten', 'like', "%$kw%");
        });
    }

    $sinhViens = $querySV->orderBy('ma_sinh_vien')->get();

    // Lọc sinh viên cùng Khoa với lớp và đang chưa xếp lớp
    $sinhVienChuaXepLop = SinhVien::where('ma_khoa', $lop->ma_khoa)
        ->whereNull('ma_lop')
        ->orderBy('ma_sinh_vien')
        ->get();

    return view('admin.lop-sinh-vien', compact('lop', 'sinhViens', 'sinhVienChuaXepLop'));
}

public function ganSinhVienVaoLop(Request $request, $ma_lop)
{
    $lop = LopSinhHoat::findOrFail($ma_lop);

    $request->validate([
        'ma_sinh_viens'   => 'required|array|min:1',
        'ma_sinh_viens.*' => 'exists:sinh_vien,ma_sinh_vien',
    ], [
        'ma_sinh_viens.required' => 'Vui lòng tích chọn ít nhất 1 sinh viên!',
        'ma_sinh_viens.min'      => 'Vui lòng tích chọn ít nhất 1 sinh viên!',
    ]);

    $soLuong = SinhVien::whereIn('ma_sinh_vien', $request->ma_sinh_viens)
        ->where('ma_khoa', $lop->ma_khoa)
        ->whereNull('ma_lop')
        ->update(['ma_lop' => $lop->ma_lop]);

    if ($soLuong === 0) {
        return redirect()->back()->withErrors('Không có sinh viên hợp lệ nào được thêm vào lớp!');
    }

    return redirect()->back()->with('success', "Đã thêm thành công {$soLuong} sinh viên vào lớp {$lop->ma_lop}!");
}

public function goSinhVienKhoiLop($ma_lop, $ma_sinh_vien)
{
    $sv = SinhVien::where('ma_lop', $ma_lop)->findOrFail($ma_sinh_vien);
    $sv->update(['ma_lop' => null]);

    return redirect()->back()->with('success', "Đã gỡ sinh viên {$sv->ho_ten} ({$sv->ma_sinh_vien}) khỏi lớp {$ma_lop}!");
}
    // ==================== XỬ LÝ KHOA ====================

    public function storeKhoa(Request $request)
    {
        $request->validate([
            'ma_khoa'   => ['required', 'unique:khoa,ma_khoa', 'regex:/^[A-Z0-9]{2,10}$/'],
            'ten_khoa'  => 'required|chi_nhap_chu',
            'loai_khoa' => 'required|in:Khoa đào tạo,Khoa giảng viên',
        ], [
            'ma_khoa.required'      => 'Vui lòng nhập Mã khoa!',
            'ma_khoa.unique'        => 'Mã khoa này đã tồn tại!',
            'ma_khoa.regex'         => 'Mã khoa chỉ gồm chữ in hoa và số (2-10 ký tự, VD: CNTT)!',
            'ten_khoa.required'     => 'Vui lòng nhập Tên khoa!',
            'ten_khoa.chi_nhap_chu' => 'Tên khoa chỉ được nhập chữ cái và khoảng trắng!',
        ]);

        Khoa::create($request->all());
        return redirect()->back()->with('success', 'Thêm Khoa mới thành công!');
    }

    public function updateKhoa(Request $request, $ma_khoa)
    {
        $request->validate([
            'ten_khoa'  => 'required|chi_nhap_chu',
            'loai_khoa' => 'required|in:Khoa đào tạo,Khoa giảng viên',
        ], [
            'ten_khoa.required'     => 'Vui lòng nhập Tên khoa!',
            'ten_khoa.chi_nhap_chu' => 'Tên khoa chỉ được nhập chữ cái và khoảng trắng!',
        ]);

        $khoa = Khoa::findOrFail($ma_khoa);
        $khoa->update($request->except('ma_khoa'));

        return redirect()->back()->with('success', 'Cập nhật thông tin Khoa thành công!');
    }

    public function destroyKhoa($ma_khoa)
    {
        $khoa = Khoa::findOrFail($ma_khoa);

        $coLop = DB::table('lop_sinh_hoat')->where('ma_khoa', $ma_khoa)->exists();
        $coGV  = DB::table('giang_vien')->where('ma_khoa', $ma_khoa)->exists();
        $coMon = DB::table('mon_hoc')->where('ma_khoa', $ma_khoa)->exists();

        if ($coLop || $coGV || $coMon) {
            return redirect()->back()->withErrors('Không thể xóa Khoa vì đang chứa Lớp sinh hoạt, Giảng viên hoặc Môn học trực thuộc!');
        }

        $khoa->delete();
        return redirect()->back()->with('success', 'Đã xóa Khoa thành công!');
    }

    // ==================== XỬ LÝ LỚP SINH HOẠT ====================

    public function storeLop(Request $request)
    {
        $request->validate([
            'ma_lop'        => ['required', 'unique:lop_sinh_hoat,ma_lop', 'regex:/^[A-Z0-9_]{3,15}$/'],
            'ten_lop'       => 'required',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa đào tạo'),
            ],
            'ma_khoa_hoc'   => 'required|exists:khoa_hoc,ma_khoa_hoc',
            'ma_giang_vien' => 'nullable|exists:giang_vien,ma_giang_vien',
        ], [
            'ma_lop.required'      => 'Vui lòng nhập Mã lớp!',
            'ma_lop.unique'        => 'Mã lớp sinh hoạt này đã tồn tại!',
            'ma_lop.regex'         => 'Mã lớp chỉ gồm chữ in hoa, số và dấu gạch dưới (VD: D22_TH01)!',
            'ten_lop.required'     => 'Vui lòng nhập Tên lớp!',
            'ma_khoa.required'     => 'Vui lòng chọn Khoa đào tạo!',
            'ma_khoa.exists'       => 'Lớp sinh hoạt chỉ được thuộc Khoa đào tạo!',
            'ma_khoa_hoc.required' => 'Vui lòng chọn Khóa học (Niên khóa)!',
        ]);

        LopSinhHoat::create($request->all());
        return redirect()->back()->with('success', 'Thêm Lớp sinh hoạt thành công!');
    }

    public function updateLop(Request $request, $ma_lop)
    {
        $request->validate([
            'ten_lop'       => 'required',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa đào tạo'),
            ],
            'ma_khoa_hoc'   => 'required|exists:khoa_hoc,ma_khoa_hoc',
            'ma_giang_vien' => 'nullable|exists:giang_vien,ma_giang_vien',
        ], [
            'ten_lop.required'     => 'Vui lòng nhập Tên lớp!',
            'ma_khoa.required'     => 'Vui lòng chọn Khoa đào tạo!',
            'ma_khoa.exists'       => 'Lớp sinh hoạt chỉ được thuộc Khoa đào tạo!',
            'ma_khoa_hoc.required' => 'Vui lòng chọn Khóa học!',
        ]);

        $lop = LopSinhHoat::findOrFail($ma_lop);
        $lop->update($request->except('ma_lop'));

        return redirect()->back()->with('success', 'Cập nhật Lớp sinh hoạt thành công!');
    }

    public function destroyLop($ma_lop)
    {
        $lop = LopSinhHoat::findOrFail($ma_lop);

        $coSV = DB::table('sinh_vien')->where('ma_lop', $ma_lop)->exists();
        if ($coSV) {
            return redirect()->back()->withErrors('Không thể xóa Lớp sinh hoạt vì vẫn còn sinh viên đang theo học!');
        }

        $lop->delete();
        return redirect()->back()->with('success', 'Đã xóa Lớp sinh hoạt thành công!');
    }
}