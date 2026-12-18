<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiemSo extends Model
{
    protected $table = 'diem_so';
    protected $primaryKey = 'ma_diem';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_diem',
        'ma_sinh_vien',
        'ma_lop_hoc_phan',
        'diem_qua_trinh',
        'diem_giua_ky',
        'diem_cuoi_ky',
        'diem_tong_ket',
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