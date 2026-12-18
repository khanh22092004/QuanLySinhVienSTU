<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HocKy extends Model
{
    protected $table = 'hoc_ky';
    protected $primaryKey = 'ma_hoc_ky';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_hoc_ky',
        'ten_hoc_ky',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'ma_nam_hoc',
        'is_current',
    ];

    public function namHoc()
    {
        return $this->belongsTo(NamHoc::class, 'ma_nam_hoc', 'ma_nam_hoc');
    }

    public static function hienHanh()
    {
        return self::with('namHoc')->where('is_current', 1)->first();
    }
}