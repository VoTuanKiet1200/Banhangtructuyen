<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BaiViet;
use App\Models\Follow;

class TrangChuController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $baiviets = $this->getBaiVietFeed($userId, 0, 10);
        $shopsFollowed = $this->getShopsFollowed($userId, 10);

        return view('trangchu.index', compact('baiviets', 'shopsFollowed'));
    }

    private function getBaiVietFeed($userId, int $offset = 0, int $limit = 10)
    {
        return BaiViet::with([
            'user.doanh_nghiep',
            'sanPham'
        ])
            ->whereHas('user', function ($q) {
                $q->where('role', 'doanh_nghiep')
                    ->where('trang_thai', 'hoat_dong')
                    ->whereHas('doanh_nghiep', function ($dn) {
                        $dn->where('trang_thai', 'hoat_dong');
                    });
            })
            ->leftJoin('follows', function ($join) use ($userId) {
                $join->on('bai_viet.user_id', '=', 'follows.following_user_id')
                    ->where('follows.follower_id', '=', $userId);
            })
            ->selectRaw("
            bai_viet.*,
            (
                (CASE WHEN follows.following_user_id IS NOT NULL THEN 50 ELSE 0 END)
                +
                (CAST(COALESCE(bai_viet.like_count, 0) AS SIGNED) * 2)
                -
                TIMESTAMPDIFF(HOUR, bai_viet.ngay_dang, NOW())
            ) as score
        ")
            ->orderByDesc('score')
            ->offset($offset)
            ->limit($limit)
            ->get();
    }
    private function getShopsFollowed($userId, int $limit = 10)
    {
        return Follow::with('following.doanh_nghiep')
            ->where('follower_id', $userId)
            ->whereHas('following', function ($q) {
                $q->where('trang_thai', 'hoat_dong')
                    ->whereHas('doanh_nghiep', function ($dn) {
                        $dn->where('trang_thai', 'hoat_dong');
                    });
            })
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function ($follow) {
                return (object) [
                    'user_id' => $follow->following->id,
                    'ten_cua_hang' => $follow->following->doanh_nghiep->ten_cua_hang ?? null,
                    'ten_cua_hang_slug' => $follow->following->doanh_nghiep->ten_cua_hang_slug ?? null,
                    'logo' => $follow->following->doanh_nghiep->logo ?? null,
                ];
            });
    }
    public function loadMore(Request $request)
    {
        $userId = Auth::id();
        $offset = (int) $request->input('offset', 0);

        $items = $this->getBaiVietFeed($userId, $offset, 10);

        return response()->json([
            'success' => true,
            'html' => view('trangchu.partials.item', ['posts' => $items])->render(),
            'count' => $items->count()
        ]);
    }
}
