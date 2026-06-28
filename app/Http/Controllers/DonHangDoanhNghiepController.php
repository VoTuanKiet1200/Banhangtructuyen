<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\ThanhToan;
use App\Models\ThongKeBanHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonHangDoanhNghiepController extends Controller
{
    protected function getDnIdOrFail(): int
    {
        $user = Auth::user();

        if ($user->role !== 'doanh_nghiep') {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        $dn = $user->doanh_nghiep;
        if (!$dn) {
            abort(403, 'Chưa có thông tin doanh nghiệp.');
        }

        return (int) $dn->id;
    }

    public function index(Request $request)
    {
        $dnId = $this->getDnIdOrFail();

        $maDon       = $request->input('ma_don');
        $ttThanhToan = $request->input('tt_thanh_toan');

        $query = DonHang::where('doanh_nghiep_id', $dnId)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->orderBy('ngay_dat', 'desc');

        if (!empty($maDon)) {
            $query->where('id', (int) $maDon);
        }

        if (in_array($ttThanhToan, ['cho_thanh_toan', 'da_thanh_toan', 'that_bai'], true)) {
            $query->whereHas('thanhToan', function ($q) use ($ttThanhToan) {
                $q->where('trang_thai', $ttThanhToan);
            });
        }

        $donHangs = $query->paginate(8)->appends($request->query());

        return view('doanhnghiep.donhang.index', compact('donHangs'));
    }

    public function show($id)
    {
        $dnId = $this->getDnIdOrFail();

        $donHang = DonHang::where('doanh_nghiep_id', $dnId)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->findOrFail($id);

        return view('doanhnghiep.donhang.show', compact('donHang'));
    }

    public function updateTrangThai(Request $request, $id)
    {

        $request->validate([
            'trang_thai' => 'required|in:cho_xac_nhan,da_xac_nhan,cho_lay_hang,dang_giao,hoan_thanh,huy',
        ]);

        $dnId = $this->getDnIdOrFail();

        $donHang = DonHang::where('doanh_nghiep_id', $dnId)
            ->with('chiTietDonHang.sanPham')
            ->findOrFail($id);

        $oldStatus = $donHang->trang_thai;
        $newStatus = $request->trang_thai;

        if (in_array($oldStatus, ['hoan_thanh', 'huy'], true)) {
            return redirect()->back()->with('error', 'Đơn đã kết thúc, không thể cập nhật trạng thái.');
        }

        if ($oldStatus === $newStatus) {
            return redirect()->back()->with('success', 'Trạng thái không thay đổi.');
        }

        $allowed = [
            'cho_xac_nhan' => ['da_xac_nhan', 'huy'],
            'da_xac_nhan'  => ['cho_lay_hang', 'huy'],
            'cho_lay_hang' => ['dang_giao', 'huy'],
            'dang_giao'    => ['hoan_thanh'],
        ];

        if (!in_array($newStatus, $allowed[$oldStatus] ?? [], true)) {
            return redirect()->back()->with('error', 'Chuyển trạng thái không hợp lệ.');
        }
        if ($oldStatus === 'cho_xac_nhan' && $newStatus === 'da_xac_nhan') {

            foreach ($donHang->chiTietDonHang as $ct) {
                $sp = $ct->sanPham;

                if (!$sp) continue;

                if ($sp->so_luong < $ct->so_luong) {
                    return redirect()->back()->with(
                        'error',
                        'Không đủ hàng cho sản phẩm: ' . $sp->ten_san_pham
                    );
                }
                $sp->decrement('so_luong', (int) $ct->so_luong);
                $sp->refresh();
                $sp->capNhatTrangThaiTheoSoLuong();
            }
        }
        $donHang->update(['trang_thai' => $newStatus]);

        if ($oldStatus !== 'hoan_thanh' && $newStatus === 'hoan_thanh') {
            $this->capNhatThongKe($donHang);

            foreach ($donHang->chiTietDonHang as $ct) {
                if ($ct->sanPham) {
                    $ct->sanPham->increment('da_ban', (int) $ct->so_luong);
                }
            }
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    protected function capNhatThongKe($donHang)
    {
        $doanhNghiepId = $donHang->doanh_nghiep_id;

        $ngayHomNay = now()->toDateString();
        $soSanPhamBan = $donHang->chiTietDonHang()->sum('so_luong');

        $thongKe = ThongKeBanHang::where('doanh_nghiep_id', $doanhNghiepId)
            ->where('thoi_gian', $ngayHomNay)
            ->first();

        if ($thongKe) {
            $thongKe->tong_doanh_thu += $donHang->tong_tien;
            $thongKe->so_don_hang += 1;
            $thongKe->so_san_pham_ban += $soSanPhamBan;
            $thongKe->save();
        } else {
            ThongKeBanHang::create([
                'doanh_nghiep_id'  => $doanhNghiepId,
                'tong_doanh_thu'   => $donHang->tong_tien,
                'so_don_hang'      => 1,
                'so_san_pham_ban'  => $soSanPhamBan,
                'thoi_gian'        => $ngayHomNay,
            ]);
        }
    }

    public function updateTrangThaiThanhToan(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_thanh_toan,da_thanh_toan,that_bai',
        ]);

        $dnId = $this->getDnIdOrFail();

        $thanhToan = ThanhToan::where('id', $id)
            ->whereHas('donHang', function ($q) use ($dnId) {
                $q->where('doanh_nghiep_id', $dnId);
            })
            ->firstOrFail();

        $thanhToan->update([
            'trang_thai' => $request->trang_thai,
        ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thanh toán thành công!');
    }

    public function print($id)
    {
        $dnId = $this->getDnIdOrFail();

        $user = Auth::user();
        $dn = $user->doanh_nghiep;

        $donHang = DonHang::with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->where('doanh_nghiep_id', $dnId)
            ->findOrFail($id);

        $thanhToan = $donHang->thanhToan;
        $labelCode = 'DH-' . $thanhToan->ma_giao_dich;

        return view('doanhnghiep.donhang.print', compact('donHang', 'dn', 'thanhToan', 'labelCode'));
    }
}
