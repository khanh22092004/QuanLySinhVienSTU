<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Khoa extends Model
{
    protected $table = 'khoa';
    protected $primaryKey = 'ma_khoa';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['ma_khoa', 'ten_khoa', 'loai_khoa'];

    public function lopSinhHoats()
    {
        return $this->hasMany(LopSinhHoat::class, 'ma_khoa', 'ma_khoa');
    }
    public function giangViens()
    {
        return $this->hasMany(GiangVien::class, 'ma_khoa', 'ma_khoa');
    }
 public function sinhViens()
{
    return $this->hasManyThrough(
        SinhVien::class,
        LopSinhHoat::class,
        'ma_khoa', // Khóa ngoại trên bảng lop_sinh_hoat trỏ về khoa
        'ma_lop',  // Khóa ngoại trên bảng sinh_vien trỏ về lop_sinh_hoat
        'ma_khoa', // Khóa chính trên bảng khoa
        'ma_lop'   // Khóa chính trên bảng lop_sinh_hoat
    );
}
}