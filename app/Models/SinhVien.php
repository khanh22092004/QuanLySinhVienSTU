<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinhVien extends Model
{
    protected $table = 'sinh_vien';
    protected $primaryKey = 'ma_sinh_vien';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_sinh_vien',
        'ho_ten',
        'gioi_tinh',
        'ngay_sinh',
        'so_dien_thoai',
        'que_quan',
        'ma_khoa',
        'ma_lop',
        'ma_tai_khoan',
    ];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'ma_khoa', 'ma_khoa');
    }

    public function lopSinhHoat()
    {
        return $this->belongsTo(LopSinhHoat::class, 'ma_lop', 'ma_lop');
    }
}