@extends('admin.dashboard')

@section('title', 'Quản lý đơn hàng')
<link rel="stylesheet" href="{{ asset('public/css/admin_donhang.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)


@section('quanly')
    <div class="adord-page">
        <div class="admin-card adord-card">
            <div class="adord-head">
                <div>
                    <h2 class="adord-title">Quản lý đơn hàng</h2>
                    <p class="adord-sub">Tìm kiếm / lọc đơn hàng theo trạng thái và thanh toán.</p>
                </div>

                <form class="adord-filter" method="GET" action="{{ route('admin.donhang.index') }}">
                    <input class="adord-input" name="q" value="{{ $q }}"
                        placeholder="Mã đơn / Mã GD / Tên / SĐT">

                    <select class="adord-select" name="trang_thai_don">
                        <option value="">-- Trạng thái đơn --</option>
                        <option value="cho_xac_nhan" {{ $stDon === 'cho_xac_nhan' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="da_xac_nhan" {{ $stDon === 'da_xac_nhan' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="cho_lay_hang" {{ $stDon === 'cho_lay_hang' ? 'selected' : '' }}>Chờ lấy hàng</option>
                        <option value="dang_giao" {{ $stDon === 'dang_giao' ? 'selected' : '' }}>Đang giao</option>
                        <option value="hoan_thanh" {{ $stDon === 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="huy" {{ $stDon === 'huy' ? 'selected' : '' }}>Đã hủy</option>
                    </select>

                    <select class="adord-select" name="phuong_thuc">
                        <option value="">-- Phương thức TT --</option>
                        <option value="tien_mat" {{ $ptPay === 'tien_mat' ? 'selected' : '' }}>Tiền mặt</option>
                        <option value="chuyen_khoan" {{ $ptPay === 'chuyen_khoan' ? 'selected' : '' }}>Chuyển khoản
                        </option>
                    </select>

                    <select class="adord-select" name="trang_thai_tt">
                        <option value="">-- Trạng thái TT --</option>
                        <option value="cho_thanh_toan" {{ $stPay === 'cho_thanh_toan' ? 'selected' : '' }}>Chờ thanh toán
                        </option>
                        <option value="da_thanh_toan" {{ $stPay === 'da_thanh_toan' ? 'selected' : '' }}>Đã thanh toán
                        </option>
                        <option value="that_bai" {{ $stPay === 'that_bai' ? 'selected' : '' }}>Thất bại</option>
                        <option value="cho_hoan_tien" {{ $stPay === 'cho_hoan_tien' ? 'selected' : '' }}>Chờ hoàn tiền
                        </option>
                        <option value="da_hoan_tien" {{ $stPay === 'da_hoan_tien' ? 'selected' : '' }}>Đã hoàn tiền
                        </option>
                        <option value="tu_choi_hoan" {{ $stPay === 'tu_choi_hoan' ? 'selected' : '' }}>Từ chối hoàn
                        </option>
                    </select>

                    <button class="adord-btn adord-btn-dark" type="submit">Lọc</button>
                    <a class="adord-btn adord-btn-light" href="{{ route('admin.donhang.index') }}">Xóa lọc</a>
                </form>
            </div>

            @if (session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif

            @if ($donHangs->isEmpty())
                <div class="adord-empty">Chưa có đơn hàng.</div>
            @else
                <div class="adord-table-wrap">
                    <table class="adord-table">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách</th>
                                <th>Doanh nghiệp</th>
                                <th class="right">Tổng tiền</th>
                                <th>Trạng thái đơn</th>
                                <th>Thanh toán</th>
                                <th>Phương thức TT</th>
                                <th>Mã GD</th>
                                <th>Ngày đặt</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $phuongThucLabels = [
                                    'tien_mat' => 'Tiền mặt',
                                    'chuyen_khoan' => 'Chuyển khoản',
                                ];

                                $trangThaiTTLabels = [
                                    'cho_thanh_toan' => 'Chờ thanh toán',
                                    'da_thanh_toan' => 'Đã thanh toán',
                                    'that_bai' => 'Thất bại',
                                    'cho_hoan_tien' => 'Chờ hoàn tiền',
                                    'da_hoan_tien' => 'Đã hoàn tiền',
                                    'tu_choi_hoan' => 'Từ chối hoàn tiền',
                                ];

                                $trangThaiDHLabels = [
                                    'cho_xac_nhan' => 'Chờ xác nhận',
                                    'da_xac_nhan' => 'Đã xác nhận',
                                    'cho_lay_hang' => 'Chờ lấy hàng',
                                    'dang_giao' => 'Đang giao',
                                    'hoan_thanh' => 'Hoàn thành',
                                    'huy' => 'Hủy',
                                ];
                            @endphp
                            @foreach ($donHangs as $o)
                                @php
                                    $tt = $o->thanhToan;
                                @endphp
                                <tr>
                                    <td><b>#{{ $o->id }}</b></td>
                                    <td>
                                        <div class="adord-kh">
                                            <div><b>{{ $o->ten_nguoi_nhan ?? ($o->user->name ?? '—') }}</b></div>
                                            <div class="muted">{{ $o->so_dien_thoai ?? ($o->user->so_dien_thoai ?? '') }}
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $o->doanhNghiep->ten_cua_hang ?? '—' }}</td>
                                    <td class="right">{{ number_format((float) $o->tong_tien, 0, ',', '.') }}₫</td>
                                    <td>
                                        <span class="badge st-{{ $o->trang_thai }}">
                                            {{ $trangThaiDHLabels[$o->trang_thai] ?? $o->trang_thai }}
                                        </span>
                                    </td>
                                    <td class="pay-cell">
                                        <div class="pay-status-wrap">
                                            @if ($tt?->trang_thai)
                                                <span class="badge tt-{{ $tt->trang_thai }}">
                                                    {{ $trangThaiTTLabels[$tt->trang_thai] ?? $tt->trang_thai }}
                                                </span>
                                            @else
                                                <span class="muted">—</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="pay-method">
                                            {{ $tt?->phuong_thuc ? $phuongThucLabels[$tt->phuong_thuc] ?? $tt->phuong_thuc : '—' }}
                                        </div>
                                    </td>
                                    <td>{{ $tt?->ma_giao_dich ?? '—' }}</td>
                                    <td>{{ $o->ngay_dat ? \Carbon\Carbon::parse($o->ngay_dat)->format('d/m/Y H:i') : '' }}
                                    </td>
                                    <td>

                                        <a class="adord-btn-mini" href="{{ route('admin.donhang.show', $o->id) }}">
                                            <i class="bi bi-eye-fill"></i>
                                            <span> Xem</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper">
                    {{ $donHangs->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
