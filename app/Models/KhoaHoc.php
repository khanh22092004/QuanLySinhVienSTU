<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhoaHoc extends Model
{
    protected $table = 'khoa_hoc';
    protected $primaryKey = 'ma_khoa_hoc';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['ma_khoa_hoc', 'ten_khoa_hoc', 'nam_nhap_hoc'];
}