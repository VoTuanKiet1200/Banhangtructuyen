<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TraLoiDanhGia extends Model
{
    protected $table = 'tra_loi_danh_gia';

    protected $fillable = [
        'danh_gia_id',
        'user_id',
        'noi_dung',
    ];

    public function danhGia()
    {
        return $this->belongsTo(DanhGiaSanPham::class, 'danh_gia_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
