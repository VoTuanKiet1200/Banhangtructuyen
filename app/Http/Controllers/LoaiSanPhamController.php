<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoaiSanPham;
use App\Models\SanPham;
use App\Models\User;
use App\Models\DoanhNghiep;
use App\Models\BaiViet;
use App\Models\ThanhToan;

class LoaiSanPhamController extends Controller
{
    public function index()
    {
        $loaiSanPham = LoaiSanPham::orderBy('id', 'asc')->get();

        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();
        $stat_users     = User::where('role', 'user')->count();
        $stat_companies = DoanhNghiep::count();
        $stat_posts     = BaiViet::count();
        $stat_alerts    = $tongHoanTien;

        return view('admin.loaisanpham', compact(
            'loaiSanPham',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_loai' => 'required|string|max:255',
            'mo_ta' => 'nullable|string|max:500',
        ]);

        LoaiSanPham::create([
            'ten_loai' => $request->ten_loai,
            'mo_ta' => $request->mo_ta,
        ]);

        return redirect()->route('admin.loaisp.danhsach')
            ->with('success', 'Thêm loại sản phẩm thành công!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_loai' => 'required|string|max:255',
            'mo_ta' => 'nullable|string|max:500',
        ]);

        $loai = LoaiSanPham::findOrFail($id);

        $loai->update([
            'ten_loai' => $request->ten_loai,
            'mo_ta' => $request->mo_ta,
        ]);

        return redirect()->route('admin.loaisp.danhsach')
            ->with('success', 'Cập nhật loại sản phẩm thành công!');
    }

    public function destroy($id)
    {
        $loai = LoaiSanPham::findOrFail($id);

        $dangCoSanPham = SanPham::where('loai_id', $loai->id)->exists();

        if ($dangCoSanPham) {
            return redirect()->route('admin.loaisp.danhsach')
                ->with('error', 'Không thể xóa loại sản phẩm này vì đang có sản phẩm sử dụng.');
        }

        $loai->delete();

        return redirect()->route('admin.loaisp.danhsach')
            ->with('success', 'Xóa loại sản phẩm thành công!');
    }
}
