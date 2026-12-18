<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LopSinhHoat extends Model
{
    protected $table = 'lop_sinh_hoat';
    protected $primaryKey = 'ma_lop';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['ma_lop', 'ten_lop', 'ma_khoa', 'ma_khoa_hoc', 'ma_giang_vien'];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'ma_khoa', 'ma_khoa');
    }

    public function khoaHoc()
    {
        return $this->belongsTo(KhoaHoc::class, 'ma_khoa_hoc', 'ma_khoa_hoc');
    }

    public function giangVien()
    {
        return $this->belongsTo(GiangVien::class, 'ma_giang_vien', 'ma_giang_vien');
    }

    public function sinhViens()
    {
        return $this->hasMany(SinhVien::class, 'ma_lop', 'ma_lop');
    }
}