@extends('user.dashboard')

<link rel="stylesheet" href="{{ asset('public/css/donhangdamua.css') }}">
@section('main')

    @php
        $statusLabels = [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_xac_nhan' => 'Đã xác nhận',
            'cho_lay_hang' => 'Chờ lấy hàng',
            'dang_giao' => 'Đang giao',
            'hoan_thanh' => 'Hoàn thành',
            'huy' => 'Đã hủy',
        ];

        $payLabels = [
            'tien_mat' => 'Tiền mặt',
            'chuyen_khoan' => 'Chuyển khoản',
            'vi_dien_tu' => 'Ví điện tử',
        ];
        $payStatusLabels = [
            'cho_thanh_toan' => 'Chờ thanh toán',
            'da_thanh_toan' => 'Đã thanh toán',
            'that_bai' => 'Thất bại',
            'cho_hoan_tien' => 'Chờ hoàn tiền',
            'da_hoan_tien' => 'Đã hoàn tiền',
            'tu_choi_hoan' => 'Từ chối hoàn',
        ];
    @endphp

    <div class="order-container">
        <h3>Đơn hàng của bạn</h3>

        @if ($donHangs->isEmpty())
            <div class="order-alert">Bạn chưa có đơn hàng nào.</div>
        @else
            @foreach ($donHangs as $donHang)
                @php
                    $st = $donHang->trang_thai;
                    $stText = $statusLabels[$st] ?? $st;

                    $pt = optional($donHang->thanhToan)->phuong_thuc;
                    $ptText = $pt ? $payLabels[$pt] ?? $pt : '—';

                    $tx = optional($donHang->thanhToan)->ma_giao_dich;
                    $paySt = optional($donHang->thanhToan)->trang_thai;
                    $payStText = $paySt ? $payStatusLabels[$paySt] ?? $paySt : '—';
                @endphp

                <div class="order-card">
                    <div class="order-card-header">
                        <span>Đơn hàng #{{ $donHang->id }}</span> —
                        <span class="order-badge st-{{ $st }}">
                            {{ $stText }}
                        </span>

                        <span class="order-time">
                            {{ $donHang->created_at ? $donHang->created_at->format('d/m/Y H:i') : '' }}
                        </span>

                        <div style="clear: both; margin-bottom: 15px;"></div>

                        <a href="{{ route('donhang.chitiet', $donHang->id) }}" class="btn-detail-order">
                            Xem chi tiết
                        </a>
                    </div>

                    <div class="order-card-body">
                        @foreach ($donHang->chiTietDonHang as $ct)
                            <div class="order-item">
                                <img src="{{ asset('public/storage/' . ($ct->sanPham->anh_dau_tien ?? 'default.png')) }}"
                                    alt="{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm' }}">
                                <div>
                                    <h6>{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm' }}</h6>
                                    <p class="order-text">Số lượng: {{ (int) $ct->so_luong }}</p>
                                    <p class="order-price">
                                        <strong>{{ number_format((float) $ct->don_gia, 0, ',', '.') }}₫</strong>
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div>
                            <p class="order-text">
                                <strong>Tổng tiền:</strong>
                                <span class="order-highlight">
                                    {{ number_format((float) $donHang->tong_tien, 0, ',', '.') }}₫
                                </span>
                            </p>

                            <p class="order-text">
                                <strong>Phương thức thanh toán:</strong>
                                <span class="order-highlight1">
                                    {{ $ptText }}
                                </span>
                            </p>

                            <p class="order-text">
                                <strong>Trạng thái thanh toán:</strong>
                                <span class="order-highlight1">
                                    {{ $payStText }}
                                </span>
                            </p>
                        </div>

                        <div class="order-transaction">
                            <strong>Mã giao dịch:</strong> {{ $tx ? $tx : '—' }}
                        </div>
                        @php
                            $coTheYeuCauHoanTien =
                                $pt === 'chuyen_khoan' &&
                                $donHang->trang_thai === 'huy' &&
                                in_array($paySt, ['da_thanh_toan', 'tu_choi_hoan']) &&
                                !in_array($paySt, ['cho_hoan_tien', 'da_hoan_tien']);
                        @endphp
                        @if ($coTheYeuCauHoanTien)
                            <a href="{{ route('donhang.hoantien.form', $donHang->id) }}" class="btn-refund">
                                Yêu cầu hoàn tiền
                            </a>
                        @endif
                        <div class="order-actions">
                            @if ($donHang->trang_thai === 'cho_xac_nhan')
                                <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST"
                                    onsubmit="return confirm('Bạn chắc chắn muốn HỦY đơn hàng này?')">
                                    @csrf
                                    <button type="submit" class="btn-delete-order">Hủy đơn hàng</button>
                                </form>
                            @endif

                            <a href="{{ route('danhgia.index') }}" class="btn-outline-primary">
                                Tới đánh giá
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        @endif
    </div>

@endsection
