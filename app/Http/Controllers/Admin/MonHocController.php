<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonHoc;
use App\Models\Khoa;
use Illuminate\Http\Request;

class MonHocController extends Controller
{
    public function index(Request $request)
    {
        $query = MonHoc::with(['khoa', 'khoaDaoTaos']);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('ma_mon_hoc', 'like', "%$kw%")
                  ->orWhere('ten_mon_hoc', 'like', "%$kw%");
            });
        }

        if ($request->filled('ma_khoa')) {
            $query->where('ma_khoa', $request->ma_khoa);
        }

        if ($request->filled('hoc_ky_du_kien')) {
            $query->where('hoc_ky_du_kien', $request->hoc_ky_du_kien);
        }

        $monHocs = $query->orderBy('hoc_ky_du_kien', 'asc')
                         ->orderBy('ma_mon_hoc', 'asc')
                         ->paginate(10)
                         ->withQueryString();

        $khoaGiangViens = Khoa::where('loai_khoa', 'Khoa giảng viên')->get();
        $khoaDaoTaos = Khoa::where('loai_khoa', 'Khoa đào tạo')->get();

        return view('admin.mon-hoc', compact('monHocs', 'khoaGiangViens', 'khoaDaoTaos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ma_mon_hoc'      => 'required|max:20|unique:mon_hoc,ma_mon_hoc',
            'ten_mon_hoc'     => 'required|max:150',
            'ma_khoa'         => 'required|exists:khoa,ma_khoa',
            'khoa_dao_taos'   => 'required|array|min:1',
            'khoa_dao_taos.*' => 'exists:khoa,ma_khoa',
            'so_tin_chi'      => 'required|integer|min:1|max:10',
            'so_tin_chi_hp'   => 'required|integer|min:1|max:10',
            'so_tiet'         => 'required|integer|min:15|max:300',
            'hoc_ky_du_kien'  => 'required|integer|min:1|max:8',
            'trong_so_QT'     => 'required|numeric|min:0|max:100',
            'trong_so_GK'     => 'required|numeric|min:0|max:100',
            'trong_so_CK'     => 'required|numeric|min:0|max:100',
        ], [
            'ma_mon_hoc.required'    => 'Vui lòng nhập Mã môn học!',
            'ma_mon_hoc.unique'      => 'Mã môn học này đã tồn tại!',
            'ma_khoa.required'       => 'Vui lòng chọn Khoa phụ trách giảng dạy!',
            'khoa_dao_taos.required' => 'Vui lòng chọn ít nhất 1 Khoa đào tạo áp dụng môn học này!',
        ]);

        $tongTrongSo = (float)$request->trong_so_QT + (float) $request->trong_so_GK + (float)$request->trong_so_CK;
        if (round($tongTrongSo, 2) !== 100.00) {
            return redirect()->back()->withInput()->withErrors('Tổng 3 trọng số (QT + GK + CK) phải bằng đúng 100%!');
        }

        $monHoc = MonHoc::create([
            'ma_mon_hoc'     => strtoupper($request->ma_mon_hoc),
            'ten_mon_hoc'    => $request->ten_mon_hoc,
            'ma_khoa'        => $request->ma_khoa,
            'so_tin_chi'     => $request->so_tin_chi,
            'so_tin_chi_hp'  => $request->so_tin_chi_hp,
            'so_tiet'        => $request->so_tiet,
            'hoc_ky_du_kien' => $request->hoc_ky_du_kien,
            'trong_so_QT'    => $request->trong_so_QT,
            'trong_so_GK'    => $request->trong_so_GK,
            'trong_so_CK'    => $request->trong_so_CK,
        ]);

        $monHoc->khoaDaoTaos()->sync($request->khoa_dao_taos);

        return redirect()->back()->with('success', 'Thêm Môn học mới thành công!');
    }

    public function update(Request $request,$ma_mon_hoc)
    {
        $request->validate([
            'ten_mon_hoc'     => 'required|max:150',
            'ma_khoa'         => 'required|exists:khoa,ma_khoa',
            'khoa_dao_taos'   => 'required|array|min:1',
            'khoa_dao_taos.*' => 'exists:khoa,ma_khoa',
            'so_tin_chi'      => 'required|integer|min:1|max:10',
            'so_tin_chi_hp'   => 'required|integer|min:1|max:10',
            'so_tiet'         => 'required|integer|min:15|max:300',
            'hoc_ky_du_kien'  => 'required|integer|min:1|max:8',
            'trong_so_QT'     => 'required|numeric|min:0|max:100',
            'trong_so_GK'     => 'required|numeric|min:0|max:100',
            'trong_so_CK'     => 'required|numeric|min:0|max:100',
        ], [
            'khoa_dao_taos.required' => 'Vui lòng chọn ít nhất 1 Khoa đào tạo áp dụng môn học này!',
        ]);

        $tongTrongSo = (float)$request->trong_so_QT + (float) $request->trong_so_GK + (float)$request->trong_so_CK;
        if (round($tongTrongSo, 2) !== 100.00) {
            return redirect()->back()->withInput()->withErrors('Tổng 3 trọng số (QT + GK + CK) phải bằng đúng 100%!');
        }

        $monHoc = MonHoc::findOrFail($ma_mon_hoc);$monHoc->update([
            'ten_mon_hoc'    => $request->ten_mon_hoc,
            'ma_khoa'        => $request->ma_khoa,
            'so_tin_chi'     => $request->so_tin_chi,
            'so_tin_chi_hp'  => $request->so_tin_chi_hp,
            'so_tiet'        => $request->so_tiet,
            'hoc_ky_du_kien' => $request->hoc_ky_du_kien,
            'trong_so_QT'    => $request->trong_so_QT,
            'trong_so_GK'    => $request->trong_so_GK,
            'trong_so_CK'    => $request->trong_so_CK,
        ]);

        $monHoc->khoaDaoTaos()->sync($request->khoa_dao_taos);

        return redirect()->back()->with('success', 'Cập nhật Môn học thành công!');
    }

    public function destroy($ma_mon_hoc)
    {
        $monHoc = MonHoc::withCount('lopHocPhans')->findOrFail($ma_mon_hoc);
        if ($monHoc->lop_hoc_phans_count > 0) {
            return redirect()->back()->withErrors("Không thể xóa môn {$monHoc->ten_mon_hoc} vì đã có {$monHoc->lop_hoc_phans_count} lớp học phần mở cho môn này!");
        }

        $monHoc->khoaDaoTaos()->detach();$monHoc->delete();

        return redirect()->back()->with('success', 'Xóa Môn học thành công!');
    }
}