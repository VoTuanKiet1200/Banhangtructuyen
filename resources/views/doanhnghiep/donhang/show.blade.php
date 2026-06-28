@extends('doanhnghiep.quanly')

@section('title', 'Chi tiết đơn hàng #' . $donHang->id)

<link rel="stylesheet" href="{{ asset('public/css/dndonhangct.css') }}">

@section('quanly')
    @php
        $thanhToan = $donHang->thanhToan ?? null;

        $phuongThucLabels = [
            'tien_mat' => 'Tiền mặt',
            'chuyen_khoan' => 'Chuyển khoản',
        ];

        $trangThaiTTLabels = [
            'cho_thanh_toan' => 'Chờ thanh toán',
            'da_thanh_toan' => 'Đã thanh toán',
            'that_bai' => 'Thất bại',
        ];
        $trangThaiDonLabels = [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_xac_nhan' => 'Đã xác nhận',
            'cho_lay_hang' => 'Chờ lấy hàng',
            'dang_giao' => 'Đang giao',
            'hoan_thanh' => 'Hoàn thành',
            'huy' => 'Hủy',
        ];
        $allowed = [
            'cho_xac_nhan' => ['da_xac_nhan', 'huy'],
            'da_xac_nhan' => ['cho_lay_hang', 'huy'],
            'cho_lay_hang' => ['dang_giao', 'huy'],
            'dang_giao' => ['hoan_thanh'],
            'hoan_thanh' => [],
            'huy' => [],
        ];

        $currentDH = $donHang->trang_thai;
        $nextDH = $allowed[$currentDH] ?? [];
        $optionsDH = array_values(array_unique(array_merge([$currentDH], $nextDH)));
        $isLockedDH = in_array($currentDH, ['hoan_thanh', 'huy']);
    @endphp

    <div class="order-detail">

        <div class="order-detail-header">
            <h2 class="order-title">Chi tiết đơn hàng #{{ $donHang->id }}</h2>
            <a href="{{ route('doanhnghiep.donhang.index') }}" class="order-back-btn">
                <i class="bi bi-arrow-return-left"></i> Quay lại
            </a>
        </div>


        <div class="order-section">
            <div class="order-section-header">
                Thông tin đơn hàng
            </div>

            <div class="order-section-body order-info-grid">
                <div class="order-info-col">
                    <p class="order-text"><strong>Người nhận:</strong> {{ $donHang->ten_nguoi_nhan }}</p>
                    <p class="order-text"><strong>Số điện thoại:</strong> {{ $donHang->so_dien_thoai }}</p>
                    <p class="order-text"><strong>Email:</strong> {{ $donHang->email_nguoi_nhan }}</p>
                </div>

                <div class="order-info-col">
                    <p class="order-text"><strong>Địa chỉ giao:</strong> {{ $donHang->dia_chi_giao }}</p>
                    <p class="order-text">
                        <strong>Ngày đặt:</strong>
                        {{ $donHang->ngay_dat ? \Carbon\Carbon::parse($donHang->ngay_dat)->format('d/m/Y H:i') : '' }}
                    </p>
                    <p class="order-text">
                        <strong>Tổng tiền:</strong>
                        {{ number_format((float) $donHang->tong_tien, 0, ',', '.') }}₫
                    </p>
                </div>

                <div class="order-info-col">
                    <p class="order-text"><strong>Trạng thái đơn hàng:</strong></p>

                    <form action="{{ route('doanhnghiep.donhang.update', $donHang->id) }}" method="POST"
                        class="order-status-form">
                        @csrf
                        @method('PUT')

                        <select name="trang_thai" data-current="{{ $currentDH }}"
                            class="order-status-select dh-{{ $currentDH }}" onchange="handleOrderStatusChange(this)"
                            {{ $isLockedDH ? 'disabled' : '' }}>
                            @foreach ($optionsDH as $key)
                                <option value="{{ $key }}" class="dh-{{ $key }}"
                                    {{ $currentDH == $key ? 'selected' : '' }}>
                                    {{ $trangThaiDonLabels[$key] ?? $key }}
                                </option>
                            @endforeach
                        </select>

                        @if ($isLockedDH)
                            <div class="order-text order-text-muted" style="margin-top:6px;">
                                Đơn đã {{ $currentDH === 'hoan_thanh' ? 'hoàn thành' : 'hủy' }} nên không thể sửa trạng
                                thái.
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- ====== Thông tin thanh toán ====== --}}
        <div class="order-section">
            <div class="order-section-header">
                Thông tin thanh toán
            </div>

            <div class="order-section-body order-info-grid">
                @if ($thanhToan)
                    <div class="order-info-col">
                        <p class="order-text">
                            <strong>Mã giao dịch:</strong>
                            {{ $thanhToan->ma_giao_dich ? '#' . $thanhToan->ma_giao_dich : '—' }}
                        </p>
                        <p class="order-text">
                            <strong>Phương thức:</strong>
                            {{ $phuongThucLabels[$thanhToan->phuong_thuc] ?? $thanhToan->phuong_thuc }}
                        </p>
                    </div>

                    <div class="order-info-col">
                        <p class="order-text">
                            <strong>Số tiền thanh toán:</strong>
                            {{ number_format((float) $thanhToan->so_tien, 0, ',', '.') }}₫
                        </p>
                        <p class="order-text">
                            <strong>Ngày thanh toán:</strong>
                            {{ $thanhToan->ngay_thanh_toan ? \Carbon\Carbon::parse($thanhToan->ngay_thanh_toan)->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>

                    <div class="order-info-col">
                        <p class="order-text"><strong>Trạng thái thanh toán:</strong></p>

                        <form action="{{ route('doanhnghiep.thanhtoan.update', $thanhToan->id) }}" method="POST"
                            class="order-status-form">
                            @csrf
                            @method('PUT')

                            <select name="trang_thai" class="order-status-select tt-{{ $thanhToan->trang_thai }}"
                                onchange="this.form.submit()">
                                @foreach ($trangThaiTTLabels as $key => $label)
                                    <option value="{{ $key }}" class="tt-{{ $key }}"
                                        {{ $thanhToan->trang_thai == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                @else
                    <div class="order-info-col order-info-col-full">
                        <p class="order-text order-text-muted">Đơn hàng này chưa có thông tin thanh toán.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="order-section">
            <div class="order-section-header">
                Sản phẩm trong đơn
            </div>

            <div class="order-section-body order-items-wrapper">
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Stt</th>
                            <th>Ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $stt = 1; @endphp
                        @foreach ($donHang->chiTietDonHang as $ct)
                            @php
                                $images = json_decode($ct->sanPham->hinh_anh ?? '[]', true);
                                $firstImage = is_array($images) && count($images) > 0 ? $images[0] : 'default.jpg';
                            @endphp

                            <tr>
                                <td>{{ $stt++ }}</td>
                                <td>
                                    <img class="order-product-thumb"
                                        src="{{ asset('public/storage/' . ltrim($firstImage, '/')) }}" alt="">
                                </td>
                                <td>{{ $ct->ten_san_pham ?? 'Sản phẩm đã bị xóa' }}</td>
                                <td>{{ (int) $ct->so_luong }}</td>
                                <td>{{ number_format((float) $ct->don_gia, 0, ',', '.') }}₫</td>
                                <td>{{ number_format((float) $ct->so_luong * (float) $ct->don_gia, 0, ',', '.') }}₫</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="5" class="order-total-label">Tổng cộng:</th>
                            <th class="order-total-value">{{ number_format((float) $donHang->tong_tien, 0, ',', '.') }}₫
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

    <script>
        function handleOrderStatusChange(sel) {
            const current = sel.dataset.current;
            const next = sel.value;

            if (next === current) return;

            if (next === 'huy') {
                if (!confirm('Bạn chắc chắn muốn HỦY đơn hàng này?')) {
                    sel.value = current;
                    return;
                }
            }

            if (next === 'hoan_thanh') {
                if (!confirm('Xác nhận HOÀN THÀNH đơn hàng này? Sau khi hoàn thành sẽ bị khóa trạng thái.')) {
                    sel.value = current;
                    return;
                }
            }

            sel.form.submit();
        }
    </script>
@endsection
