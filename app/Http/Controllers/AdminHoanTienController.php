<?php

namespace App\Http\Controllers;

use App\Models\ThanhToan;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\BaiViet;
use App\Models\DoanhNghiep;

class AdminHoanTienController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));

        $query = ThanhToan::with(['donHang.user', 'donHang.doanhNghiep'])
            ->where('trang_thai', 'cho_hoan_tien')
            ->orderByDesc('updated_at');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('ma_giao_dich', 'like', "%{$q}%")
                    ->orWhereHas('donHang', function ($dh) use ($q) {
                        $dh->where('id', $q)
                            ->orWhere('ten_nguoi_nhan', 'like', "%{$q}%")
                            ->orWhere('so_dien_thoai', 'like', "%{$q}%");
                    });
            });
        }

        $items = $query->paginate(10)->appends(['q' => $q]);
        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;
        return view('admin.hoantien.index', compact(
            'items',
            'q',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function confirm(Request $request, $thanhToanId)
    {
        DB::beginTransaction();
        try {
            $tt = ThanhToan::with('donHang.user')->lockForUpdate()->findOrFail($thanhToanId);

            if ($tt->trang_thai !== 'cho_hoan_tien') {
                DB::rollBack();
                return back()->with('error', 'Yêu cầu này không còn ở trạng thái chờ hoàn tiền.');
            }

            $tt->update([
                'trang_thai'  => 'da_hoan_tien',
                'refunded_by' => auth()->id(),
                'refunded_at' => now(),
            ]);
            if ($tt->donHang && $tt->donHang->user_id) {
                ThongBao::create([
                    'user_id'  => $tt->donHang->user_id,
                    'noi_dung' => "Hoàn tiền thành công cho đơn #{$tt->donHang->id} (mã: {$tt->ma_giao_dich}).",
                    'link'     => route('donhang.daMua'),
                    'da_doc'   => 0,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Đã xác nhận hoàn tiền.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi xác nhận hoàn tiền: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $thanhToanId)
    {
        $request->validate([
            'reject_note' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $tt = ThanhToan::with('donHang.user')->lockForUpdate()->findOrFail($thanhToanId);

            if ($tt->trang_thai !== 'cho_hoan_tien') {
                DB::rollBack();
                return back()->with('error', 'Yêu cầu này không còn ở trạng thái chờ hoàn tiền.');
            }

            $note = trim($request->reject_note ?? '');
            $tt->update([
                'trang_thai'  => 'tu_choi_hoan',
                'refund_note' => $note !== '' ? $note : $tt->refund_note,
                'refunded_by' => auth()->id(),
                'refunded_at' => now(),
            ]);
            if ($tt->donHang && $tt->donHang->user_id) {
                $msg = "Yêu cầu hoàn tiền cho đơn #{$tt->donHang->id} (mã: {$tt->ma_giao_dich}) đã bị từ chối.";
                if ($note !== '') $msg .= " Lý do: {$note}";

                ThongBao::create([
                    'user_id'  => $tt->donHang->user_id,
                    'noi_dung' => $msg,
                    'link'     => route('donhang.daMua'),
                    'da_doc'   => 0,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Đã từ chối yêu cầu hoàn tiền.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi từ chối hoàn tiền: ' . $e->getMessage());
        }
    }
}
