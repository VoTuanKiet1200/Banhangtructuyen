<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DanhGiaSanPham;
use App\Models\TraLoiDanhGia;
use App\Models\SanPham;

class DanhGiaSanPhamController extends Controller
{
    private array $ORDER_CAN_REVIEW = ['hoan_thanh'];

    public function index()
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');

        $items = DB::table('chi_tiet_don_hang as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->join('san_pham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->leftJoin('danh_gia_san_pham as dg', function ($join) use ($userId) {
                $join->on('dg.san_pham_id', '=', 'sp.id')
                    ->where('dg.user_id', '=', $userId);
            })
            ->where('dh.user_id', $userId)
            ->whereIn('dh.trang_thai', $this->ORDER_CAN_REVIEW)
            ->whereNull('dg.id')
            ->select([
                'sp.id as san_pham_id',
                'sp.ten_san_pham',
                'sp.hinh_anh',
                'dh.id as don_hang_id',
                'dh.created_at as ngay_mua',
            ])
            ->orderByDesc('dh.created_at')
            ->get();

        return view('danhgia.index', compact('items'));
    }
    public function create($donHangId, $sanPhamId)
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');
        $daDanhGia = DanhGiaSanPham::where('user_id', $userId)
            ->where('san_pham_id', $sanPhamId)
            ->exists();

        if ($daDanhGia) {
            return redirect()->route('danhgia.index')->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }
        $item = DB::table('chi_tiet_don_hang as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->join('san_pham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->where('ct.don_hang_id', $donHangId)
            ->where('ct.san_pham_id', $sanPhamId)
            ->where('dh.user_id', $userId)
            ->whereIn('dh.trang_thai', $this->ORDER_CAN_REVIEW)
            ->select([
                'ct.don_hang_id',
                'ct.san_pham_id',
                'ct.so_luong',
                'ct.don_gia',
                'sp.ten_san_pham',
                'sp.hinh_anh',
            ])
            ->first();

        if (!$item) {
            return redirect()->route('danhgia.index')
                ->with('error', 'Không tìm thấy sản phẩm hợp lệ để đánh giá (đơn chưa hoàn thành hoặc không thuộc bạn).');
        }

        return view('danhgia.create', compact('item'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'don_hang_id' => 'required|exists:don_hang,id',
            'san_pham_id' => 'required|exists:san_pham,id',
            'so_sao'      => 'required|integer|min:1|max:5',
            'noi_dung'    => 'nullable|string',
            'hinh_anh'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');
        $daDanhGia = DanhGiaSanPham::where('user_id', $userId)
            ->where('san_pham_id', $request->san_pham_id)
            ->exists();

        if ($daDanhGia) {
            return redirect()->route('danhgia.index')->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }
        $hopLe = DB::table('chi_tiet_don_hang as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->where('ct.don_hang_id', $request->don_hang_id)
            ->where('ct.san_pham_id', $request->san_pham_id)
            ->where('dh.user_id', $userId)
            ->whereIn('dh.trang_thai', $this->ORDER_CAN_REVIEW)
            ->exists();

        if (!$hopLe) {
            return redirect()->route('danhgia.index')
                ->with('error', 'Bạn chỉ có thể đánh giá sản phẩm thuộc đơn hàng đã hoàn thành.');
        }

        $path = null;
        if ($request->hasFile('hinh_anh')) {
            $path = $request->file('hinh_anh')->store('danhgia', 'public');
        }

        DanhGiaSanPham::create([
            'user_id'     => $userId,
            'san_pham_id' => $request->san_pham_id,
            'so_sao'      => $request->so_sao,
            'noi_dung'    => $request->noi_dung,
            'hinh_anh'    => $path,
        ]);
        return redirect()->route('danhgia.index')->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    public function destroy($id)
    {
        $danhGia = DanhGiaSanPham::findOrFail($id);

        if (Auth::id() !== $danhGia->user_id && Auth::user()->role !== 'admin') {
            return back()->with('error', 'Bạn không có quyền xóa đánh giá này.');
        }

        if ($danhGia->hinh_anh && Storage::disk('public')->exists($danhGia->hinh_anh)) {
            Storage::disk('public')->delete($danhGia->hinh_anh);
        }

        $danhGia->delete();

        return back()->with('success', 'Đánh giá đã được xóa thành công.');
    }
    public function storeReply(Request $request, $id)
    {
        $request->validate([
            'noi_dung' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $danhGia = DanhGiaSanPham::with('traLoi')->findOrFail($id);

        $duocTraLoi = DB::table('san_pham as sp')
            ->join('doanh_nghiep as dn', 'dn.id', '=', 'sp.doanh_nghiep_id')
            ->where('sp.id', $danhGia->san_pham_id)
            ->where('dn.user_id', $user->id)
            ->exists();

        if (!$duocTraLoi && $user->role !== 'admin') {
            return back()->with('error', 'Bạn không có quyền trả lời đánh giá này.');
        }

        if ($danhGia->traLoi) {
            return back()->with('error', 'Đánh giá này đã được trả lời rồi.');
        }

        TraLoiDanhGia::create([
            'danh_gia_id' => $danhGia->id,
            'user_id'     => $user->id,
            'noi_dung'    => $request->noi_dung,
        ]);

        return back()->with('success', 'Đã trả lời đánh giá.');
    }

    public function updateReply(Request $request, $id)
    {
        $request->validate([
            'noi_dung' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $danhGia = DanhGiaSanPham::with('traLoi')->findOrFail($id);

        if (!$danhGia->traLoi) {
            return back()->with('error', 'Không tìm thấy phản hồi.');
        }

        if ($user->role !== 'admin' && $danhGia->traLoi->user_id !== $user->id) {
            return back()->with('error', 'Bạn không có quyền sửa phản hồi này.');
        }

        $danhGia->traLoi->update([
            'noi_dung' => $request->noi_dung,
        ]);

        return back()->with('success', 'Cập nhật phản hồi thành công.');
    }

    public function destroyReply($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $danhGia = DanhGiaSanPham::with('traLoi')->findOrFail($id);

        if (!$danhGia->traLoi) {
            return back()->with('error', 'Không có phản hồi để xóa.');
        }

        if ($user->role !== 'admin' && $danhGia->traLoi->user_id !== $user->id) {
            return back()->with('error', 'Bạn không có quyền xóa phản hồi này.');
        }

        $danhGia->traLoi->delete();

        return back()->with('success', 'Đã xóa phản hồi.');
    }
}
