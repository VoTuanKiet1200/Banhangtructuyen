<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BaiVietController;
use App\Http\Controllers\BinhLuanController;
use App\Http\Controllers\LuotThichController;
use App\Http\Controllers\DoanhNghiepController;
use App\Http\Controllers\LoaiSanPhamController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\DanhGiaSanPhamController;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\DonHangController;
use App\Http\Controllers\DonHangDoanhNghiepController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\KhuyenMaiController;
use App\Http\Controllers\DoanhNghiepBaiVietController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminHoanTienController;
use App\Http\Controllers\AdminThanhToanController;
use App\Http\Controllers\AdminDonHangController;
use App\Http\Controllers\FollowController;



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('password.change');
Route::post('/change-password', [UserController::class, 'changePassword'])->name('password.change.submit');

Route::get('/login/google', [LoginController::class, 'getGoogleLogin'])->name('google.login');
Route::get('/login/google/callback', [LoginController::class, 'getGoogleCallback'])->name('google.callback');

Route::get('login/facebook', [LoginController::class, 'facebookRedirect'])->name('facebook.redirect');
Route::get('login/facebook/callback', [LoginController::class, 'facebookCallback']);

Route::get('sanpham/load-more', [SanPhamController::class, 'loadMore'])
    ->name('sanpham.loadmore');

Route::get('/baiviet/load-more', [TrangChuController::class, 'loadMore'])
    ->name('baiviet.loadmore');


Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/nguoidung', [AdminController::class, 'index'])->name('admin.nguoidung');
    Route::patch('/user/{id}/toggle', [AdminController::class, 'toggleUser'])->name('admin.toggleUser');
    Route::patch('/user/{id}/role', [AdminController::class, 'updateRole'])->name('admin.updateRole');

    Route::get('/dangkydoanhnghiep', [AdminController::class, 'dangKyDoanhNghiep'])->name('admin.doanhnghiep.index');
    Route::patch('/dangkydoanhnghiep/{id}/duyet', [DoanhNghiepController::class, 'approve'])->name('admin.doanhnghiep.duyet');
    Route::patch('/dangkydoanhnghiep/{id}/tu-choi', [DoanhNghiepController::class, 'reject'])->name('admin.doanhnghiep.tuchoi');
    Route::get('/doanhnghiep', [AdminController::class, 'nguoiDungDoanhNghiep'])
        ->name('admin.doanhnghiep.list');

    Route::post('/admin/doanh-nghiep/{id}/toggle', [AdminController::class, 'toggleDoanhNghiep'])
        ->name('admin.doanhnghiep.toggle');

    Route::get('/loai-san-pham', [LoaiSanPhamController::class, 'index'])->name('admin.loaisp.danhsach');
    Route::post('/loai-san-pham/them', [LoaiSanPhamController::class, 'store'])->name('admin.loaisp.them');
    Route::patch('/loai-san-pham/sua/{id}', [LoaiSanPhamController::class, 'update'])->name('admin.loaisp.sua');
    Route::delete('/loai-san-pham/xoa/{id}', [LoaiSanPhamController::class, 'destroy'])->name('admin.loaisp.xoa');

    Route::get('/profile', [AdminController::class, 'showProfile'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminController::class, 'updateProfile'])
        ->name('admin.profile.update');

    Route::get('/baiviet', [AdminController::class, 'baiViet'])->name('admin.baiviet.baiviet');
    Route::delete('/baiviet/{id}', [BaiVietController::class, 'destroy'])->name('admin.baiviet.destroy');
    Route::get('/baiviet/{id}', [AdminController::class, 'showBaiViet'])->name('admin.baiviet.chitiet');

    Route::get('/admin/thanh-toan/xac-nhan', [AdminThanhToanController::class, 'index'])
        ->name('admin.thanhtoan.index');

    Route::get('/admin/ajax/thanh-toan/theo-ma', [AdminThanhToanController::class, 'ajaxByMa'])
        ->name('admin.ajax.thanhtoan_theo_ma');

    Route::post('/admin/thanh-toan/xac-nhan', [AdminThanhToanController::class, 'confirm'])
        ->name('admin.thanhtoan.confirm');
    Route::get('/admin/hoan-tien', [AdminHoanTienController::class, 'index'])
        ->name('admin.hoantien.index');

    Route::post('/admin/hoan-tien/{thanhToanId}/xac-nhan', [AdminHoanTienController::class, 'confirm'])
        ->name('admin.hoantien.confirm');

    Route::post('/admin/hoan-tien/{thanhToanId}/tu-choi', [AdminHoanTienController::class, 'reject'])
        ->name('admin.hoantien.reject');

    Route::get('/donhang', [AdminDonHangController::class, 'index'])
        ->name('admin.donhang.index');

    Route::get('/donhang/{id}', [AdminDonHangController::class, 'show'])
        ->name('admin.donhang.show');

    Route::post('/donhang/{id}/cap-nhat-trang-thai', [AdminDonHangController::class, 'updateStatus'])
        ->name('admin.donhang.updateStatus');
});



