<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SinhVien;
use App\Models\Khoa;
use App\Models\DiemSo;
use App\Models\DangKyHocPhan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SinhVienController extends Controller
{
    // 1. Hiển thị danh sách Sinh viên + Tìm kiếm + Lọc theo Khoa đào tạo
    public function index(Request $request)
    {
        $query = SinhVien::with(['khoa', 'lopSinhHoat.khoa']);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('ma_sinh_vien', 'like', "%$kw%")
                  ->orWhere('ho_ten', 'like', "%$kw%");
            });
        }

        if ($request->filled('ma_khoa')) {
            $query->where('ma_khoa', $request->ma_khoa);
        }

        $sinhViens = $query->paginate(10)->withQueryString();

        // Chỉ lấy các Khoa đào tạo
        $khoas = Khoa::where('loai_khoa', 'Khoa đào tạo')->get();

        return view('admin.sinh-vien', compact('sinhViens', 'khoas'));
    }

    // 2. Thêm mới sinh viên (chỉ chọn Khoa, chưa xếp lớp)
    public function store(Request $request)
    {
        $request->validate([
            'ma_sinh_vien'  => ['required', 'unique:sinh_vien,ma_sinh_vien', 'regex:/^DH\d{1,9}$/'],
            'ho_ten'        => 'required|chi_nhap_chu',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa đào tạo'),
            ],
            'so_dien_thoai' => ['required', 'regex:/^[0-9]{10}$/', 'unique:sinh_vien,so_dien_thoai'],
        ], [
            'ma_sinh_vien.required'  => 'Vui lòng nhập MSSV!',
            'ma_sinh_vien.unique'    => 'Mã sinh viên này đã tồn tại!',
            'ma_sinh_vien.regex'     => 'MSSV phải bắt đầu bằng "DH" và theo sau tối đa 9 chữ số!',
            'ho_ten.required'        => 'Vui lòng nhập họ tên!',
            'ho_ten.chi_nhap_chu'    => 'Họ tên chỉ được nhập chữ cái và khoảng trắng!',
            'ma_khoa.required'       => 'Vui lòng chọn Khoa đào tạo!',
            'ma_khoa.exists'         => 'Khoa đào tạo không hợp lệ!',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại!',
            'so_dien_thoai.regex'    => 'Số điện thoại không được chứa chữ và phải nhập đủ 10 số!',
            'so_dien_thoai.unique'   => 'Số điện thoại này đã được sử dụng!',
        ]);

        SinhVien::create([
            'ma_sinh_vien'  => $request->ma_sinh_vien,
            'ho_ten'        => $request->ho_ten,
            'gioi_tinh'     => $request->gioi_tinh,
            'ngay_sinh'     => $request->ngay_sinh,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_khoa'       => $request->ma_khoa,
            'ma_lop'        => null,
        ]);

        return redirect()->back()->with('success', 'Thêm sinh viên thành công!');
    }

    // 3. Cập nhật sinh viên (chỉ chọn Khoa, không chọn lớp)
    public function update(Request $request, $ma_sinh_vien)
    {
        $request->validate([
            'ho_ten'        => 'required|chi_nhap_chu',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa đào tạo'),
            ],
            'so_dien_thoai' => ['required', 'regex:/^[0-9]{10}$/', 'unique:sinh_vien,so_dien_thoai,' . $ma_sinh_vien . ',ma_sinh_vien'],
        ], [
            'ho_ten.required'        => 'Vui lòng nhập họ tên!',
            'ho_ten.chi_nhap_chu'    => 'Họ tên chỉ được nhập chữ cái và khoảng trắng!',
            'ma_khoa.required'       => 'Vui lòng chọn Khoa đào tạo!',
            'ma_khoa.exists'         => 'Khoa đào tạo không hợp lệ!',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại!',
            'so_dien_thoai.regex'    => 'Số điện thoại không được chứa chữ và phải nhập đủ 10 số!',
            'so_dien_thoai.unique'   => 'Số điện thoại này đã được sử dụng!',
        ]);

        $sv = SinhVien::findOrFail($ma_sinh_vien);
        $sv->update([
            'ho_ten'        => $request->ho_ten,
            'gioi_tinh'     => $request->gioi_tinh,
            'ngay_sinh'     => $request->ngay_sinh,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_khoa'       => $request->ma_khoa,
        ]);

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // 4. Xóa sinh viên
    public function destroy($ma_sinh_vien)
    {
        $sv = SinhVien::findOrFail($ma_sinh_vien);

        // 1. Chặn xóa nếu sinh viên đã có điểm số
        $daCoDiem = DiemSo::where('ma_sinh_vien', $sv->ma_sinh_vien)->exists();
        if ($daCoDiem) {
            return redirect()->back()->withErrors(
                "Không thể xóa sinh viên {$sv->ho_ten} ({$sv->ma_sinh_vien}) vì sinh viên đã có dữ liệu điểm số!"
            );
        }

        // 2. Chặn xóa nếu sinh viên đã có dữ liệu đăng ký học phần
        $daDangKyHP = DangKyHocPhan::where('ma_sinh_vien', $sv->ma_sinh_vien)->exists();
        if ($daDangKyHP) {
            return redirect()->back()->withErrors(
                "Không thể xóa sinh viên {$sv->ho_ten} ({$sv->ma_sinh_vien}) vì sinh viên đã đăng ký lớp học phần!"
            );
        }

        // Xóa tài khoản đi kèm (nếu có) trước khi xóa sinh viên
        if ($sv->ma_tai_khoan) {
            \App\Models\TaiKhoan::where('ma_tai_khoan', $sv->ma_tai_khoan)->delete();
        }

        $sv->delete();

        return redirect()->back()->with('success', "Đã xóa sinh viên {$sv->ho_ten} ({$sv->ma_sinh_vien})!");
    }
}