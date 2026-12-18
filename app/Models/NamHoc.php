<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamHoc extends Model
{
    protected $table = 'nam_hoc';
    protected $primaryKey = 'ma_nam_hoc';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ma_nam_hoc',
        'ten_nam_hoc',
        'ngay_bat_dau',
        'ngay_ket_thuc',
    ];

    public function hocKys()
    {
        return $this->hasMany(HocKy::class, 'ma_nam_hoc', 'ma_nam_hoc');
    }
}