Route::middleware(['auth', 'block.admin.user'])->group(function () {

    Route::get('/trangchu', [TrangChuController::class, 'index'])->name('trangchu');

    Route::get('/doanhnghiep/{id}_{ten_cua_hang_slug}', [UserController::class, 'show'])
        ->whereNumber('id')
        ->where('ten_cua_hang_slug', '[A-Za-z0-9\-]+')
        ->name('doanhnghiep.show');


    Route::get('/user/{id}', [UserController::class, 'usershow'])->name('user.show');
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');
    Route::get('/profile', [UserController::class, 'showProfile'])->name('user.profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/user/avatar', [UserController::class, 'showAvatarForm'])->name('user.avatar.form');
    Route::post('/user/avatar', [UserController::class, 'updateAvatar'])->name('user.avatar');
    Route::post('/user/update-avatar', [UserController::class, 'updateAvatar'])->name('user.update.avatar');
    Route::post('/user/update-cover', [UserController::class, 'updateCover'])->name('user.update.cover');
    Route::post(
        '/doanhnghiep/{id}/update-cover',
        [DoanhNghiepController::class, 'updateCover']
    )->name('doanhnghiep.updateCover');
    Route::post(
        '/doanh-nghiep/{id}/update-logo',
        [DoanhNghiepController::class, 'updateLogo']
    )->name('doanhnghiep.updateLogo');
    Route::post('/baiviet/store', [BaiVietController::class, 'store'])->name('baiviet.store');
    Route::get('/baiviet/{id}', [BaiVietController::class, 'show'])->name('baiviet.show');
    Route::delete('/baiviet/{id}', [BaiVietController::class, 'destroy'])->name('baiviet.destroy');
    Route::get('/bai-viet/{id}', [BaiVietController::class, 'show'])->name('baiviet.chitiet');
    Route::get('/doanhnghiep/baiviet/tao', [DoanhNghiepBaiVietController::class, 'create'])
        ->name('doanhnghiep.baiviet.create');

    Route::post('/doanhnghiep/baiviet/tao', [DoanhNghiepBaiVietController::class, 'store'])
        ->name('doanhnghiep.baiviet.store');

    Route::get('/doanhnghiep/{id}_{ten_cua_hang_slug}/sanpham', [DoanhNghiepController::class, 'sanPhamCuaDN'])
        ->name('doanhnghiep.sanpham.sanphamcuadn')
        ->whereNumber('id')
        ->where('ten_cua_hang_slug', '[A-Za-z0-9\-]+');


    Route::post('/binhluan', [BinhLuanController::class, 'store'])->name('binhluan.store');
    Route::get('/binhluan/{id}', [BinhLuanController::class, 'index'])->name('binhluan.index');
    Route::delete('/binhluan/{id}', [BinhLuanController::class, 'destroy'])->name('binhluan.destroy');
    Route::post('/baiviet/{id}/like', [LuotThichController::class, 'store'])->name('like');
    Route::post('/baiviet/{id}/unlike', [LuotThichController::class, 'destroy'])->name('unlike');




    Route::get('/dang-ky-doanh-nghiep', [DoanhNghiepController::class, 'create'])->name('doanhnghiep.create');
    Route::post('/dang-ky-doanh-nghiep', [DoanhNghiepController::class, 'store'])->name('doanhnghiep.store');

    Route::get('/doanhnghiep/quan-ly', fn() => redirect()->route('doanhnghiep.thongtin'))->name('doanhnghiep.quanly');
    Route::get('/doanhnghiep/thongtin', [DoanhNghiepController::class, 'showThongTin'])->name('doanhnghiep.thongtin');
    Route::get('/doanhnghiep/{id}/edit', [DoanhNghiepController::class, 'edit'])
        ->whereNumber('id')
        ->name('doanhnghiep.edit');
    Route::put('/doanhnghiep/{id}', [DoanhNghiepController::class, 'update'])
        ->whereNumber('id')
        ->name('doanhnghiep.update');
    Route::get('/doanhnghiep/don-hang', [DonHangDoanhNghiepController::class, 'index'])->name('doanhnghiep.donhang.index');

    Route::get('/doanhnghiep/donhang/{id}', [DonHangDoanhNghiepController::class, 'show'])
        ->name('doanhnghiep.donhang.show');

    Route::put('/doanhnghiep/donhang/{id}', [DonHangDoanhNghiepController::class, 'updateTrangThai'])
        ->name('doanhnghiep.donhang.update');

    Route::put('/doanhnghiep/thanhtoan/{id}', [DonHangDoanhNghiepController::class, 'updateTrangThaiThanhToan'])
        ->name('doanhnghiep.thanhtoan.update');
    Route::get('/doanhnghiep/thongke', [ThongKeController::class, 'index'])->name('doanhnghiep.thongke');

    Route::get('/doanhnghiep/donhang/{id}/print', [DonHangDoanhNghiepController::class, 'print'])
        ->name('doanhnghiep.donhang.print');

    Route::prefix('doanhnghiep')->group(function () {
        Route::get('/dang-san-pham', [SanPhamController::class, 'create'])->name('doanhnghiep.sanpham.dangsanpham');
        Route::post('/dang-san-pham', [SanPhamController::class, 'store'])->name('sanpham.store');

        Route::get('/quanly-sanpham', [SanPhamController::class, 'indexQuanLy'])->name('doanhnghiep.sanpham.index');
        Route::get('/sanpham/edit/{id}', [SanPhamController::class, 'edit'])->name('doanhnghiep.sanpham.edit');
        Route::put('/sanpham/update/{id}', [SanPhamController::class, 'update'])->name('doanhnghiep.sanpham.update');
        Route::post('/san-pham/{id}/an', [SanPhamController::class, 'destroy'])->name('doanhnghiep.sanpham.an');
        Route::get('/sanpham/{id}/danhgia', [SanPhamController::class, 'xemDanhGia'])->name('doanhnghiep.sanpham.danhgia');
        Route::get('/san-pham/da-an', [SanPhamController::class, 'sanPhamDaAn'])
            ->name('doanhnghiep.sanpham.daan');
        Route::post('/san-pham/{id}/hien-lai', [SanPhamController::class, 'hienLai'])
            ->name('doanhnghiep.sanpham.hienlai');
    });
    Route::resource('/doanhnghiep/khuyenmai', KhuyenMaiController::class);

    Route::post('/donhang/thanh-toan-gio-hang', [DonHangController::class, 'hienThiFormThanhToanGioHang'])
        ->name('donhang.thanhtoanGioHang');

    Route::post('/dat-hang-gio-hang', [DonHangController::class, 'datHangTuGioHang'])->name('donhang.datGioHang');
    Route::get('/donhang/chi-tiet/{id}', [DonHangController::class, 'chiTiet'])->name('donhang.chitiet');
    Route::post('/donhang/{id}/huy', [DonHangController::class, 'huyDon'])->name('donhang.huy');
    Route::get('/donhang/muangay/{id}', [DonHangController::class, 'showForm'])->name('donhang.muangay');
    Route::post('/donhang/luu', [DonHangController::class, 'datHangMuaNgay'])->name('donhang.store');
    Route::get('/donhang/da-mua', [DonHangController::class, 'daMua'])->name('donhang.daMua');
    Route::get('/donhang/thanh-cong', [DonHangController::class, 'thanhCong'])->name('donhang.thanhcong');

    Route::delete('/donhang/{id}/xoa', [DonHangController::class, 'destroy'])->name('donhang.xoa');

    Route::get('/donhang/{id}/hoan-tien', [DonHangController::class, 'showRefundForm'])->name('donhang.hoantien.form');
    Route::post('/donhang/{id}/hoan-tien', [DonHangController::class, 'yeuCauHoanTien'])->name('donhang.hoantien.send');


    Route::get('/sanpham', [SanPhamController::class, 'index'])->name('sanpham.index');
    Route::get('/sanpham/{id}-{slug}', [SanPhamController::class, 'show'])->name('sanpham.chitiet');

    Route::get('/giohang', [GioHangController::class, 'index'])->name('giohang.index');
    Route::get('/giohang/dem', [GioHangController::class, 'demSoLuong'])->name('giohang.dem');
    Route::post('/giohang/them', [GioHangController::class, 'them'])->name('giohang.them');
    Route::delete('/giohang/xoa/{id}', [GioHangController::class, 'xoa'])->name('giohang.xoa');
    Route::delete('/giohang/xoa-tat-ca', [GioHangController::class, 'xoaTatCa'])->name('giohang.xoaTatCa');
    Route::patch('/giohang/{id}/tang', [GioHangController::class, 'tang'])->name('giohang.tang');
    Route::patch('/giohang/{id}/giam', [GioHangController::class, 'giam'])->name('giohang.giam');

    Route::get('/giohang/mini', [GioHangController::class, 'mini'])->name('giohang.mini');
    Route::post('/thong-bao/danh-dau-da-doc', [ThongBaoController::class, 'danhDauDaDoc'])->name('thongbao.danhdau');


    Route::get('/danh-gia', [DanhGiaSanPhamController::class, 'index'])->name('danhgia.index');

    Route::post('/danh-gia', [DanhGiaSanPhamController::class, 'store'])->name('danhgia.store');

    Route::get('/danh-gia/{donHang}/{sanPham}', [DanhGiaSanPhamController::class, 'create'])
        ->whereNumber('donHang')
        ->whereNumber('sanPham')
        ->name('danhgia.create');
    Route::delete('/danhgia/{id}', [DanhGiaSanPhamController::class, 'destroy'])->name('danhgia.destroy');
    Route::post('/danhgia/{id}/reply', [DanhGiaSanPhamController::class, 'reply'])
        ->name('danhgia.reply');
    Route::post('/danh-gia/{id}/tra-loi', [DanhGiaSanPhamController::class, 'storeReply'])
        ->name('danhgia.reply.store');

    Route::put('/danh-gia/{id}/tra-loi', [DanhGiaSanPhamController::class, 'updateReply'])
        ->name('danhgia.reply.update');

    Route::delete('/danh-gia/{id}/tra-loi', [DanhGiaSanPhamController::class, 'destroyReply'])
        ->name('danhgia.reply.destroy');

    Route::post('/follow/{id}', [FollowController::class, 'toggle']);
    Route::get('/cua-hang-da-follow', [FollowController::class, 'shopsFollowed'])
        ->name('followed.shops');
    Route::get('/tim-kiem-doanh-nghiep', [DoanhNghiepController::class, 'timKiem'])
        ->name('doanhnghiep.timkiem');

    Route::view('/chinh-sach', 'phu.chinh-sach')->name('chinh-sach');
    Route::view('/dieu-khoan-su-dung', 'phu.dieu-khoan')->name('dieu-khoan');
});
