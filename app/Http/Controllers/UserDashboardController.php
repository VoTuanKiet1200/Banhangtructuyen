<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orderCount = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->count();

        $pendingOrdersCount = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->where('trang_thai', 'cho_xac_nhan')
            ->count();

        $cartCount = DB::table('gio_hang')
            ->where('user_id', $user->id)
            ->count();

        $unreadNotificationsCount = DB::table('thong_bao')
            ->where('user_id', $user->id)
            ->where('da_doc', 0)
            ->count();


        $recentOrders = DB::table('don_hang')
            ->where('user_id', $user->id)
            ->orderByDesc('ngay_dat')
            ->limit(10)
            ->get();

        $recentNotifications = DB::table('thong_bao')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();


        return view('user.dashboard', compact(
            'user',
            'orderCount',
            'pendingOrdersCount',
            'cartCount',
            'unreadNotificationsCount',
            'recentOrders',
            'recentNotifications',
        ));
    }
}
