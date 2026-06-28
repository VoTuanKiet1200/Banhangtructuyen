<?php

namespace App\Http\Controllers;

use App\Models\ThanhToan;
use App\Models\DonHang;
use App\Models\BaiViet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ThongBao;
use App\Models\User;
use App\Models\DoanhNghiep;
use Illuminate\Support\Facades\Auth;

class AdminThanhToanController extends Controller
{
    public function index(Request $request)
    {
        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongHoanTien    = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users      = $tongUser;
        $stat_companies  = $tongDoanhNghiep;
        $stat_posts      = $tongBaiViet;
        $stat_alerts     = $tongHoanTien;

        $maGiaoDich = trim($request->query('ma_giao_dich', ''));

        $danhSachThanhToan = ThanhToan::with([
            'donHang.user',
            'donHang.doanhNghiep.user',
        ])
            ->when($maGiaoDich !== '', function ($query) use ($maGiaoDich) {
                $query->where('ma_giao_dich', 'like', '%' . $maGiaoDich . '%');
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.thanhtoan_xacnhan', compact(
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts',
            'danhSachThanhToan',
            'maGiaoDich'
        ));
    }


    public function confirm(Request $request)
    {
        $request->validate([
            'thanh_toan_id' => 'required|integer|exists:thanh_toan,id',
        ]);

        DB::beginTransaction();

        try {
            $tt = ThanhToan::with('donHang.doanhNghiep')
                ->where('id', $request->thanh_toan_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tt->trang_thai === 'da_thanh_toan') {
                DB::rollBack();
                return back()->with('error', 'Thanh toán này đã được xác nhận trước đó.');
            }

            if ($tt->trang_thai !== 'cho_thanh_toan') {
                DB::rollBack();
                return back()->with('error', 'Thanh toán này không ở trạng thái chờ thanh toán.');
            }

            if ($tt->phuong_thuc === 'tien_mat') {
                if (!$tt->donHang || $tt->donHang->trang_thai !== 'hoan_thanh') {
                    DB::rollBack();
                    return back()->with(
                        'error',
                        "Đơn #{$tt->don_hang_id} là COD và chưa ở trạng thái hoàn thành nên chưa thể xác nhận thanh toán."
                    );
                }
            }

            $tt->update([
                'trang_thai' => 'da_thanh_toan',
            ]);

            $don = $tt->donHang;
            $dn  = $don?->doanhNghiep;

            if ($dn && $dn->user_id) {
                ThongBao::create([
                    'user_id'  => $dn->user_id,
                    'noi_dung' => "Thanh toán cho đơn #{$tt->don_hang_id} đã được sàn xác nhận đã thanh toán.",
                    'link'     => route('doanhnghiep.donhang.index'),
                    'da_doc'   => 0,
                ]);
            }

            DB::commit();

            return back()->with(
                'success',
                "Đã xác nhận thanh toán thành công cho đơn #{$tt->don_hang_id}."
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Có lỗi khi xác nhận thanh toán: ' . $e->getMessage()
            );
        }
    }
    public function confirmRefund(Request $request, $id)
    {
        $tt = ThanhToan::with('donHang')->findOrFail($id);

        if ($tt->phuong_thuc !== 'chuyen_khoan') {
            return back()->with('error', 'Thanh toán này không phải chuyển khoản.');
        }

        if ($tt->trang_thai !== 'cho_hoan_tien') {
            return back()->with('error', 'Thanh toán này không ở trạng thái chờ hoàn tiền.');
        }

        $tt->update([
            'trang_thai' => 'da_hoan_tien',
            'refunded_by' => Auth::id(),
            'refunded_at' => now(),
        ]);
        ThongBao::create([
            'user_id' => $tt->donHang->user_id,
            'noi_dung' => "Hoàn tiền thành công cho đơn #{$tt->donHang->id}.",
            'link' => route('donhang.daMua'),
            'da_doc' => 0,
        ]);

        return back()->with('success', 'Đã xác nhận hoàn tiền.');
    }
}
