<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoanhNghiep;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ThongBao;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
use App\Models\BaiViet;
use App\Models\DonHang;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DoanhNghiepController extends Controller
{
    public function create()
    {
        return view('doanhnghiep.create');
    }

    public function store(Request $request)
    {
        $daDangKy = DoanhNghiep::where('user_id', Auth::id())
            ->whereIn('trang_thai', ['cho_duyet', 'hoat_dong'])
            ->exists();

        if ($daDangKy) {
            return redirect()->route('doanhnghiep.create')
                ->with('error', 'Bạn đã gửi yêu cầu đăng ký doanh nghiệp hoặc đã có doanh nghiệp.');
        }
        $request->validate([
            'ten_cua_hang'   => 'required|string|max:255',
            'mo_ta'          => 'nullable|string',
            'logo'           => 'nullable|image|mimes:jpg,jpeg,png',
            'dia_chi'        => 'nullable|string|max:255',
            'so_dien_thoai'  => 'nullable|string|max:20',

            'ngan_hang'      => ['required', 'string', 'min:2', 'max:100', 'regex:/^[A-Z0-9]+$/'],
            'so_tai_khoan'   => ['required', 'string', 'min:6', 'max:50', 'regex:/^[0-9]+$/'],
            'chu_tai_khoan'  => 'required|string|min:2|max:100',
        ], [
            'ten_cua_hang.required' => 'Vui lòng nhập tên cửa hàng.',
            'ten_cua_hang.string'   => 'Tên cửa hàng phải là chuỗi ký tự.',
            'ten_cua_hang.max'      => 'Tên cửa hàng không được vượt quá 255 ký tự.',

            'mo_ta.string'          => 'Mô tả cửa hàng phải là chuỗi ký tự.',

            'logo.image'            => 'Logo cửa hàng phải là hình ảnh.',
            'logo.mimes'            => 'Logo cửa hàng chỉ được dùng định dạng JPG, JPEG hoặc PNG.',

            'dia_chi.string'        => 'Địa chỉ cửa hàng phải là chuỗi ký tự.',
            'dia_chi.max'           => 'Địa chỉ cửa hàng không được vượt quá 255 ký tự.',

            'so_dien_thoai.string'  => 'Số điện thoại phải là chuỗi ký tự.',
            'so_dien_thoai.max'     => 'Số điện thoại không được vượt quá 20 ký tự.',

            'ngan_hang.required'    => 'Vui lòng nhập ngân hàng.',
            'ngan_hang.string'      => 'Ngân hàng phải là chuỗi ký tự.',
            'ngan_hang.min'         => 'Ngân hàng phải có ít nhất 2 ký tự.',
            'ngan_hang.max'         => 'Ngân hàng không được vượt quá 100 ký tự.',
            'ngan_hang.regex'       => 'Ngân hàng chỉ được nhập chữ in hoa và số, ví dụ VCB, MB, ACB.',

            'so_tai_khoan.required' => 'Vui lòng nhập số tài khoản.',
            'so_tai_khoan.string'   => 'Số tài khoản phải là chuỗi ký tự.',
            'so_tai_khoan.min'      => 'Số tài khoản phải có ít nhất 6 chữ số.',
            'so_tai_khoan.max'      => 'Số tài khoản không được vượt quá 50 chữ số.',
            'so_tai_khoan.regex'    => 'Số tài khoản chỉ được chứa chữ số.',

            'chu_tai_khoan.required' => 'Vui lòng nhập chủ tài khoản.',
            'chu_tai_khoan.string'   => 'Chủ tài khoản phải là chuỗi ký tự.',
            'chu_tai_khoan.min'      => 'Chủ tài khoản phải có ít nhất 2 ký tự.',
            'chu_tai_khoan.max'      => 'Chủ tài khoản không được vượt quá 100 ký tự.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $base = Str::slug($request->ten_cua_hang);
        $slug = $base ?: 'cua-hang';
        $i = 2;

        while (DoanhNghiep::where('ten_cua_hang_slug', $slug)->exists()) {
            $slug = ($base ?: 'cua-hang') . '-' . $i;
            $i++;
        }

        DoanhNghiep::create([
            'user_id'            => Auth::id(),
            'ten_cua_hang'       => trim($request->ten_cua_hang),
            'ten_cua_hang_slug'  => $slug,
            'mo_ta'              => $request->mo_ta,
            'logo'               => $logoPath,
            'dia_chi'            => $request->dia_chi,
            'so_dien_thoai'      => $request->so_dien_thoai,
            'ngan_hang'          => strtoupper(trim($request->ngan_hang)),
            'so_tai_khoan'       => trim($request->so_tai_khoan),
            'chu_tai_khoan'      => strtoupper(trim($request->chu_tai_khoan)),
            'trang_thai'         => 'cho_duyet',
        ]);

        return redirect()->route('doanhnghiep.create')
            ->with('success', 'Đăng ký doanh nghiệp thành công! Hãy chờ admin duyệt.');
    }

    public function index()
    {
        $choDuyet   = DoanhNghiep::where('trang_thai', 'cho_duyet')->get();
        $hoatDong   = DoanhNghiep::where('trang_thai', 'hoat_dong')->get();
        $biTuChoi   = DoanhNghiep::where('trang_thai', 'tu_choi')->get();

        $tongUser        = User::where('role', 'user')->count();
        $tongBaiViet     = BaiViet::count();
        $tongDoanhNghiep = DoanhNghiep::count();

        $stat_users     = $tongUser;
        $stat_companies = $tongDoanhNghiep;
        $stat_posts     = BaiViet::whereDate('created_at', now()->toDateString())->count();
        $stat_alerts    = $choDuyet->count() + $biTuChoi->count();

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


    public function approve($id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);
        $doanhNghiep->update(['trang_thai' => 'hoat_dong']);

        $user = $doanhNghiep->user;
        $user->role = 'doanh_nghiep';
        $user->save();

        return redirect()->back()->with('success', 'Doanh nghiệp đã được duyệt!');
    }


    public function reject($id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);
        $user = $doanhNghiep->user;

        DB::beginTransaction();

        try {
            if ($user) {
                ThongBao::create([
                    'user_id' => $user->id,
                    'noi_dung' => 'Đăng ký doanh nghiệp "' . $doanhNghiep->ten_cua_hang . '" của bạn đã bị từ chối và đã bị xóa khỏi hệ thống.',
                    'link' => null,
                ]);

                $user->update(['role' => 'user']);
            }
            $doanhNghiep->delete();
            DB::commit();
            return redirect()->back()->with('error', 'Đã từ chối và xóa doanh nghiệp khỏi hệ thống.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Lỗi khi từ chối doanh nghiệp: ' . $e->getMessage());
        }
    }
    public function quanly()
    {
        return view('doanhnghiep.quanly');
    }
    public function thongKe()
    {
        $user = Auth::user();

        if (!$user->doanh_nghiep) {
            $doanhNghiep = DoanhNghiep::create([
                'user_id' => $user->id,
                'ten_cua_hang' => 'Doanh nghiệp của ' . $user->name,
                'dia_chi' => 'Chưa cập nhật',
                'so_dien_thoai' => 'Chưa có',
            ]);
        } else {
            $doanhNghiep = $user->doanh_nghiep;
        }

        $doanhNghiepId = $doanhNghiep->id;

        $tongDoanhThu = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiepId)
            ->where('trang_thai', 'hoan_thanh')
            ->sum('tong_tien');

        $soDonHang = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiepId)
            ->count();

        $soSanPhamBan = DB::table('chi_tiet_don_hang')
            ->join('don_hang', 'chi_tiet_don_hang.don_hang_id', '=', 'don_hang.id')
            ->where('don_hang.doanh_nghiep_id', $doanhNghiepId)
            ->sum('so_luong');

        return view('doanhnghiep.thongke', compact('tongDoanhThu', 'soDonHang', 'soSanPhamBan'));
    }
    public function showThongTin()
    {
        $user = Auth::user();
        $doanhNghiep = $user->doanh_nghiep;

        if (!$doanhNghiep) {
            return redirect()->route('doanhnghiep.create')
                ->with('error', ' Bạn chưa đăng ký doanh nghiệp.');
        }
        $totalOrders = DonHang::where('doanh_nghiep_id', $doanhNghiep->id)->count();
        $totalProducts = SanPham::where('doanh_nghiep_id', $doanhNghiep->id)->count();

        return view('doanhnghiep.thongtin', compact('doanhNghiep', 'totalOrders', 'totalProducts'));
    }
    public function edit($id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);

        if ($doanhNghiep->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền chỉnh sửa doanh nghiệp này.');
        }

        return view('doanhnghiep.edit', compact('doanhNghiep'));
    }

    public function update(Request $request, $id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);

        if ($doanhNghiep->user_id !== Auth::id()) {
            abort(403, 'Không được phép cập nhật doanh nghiệp này.');
        }

        $request->validate(
            [
                'ten_cua_hang' => 'required|string|max:255',
                'mo_ta' => 'nullable|string',
                'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'dia_chi' => 'nullable|string|max:255',
                'so_dien_thoai' => 'nullable|string|max:20',
                'ngan_hang' => 'nullable|string|max:100',
                'so_tai_khoan' => 'nullable|string|max:50',
                'chu_tai_khoan' => 'nullable|string|max:100',
            ],
            [
                'logo.max' => 'Logo không được vượt quá 2MB.',
            ]
        );

        $data = $request->only([
            'ten_cua_hang',
            'mo_ta',
            'dia_chi',
            'so_dien_thoai',
            'ngan_hang',
            'so_tai_khoan',
            'chu_tai_khoan',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }
        $doanhNghiep->update($data);

        return redirect()->route('doanhnghiep.thongtin')
            ->with('success', 'Cập nhật thông tin doanh nghiệp thành công!');
    }
    public function sanPhamCuaDN($id, $ten_cua_hang_slug)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);


        if ($doanhNghiep->ten_cua_hang_slug !== $ten_cua_hang_slug) {
            return redirect()->route('doanhnghiep.sanpham.sanphamcuadn', [
                'id' => $doanhNghiep->id,
                'ten_cua_hang_slug' => $doanhNghiep->ten_cua_hang_slug,
            ]);
        }

        $sanPhams = SanPham::where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', '!=', 'an')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('doanhnghiep.sanpham.sanphamcuadn', compact('doanhNghiep', 'sanPhams'));
    }


    public function updateCover(Request $request, $id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);

        $request->validate([
            'anh_bia' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('anh_bia')) {

            if ($doanhNghiep->anh_bia && Storage::exists('public/' . $doanhNghiep->anh_bia)) {
                Storage::delete('public/' . $doanhNghiep->anh_bia);
            }
            $path = $request->file('anh_bia')->store('covers', 'public');

            $doanhNghiep->anh_bia = $path;
            $saved = $doanhNghiep->save();
        }

        return back();
    }
    public function updateLogo(Request $request, $id)
    {
        $doanhNghiep = DoanhNghiep::findOrFail($id);

        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($doanhNghiep->logo && Storage::exists('public/' . $doanhNghiep->logo)) {
                Storage::delete('public/' . $doanhNghiep->logo);
            }
            $path = $request->file('logo')->store('logos', 'public');

            $doanhNghiep->logo = $path;
            $doanhNghiep->save();
        }

        return back()->with('success', 'Cập nhật logo thành công');
    }
    public function timKiem(\Illuminate\Http\Request $request)
    {
        $keyword = trim($request->keyword ?? '');

        if ($keyword === '') {
            $doanhNghieps = \App\Models\DoanhNghiep::with('user')
                ->whereRaw('1 = 0')
                ->paginate(12);

            return view('doanhnghiep.timkiem', compact('doanhNghieps', 'keyword'));
        }

        $doanhNghieps = \App\Models\DoanhNghiep::with('user')
            ->where('trang_thai', 'hoat_dong')
            ->where('ten_cua_hang', 'like', '%' . $keyword . '%')
            ->orderByDesc('id')
            ->paginate(12)
            ->appends(['keyword' => $keyword]);

        return view('doanhnghiep.timkiem', compact('doanhNghieps', 'keyword'));
    }
}
