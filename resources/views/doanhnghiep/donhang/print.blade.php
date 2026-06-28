<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>In tem đơn {{ $labelCode }}</title>

    <style>
        @page {
            size: 100mm 150mm;
            margin: 6mm;
        }

        :root {
            --ink: #111;
            --muted: #666;
            --line: #d8d8d8;
            --soft: #f6f6f7;
            --soft2: #fafafa;
            --radius: 10px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: var(--ink);
            background: #fff;
            width: 80%;
            margin: auto;
        }

        .no-print {
            margin: 10px;
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .btn {
            border: 1px solid var(--ink);
            background: var(--ink);
            color: #fff;
            padding: 9px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 800;
            letter-spacing: .2px;

        }

        .btn.outline {
            background: #da5050;
            color: white;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Card label */
        .label {
            border: 1.4px solid var(--ink);
            border-radius: var(--radius);
            overflow: hidden;
            width: 650px;
            margin: auto
        }

        .header {
            background: var(--soft);
            padding: 9px 10px 8px;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .shop-name {
            font-weight: 900;
            font-size: 14px;
            line-height: 1.15;
        }

        .shop-sub {
            margin-top: 2px;
            font-size: 11px;
            color: var(--muted);
        }

        .order-box {
            text-align: right;
            min-width: 110px;
        }

        .order-title {
            font-size: 10.5px;
            color: var(--muted);
            font-weight: 800;
            letter-spacing: .3px;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace;
        }

        .order-code {
            margin-top: 2px;
            font-size: 14px;
            font-weight: 900;
        }

        .order-time {
            margin-top: 2px;
            font-size: 10.5px;
            color: var(--muted);
        }

        .body {
            padding: 10px;
            background: #fff;
        }

        .row {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .barcode-card {
            flex: 1;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 7px 8px 6px;
            background: var(--soft2);
        }

        #barcode {
            width: 100%;
            height: 46px;
        }

        .barcode-text {
            margin-top: 4px;
            text-align: center;
            font-size: 10.5px;
            color: var(--muted);
            font-weight: 700;
        }

        .pill {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 6px 10px;
            background: #fff;
            font-size: 10.5px;
            color: var(--muted);
            font-weight: 800;
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: center;
            min-width: 78px;
        }

        .pill strong {
            color: var(--ink);
        }

        .divider {
            margin: 10px 0;
            border-top: 1px dashed #aaa;
        }

        .section-title {
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .3px;
            margin-bottom: 6px;
        }

        .to-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 9px 10px;
            background: #fff;
        }

        .to-name {
            font-weight: 900;
            font-size: 13px;
        }

        .to-line {
            margin-top: 3px;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.25;
        }

        .to-line b {
            color: var(--ink);
        }

        .items-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 9px 10px;
            background: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            padding: 4px 0;
            vertical-align: top;
        }

        th {
            text-align: left;
            font-size: 10.5px;
            color: var(--muted);
            font-weight: 900;
            border-bottom: 1px solid var(--line);
            padding-bottom: 6px;
        }

        td.qty,
        th.qty {
            text-align: right;
            width: 42px;
        }

        .prod {
            font-weight: 700;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sum-row td {
            border-top: 1px dashed #bbb;
            padding-top: 6px;
            font-weight: 900;
        }

        .pay-row {
            margin-top: 8px;
            display: flex;
            gap: 8px;
            align-items: stretch;
        }

        .pay-badge {
            flex: 1;
            border-radius: 12px;
            padding: 8px 10px;
            border: 1.4px solid var(--ink);
            background: #fff;
        }

        .pay-badge .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .pay-tag {
            font-size: 11px;
            font-weight: 1000;
            letter-spacing: .2px;
        }

        .pay-tag.cod {
            color: #b42318;
        }

        .pay-tag.online {
            color: #175cd3;
        }

        .pay-amount {
            font-size: 14px;
            font-weight: 1000;
        }

        .pay-sub {
            margin-top: 4px;
            font-size: 10.5px;
            color: var(--muted);
            line-height: 1.2;
        }

        .foot {
            padding: 8px 10px;
            background: var(--soft);
            border-top: 1px solid var(--line);
            font-size: 10px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">In tem</button>
        <button class="btn outline" onclick="window.close()">Đóng</button>
    </div>

    <div class="label">
        <div class="header">
            <div>
                <div class="shop-name">
                    {{ $dn->ten_cua_hang ?? 'CỬA HÀNG' }}
                </div>
                <div class="shop-sub">
                    {{ $dn->so_dien_thoai ?? '' }}
                </div>
            </div>

            <div class="order-box">
                <div class="order-title">MÃ ĐƠN</div>
                <div class="order-code mono">{{ $labelCode }}</div>
                <div class="order-time">
                    {{ $donHang->created_at ? $donHang->created_at->format('d/m/Y H:i') : '' }}
                </div>
            </div>
        </div>
        <div class="body">
            <div class="row">
                <div class="barcode-card">
                    <svg id="barcode"></svg>
                    <div class="barcode-text mono">{{ $labelCode }}</div>
                </div>

                @php
                    $totalQty = 0;
                    foreach ($donHang->chiTietDonHang as $ct) {
                        $totalQty += (int) ($ct->so_luong ?? 0);
                    }
                @endphp

                <div style="display:flex; flex-direction:column; gap:8px; min-width:90px;">
                    <div class="pill">SP: <strong>{{ $donHang->chiTietDonHang->count() }}</strong></div>
                    <div class="pill">SL: <strong>{{ $totalQty }}</strong></div>
                </div>
            </div>

            <div class="divider"></div>
            <div class="section-title">NGƯỜI NHẬN</div>
            <div class="to-card">
                <div class="to-name">{{ $donHang->ten_nguoi_nhan }}</div>
                <div class="to-line">SĐT: <b>{{ $donHang->so_dien_thoai }}</b></div>
                <div class="to-line">
                    Đ/c: <b>{{ $donHang->dia_chi_giao ?? '—' }}</b>
                </div>
                @if (!empty($donHang->ghi_chu))
                    <div class="to-line">Ghi chú: <b>{{ $donHang->ghi_chu }}</b></div>
                @endif
            </div>

            <div class="divider"></div>
            <div class="section-title">HÀNG HÓA</div>
            <div class="items-card">
                <table>
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="qty">SL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donHang->chiTietDonHang as $ct)
                            <tr>
                                <td>
                                    <div class="prod">{{ $ct->sanPham->ten_san_pham ?? 'Sản phẩm' }}</div>
                                </td>
                                <td class="qty"><b>x{{ $ct->so_luong }}</b></td>
                            </tr>
                        @endforeach

                        <tr class="sum-row">
                            <td>Tổng</td>
                            <td class="qty">x{{ $totalQty }}</td>
                        </tr>
                    </tbody>
                </table>

                @php
                    $phuongThuc = $thanhToan->phuong_thuc ?? null;
                    $isCOD = $phuongThuc === 'tien_mat' || !$thanhToan;
                    $amount = $thanhToan->so_tien ?? ($donHang->tong_tien ?? 0);

                    $payText =
                        $phuongThuc === 'tien_mat'
                            ? 'Tiền mặt'
                            : ($phuongThuc === 'chuyen_khoan'
                                ? 'Chuyển khoản'
                                : '—');
                @endphp

                <div class="pay-row">
                    <div class="pay-badge">
                        <div class="top">
                            <div class="pay-tag {{ $isCOD ? 'cod' : 'online' }}">
                                {{ $isCOD ? 'COD' : 'TT Online' }}
                            </div>
                            <div class="pay-amount">{{ number_format($amount, 0, ',', '.') }}₫</div>
                        </div>
                        <div class="pay-sub">
                            PT thanh toán: <b>{{ $payText }}</b>
                            @if ($thanhToan && !empty($thanhToan->ma_giao_dich))
                                <br>GD: <span class="mono"><b>#{{ $thanhToan->ma_giao_dich }}</b></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="foot">
            <div>Tem đóng gói • Vui lòng dán mặt ngoài kiện</div>
            <div class="mono">{{ $labelCode }}</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script>
        const code = @json($labelCode);
        JsBarcode("#barcode", code, {
            format: "CODE128",
            displayValue: false,
            height: 42,
            margin: 0
        });
    </script>
</body>

</html>
