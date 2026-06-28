@extends('admin.dashboard')

@section('title', 'Yêu cầu hoàn tiền')

<link rel="stylesheet" href="{{ asset('public/css/admin_hoantien.css') }}">
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)
@section('quanly')
    <div class="refund-page">

        <div class="admin-card refund-card">
            <div class="refund-head">
                <div>
                    <h2 class="refund-title">Yêu cầu hoàn tiền</h2>
                    <p class="refund-sub">Danh sách các giao dịch đang ở trạng thái <b>Chờ hoàn tiền</b>.</p>
                </div>

                <form class="refund-search" method="GET" action="{{ route('admin.hoantien.index') }}">
                    <input class="refund-input" name="q" value="{{ $q ?? '' }}"
                        placeholder="Tìm theo mã giao dịch / mã đơn / tên / SĐT">
                    <button class="refund-btn refund-btn-dark" type="submit">Tìm</button>
                </form>
            </div>

            @if (session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif

            @if ($items->isEmpty())
                <div class="refund-empty">Chưa có yêu cầu hoàn tiền.</div>
            @else
                <div class="refund-table-wrap">
                    <table class="refund-table">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Mã giao dịch</th>
                                <th>Khách</th>
                                <th>Số tiền</th>
                                <th>Ngân hàng hoàn</th>
                                <th>Số TK</th>
                                <th>Chủ TK</th>
                                <th>Ghi chú</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $tt)
                                @php
                                    $don = $tt->donHang;
                                    $kh = $don?->user;
                                @endphp
                                <tr>
                                    <td>#{{ $don?->id }}</td>
                                    <td><b>{{ $tt->ma_giao_dich ?? '—' }}</b></td>
                                    <td>
                                        <div class="refund-kh">
                                            <div><b>{{ $don?->ten_nguoi_nhan ?? ($kh->name ?? '—') }}</b></div>
                                            <div class="muted">{{ $don?->so_dien_thoai ?? '' }}</div>
                                        </div>
                                    </td>
                                    <td class="right">{{ number_format((float) $tt->so_tien, 0, ',', '.') }}₫</td>
                                    <td>{{ $tt->ngan_hang_hoan ?? '—' }}</td>
                                    <td>{{ $tt->so_tai_khoan_hoan ?? '—' }}</td>
                                    <td>{{ $tt->chu_tai_khoan_hoan ?? '—' }}</td>
                                    <td class="note">{{ $tt->refund_note ?? '—' }}</td>
                                    <td class="actions">
                                        <form method="POST" action="{{ route('admin.hoantien.confirm', $tt->id) }}"
                                            onsubmit="return confirm('Xác nhận đã hoàn tiền cho giao dịch này?')">
                                            @csrf
                                            <button class="refund-btn refund-btn-green" type="submit">Đã hoàn</button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.hoantien.reject', $tt->id) }}"
                                            onsubmit="return confirm('Từ chối yêu cầu hoàn tiền?')">
                                            @csrf
                                            <input type="text" name="reject_note" class="refund-reject-input"
                                                placeholder="Lý do (tuỳ chọn)">
                                            <button class="refund-btn refund-btn-red" type="submit">Từ chối</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="refund-paging">
                    {{ $items->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
