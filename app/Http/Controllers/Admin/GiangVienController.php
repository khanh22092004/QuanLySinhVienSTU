<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GiangVien;
use App\Models\Khoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GiangVienController extends Controller
{
    public function index(Request $request)
    {
        $query = GiangVien::with('khoa');

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('ma_giang_vien', 'like', "%$kw%")
                  ->orWhere('ho_ten', 'like', "%$kw%");
            });
        }

        if ($request->filled('ma_khoa')) {
            $query->where('ma_khoa', $request->ma_khoa);
        }

        $giangViens = $query->paginate(10)->withQueryString();
        
        // Chỉ lấy danh sách các Khoa giảng viên
        $khoas = Khoa::where('loai_khoa', 'Khoa giảng viên')->get();

        return view('admin.giang-vien', compact('giangViens', 'khoas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ma_giang_vien' => ['required', 'unique:giang_vien,ma_giang_vien', 'regex:/^GV\d{1,4}$/'],
            'ho_ten'        => 'required|chi_nhap_chu',
            'hoc_vi'        => 'required|in:Thạc sĩ,Tiến sĩ',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa giảng viên'),
            ],
            'email'         => 'required|email|unique:giang_vien,email',
            'so_dien_thoai' => ['required', 'regex:/^[0-9]{10}$/', 'unique:giang_vien,so_dien_thoai'],
        ], [
            'ma_giang_vien.required' => 'Vui lòng nhập Mã giảng viên!',
            'ma_giang_vien.unique'   => 'Mã giảng viên đã tồn tại!',
            'ma_giang_vien.regex'    => 'Mã giảng viên phải bắt đầu bằng "GV" và theo sau tối đa 4 chữ số (VD: GV0102)!',
            'ho_ten.required'        => 'Vui lòng nhập họ tên giảng viên!',
            'ho_ten.chi_nhap_chu'    => 'Họ tên chỉ được nhập chữ cái và khoảng trắng!',
            'hoc_vi.in'              => 'Học vị chỉ được chọn Thạc sĩ hoặc Tiến sĩ!',
            'ma_khoa.required'       => 'Vui lòng chọn Khoa công tác!',
            'ma_khoa.exists'         => 'Giảng viên chỉ được trực thuộc Khoa giảng viên!',
            'email.required'         => 'Vui lòng nhập Email!',
            'email.email'            => 'Định dạng email không hợp lệ!',
            'email.unique'           => 'Email này đã được sử dụng!',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại!',
            'so_dien_thoai.regex'    => 'Số điện thoại không được nhập chữ và phải đủ 10 số!',
            'so_dien_thoai.unique'   => 'Số điện thoại này đã được sử dụng!',
        ]);

        GiangVien::create($request->all());
        return redirect()->back()->with('success', 'Thêm Giảng viên thành công!');
    }

    public function update(Request $request, $ma_giang_vien)
    {
        $request->validate([
            'ho_ten'        => 'required|chi_nhap_chu',
            'hoc_vi'        => 'required|in:Thạc sĩ,Tiến sĩ',
            'ma_khoa'       => [
                'required',
                Rule::exists('khoa', 'ma_khoa')->where('loai_khoa', 'Khoa giảng viên'),
            ],
            'email'         => 'required|email|unique:giang_vien,email,' . $ma_giang_vien . ',ma_giang_vien',
            'so_dien_thoai' => ['required', 'regex:/^[0-9]{10}$/', 'unique:giang_vien,so_dien_thoai,' . $ma_giang_vien . ',ma_giang_vien'],
        ], [
            'ho_ten.required'        => 'Vui lòng nhập họ tên giảng viên!',
            'ho_ten.chi_nhap_chu'    => 'Họ tên chỉ được nhập chữ cái và khoảng trắng!',
            'hoc_vi.in'              => 'Học vị chỉ được chọn Thạc sĩ hoặc Tiến sĩ!',
            'ma_khoa.required'       => 'Vui lòng chọn Khoa công tác!',
            'ma_khoa.exists'         => 'Giảng viên chỉ được trực thuộc Khoa giảng viên!',
            'email.required'         => 'Vui lòng nhập Email!',
            'email.email'            => 'Định dạng email không hợp lệ!',
            'email.unique'           => 'Email này đã được sử dụng!',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại!',
            'so_dien_thoai.regex'    => 'Số điện thoại không được nhập chữ và phải đủ 10 số!',
            'so_dien_thoai.unique'   => 'Số điện thoại này đã được sử dụng!',
        ]);

        $gv = GiangVien::findOrFail($ma_giang_vien);
        $gv->update($request->except('ma_giang_vien'));

        return redirect()->back()->with('success', 'Cập nhật Giảng viên thành công!');
    }

    public function destroy($ma_giang_vien)
    {
        $gv = GiangVien::findOrFail($ma_giang_vien);

        $dangDayLHP = DB::table('lop_hoc_phan')->where('ma_giang_vien', $ma_giang_vien)->exists();
        $dangCoVan  = DB::table('lop_sinh_hoat')->where('ma_giang_vien', $ma_giang_vien)->exists();

        if ($dangDayLHP || $dangCoVan) {
            return redirect()->back()->withErrors('Không thể xóa giảng viên vì đang phụ trách lớp học phần hoặc cố vấn lớp sinh hoạt!');
        }

        $gv->delete();
        return redirect()->back()->with('success', 'Xóa Giảng viên thành công!');
    }
}