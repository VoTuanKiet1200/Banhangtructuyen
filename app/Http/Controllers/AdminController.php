<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BaiViet;
use App\Models\BinhLuan;
use App\Models\ThongBao;
use App\Models\DoanhNghiep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\DonHang;
use App\Models\ThanhToan;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->input('keyword'));
        $query = User::where('role', 'user');
        if (!empty($keyword)) {
            $query->where('name', 'like', "%{$keyword}%");
        }
        $users = $query->paginate(10)->appends(['keyword' => $keyword]);
        $tongUser         = User::where('role', 'user')->count();
        $tongBaiViet = BaiViet::count();
        $tongDoanhNghiep  = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users      = $tongUser;
        $stat_companies  = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts = $tongHoanTien;
        return view('admin.nguoidung', compact(
            'users',
            'tongUser',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }

    public function baiViet(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        $query = BaiViet::with('user')->latest();

        if (!empty($keyword)) {
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        }

        $baiViet = $query->paginate(10)->appends(['keyword' => $keyword]);

        $tongBaiViet = BaiViet::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();
        $stat_users     = User::where('role', 'user')->count();
        $stat_companies = DoanhNghiep::count();
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;
        return view('admin.baiviet.baiviet', compact(
            'baiViet',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }



    public function doanhNghiep()
    {
        $doanhNghiep = DoanhNghiep::paginate(10);
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongUser = User::count();
        $tongBaiViet = BaiViet::count();

        return view('admin.doanhnghiep.index', compact('doanhNghiep', 'tongDoanhNghiep', 'tongUser', 'tongBaiViet'));
    }
    public function toggleDoanhNghiep($id)
    {
        try {
            DB::beginTransaction();

            $dn = DoanhNghiep::with('user')->findOrFail($id);

            if (!$dn->user) {
                return back()->with('error', 'Không tìm thấy tài khoản của doanh nghiệp.');
            }

            if (!in_array($dn->trang_thai, ['hoat_dong', 'khoa'])) {
                return back()->with('error', 'Chỉ có thể khóa hoặc mở khóa doanh nghiệp đã được duyệt.');
            }

            if (Auth::id() === $dn->user->id) {
                return back()->with('error', 'Không thể tự khóa tài khoản của chính bạn.');
            }

            $dangBiKhoa = $dn->trang_thai === 'khoa' || $dn->user->trang_thai === 'vo_hieu';

            if ($dangBiKhoa) {
                $dn->trang_thai = 'hoat_dong';
                $dn->user->trang_thai = 'hoat_dong';
                $message = 'Đã mở khóa doanh nghiệp thành công!';
            } else {
                $dn->trang_thai = 'khoa';
                $dn->user->trang_thai = 'vo_hieu';
                $message = 'Đã khóa doanh nghiệp thành công!';
            }

            $dn->save();
            $dn->user->save();

            DB::commit();

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi khi cập nhật trạng thái doanh nghiệp: ' . $e->getMessage());
        }
    }
    public function toggleUser($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() === $user->id) {
            return back()->with('error', 'Không thể tự vô hiệu hóa tài khoản của chính bạn.');
        }

        $user->trang_thai = $user->trang_thai === 'hoat_dong' ? 'vo_hieu' : 'hoat_dong';
        $user->save();

        return back()->with('success', 'Cập nhật trạng thái tài khoản thành công!');
    }

    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không thể thay đổi vai trò của chính mình.');
        }

        $request->validate([
            'role' => 'required|in:admin,user,doanh_nghiep'
        ]);

        $user->role = $request->role;
        $user->save();

        return redirect()->back()->with('success', 'Cập nhật vai trò thành công!');
    }
    public function nguoiDungDoanhNghiep(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        $query = DoanhNghiep::with('user')
            ->whereIn('trang_thai', ['hoat_dong', 'khoa']);

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('ten_cua_hang', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($u) use ($keyword) {
                        $u->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $doanhNghiep = $query->paginate(10)->appends(['keyword' => $keyword]);

        $tongBaiVietSP = BaiViet::whereNotNull('san_pham_id')
            ->where('san_pham_id', '!=', '0')
            ->where('san_pham_id', '!=', '')
            ->count();
        $tongBaiViet = baiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongUser = User::where('role', 'user')->count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;
        return view('admin.doanhnghiep', compact(
            'doanhNghiep',
            'tongBaiVietSP',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }


    public function dangKyDoanhNghiep()
    {
        $choDuyet   = DoanhNghiep::where('trang_thai', 'cho_duyet')->get();
        $hoatDong   = DoanhNghiep::where('trang_thai', 'hoat_dong')->get();
        $biTuChoi   = DoanhNghiep::where('trang_thai', 'tu_choi')->get();

        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;

        return view('admin.quanlydoanhnghiep', compact(
            'choDuyet',
            'hoatDong',
            'biTuChoi',
            'tongUser',
            'tongBaiViet',
            'tongDoanhNghiep',
            'stat_users',
            'stat_companies',
            'stat_posts',
            'stat_alerts'
        ));
    }
    public function showProfile()
    {
        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts    = $tongHoanTien;

        $user = Auth::user();
        return view(
            'admin.profile',
            compact(
                'user',
                'stat_users',
                'stat_companies',
                'stat_posts',
                'stat_alerts'
            )
        );
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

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
        return back()->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    public function showBaiViet($id)
    {
        $baiViet = BaiViet::with([
            'user',
            'binhLuan.user',
        ])->findOrFail($id);
        $tongUser         = User::where('role', 'user')->count();
        $tongBaiViet = BaiViet::count();
        $tongDoanhNghiep  = DoanhNghiep::count();
        $tongHoanTien = ThanhToan::where('trang_thai', 'cho_hoan_tien')->count();

        $stat_users      = $tongUser;
        $stat_companies  = $tongDoanhNghiep;
        $stat_posts     = $tongBaiViet;
        $stat_alerts = $tongHoanTien;
        return view(
            'admin.baiviet.chitiet',
            compact(
                'baiViet',
                'stat_users',
                'stat_companies',
                'stat_posts',
                'stat_alerts'
            )
        );
    }
}
