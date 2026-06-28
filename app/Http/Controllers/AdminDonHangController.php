<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\User;
use App\Models\DoanhNghiep;
use App\Models\BaiViet;

use App\Models\ThanhToan;
use Illuminate\Http\Request;

class AdminDonHangController extends Controller
{
    public function index(Request $request)
    {
        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;
        $q     = trim($request->query('q', ''));
        $stDon = $request->query('trang_thai_don', '');
        $stPay = $request->query('trang_thai_tt', '');
        $ptPay = $request->query('phuong_thuc', '');

        $query = DonHang::query()
            ->with([
                'user:id,name,email,so_dien_thoai',
                'doanhNghiep:id,ten_cua_hang,ngan_hang,so_tai_khoan,chu_tai_khoan',
                'thanhToan',
            ])
            ->orderByDesc('id');

        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('don_hang.id', $q)
                    ->orWhere('don_hang.ten_nguoi_nhan', 'like', "%{$q}%")
                    ->orWhere('don_hang.so_dien_thoai', 'like', "%{$q}%")
                    ->orWhereHas('thanhToan', function ($t) use ($q) {
                        $t->where('ma_giao_dich', 'like', "%{$q}%");
                    });
            });
        }

        if ($stDon !== '') {
            $query->where('don_hang.trang_thai', $stDon);
        }

        if ($stPay !== '') {
            $query->whereHas('thanhToan', fn($t) => $t->where('trang_thai', $stPay));
        }

        if ($ptPay !== '') {
            $query->whereHas('thanhToan', fn($t) => $t->where('phuong_thuc', $ptPay));
        }

        $donHangs = $query->paginate(10)->appends($request->query());

        return view('admin.donhang.index', compact(
            'donHangs',
            'q',
            'stDon',
            'stPay',
            'ptPay',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function show($id)
    {
        $stat_users     = User::where('role', 'user')->count();
        $stat_companies = DoanhNghiep::count();
        $stat_posts     = 0;
        $stat_alerts    = 0;

        $donHang = DonHang::with([
            'user',
            'doanhNghiep',
            'thanhToan.nguoiHoanTien',
            'chiTietDonHang.sanPham',
        ])->findOrFail($id);

        return view('admin.donhang.show', compact(
            'donHang',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_xac_nhan,da_xac_nhan,cho_lay_hang,dang_giao,hoan_thanh,huy'
        ]);

        $donHang = DonHang::findOrFail($id);

        $donHang->update([
            'trang_thai' => $request->trang_thai
        ]);

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
    }
}
