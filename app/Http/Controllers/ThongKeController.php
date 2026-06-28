<?php

namespace App\Http\Controllers;

use App\Models\DoanhNghiep;
use App\Models\SanPham;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ThongKeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'doanh_nghiep') {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        $doanhNghiep = DoanhNghiep::where('user_id', $user->id)->first();

        if (!$doanhNghiep) {
            return redirect()->back()->with('error', 'Không tìm thấy doanh nghiệp của bạn.');
        }

        $now = Carbon::now();
        $homNay = Carbon::today();

        $namHienTai = (int) $request->query('nam', $now->year);
        $thangHienTai = (int) $request->query('thang', $now->month);

        if ($namHienTai < 2000 || $namHienTai > ($now->year + 1)) {
            $namHienTai = $now->year;
        }

        if ($thangHienTai < 1 || $thangHienTai > 12) {
            $thangHienTai = $now->month;
        }

        $thangDangXem = Carbon::create($namHienTai, $thangHienTai, 1);

        $tongDonHoanThanh = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'hoan_thanh')
            ->count();

        $tongDoanhThu = DB::table('thong_ke_ban_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->selectRaw('COALESCE(SUM(tong_doanh_thu), 0) as tong_doanh_thu')
            ->value('tong_doanh_thu');

        $tongDonHoanThanh = (int) $tongDonHoanThanh;
        $tongDoanhThu = (float) $tongDoanhThu;

        $tongDonChoXuLy = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereIn('trang_thai', ['cho_xac_nhan', 'da_xac_nhan', 'cho_lay_hang', 'dang_giao'])
            ->count();

        $tongDonHuy = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'huy')
            ->count();

        $duLieuNgay = DB::table('thong_ke_ban_hang')
            ->selectRaw('DATE(thoi_gian) as ngay, COALESCE(SUM(tong_doanh_thu), 0) as doanh_thu')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereYear('thoi_gian', $namHienTai)
            ->whereMonth('thoi_gian', $thangHienTai)
            ->groupBy(DB::raw('DATE(thoi_gian)'))
            ->orderBy(DB::raw('DATE(thoi_gian)'))
            ->get()
            ->keyBy('ngay');

        $soNgayTrongThang = $thangDangXem->daysInMonth;
        $labelsNgay = [];
        $dataDoanhThuNgay = [];

        for ($day = 1; $day <= $soNgayTrongThang; $day++) {
            $date = Carbon::create($namHienTai, $thangHienTai, $day)->format('Y-m-d');
            $labelsNgay[] = str_pad($day, 2, '0', STR_PAD_LEFT) . '/' . str_pad($thangHienTai, 2, '0', STR_PAD_LEFT);

            $row = $duLieuNgay->get($date);
            $dataDoanhThuNgay[] = (float) ($row->doanh_thu ?? 0);
        }

        $duLieuThang = DB::table('thong_ke_ban_hang')
            ->selectRaw('MONTH(thoi_gian) as thang, COALESCE(SUM(tong_doanh_thu), 0) as doanh_thu')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereYear('thoi_gian', $namHienTai)
            ->groupBy(DB::raw('MONTH(thoi_gian)'))
            ->orderBy(DB::raw('MONTH(thoi_gian)'))
            ->get()
            ->keyBy('thang');

        $labelsThang = [];
        $dataDoanhThuThang = [];

        for ($month = 1; $month <= 12; $month++) {
            $labelsThang[] = 'Tháng ' . $month;

            $row = $duLieuThang->get($month);
            $dataDoanhThuThang[] = (float) ($row->doanh_thu ?? 0);
        }

        $donHoanThanhHomNay = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'hoan_thanh')
            ->whereDate('updated_at', $homNay)
            ->count();


        $donHuyHomNay = DB::table('don_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'huy')
            ->whereDate('updated_at', $homNay)
            ->count();

        $doanhThuHomNay = DB::table('thong_ke_ban_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereDate('thoi_gian', $homNay)
            ->sum('tong_doanh_thu');

        $doanhThu7Ngay = DB::table('thong_ke_ban_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereDate('thoi_gian', '>=', Carbon::today()->subDays(6))
            ->sum('tong_doanh_thu');

        $doanhThu28Ngay = DB::table('thong_ke_ban_hang')
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->whereDate('thoi_gian', '>=', Carbon::today()->subDays(27))
            ->sum('tong_doanh_thu');

        $topSanPham = SanPham::where('doanh_nghiep_id', $doanhNghiep->id)
            ->orderByDesc('da_ban')
            ->limit(4)
            ->get();
        return view('doanhnghiep.thongke.bieudo', compact(
            'doanhNghiep',
            'tongDoanhThu',
            'tongDonHoanThanh',
            'tongDonChoXuLy',
            'tongDonHuy',
            'labelsNgay',
            'dataDoanhThuNgay',
            'labelsThang',
            'dataDoanhThuThang',
            'donHoanThanhHomNay',
            'donHuyHomNay',
            'namHienTai',
            'doanhThuHomNay',
            'doanhThu7Ngay',
            'doanhThu28Ngay',
            'topSanPham',
            'thangHienTai'
        ));
    }
}
