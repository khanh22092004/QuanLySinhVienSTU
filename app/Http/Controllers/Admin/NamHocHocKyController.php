<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NamHoc;
use App\Models\HocKy;
use App\Models\KhoaHoc;
use Illuminate\Http\Request;

class NamHocHocKyController extends Controller
{
    public function index(Request $request)
    {
        $namHocs = NamHoc::withCount('hocKys')->orderBy('ngay_bat_dau', 'desc')->get();

        $queryHK = HocKy::with('namHoc');
        if ($request->filled('ma_nam_hoc')) {
            $queryHK->where('ma_nam_hoc', $request->ma_nam_hoc);
        }
        $hocKys = $queryHK->orderBy('ngay_bat_dau', 'desc')->paginate(10)->withQueryString();

        $queryKH = KhoaHoc::query();
        if ($request->filled('keyword_kh')) {
            $kw = $request->keyword_kh;
            $queryKH->where(function ($q) use ($kw) {
                $q->where('ma_khoa_hoc', 'like', "%$kw%")
                  ->orWhere('ten_khoa_hoc', 'like', "%$kw%")
                  ->orWhere('nam_nhap_hoc', 'like', "%$kw%");
            });
        }
        $khoaHocs = $queryKH->orderBy('nam_nhap_hoc', 'desc')->paginate(10, ['*'], 'page_kh')->withQueryString();

        return view('admin.nam-hoc', compact('namHocs', 'hocKys', 'khoaHocs'));
    }

    // XỬ LÝ NĂM HỌC
    public function storeNamHoc(Request $request)
    {
        $request->validate([
            'ma_nam_hoc'   => ['required', 'unique:nam_hoc,ma_nam_hoc', 'regex:/^NH[0-9]{4}$/'],
            'ten_nam_hoc'  => 'required|max:50',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc'=> 'required|date|after:ngay_bat_dau',
        ], [
            'ma_nam_hoc.required'  => 'Vui lòng nhập Mã năm học!',
            'ma_nam_hoc.unique'    => 'Mã năm học này đã tồn tại!',
            'ma_nam_hoc.regex'     => 'Mã năm học phải có dạng NH + 4 chữ số (VD: NH2627)!',
            'ngay_ket_thuc.after'  => 'Ngày kết thúc năm học phải lớn hơn ngày bắt đầu!',
        ]);

        NamHoc::create($request->only(['ma_nam_hoc', 'ten_nam_hoc', 'ngay_bat_dau', 'ngay_ket_thuc']));
        return redirect()->back()->with('success', 'Thêm Năm học mới thành công!');
    }

    public function destroyNamHoc($ma_nam_hoc)
    {
        $nh = NamHoc::withCount('hocKys')->findOrFail($ma_nam_hoc);
        if ($nh->hoc_kys_count > 0) {
            return redirect()->back()->withErrors("Không thể xóa năm học {$nh->ten_nam_hoc} vì đang có {$nh->hoc_kys_count} học kỳ trực thuộc!");
        }
        $nh->delete();
        return redirect()->back()->with('success', 'Xóa Năm học thành công!');
    }

    // XỬ LÝ HỌC KỲ
    public function storeHocKy(Request $request)
    {
        $request->validate([
            'ma_hoc_ky'     => ['required', 'unique:hoc_ky,ma_hoc_ky', 'regex:/^HK[1-3]_[0-9]{4}$/'],
            'ma_nam_hoc'    => 'required|exists:nam_hoc,ma_nam_hoc',
            'ten_hoc_ky'    => 'required|in:Học kỳ 1,Học kỳ 2,Học kỳ Hè',
            'ngay_bat_dau'  => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
        ], [
            'ma_hoc_ky.required'  => 'Vui lòng nhập Mã học kỳ!',
            'ma_hoc_ky.unique'    => 'Mã học kỳ này đã tồn tại!',
            'ma_hoc_ky.regex'     => 'Mã học kỳ phải có dạng HK1_2627, HK2_2627 hoặc HK3_2627!',
            'ma_nam_hoc.required' => 'Vui lòng chọn Năm học!',
            'ngay_ket_thuc.after' => 'Thời gian kết thúc học kỳ phải lớn hơn thời gian bắt đầu!',
        ]);

        HocKy::create($request->only([
            'ma_hoc_ky',
            'ma_nam_hoc',
            'ten_hoc_ky',
            'ngay_bat_dau',
            'ngay_ket_thuc',
        ]));

        return redirect()->back()->with('success', 'Thêm Học kỳ mới thành công!');
    }

