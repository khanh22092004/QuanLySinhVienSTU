<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiangVien extends Model
{
    protected $table = 'giang_vien';
    protected $primaryKey = 'ma_giang_vien';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_giang_vien',
        'ho_ten',
        'hoc_vi',
        'so_dien_thoai',
        'email',
        'ma_tai_khoan',
        'ma_khoa',
    ];

    // Khai báo mối quan hệ để GiangVien::with('khoa') hoạt động
    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'ma_khoa', 'ma_khoa');
    }
}