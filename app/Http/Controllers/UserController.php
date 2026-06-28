<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . $user->id,
            'dia_chi'       => 'nullable|string|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'ngay_sinh'     => 'nullable|date',
        ], [
            'name.required'  => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email'    => 'Email không đúng định dạng.',
            'email.unique'   => 'Email này đã được sử dụng.',
        ]);

        $data['name'] = trim($data['name']);
        $data['email'] = trim($data['email']);

        if (isset($data['dia_chi'])) {
            $data['dia_chi'] = trim($data['dia_chi']);
        }

        if (isset($data['so_dien_thoai'])) {
            $data['so_dien_thoai'] = trim($data['so_dien_thoai']);
        }

        $user->update($data);

        return redirect()->route('user.profile')
            ->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    public function showAvatarForm()
    {
        $user = Auth::user();
        return view('user.avatar', compact('user'));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate(
            [
                'anh_dai_dien' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ],
            [
                'anh_dai_dien.max' => 'Ảnh đại diện không được vượt quá 2MB.',
            ]
        );

        $user = User::find(Auth::id());
        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        if ($request->hasFile('anh_dai_dien')) {
            $path = $request->file('anh_dai_dien')->store('avatars', 'public');

            if ($user->anh_dai_dien && Storage::disk('public')->exists($user->anh_dai_dien)) {
                Storage::disk('public')->delete($user->anh_dai_dien);
            }

            $user->anh_dai_dien = $path;
            $user->save();
        }

        return redirect()->back()->with('success', 'Ảnh đại diện đã được cập nhật!');
    }

    public function show($id, $ten_cua_hang_slug = null)
    {
        $user = User::findOrFail($id);

        $shop = $user->doanh_nghiep;
        $correctSlug = \Illuminate\Support\Str::slug(optional($shop)->ten_cua_hang ?? '');

        if ($correctSlug && $ten_cua_hang_slug !== $correctSlug) {
            return redirect()->route('doanhnghiep.show', [
                'id' => $user->id,
                'ten_cua_hang_slug' => $correctSlug,
            ]);
        }

        $baiviets = $user->baiviets()->latest('ngay_dang')->get();

        return view('doanhnghiep.show', compact('user', 'baiviets'));
    }

    public function usershow($id)
    {
        $user = User::findOrFail($id);
        $authId = Auth::id();

        $baiviets = $user->baiviets()->latest('ngay_dang')->get();



        return view('user.show', compact('user', 'baiviets'));
    }

    public function updateCover(Request $request)
    {
        $request->validate(
            [
                'anh_bia' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ],
            [
                'anh_bia.max' => 'Ảnh bìa không được vượt quá 2MB.',
            ]
        );
        $user = User::find(Auth::id());
        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        if ($request->hasFile('anh_bia')) {
            $path = $request->file('anh_bia')->store('anhbia', 'public');

            if ($user->anh_bia && Storage::disk('public')->exists($user->anh_bia)) {
                Storage::disk('public')->delete($user->anh_bia);
            }

            $user->anh_bia = $path;
            $user->save();
        }

        return back()->with('success', 'Ảnh bìa đã được cập nhật!');
    }
    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng!');
        }

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}
