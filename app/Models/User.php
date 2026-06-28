<?php

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Các cột cho phép gán giá trị hàng loạt (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'role',
        'anh_dai_dien',
        'anh_bia',
        'dia_chi',
        'so_dien_thoai',
        'ngay_sinh',
        'trang_thai',
        'password',
    ];

    /**
     * Các cột sẽ bị ẩn khi xuất ra JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kiểu dữ liệu khi cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ngay_sinh' => 'date',
        ];
    }

    /**
     * Quan hệ: Một user có nhiều bài viết.
     */
    public function baiViets()
    {
        return $this->hasMany(BaiViet::class, 'user_id', 'id');
    }

    public function binhLuans()
    {
        return $this->hasMany(BinhLuan::class, 'user_id', 'id');
    }


    public function luotThiches()
    {
        return $this->hasMany(LuotThich::class, 'user_id', 'id');
    }
    public function doanh_nghiep()
    {
        return $this->hasOne(DoanhNghiep::class, 'user_id');
    }
    public function following()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'follower_id',
            'following_user_id'
        )->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'following_user_id',
            'follower_id'
        )->withTimestamps();
    }
}
