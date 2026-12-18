<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DangKyHocPhan extends Model
{
    protected $table = 'dang_ky_hoc_phan';
    protected $primaryKey = 'ma_dang_ky';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_dang_ky',
        'ma_sinh_vien',
        'ma_lop_hoc_phan',
        'thoi_gian_dang_ky',
        'trang_thai',
    ];

    public function sinhVien()
    {
        return $this->belongsTo(SinhVien::class, 'ma_sinh_vien', 'ma_sinh_vien');
    }

    public function lopHocPhan()
    {
        return $this->belongsTo(LopHocPhan::class, 'ma_lop_hoc_phan', 'ma_lop_hoc_phan');
    }
}