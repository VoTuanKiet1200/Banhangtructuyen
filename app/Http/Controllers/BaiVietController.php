<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BaiViet;
use App\Models\KetBan;
use App\Models\User;
use App\Models\BinhLuan;
use App\Models\ThongBao;
use App\Models\DoanhNghiep;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BaiVietController extends Controller
{
    public function destroy($id)
    {
        $post = BaiViet::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $post->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Bạn không có quyền xóa bài viết này.');
        }

        if ($post->hinh_anh) {
            $images = is_array($post->hinh_anh) ? $post->hinh_anh : json_decode($post->hinh_anh, true);
            foreach ($images as $img) {
                if ($img) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        if ($post->video) {
            Storage::disk('public')->delete($post->video);
        }

        $post->delete();

        return redirect()->back()->with('success', 'Đã xóa bài viết thành công.');
    }


    public function show(Request $request, $id)
    {
        $baiViet = BaiViet::with([
            'user',
            'binhLuan' => function ($query) {
                $query->orderBy('ngay_binh_luan', 'desc')->with('user');
            }
        ])->findOrFail($id);

        if (Auth::check()) {
            $viewerKey = 'user_' . Auth::id();
        } else {
            $viewerKey = 'ip_' . $request->ip();
        }

        $today    = now()->toDateString();
        $sessionKey = "viewed_{$viewerKey}_post_{$id}_{$today}";

        if (!session()->has($sessionKey)) {
            $baiViet->increment('luot_xem');
            $baiViet->luot_xem++;
            session()->put($sessionKey, true);
        }

        return view('baiviet.chitiet', compact('baiViet'));
    }



    public function index()
    {
        $baiViet = BaiViet::with('user')->latest()->paginate(5);

        $tongBaiViet = BaiViet::count();
        $tongUser = User::where('role', 'user')->count();
        $tongDoanhNghiep = DoanhNghiep::count();

        return view('admin.baiviet', compact('baiViet', 'tongBaiViet', 'tongUser', 'tongDoanhNghiep'));
    }
}
