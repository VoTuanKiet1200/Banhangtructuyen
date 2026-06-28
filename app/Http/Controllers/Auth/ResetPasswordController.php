<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    public function showResetForm($token)
    {
        $row = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        if (!$row) {
            return redirect()->route('password.request')
                ->with('error', 'Link không hợp lệ hoặc đã hết hạn.');
        }
        if (Carbon::parse($row->created_at)->addMinutes(5)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $row->email)->delete();

            return redirect()->route('password.request')
                ->with('error', 'Link đặt lại mật khẩu đã hết hạn. Vui lòng gửi lại.');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $row->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'token' => 'required'
        ]);

        $row = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$row) {
            return back()->with('error', 'Token không hợp lệ hoặc đã hết hạn.');
        }

        if (Carbon::parse($row->created_at)->addMinutes(5)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return redirect()->route('password.request')
                ->with('error', 'Token đã hết hạn. Vui lòng gửi lại.');
        }

        DB::table('users')->where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công!');
    }
}
