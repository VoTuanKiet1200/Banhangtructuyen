<?php

namespace App\Http\Controllers;

use App\Models\LuotThich;
use App\Models\BaiViet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LuotThichController extends Controller
{
    public function store(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false], 401);
        }

        $userId = Auth::id();
        $post = BaiViet::findOrFail($id);

        $exists = LuotThich::where([
            'bai_viet_id' => $id,
            'user_id' => $userId
        ])->exists();

        if (!$exists) {
            LuotThich::create([
                'bai_viet_id' => $id,
                'san_pham_id' => $post->san_pham_id,
                'user_id'     => $userId,
                'ngay_thich'  => now(),
            ]);

            $post->increment('like_count');
        }

        return response()->json([
            'success' => true,
            'liked'   => true,
            'tong'    => $post->like_count
        ]);
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false], 401);
        }

        $userId = Auth::id();
        $post = BaiViet::findOrFail($id);

        $deleted = LuotThich::where([
            'bai_viet_id' => $id,
            'user_id' => $userId
        ])->delete();

        if ($deleted) {
            $post->decrement('like_count');
        }

        return response()->json([
            'success' => true,
            'liked'   => false,
            'tong'    => $post->like_count
        ]);
    }
}
