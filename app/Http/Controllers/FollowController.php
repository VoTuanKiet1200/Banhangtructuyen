<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FollowController extends Controller
{
    public function toggle($id)
    {
        $authUser = auth()->user();
        if ($authUser->id == $id) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể tự follow'
            ], 400);
        }

        $userToFollow = User::find($id);

        if (!$userToFollow) {
            return response()->json([
                'success' => false,
                'message' => 'Người dùng không tồn tại'
            ], 404);
        }
        $isFollowing = $authUser->following()
            ->where('following_user_id', $id)
            ->exists();

        if ($isFollowing) {
            $authUser->following()->detach($id);
        } else {
            $authUser->following()->attach($id);
        }

        return response()->json([
            'success' => true,
            'following' => !$isFollowing,
            'follower_count' => $userToFollow->followers()->count()
        ]);
    }
    public function shopsFollowed()
    {
        $authId = Auth::id();

        $shops = DB::table('follows')
            ->join('users', 'follows.following_user_id', '=', 'users.id')
            ->join('doanh_nghiep', 'doanh_nghiep.user_id', '=', 'users.id')
            ->where('follows.follower_id', auth()->id())
            ->select(
                'follows.following_user_id',
                'users.anh_dai_dien',
                'doanh_nghiep.ten_cua_hang',
                'doanh_nghiep.ten_cua_hang_slug',
                'doanh_nghiep.logo'
            )
            ->orderByDesc('follows.created_at')
            ->paginate(12);

        return view('follows.shops-followed', compact('shops'));
    }
}
