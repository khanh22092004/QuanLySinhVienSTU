<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonHoc extends Model
{
    protected $table = 'mon_hoc';
    protected $primaryKey = 'ma_mon_hoc';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_mon_hoc',
        'ten_mon_hoc',
        'ma_khoa',
        'so_tin_chi',
        'so_tin_chi_hp',
        'so_tiet',
        'hoc_ky_du_kien',
        'trong_so_QT',
        'trong_so_GK',
        'trong_so_CK',
    ];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'ma_khoa', 'ma_khoa');
    }

    public function khoaDaoTaos()
    {
        return $this->belongsToMany(Khoa::class, 'khoa_mon_hoc', 'ma_mon_hoc', 'ma_khoa');
    }

    public function lopHocPhans()
    {
        return $this->hasMany(LopHocPhan::class, 'ma_mon_hoc', 'ma_mon_hoc');
    }
}