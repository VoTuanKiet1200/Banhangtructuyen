<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\BaiViet;
use App\Models\SanPham;
use App\Models\ThongBao;

class DoanhNghiepBaiVietController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        $doanhNghiep = $user->doanh_nghiep;

        $sanPhams = $doanhNghiep->sanPham()->get();

        return view('doanhnghiep.baiviet.create', compact('sanPhams'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'noi_dung'    => ['nullable', 'string'],
            'san_pham_id' => ['nullable', 'exists:san_pham,id'],

            'hinh_anh'    => ['nullable', 'array', 'max:10'],
            'hinh_anh.*'  => ['image', 'mimes:jpg,jpeg,png,gif', 'max:8240'],
            'video'       => ['nullable', 'file', 'mimes:mp4,mov,avi,mpeg', 'max:10240'],
        ]);

        $hasImages = $request->hasFile('hinh_anh') && count($request->file('hinh_anh')) > 0;
        $hasVideo  = $request->hasFile('video');
        if ($hasImages && $hasVideo) {
            return back()->withErrors([
                'hinh_anh' => 'Chỉ được chọn ẢNH hoặc VIDEO (không được chọn cả hai).',
                'video'    => 'Chỉ được chọn ẢNH hoặc VIDEO (không được chọn cả hai).',
            ])->withInput();
        }
        $noiDung = trim((string) $request->noi_dung);
        if ($noiDung === '' && !$hasImages && !$hasVideo && empty($request->san_pham_id)) {
            return back()->withErrors([
                'noi_dung' => 'Bài viết không được để trống. Hãy nhập nội dung hoặc chọn ảnh/video hoặc gắn sản phẩm.',
            ])->withInput();
        }

        $user = Auth::user();
        $doanhNghiep = $user->doanh_nghiep;

        if (!$doanhNghiep) {
            return back()->with('error', 'Bạn chưa có doanh nghiệp hoạt động!');
        }

        $baiViet = new BaiViet();
        $baiViet->user_id = $user->id;
        $baiViet->noi_dung = $request->noi_dung;
        $baiViet->san_pham_id = $request->san_pham_id;
        $baiViet->hinh_anh = null;
        $baiViet->video = null;
        if ($hasImages) {
            $images = [];
            foreach ($request->file('hinh_anh') as $file) {
                $images[] = $file->store('baiviet', 'public');
            }
            $baiViet->hinh_anh = $images;
        }
        if ($hasVideo) {
            $baiViet->video = $request->file('video')->store('baiviet', 'public');
        }

        $baiViet->save();

        ThongBao::create([
            'user_id'  => $user->id,
            'noi_dung' => 'Doanh nghiệp ' . $doanhNghiep->ten_cua_hang . ' vừa đăng bài mới!',
            'link'     => route('baiviet.chitiet', $baiViet->id),
        ]);

        return redirect()->route('doanhnghiep.baiviet.create')
            ->with('success', 'Đăng bài thành công!');
    }
}
