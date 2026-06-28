@extends('admin.dashboard')

@section('title', 'Chi tiết đơn hàng')
<link rel="stylesheet" href="{{ asset('public/css/admin_donhang.css') }}">

@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)


@section('quanly')
    <div class="adord-page">
        <div class="admin-card adord-card">
            <div class="adord-head" style="align-items:flex-start;">
                <div>
                    <h2 class="adord-title">Đơn hàng #{{ $donHang->id }}</h2>
                    <p class="adord-sub">Trạng thái: <b>{{ $donHang->trang_thai }}</b></p>
                </div>

                <div class="adord-actions-top">
                    <a class="adord-btn adord-btn-light" href="{{ route('admin.donhang.index') }}">← Quay lại</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif
            @php
                $tt = $donHang->thanhToan;
                $dn = $donHang->doanhNghiep;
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

            <div class="adord-grid">
                <div class="adord-box">
                    <h4 class="adord-box-title">Thông tin giao hàng</h4>
                    <div><b>Người nhận:</b> {{ $donHang->ten_nguoi_nhan }}</div>
                    <div><b>SĐT:</b> {{ $donHang->so_dien_thoai }}</div>
                    <div><b>Email:</b> {{ $donHang->email_nguoi_nhan }}</div>
                    <div><b>Địa chỉ:</b> {{ $donHang->dia_chi_giao }}</div>
                    <div><b>Ngày đặt:</b> {{ \Carbon\Carbon::parse($donHang->ngay_dat)->format('d/m/Y H:i') }}</div>
                </div>

                <div class="adord-box">
                    <h4 class="adord-box-title">Thanh toán</h4>
                    <div><b>Phương thức:</b>
                        {{ $tt?->phuong_thuc ? $phuongThucLabels[$tt->phuong_thuc] ?? $tt->phuong_thuc : '—' }}</div>
                    <div><b>Trạng thái:</b> {{ $trangThaiTTLabels[$tt->trang_thai] ?? $tt->trang_thai }}</div>
                    <div><b>Mã GD:</b> {{ $tt?->ma_giao_dich ?? '—' }}</div>
                    <div><b>Số tiền:</b> {{ number_format((float) ($tt?->so_tien ?? 0), 0, ',', '.') }}₫</div>


                    <div><b>Ghi chú hoàn tiền:</b> {{ $tt?->refund_note ?? '—' }}</div>


                    <div><b>Người xử lý hoàn tiền:</b>
                        @if ($tt?->nguoiHoanTien)
                            {{ $tt?->nguoiHoanTien->name ?? '—' }}
                        @else
                            {{ $tt?->refunded_by ?? '—' }}
                        @endif
                    </div>

                    <div><b>Thời gian xử lý:</b>
                        {{ $tt?->refunded_at ? \Carbon\Carbon::parse($tt->refunded_at)->format('d/m/Y H:i') : '—' }}</div>
                </div>

                <div class="adord-box">
                    <h4 class="adord-box-title">Doanh nghiệp</h4>
                    <div><b>Cửa hàng:</b> {{ $dn?->ten_cua_hang ?? '—' }}</div>
                    <div class="muted">
                        <b>Ngân hàng:</b> {{ $dn?->ngan_hang ?? '—' }} |
                        <b>STK:</b> {{ $dn?->so_tai_khoan ?? '—' }} |
                        <b>Chủ TK:</b> {{ $dn?->chu_tai_khoan ?? '—' }}
                    </div>
                </div>
            </div>

            <div class="adord-box" style="margin-top:12px;">
                <h4 class="adord-box-title">Sản phẩm</h4>
                <div class="adord-table-wrap">
                    <table class="adord-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="right">Đơn giá</th>
                                <th class="right">SL</th>
                                <th class="right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donHang->chiTietDonHang as $ct)
                                <tr>
                                    <td>{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm' }}</td>
                                    <td class="right">{{ number_format((float) $ct->don_gia, 0, ',', '.') }}₫</td>
                                    <td class="right">{{ (int) $ct->so_luong }}</td>
                                    <td class="right">
                                        {{ number_format((float) $ct->don_gia * (int) $ct->so_luong, 0, ',', '.') }}₫</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" class="right"><b>Tổng</b></td>
                                <td class="right"><b>{{ number_format((float) $donHang->tong_tien, 0, ',', '.') }}₫</b>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="adord-box" style="margin-top:12px;">
                <h4 class="adord-box-title">Cập nhật trạng thái đơn</h4>
                <form method="POST" action="{{ route('admin.donhang.updateStatus', $donHang->id) }}"
                    class="adord-status-form">
                    @csrf
                    <select class="adord-select" name="trang_thai" required>
                        <option value="cho_xac_nhan" {{ $donHang->trang_thai === 'cho_xac_nhan' ? 'selected' : '' }}>Chờ
                            xác nhận
                        </option>
                        <option value="da_xac_nhan" {{ $donHang->trang_thai === 'da_xac_nhan' ? 'selected' : '' }}>Đã xác
                            nhận
                        </option>
                        <option value="cho_lay_hang" {{ $donHang->trang_thai === 'cho_lay_hang' ? 'selected' : '' }}>Chờ
                            lấy hàng
                        </option>
                        <option value="dang_giao" {{ $donHang->trang_thai === 'dang_giao' ? 'selected' : '' }}>Đang giao
                        </option>
                        <option value="hoan_thanh" {{ $donHang->trang_thai === 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành
                        </option>
                        <option value="huy" {{ $donHang->trang_thai === 'huy' ? 'selected' : '' }}>Hủy</option>
                    </select>

                    <button class="adord-btn adord-btn-dark" type="submit"
                        onclick="return confirm('Cập nhật trạng thái đơn hàng?')">
                        Lưu
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
