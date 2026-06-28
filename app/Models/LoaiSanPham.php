<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LoaiSanPham extends Model
{
    use HasFactory;

    protected $table = 'loai_san_pham';

    protected $fillable = [
        'ten_loai',
        'ten_loai_slug',
        'mo_ta',
    ];

    protected static function booted()
    {
        static::saving(function (LoaiSanPham $loai) {

            if (!empty($loai->ten_loai) && (empty($loai->ten_loai_slug) || $loai->isDirty('ten_loai'))) {

                $base = Str::slug($loai->ten_loai);
                $slug = $base ?: 'loai-san-pham';

                $i = 2;
                while (static::where('ten_loai_slug', $slug)
                    ->when($loai->exists, fn($q) => $q->where('id', '!=', $loai->id))
                    ->exists()
                ) {
                    $slug = ($base ?: 'loai-san-pham') . '-' . $i;
                    $i++;
                }

                $loai->ten_loai_slug = $slug;
            }
        });
    }

    public function sanPham()
    {
        return $this->hasMany(SanPham::class, 'loai_id', 'id');
    }
}