    public function updateHocKy(Request $request, $ma_hoc_ky)
    {
        $request->validate([
            'ma_nam_hoc'    => 'required|exists:nam_hoc,ma_nam_hoc',
            'ten_hoc_ky'    => 'required|in:Học kỳ 1,Học kỳ 2,Học kỳ Hè',
            'ngay_bat_dau'  => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
        ], [
            'ngay_ket_thuc.after' => 'Thời gian kết thúc học kỳ phải lớn hơn thời gian bắt đầu!',
        ]);

        $hk = HocKy::findOrFail($ma_hoc_ky);
        $hk->update($request->only([
            'ma_nam_hoc',
            'ten_hoc_ky',
            'ngay_bat_dau',
            'ngay_ket_thuc',
        ]));

        return redirect()->back()->with('success', 'Cập nhật Học kỳ thành công!');
    }

    public function setCurrentHocKy($ma_hoc_ky)
    {
        HocKy::query()->update(['is_current' => 0]);

        $hk = HocKy::findOrFail($ma_hoc_ky);
        $hk->update(['is_current' => 1]);

        return redirect()->back()->with('success', "Đã thiết lập {$hk->ten_hoc_ky} ({$hk->ma_hoc_ky}) làm Học kỳ hiện hành!");
    }

    public function destroyHocKy($ma_hoc_ky)
    {
        $hk = HocKy::findOrFail($ma_hoc_ky);
        $hk->delete();
        return redirect()->back()->with('success', 'Xóa Học kỳ thành công!');
    }

    // XỬ LÝ KHÓA HỌC (NIÊN KHÓA)
    public function storeKhoaHoc(Request $request)
    {
        $request->validate([
            'ma_khoa_hoc'  => ['required', 'unique:khoa_hoc,ma_khoa_hoc', 'regex:/^K[0-9]{2}$/'],
            'ten_khoa_hoc' => 'required|max:100',
            'nam_nhap_hoc' => 'required|integer|min:2000|max:2099',
        ], [
            'ma_khoa_hoc.unique' => 'Mã khóa học này đã tồn tại!',
        ]);

        KhoaHoc::create($request->only(['ma_khoa_hoc', 'ten_khoa_hoc', 'nam_nhap_hoc']));
        return redirect()->route('admin.nam-hoc-hoc-ky.index', ['tab' => 'khoa-hoc'])
            ->with('success', 'Thêm Khóa học mới thành công!');
    }

    public function updateKhoaHoc(Request $request, $ma_khoa_hoc)
    {
        $request->validate([
            'ten_khoa_hoc' => 'required|max:100',
            'nam_nhap_hoc' => 'required|integer|min:2000|max:2099',
        ]);

        $kh = KhoaHoc::findOrFail($ma_khoa_hoc);
        $kh->update($request->only(['ten_khoa_hoc', 'nam_nhap_hoc']));

        return redirect()->route('admin.nam-hoc-hoc-ky.index', ['tab' => 'khoa-hoc'])
            ->with('success', 'Cập nhật Khóa học thành công!');
    }

    public function destroyKhoaHoc($ma_khoa_hoc)
    {
        $kh = KhoaHoc::findOrFail($ma_khoa_hoc);
        $kh->delete();
        return redirect()->route('admin.nam-hoc-hoc-ky.index', ['tab' => 'khoa-hoc'])
            ->with('success', 'Xóa Khóa học thành công!');
    }
}