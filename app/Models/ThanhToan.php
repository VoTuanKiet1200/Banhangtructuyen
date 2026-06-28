<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
    use HasFactory;

    protected $table = 'thanh_toan';
    protected $fillable = [
        'don_hang_id',
        'phuong_thuc',
        'so_tien',
        'trang_thai',
        'ma_giao_dich',
        'ngay_thanh_toan',
        'ngan_hang_hoan',
        'so_tai_khoan_hoan',
        'chu_tai_khoan_hoan',
        'refund_note',
        'refunded_by',
        'refunded_at',
    ];

    public function donHang()
    {
        return $this->belongsTo(DonHang::class, 'don_hang_id');
    }
    public function nguoiHoanTien()
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }
}
