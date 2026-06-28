<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\DoanhNghiep;
use App\Models\LoaiSanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Imports\SanPhamImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SanPhamExport;
use App\Exports\KhuyenMai;

use App\Models\ChiTietDonHang;
use Illuminate\Support\Facades\DB;

use App\Exports\SanPhamMauExport;

class SanPhamController extends Controller
{
    public function create()
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')
                ->with('error', 'Tài khoản doanh nghiệp của bạn chưa được duyệt.');
        }

        $loaiSanPham = LoaiSanPham::all();

        return view('doanhnghiep.sanpham.dangsanpham', compact('doanhNghiep', 'loaiSanPham'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'loai_id' => 'required|integer|exists:loai_san_pham,id',
            'ten_san_pham' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'hinh_anh' => 'nullable|array|max:10',
            'hinh_anh.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gia' => 'required|numeric|min:0',
            'so_luong' => 'required|integer|min:0',
        ]);

        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')->with('error', 'Bạn không phải là doanh nghiệp hợp lệ.');
        }

        $paths = [];
        if ($request->hasFile('hinh_anh')) {
            foreach ($request->file('hinh_anh') as $file) {
                $paths[] = $file->store('sanpham', 'public');
            }
        }

        SanPham::create([
            'doanh_nghiep_id' => $doanhNghiep->id,
            'ten_san_pham' => $request->ten_san_pham,
            'mo_ta' => $request->mo_ta,
            'hinh_anh' => json_encode($paths),
            'gia' => $request->gia,
            'so_luong' => $request->so_luong,
            'trang_thai' => 'con_hang',
            'loai_id' => $request->loai_id,
        ]);

        return redirect()->route('doanhnghiep.sanpham.index')
            ->with('success', 'Đăng sản phẩm thành công!');
    }
    private function locSanPhamCongKhai($query)
    {
        return $query
            ->where('trang_thai', 'con_hang')
            ->where('so_luong', '>', 0)
            ->whereHas('doanhNghiep', function ($q) {
                $q->where('trang_thai', 'hoat_dong')
                    ->whereHas('user', function ($u) {
                        $u->where('trang_thai', 'hoat_dong');
                    });
            });
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user ? $user->id : null;

        $loaiSanPhams = LoaiSanPham::all();

        $keyword   = trim($request->input('keyword', ''));
        $loaiParam = trim($request->input('loai', ''));
        $loaiId    = null;

        if ($loaiParam !== '') {
            if (ctype_digit($loaiParam)) {
                $loaiId = (int) $loaiParam;
            } else {
                $loai = LoaiSanPham::where('ten_loai_slug', $loaiParam)->first();
                $loaiId = $loai ? $loai->id : null;
            }
        }

        $isSearch = ($keyword !== '') || ($loaiParam !== '');

        if ($isSearch) {
            $query = $this->locSanPhamCongKhai(
                SanPham::with(['doanhNghiep', 'loaiSanPham'])
            );

            if ($keyword !== '') {
                $query->where(function ($q) use ($keyword) {
                    $q->where('ten_san_pham', 'like', "%{$keyword}%")
                        ->orWhere('mo_ta', 'like', "%{$keyword}%");
                });
            }

            if ($loaiParam !== '' && !$loaiId) {
                $query->whereRaw('1=0');
            } elseif ($loaiId) {
                $query->where('loai_id', $loaiId);
            }

            $sanPhams = $query->orderByDesc('created_at')
                ->take(20)
                ->get();

            return view('sanpham.danhsach', [
                'sanPhams'         => $sanPhams,
                'loaiSanPhams'     => $loaiSanPhams,
                'isRecommendation' => false,
            ]);
        }

        $goiY = $this->getGoiYSanPham($userId);
        $sanPhams = $goiY->take(20);

        return view('sanpham.danhsach', [
            'sanPhams'         => $sanPhams,
            'loaiSanPhams'     => $loaiSanPhams,
            'isRecommendation' => true,
        ]);
    }
    private function getGoiYSanPham($userId)
    {
        $limit = 500;

        $baseQuery = $this->locSanPhamCongKhai(
            SanPham::with(['doanhNghiep', 'loaiSanPham'])
        );

        $likedProductIds = DB::table('bai_viet')
            ->whereNotNull('san_pham_id')
            ->whereIn('id', function ($sub) use ($userId) {
                $sub->select('bai_viet_id')
                    ->from('luot_thich')
                    ->where('user_id', $userId);
            })
            ->pluck('san_pham_id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $likedLoaiIds = [];
        if (!empty($likedProductIds)) {
            $likedLoaiIds = SanPham::whereIn('id', $likedProductIds)
                ->pluck('loai_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }


        $topSoldIds = $this->locSanPhamCongKhai(
            SanPham::query()
        )
            ->orderByDesc('da_ban')
            ->limit(100)
            ->pluck('id')
            ->toArray();

        $sameLoaiIds = [];
        if (!empty($likedLoaiIds)) {
            $sameLoaiIds = $this->locSanPhamCongKhai(
                SanPham::query()
            )
                ->whereIn('loai_id', $likedLoaiIds)
                ->limit(100)
                ->pluck('id')
                ->toArray();
        }
        $candidateIds = collect()
            ->merge($likedProductIds)
            ->merge($sameLoaiIds)
            ->merge($topSoldIds)
            ->unique()
            ->values()
            ->toArray();

        if (empty($candidateIds)) {
            return (clone $baseQuery)
                ->inRandomOrder()
                ->limit($limit)
                ->get()
                ->map(function ($sp) {
                    $sp->goi_y_score = 0;
                    $sp->tong_da_ban = (int) ($sp->da_ban ?? 0);
                    return $sp;
                })
                ->values();
        }

        $likedProductIdsFlip = array_flip($likedProductIds);
        $likedLoaiIdsFlip = array_flip($likedLoaiIds);

        $candidates = $this->locSanPhamCongKhai(
            SanPham::with(['doanhNghiep', 'loaiSanPham'])
        )
            ->whereIn('id', $candidateIds)
            ->get();

        $scored = $candidates->map(function ($sp) use ($likedProductIdsFlip, $likedLoaiIdsFlip) {
            $score = 0;
            if (isset($likedProductIdsFlip[$sp->id])) {
                $score += 50;
            }

            if (!empty($sp->loai_id) && isset($likedLoaiIdsFlip[$sp->loai_id])) {
                $score += 30;
            }

            if ($sp->created_at) {
                $days = $sp->created_at->diffInDays(now());

                if ($days <= 1) {
                    $score += 30;
                } elseif ($days <= 3) {
                    $score += 20;
                } elseif ($days <= 7) {
                    $score += 10;
                }
            }

            $totalSold = (int) ($sp->da_ban ?? 0);

            if ($totalSold >= 1000) {
                $score += 40;
            } elseif ($totalSold >= 100) {
                $score += 30;
            } elseif ($totalSold >= 20) {
                $score += 10;
            } elseif ($totalSold >= 1) {
                $score += 5;
            }

            $sp->goi_y_score = $score;
            $sp->tong_da_ban = $totalSold;

            return $sp;
        })->sortByDesc('goi_y_score')->values();

        if ($scored->count() < $limit) {
            $missing = $limit - $scored->count();
            $excludeIds = $scored->pluck('id')->toArray();

            $random = (clone $baseQuery)
                ->whereNotIn('id', $excludeIds)
                ->inRandomOrder()
                ->limit($missing)
                ->get()
                ->map(function ($sp) {
                    $sp->goi_y_score = 0;
                    $sp->tong_da_ban = (int) ($sp->da_ban ?? 0);
                    return $sp;
                });

            $scored = $scored->merge($random)->values();
        }

        return $scored->take($limit)->values();
    }
    public function loadMore(Request $request)
    {
        $userId = Auth::id();
        $offset = (int) $request->input('offset', 0);

        $keyword   = trim($request->input('keyword', ''));
        $loaiParam = trim($request->input('loai', ''));
        $loaiId    = null;

        if ($loaiParam !== '') {
            if (ctype_digit($loaiParam)) {
                $loaiId = (int) $loaiParam;
            } else {
                $loaiId = optional(LoaiSanPham::where('ten_loai_slug', $loaiParam)->first())->id;
            }
        }

        $isSearch = ($keyword !== '') || ($loaiParam !== '');


        if ($isSearch) {
            $query = $this->locSanPhamCongKhai(
                SanPham::with(['doanhNghiep', 'loaiSanPham'])
            );
            if ($keyword !== '') {
                $query->where(function ($q) use ($keyword) {
                    $q->where('ten_san_pham', 'like', "%{$keyword}%")
                        ->orWhere('mo_ta', 'like', "%{$keyword}%");
                });
            }

            if ($loaiParam !== '' && !$loaiId) {
                $query->whereRaw('1=0');
            } elseif ($loaiId) {
                $query->where('loai_id', $loaiId);
            }


            $sanPhams = $query->orderByDesc('created_at')
                ->skip($offset)
                ->take(20)
                ->get();

            return response()->json([
                'success' => true,
                'html'    => view('sanpham.partials.item', [
                    'sanPhams' => $sanPhams
                ])->render(),
                'count'   => $sanPhams->count(),
            ]);
        }

        $goiY = $this->getGoiYSanPham($userId);

        $items = $goiY->slice($offset, 20)->values();

        return response()->json([
            'success' => true,
            'html'    => view('sanpham.partials.item', [
                'sanPhams' => $items
            ])->render(),
            'count'   => $items->count()
        ]);
    }


    public function indexQuanLy(Request $request)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->first();

        if (!$doanhNghiep) {
            return redirect()->route('trangchu')
                ->with('error', 'Tài khoản doanh nghiệp của bạn chưa được duyệt.');
        }

        $baseQuery = SanPham::where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', '!=', 'an');

        $tongSanPham   = (clone $baseQuery)->count();
        $tongConHang   = (clone $baseQuery)->where('so_luong', '>', 0)->count();
        $tongHetHang   = (clone $baseQuery)->where('so_luong', '<=', 0)->count();

        $keyword = trim($request->input('keyword', ''));
        $sanPhamQuery = clone $baseQuery;

        if ($keyword !== '') {
            $sanPhamQuery->where('ten_san_pham', 'like', "%{$keyword}%");
        }

        $sanPhams = $sanPhamQuery
            ->with('loaiSanPham')
            ->orderByDesc('id')
            ->paginate(10)
            ->appends(['keyword' => $keyword]);

        return view('doanhnghiep.sanpham.index', compact(
            'sanPhams',
            'doanhNghiep',
            'tongSanPham',
            'tongConHang',
            'tongHetHang',
            'keyword'
        ));
    }


    public function edit($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        $loaiSanPham = LoaiSanPham::all();

        return view('doanhnghiep.sanpham.edit', compact('sanPham', 'loaiSanPham'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'loai_id' => 'required|integer|exists:loai_san_pham,id',
            'ten_san_pham' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'gia' => 'required|numeric|min:0',
            'so_luong' => 'required|integer|min:0',
            'trang_thai' => 'required|in:con_hang,het_hang,an',
            'hinh_anh' => 'nullable|array|max:10',
            'hinh_anh.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        $trangThai = $request->trang_thai;
        if ($trangThai !== 'an') {
            $trangThai = ((int) $request->so_luong > 0) ? 'con_hang' : 'het_hang';
        }

        $sanPham->fill([
            'ten_san_pham' => $request->ten_san_pham,
            'mo_ta' => $request->mo_ta,
            'gia' => $request->gia,
            'so_luong' => $request->so_luong,
            'trang_thai' => $trangThai,
            'loai_id' => $request->loai_id,
        ]);

        if ($request->hasFile('hinh_anh')) {
            if (!empty($sanPham->hinh_anh)) {
                $oldImages = json_decode($sanPham->hinh_anh, true);
                if (is_array($oldImages)) {
                    foreach ($oldImages as $old) {
                        Storage::disk('public')->delete($old);
                    }
                }
            }

            $paths = [];
            foreach ($request->file('hinh_anh') as $file) {
                $paths[] = $file->store('sanpham', 'public');
            }

            $sanPham->hinh_anh = json_encode($paths);
        }

        $sanPham->save();

        return redirect()
            ->route('doanhnghiep.sanpham.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }
    public function destroy($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        $sanPham->update([
            'trang_thai' => 'an'
        ]);

        return redirect()->route('doanhnghiep.sanpham.index')
            ->with('success', 'Đã ẩn sản phẩm (không xóa dữ liệu)!');
    }
    public function show($id, $slug = null)
    {
        $sanPham = $this->locSanPhamCongKhai(
            SanPham::with(['doanhNghiep', 'loaiSanPham', 'danhGia.user'])
                ->where('id', $id)
        )->firstOrFail();

        $goiY = $this->locSanPhamCongKhai(
            SanPham::where('doanh_nghiep_id', $sanPham->doanh_nghiep_id)
                ->where('loai_id', $sanPham->loai_id)
                ->where('id', '!=', $sanPham->id)
        )
            ->orderByDesc('gia')
            ->take(8)
            ->get();

        if ($goiY->count() < 8) {
            $thieu = 8 - $goiY->count();

            $boSung = $this->locSanPhamCongKhai(
                SanPham::where('loai_id', $sanPham->loai_id)
                    ->where('id', '!=', $sanPham->id)
                    ->where('doanh_nghiep_id', '!=', $sanPham->doanh_nghiep_id)
            )
                ->inRandomOrder()
                ->take($thieu)
                ->get();

            $goiY = $goiY->merge($boSung);
        }

        return view('sanpham.chitiet', compact('sanPham', 'goiY'));
    }
    public function sanPhamDaAn(Request $request)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->firstOrFail();

        $keyword = trim($request->input('keyword', ''));

        $query = SanPham::where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'an');

        if ($keyword !== '') {
            $query->where('ten_san_pham', 'like', "%{$keyword}%");
        }

        $sanPhams = $query->orderByDesc('id')->paginate(10);

        return view('doanhnghiep.sanpham.daan', compact('sanPhams', 'keyword'));
    }
    public function hienLai($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->firstOrFail();

        $sanPham = SanPham::where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->where('trang_thai', 'an')
            ->firstOrFail();

        $sanPham->update([
            'trang_thai' => 'con_hang'
        ]);

        return back()->with('success', 'Đã hiển thị lại sản phẩm!');
    }


    public function xemDanhGia($id)
    {
        $doanhNghiep = DoanhNghiep::where('user_id', Auth::id())
            ->where('trang_thai', 'hoat_dong')
            ->firstOrFail();

        $sanPham = SanPham::with('danhGia.user')
            ->where('id', $id)
            ->where('doanh_nghiep_id', $doanhNghiep->id)
            ->firstOrFail();

        return view('doanhnghiep.sanpham.danhgia', compact('sanPham'));
    }
}
