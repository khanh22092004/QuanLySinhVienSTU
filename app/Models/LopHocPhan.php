<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LopHocPhan extends Model
{
    protected $table = 'lop_hoc_phan';
    protected $primaryKey = 'ma_lop_hoc_phan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_lop_hoc_phan',
        'ma_mon_hoc',
        'ma_khoa_dao_tao',
        'ma_khoa_hoc',
        'ma_hoc_ky',
        'ma_giang_vien',
        'si_so_toi_da',
        'si_so_hien_tai',
        'thu',
        'ca_hoc',
        'trang_thai_dang_ky',
        'da_chot_diem', 
    ];

    public function monHoc()
    {
        return $this->belongsTo(MonHoc::class, 'ma_mon_hoc', 'ma_mon_hoc');
    }

    public function khoaDaoTao()
    {
        return $this->belongsTo(Khoa::class, 'ma_khoa_dao_tao', 'ma_khoa');
    }

    public function khoaHoc()
    {
        return $this->belongsTo(KhoaHoc::class, 'ma_khoa_hoc', 'ma_khoa_hoc');
    }

    public function giangVien()
    {
        return $this->belongsTo(GiangVien::class, 'ma_giang_vien', 'ma_giang_vien');
    }

    public function hocKy()
    {
        return $this->belongsTo(HocKy::class, 'ma_hoc_ky', 'ma_hoc_ky');
    }
    public function khoa()
{
    return $this->belongsTo(Khoa::class, 'ma_khoa', 'ma_khoa');
}
}