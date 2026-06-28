<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use App\Models\ThanhToan;
use App\Models\ThongBao;
use App\Models\DoanhNghiep;
use App\Models\GioHang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DatHangThanhCongEmail;

class DonHangController extends Controller
{
    public function showForm(Request $request, $id)
    {
        $sanPham = SanPham::findOrFail($id);

        $soLuong = max(1, (int) $request->get('so_luong', 1));

        $doanhNghiep = null;
        if ($sanPham->doanh_nghiep_id) {
            $doanhNghiep = DoanhNghiep::find($sanPham->doanh_nghiep_id);
        }
        return view('donhang.muasp', compact('sanPham', 'soLuong', 'doanhNghiep'));
    }
    public function datHangMuaNgay(Request $request)
    {
        $request->validate([
            'ten_nguoi_nhan'   => 'required|string|max:255',
            'so_dien_thoai'    => 'required|string|max:20',
            'email_nguoi_nhan' => 'required|email|max:255',
            'dia_chi_giao'     => 'required|string|max:255',
            'phuong_thuc'      => 'required|in:tien_mat,chuyen_khoan',
            'san_pham_id'      => 'required|exists:san_pham,id',
            'so_luong'         => 'required|integer|min:1',
            'ma_giao_dich'     => 'nullable|string|max:100',
        ]);

        $user    = Auth::user();
        $soLuong = max(1, (int) $request->input('so_luong', 1));

        try {

            $donHang = DB::transaction(function () use ($request, $user, $soLuong) {

                $sanPham = SanPham::where('id', $request->san_pham_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $sanPham->so_luong < $soLuong) {
                    throw new \Exception('Số lượng mua vượt quá tồn kho.');
                }

                $tien = $this->tinhTienSanPham($sanPham, $soLuong);
                $giaSauKhuyenMai = $tien['don_gia'];
                $tongCuoi = $tien['tong_cuoi'];

                $doanhNghiepId = $sanPham->doanh_nghiep_id ?? null;

                $donHang = DonHang::create([
                    'user_id'          => $user->id,
                    'doanh_nghiep_id'  => $doanhNghiepId,
                    'ten_nguoi_nhan'   => $request->ten_nguoi_nhan,
                    'so_dien_thoai'    => $request->so_dien_thoai,
                    'email_nguoi_nhan' => $request->email_nguoi_nhan,
                    'dia_chi_giao'     => $request->dia_chi_giao,
                    'tong_tien'        => $tongCuoi,
                    'trang_thai'       => 'cho_xac_nhan',
                ]);

                ChiTietDonHang::create([
                    'don_hang_id'    => $donHang->id,
                    'san_pham_id'    => $sanPham->id,
                    'ten_san_pham'   => $sanPham->ten_san_pham,
                    'so_luong'       => $soLuong,
                    'don_gia'        => $giaSauKhuyenMai,
                ]);

                $maGiaoDich = null;

                if ($request->phuong_thuc === 'chuyen_khoan') {
                    $maGiaoDich = $request->input('ma_giao_dich');
                    if (!$maGiaoDich) {
                        $maGiaoDich = 'CK-' . Str::upper(Str::random(10));
                    }
                } else {
                    $maGiaoDich = 'COD-' . Str::upper(Str::random(10));
                }

                ThanhToan::create([
                    'don_hang_id'  => $donHang->id,
                    'so_tien'      => $tongCuoi,
                    'phuong_thuc'  => $request->phuong_thuc,
                    'trang_thai'   => 'cho_thanh_toan',
                    'ma_giao_dich' => $maGiaoDich,
                ]);

                $sanPham->decrement('so_luong', $soLuong);
                $sanPham->refresh();
                $sanPham->capNhatTrangThaiTheoSoLuong();


                if ($doanhNghiepId) {
                    $doanhNghiep = DoanhNghiep::find($doanhNghiepId);
                    if ($doanhNghiep && $doanhNghiep->user_id) {
                        ThongBao::create([
                            'user_id'  => $doanhNghiep->user_id,
                            'noi_dung' => 'Bạn có đơn hàng mới từ khách hàng "' . $user->name . '" — mã đơn #' . $donHang->id,
                            'link'     => route('doanhnghiep.donhang.index'),
                        ]);
                    }
                }

                ThongBao::create([
                    'user_id'  => $user->id,
                    'noi_dung' => 'Đặt hàng thành công! Mã đơn #' . $donHang->id . ' — vui lòng chờ doanh nghiệp xác nhận.',
                    'link'     => route('donhang.daMua'),
                ]);

                return $donHang;
            }, 3);

            try {
                Mail::to($user->email)->queue(
                    new DatHangThanhCongEmail($donHang->load('doanhNghiep'))
                );
            } catch (\Throwable $e) {
            }

            return redirect()->route('donhang.thanhcong')
                ->with('success', 'Đặt hàng thành công! Giá đã bao gồm khuyến mãi và VAT.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        }
    }



    public function daMua()
    {
        $user = Auth::user();

        $donHangs = DonHang::where('user_id', $user->id)
            ->with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('donhang.damua', compact('donHangs'));
    }


    public function datHangTuGioHang(Request $request)
    {

        $request->validate([
            'ten_nguoi_nhan'   => 'required|string|max:255',
            'so_dien_thoai'    => 'required|string|max:20',
            'email_nguoi_nhan' => 'required|email|max:255',
            'dia_chi_giao'     => 'required|string|max:255',
            'phuong_thuc'      => 'required|string|in:tien_mat,chuyen_khoan',
            'ma_giao_dich'     => 'nullable|string|max:100',
            'selected'          => 'required|array',
        ]);

        $user = Auth::user();
        $selectedProductIds = $request->input('selected');


        if (empty($selectedProductIds)) {
            return back()->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
        }


        $gioHangs = GioHang::where('user_id', $user->id)
            ->whereIn('id', $selectedProductIds)
            ->with('sanPham')
            ->get();

        if ($gioHangs->isEmpty()) {
            return back()->with('error', 'Giỏ hàng trống hoặc sản phẩm không tồn tại.');
        }


        $nhomTheoDoanhNghiep = $gioHangs->groupBy(
            fn($g) => optional($g->sanPham)->doanh_nghiep_id
        );
        $dnMap = DoanhNghiep::whereIn(
            'id',
            $nhomTheoDoanhNghiep->keys()->filter()->all()
        )
            ->get()
            ->keyBy('id');

        $tatCaMaDon = [];
        $ordersForMail = [];
        $maGiaoDichChung = trim((string) $request->ma_giao_dich);

        if (!$maGiaoDichChung) {

            if ($request->phuong_thuc === 'chuyen_khoan') {
                $maGiaoDichChung = 'CK-' . Str::upper(Str::random(10));
            } else {
                $maGiaoDichChung = 'COD-' . Str::upper(Str::random(10));
            }
        }

        DB::beginTransaction();
        try {
            foreach ($nhomTheoDoanhNghiep as $doanhNghiepId => $items) {
                foreach ($items as $item) {
                    if (!$item->sanPham) {
                        throw new \Exception('Có sản phẩm không tồn tại trong giỏ hàng.');
                    }
                }

                $productIds = $items->pluck('san_pham_id')->unique()->values();
                $products = SanPham::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $sp = $products->get($item->san_pham_id);

                    if (!$sp) {
                        throw new \Exception('Sản phẩm không tồn tại.');
                    }
                    if ((int) $item->so_luong < 1) {
                        throw new \Exception('Số lượng sản phẩm không hợp lệ.');
                    }
                    if ($sp->so_luong < (int) $item->so_luong) {
                        throw new \Exception('"' . $sp->ten_san_pham . '" không đủ tồn kho.');
                    }
                }

                $tongSauGiam = 0;
                foreach ($items as $item) {
                    $sp = $products[$item->san_pham_id];
                    $tien = $this->tinhTienSanPham($sp, (int) $item->so_luong);
                    $tongSauGiam += $tien['tong_sau_giam'];
                }

                $vat = $tongSauGiam * 0.1;
                $tongCuoi = $tongSauGiam + $vat;

                $donHang = DonHang::create([
                    'user_id'          => $user->id,
                    'doanh_nghiep_id'  => $doanhNghiepId,
                    'ten_nguoi_nhan'   => $request->ten_nguoi_nhan,
                    'so_dien_thoai'    => $request->so_dien_thoai,
                    'email_nguoi_nhan' => $request->email_nguoi_nhan,
                    'dia_chi_giao'     => $request->dia_chi_giao,
                    'tong_tien'        => $tongCuoi,
                    'trang_thai'       => 'cho_xac_nhan',
                ]);

                $tatCaMaDon[] = $donHang->id;

                foreach ($items as $item) {
                    $sp = $products[$item->san_pham_id];
                    $tien = $this->tinhTienSanPham($sp, (int) $item->so_luong);
                    $gia = $tien['don_gia'];

                    ChiTietDonHang::create([
                        'don_hang_id'    => $donHang->id,
                        'san_pham_id'    => $sp->id,
                        'ten_san_pham'   => $sp->ten_san_pham,
                        'so_luong'       => (int) $item->so_luong,
                        'don_gia'        => $gia,
                    ]);

                    $sp->decrement('so_luong', (int) $item->so_luong);
                    $sp->refresh();
                    $sp->capNhatTrangThaiTheoSoLuong();
                }

                ThanhToan::create([
                    'don_hang_id'  => $donHang->id,
                    'so_tien'      => $tongCuoi,
                    'phuong_thuc'  => $request->phuong_thuc,
                    'trang_thai'   => 'cho_thanh_toan',
                    'ma_giao_dich' => $maGiaoDichChung,
                ]);

                if ($doanhNghiepId && isset($dnMap[$doanhNghiepId]) && $dnMap[$doanhNghiepId]->user_id) {
                    ThongBao::create([
                        'user_id'  => $dnMap[$doanhNghiepId]->user_id,
                        'noi_dung' => 'Bạn có đơn hàng mới từ khách hàng "' . $user->name . '" — mã đơn #' . $donHang->id,
                        'link'     => route('doanhnghiep.donhang.index'),
                    ]);
                }

                $ordersForMail[] = $donHang->id;
            }

            ThongBao::create([
                'user_id'  => $user->id,
                'noi_dung' => 'Đặt hàng thành công! Mã đơn: #' . implode(', #', $tatCaMaDon) . ' — vui lòng chờ xác nhận.',
                'link'     => route('donhang.daMua'),
            ]);

            GioHang::where('user_id', $user->id)
                ->whereIn('id', $selectedProductIds)
                ->delete();

            DB::commit();

            foreach ($ordersForMail as $orderId) {
                try {
                    $dh = DonHang::with('doanhNghiep')->find($orderId);
                    if ($dh) {
                        Mail::to($user->email)->queue(new DatHangThanhCongEmail($dh));
                    }
                } catch (\Throwable $e) {
                    Log::error('Lỗi gửi mail đơn hàng #' . $orderId . ': ' . $e->getMessage());
                }
            }

            return redirect()->route('donhang.thanhcong')
                ->with('success', 'Đặt hàng thành công! Trạng thái thanh toán: chờ thanh toán.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi khi đặt hàng: ' . $e->getMessage());
        }
    }

    public function hienThiFormThanhToanGioHang(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập.');
        }

        $request->validate([
            'selected' => 'required|array|min:1',
            'selected.*' => 'integer',
        ]);

        $user = Auth::user();
        $selectedIds = $request->input('selected', []);

        $gioHang = GioHang::where('user_id', $user->id)
            ->whereIn('id', $selectedIds)
            ->with('sanPham')
            ->get();

        if ($gioHang->isEmpty()) {
            return redirect()->route('giohang.index')
                ->with('error', 'Không có sản phẩm nào để thanh toán!');
        }

        $tongGoc = $gioHang->sum(
            fn($i) => $i->so_luong * $i->sanPham->gia
        );

        $tongSauGiam = $gioHang->sum(function ($i) {
            $tien = $this->tinhTienSanPham(
                $i->sanPham,
                (int) $i->so_luong
            );

            return $tien['tong_sau_giam'];
        });

        $tongGiam = $tongGoc - $tongSauGiam;

        $vat = $tongSauGiam * 0.1;

        $tongCuoi = $tongSauGiam + $vat;

        $maGiaoDich = null;

        return view('donhang.muagiohang', compact(
            'gioHang',
            'tongGoc',
            'tongGiam',
            'vat',
            'tongCuoi',
            'maGiaoDich',
            'selectedIds'
        ));
    }
    public function thanhCong()
    {
        $user = Auth::user();

        $donHang = DonHang::where('user_id', $user->id)
            ->latest()
            ->first();
        if (!$donHang) {
            return redirect()->route('home')->with('error', 'Không tìm thấy đơn hàng.');
        }
        return view('donhang.thanhcong', compact('donHang'));
    }
    public function chiTiet(Request $request, $id)
    {
        $user = Auth::user();

        $donHang = DonHang::with(['chiTietDonHang.sanPham', 'thanhToan'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $items = $donHang->chiTietDonHang->map(function ($ct) {
            $sp = $ct->sanPham;

            $qty  = (int) $ct->so_luong;
            $unit = (float) $ct->don_gia;

            $images = json_decode($sp->hinh_anh ?? '[]', true);
            $firstImage = (is_array($images) && count($images) > 0) ? $images[0] : null;

            return [
                'name'  => $sp->ten_san_pham ?? 'Sản phẩm',
                'img'   => $firstImage,
                'qty'   => $qty,
                'unit'  => $unit,
                'total' => $qty * $unit,
            ];
        });
        $tamTinh = (float) $items->sum('total');
        $vat = $tamTinh * 0.1;

        $tong = (float) $donHang->tong_tien;

        return view('donhang.chitiet', [
            'o' => $donHang,
            'items' => $items,
            'tamTinh' => $tamTinh,
            'vat' => $vat,

            'tong' => $tong,
            'q' => $request->query(),
        ]);
    }
    private function tinhTienSanPham(SanPham $sanPham, int $soLuong): array
    {
        $km = $sanPham->khuyenMaiHienTai()->first();
        $donGia = $km ? (float) $sanPham->gia_sau_khuyen_mai : (float) $sanPham->gia;

        $tongSauGiam = $donGia * $soLuong;
        $vat = $tongSauGiam * 0.1;
        $tongCuoi = $tongSauGiam + $vat;

        return [
            'don_gia' => $donGia,
            'tong_sau_giam' => $tongSauGiam,
            'vat' => $vat,
            'tong_cuoi' => $tongCuoi,
        ];
    }
    public function huyDon($id)
    {
        $user = Auth::user();

        $donHang = DonHang::with(['chiTietDonHang.sanPham', 'doanhNghiep', 'thanhToan'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        if ($donHang->trang_thai !== 'cho_xac_nhan') {
            return redirect()->route('donhang.chitiet', ['id' => $id, 'err' => 'cannot_cancel']);
        }

        DB::beginTransaction();
        try {

            foreach ($donHang->chiTietDonHang as $ct) {
                if ($ct->sanPham) {
                    $ct->sanPham->increment('so_luong', (int) $ct->so_luong);
                    $ct->sanPham->refresh();
                    $ct->sanPham->capNhatTrangThaiTheoSoLuong();
                }
            }

            $donHang->update(['trang_thai' => 'huy']);

            if ($donHang->thanhToan) {
                $tt = $donHang->thanhToan;

                if ($tt->phuong_thuc === 'chuyen_khoan' && $tt->trang_thai === 'da_thanh_toan') {
                } else {

                    $tt->update(['trang_thai' => 'that_bai']);
                }
            }

            if ($donHang->doanhNghiep && $donHang->doanhNghiep->user_id) {
                ThongBao::create([
                    'user_id'  => $donHang->doanhNghiep->user_id,
                    'noi_dung' => 'Khách hàng "' . $user->name . '" đã hủy đơn hàng #' . $donHang->id,
                    'link'     => null,
                ]);
            }

            DB::commit();
            return redirect()->route('donhang.chitiet', ['id' => $id, 'ok' => 'canceled']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi khi hủy đơn: ' . $e->getMessage());
        }
    }
    public function showRefundForm($id)
    {
        $user = Auth::user();

        $donHang = DonHang::with('thanhToan')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        if ($donHang->trang_thai !== 'huy') {
            return back()->with('error', 'Chỉ có thể yêu cầu hoàn tiền khi đơn hàng đã bị hủy.');
        }

        $tt = $donHang->thanhToan;

        if (!$tt || $tt->phuong_thuc !== 'chuyen_khoan') {
            return back()->with('error', 'Đơn hàng không đủ điều kiện yêu cầu hoàn tiền.');
        }

        if (!in_array($tt->trang_thai, ['da_thanh_toan', 'tu_choi_hoan'])) {
            return back()->with('error', 'Đơn hàng không đủ điều kiện yêu cầu hoàn tiền.');
        }
        if (in_array($tt->trang_thai, ['cho_hoan_tien', 'da_hoan_tien'])) {
            return back()->with('error', 'Yêu cầu hoàn tiền đang/đã được xử lý.');
        }

        return view('donhang.hoantien', compact('donHang'));
    }

    public function yeuCauHoanTien(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'ngan_hang_hoan' => 'required|string|max:100',
            'so_tai_khoan_hoan' => 'required|string|max:50',
            'chu_tai_khoan_hoan' => 'required|string|max:100',
            'refund_note' => 'nullable|string|max:255',
        ]);

        $donHang = DonHang::with('thanhToan')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        if ($donHang->trang_thai !== 'huy') {
            return back()->with('error', 'Chỉ có thể yêu cầu hoàn tiền khi đơn hàng đã bị hủy.');
        }

        $tt = $donHang->thanhToan;

        if (!$tt || $tt->phuong_thuc !== 'chuyen_khoan') {
            return back()->with('error', 'Đơn hàng không đủ điều kiện yêu cầu hoàn tiền.');
        }
        if (in_array($tt->trang_thai, ['cho_hoan_tien', 'da_hoan_tien'])) {
            return back()->with('error', 'Yêu cầu hoàn tiền đang/đã được xử lý.');
        }
        if (!in_array($tt->trang_thai, ['da_thanh_toan', 'tu_choi_hoan'])) {
            return back()->with('error', 'Đơn hàng không đủ điều kiện yêu cầu hoàn tiền.');
        }

        $tt->update([
            'trang_thai' => 'cho_hoan_tien',
            'ngan_hang_hoan' => $request->ngan_hang_hoan,
            'so_tai_khoan_hoan' => $request->so_tai_khoan_hoan,
            'chu_tai_khoan_hoan' => $request->chu_tai_khoan_hoan,
            'refund_note' => $request->refund_note,
            'refunded_by' => null,
            'refunded_at' => null,
        ]);

        return redirect()->route('donhang.daMua')
            ->with('success', 'Đã gửi yêu cầu hoàn tiền. Vui lòng chờ xử lý.');
    }
}
