@extends('user.dashboard')

<link rel="stylesheet" href="{{ asset('public/css/donhangchitiet.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@section('main')
    @php
        $query = $q ?? request()->query();

        $st = strtolower($o->trang_thai ?? 'cho_xac_nhan');
        $isCanceled = $st === 'huy';

        $statusMap = [
            'cho_xac_nhan' => ['text' => 'Chờ xác nhận', 'cls' => 'is-pending'],
            'da_xac_nhan' => ['text' => 'Đã xác nhận', 'cls' => 'is-confirmed'],
            'cho_lay_hang' => ['text' => 'Chờ lấy hàng', 'cls' => 'is-pickup'],
            'dang_giao' => ['text' => 'Đang giao', 'cls' => 'is-shipping'],
            'hoan_thanh' => ['text' => 'Hoàn thành', 'cls' => 'is-delivered'],
            'huy' => ['text' => 'Đã hủy', 'cls' => 'is-canceled'],
        ];

        $sInfo = $statusMap[$st] ?? $statusMap['cho_xac_nhan'];
        $sText = $sInfo['text'];
        $sCls = $sInfo['cls'];

        $steps = [
            ['key' => 'cho_xac_nhan', 'label' => 'Chờ xác nhận', 'icon' => 'bi-hourglass-split'],
            ['key' => 'da_xac_nhan', 'label' => 'Xác nhận', 'icon' => 'bi-check2-circle'],
            ['key' => 'cho_lay_hang', 'label' => 'Chờ lấy hàng', 'icon' => 'bi-box-seam'],
            ['key' => 'dang_giao', 'label' => 'Đang giao', 'icon' => 'bi-truck'],
            ['key' => 'hoan_thanh', 'label' => 'Hoàn tất', 'icon' => 'bi-bag-check'],
        ];

        $stepKeys = array_map(fn($x) => $x['key'], $steps);
        $active = array_search($st, $stepKeys);
        if ($active === false) {
            $active = 0;
        }

        $orderCode = $o->id ? 'DH' . str_pad($o->id, 8, '0', STR_PAD_LEFT) : 'DONHANG';

        $payMethodKey = optional($o->thanhToan)->phuong_thuc ?? 'tien_mat';
        $payMethodLabel = match ($payMethodKey) {
            'tien_mat' => 'COD / Tiền mặt',
            'chuyen_khoan' => 'Chuyển khoản',
            default => strtoupper($payMethodKey),
        };
        $maGiaoDich = optional($o->thanhToan)->ma_giao_dich ?? ($o->ma_giao_dich ?? $orderCode);

        $bankCode = 'VCB';
        $accountNo = '9388713126';
        $accountName = 'VO TUAN KIET';
        $bankAmount = (int) ($tong ?? 0);
        $bankDescription = 'Thanh toan don hang #' . $maGiaoDich;

        $qrUrl =
            'https://img.vietqr.io/image/' .
            $bankCode .
            '-' .
            $accountNo .
            '-qr_only.png?' .
            http_build_query([
                'amount' => $bankAmount,
                'addInfo' => $bankDescription,
                'accountName' => $accountName,
            ]);

        $showQrPayment = $payMethodKey === 'chuyen_khoan' && !$isCanceled;
    @endphp


    <div class="od2">
        {{-- Header --}}
        <div class="od2-head">
            <div class="od2-head-left">
                <div class="od2-title">Chi tiết đơn hàng</div>
                <div class="od2-sub">Theo dõi trạng thái, địa chỉ và tổng thanh toán.</div>
            </div>

            <div class="od2-head-right">
                <a class="od2-back" href="{{ route('donhang.daMua') ?? url('/donhang') }}">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        {{-- Alerts --}}
        @if (($query['ok'] ?? null) === 'canceled')
            <div class="od2-alert od2-alert--ok"><i class="bi bi-check2-circle"></i> Đã hủy đơn hàng.</div>
        @endif

        @if (($query['err'] ?? null) === 'cannot_cancel')
            <div class="od2-alert od2-alert--err">
                <i class="bi bi-exclamation-triangle"></i>
                Không thể hủy vì đơn không còn ở trạng thái cho phép hủy.
            </div>
        @endif

        {{-- Top summary row --}}
        <div class="od2-top {{ $showQrPayment ? 'has-qr' : '' }}">
            <div class="od2-card od2-card--order">
                <div class="od2-card-head">
                    <div class="od2-card-title">Thông tin đơn</div>
                    <span class="od2-status {{ $sCls }}">{{ $sText }}</span>
                </div>

                <div class="od2-kv">
                    <div class="od2-kv-row">
                        <span>Mã đơn</span>
                        <b class="od2-code">{{ $orderCode }}</b>
                    </div>
                    <div class="od2-kv-row">
                        <span>Ngày tạo</span>
                        <b>{{ optional($o->created_at)->format('d/m/Y H:i') }}</b>
                    </div>
                    <div class="od2-kv-row">
                        <span>Thanh toán</span>
                        <b>{{ $payMethodLabel }}</b>
                    </div>
                </div>

                {{-- Progress --}}
                <div class="od2-progress {{ $isCanceled ? 'is-canceled' : '' }}">
                    @if ($isCanceled)
                        <div class="od2-canceled">
                            <i class="bi bi-x-circle"></i>
                            <div>
                                <div class="od2-canceled-title">Đơn hàng đã bị hủy</div>
                                <div class="od2-canceled-sub">Nếu cần hỗ trợ, liên hệ trang .</div>
                            </div>
                        </div>
                    @else
                        <div class="od2-steps" style="--count: {{ count($steps) }};">
                            @foreach ($steps as $i => $s)
                                <div class="od2-step {{ !$isCanceled && $i <= $active ? 'is-done' : '' }}">
                                    <div class="od2-step-dot">
                                        <i class="bi {{ $s['icon'] }}"></i>
                                    </div>
                                    <div class="od2-step-label">{{ $s['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>


                {{-- Actions --}}
                @if ($st === 'cho_xac_nhan')
                    <form method="POST" action="{{ route('donhang.huy', $o->id) }}" class="od2-actions"
                        onsubmit="return confirm('Bạn chắc chắn muốn HỦY đơn hàng {{ $orderCode }} chứ?');">
                        @csrf
                        <button class="od2-btn od2-btn--danger" type="submit">
                            <i class="bi bi-x-circle"></i> Hủy đơn
                        </button>
                        <a class="od2-btn od2-btn--ghost" href="{{ url('/lienhe') }}">
                            <i class="bi bi-headset"></i> Cần hỗ trợ
                        </a>
                    </form>
                @else
                    <div class="od2-actions">
                        <a class="od2-btn od2-btn--ghost" href="{{ url('/lienhe') }}">
                            <i class="bi bi-headset"></i> Liên hệ hỗ trợ
                        </a>
                    </div>
                @endif
            </div>

            <div class="od2-card od2-card--shipping-payment">
                <div class="od2-card-head">
                    <div class="od2-card-title">Thông tin giao hàng & thanh toán</div>
                    <i class="bi bi-receipt"></i>
                </div>

                {{-- Địa chỉ giao hàng --}}
                <div class="od2-section-block">
                    <div class="od2-section-title">
                        <i class="bi bi-geo-alt"></i>
                        Địa chỉ giao hàng
                    </div>

                    <div class="od2-addr">
                        <div class="od2-addr-name">
                            <b>{{ $o->ten_nguoi_nhan ?? '' }}</b>
                            <span class="od2-addr-phone">{{ $o->so_dien_thoai ?? '' }}</span>
                        </div>

                        <div class="od2-addr-line">{{ $o->dia_chi_giao ?? '' }}</div>
                        <div class="od2-addr-line">{{ $o->email_nguoi_nhan ?? '' }}</div>
                    </div>
                </div>

                <div class="od2-divider"></div>

                {{-- Tổng thanh toán --}}
                <div class="od2-section-block">
                    <div class="od2-section-title">
                        <i class="bi bi-wallet2"></i>
                        Tổng thanh toán
                    </div>

                    <div class="od2-sum">
                        <div class="od2-sum-row">
                            <span>Tạm tính</span>
                            <b>{{ number_format($tamTinh ?? 0, 0, ',', '.') }}₫</b>
                        </div>

                        <div class="od2-sum-row">
                            <span>VAT</span>
                            <b>{{ number_format($vat ?? 0, 0, ',', '.') }}₫</b>
                        </div>

                        <div class="od2-sum-row">
                            <span>Vận chuyển</span>
                            <b>Tính khi nhận hàng</b>
                        </div>

                        <div class="od2-divider"></div>

                        <div class="od2-sum-row od2-sum-total">
                            <span>Tổng</span>
                            <b class="is-red">{{ number_format($tong ?? 0, 0, '.') }}₫</b>
                        </div>
                    </div>
                </div>
            </div>
            @if ($showQrPayment)
                <div class="od2-card od2-card--qr-right">
                    <div class="od2-qr-right-head">
                        <div>
                            <h4>Mã QR chuyển khoản</h4>
                            <p>Quét mã để thanh toán đơn hàng</p>
                        </div>
                        <i class="bi bi-qr-code"></i>
                    </div>

                    <div class="od2-qr-right-img">
                        <img src="{{ $qrUrl }}" alt="QR chuyển khoản">
                    </div>

                    <div class="od2-qr-right-info">
                        <div>
                            <span>Ngân hàng</span>
                            <b>Vietcombank</b>
                        </div>

                        <div>
                            <span>Số tài khoản</span>
                            <b>{{ $accountNo }}</b>
                        </div>

                        <div>
                            <span>Chủ tài khoản</span>
                            <b>{{ $accountName }}</b>
                        </div>

                        <div>
                            <span>Số tiền</span>
                            <b class="qr-money">{{ number_format($bankAmount, 0, ',', '.') }}₫</b>
                        </div>
                    </div>

                    <div class="od2-qr-content">
                        <span>Nội dung CK</span>
                        <b>{{ $bankDescription }}</b>
                    </div>

                    <p class="od2-qr-note">
                        Nếu chưa chuyển khoản, vui lòng quét mã này. Đơn hàng sẽ được xử lý sau khi admin xác nhận.
                    </p>
                </div>
            @endif
        </div>

        {{-- Items --}}
        <div class="od2-card od2-card--items">
            <div class="od2-card-head">
                <div class="od2-card-title">Sản phẩm</div>
                <div class="od2-muted">{{ is_countable($items ?? null) ? count($items) : 0 }} sản phẩm</div>
            </div>

            <div class="od2-items">
                @foreach ($items ?? [] as $it)
                    <div class="od2-item">
                        <div class="od2-item-img">
                            <img src="{{ !empty($it['img']) ? asset('public/storage/' . ltrim($it['img'], '/')) : asset('public/uploads/default.png') }}"
                                alt="">
                        </div>

                        <div class="od2-item-info">
                            <div class="od2-item-name">{{ $it['name'] }}</div>
                            <div class="od2-item-meta">
                                SL: <b>{{ $it['qty'] }}</b>
                                <span class="od2-dot">•</span>
                                Đơn giá: <b>{{ number_format($it['unit'] ?? 0, 0, ',', '.') }}₫</b>
                            </div>
                        </div>

                        <div class="od2-item-total">
                            <b class="is-red">{{ number_format($it['total'] ?? 0, 0, ',', '.') }}₫</b>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
