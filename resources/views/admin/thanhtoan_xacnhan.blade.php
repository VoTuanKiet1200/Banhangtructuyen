@extends('admin.dashboard')

@section('title', 'Xác nhận thanh toán')

<link rel="stylesheet" href="{{ asset('public/css/admin_thanhtoan_xacnhan.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@section('stat_users', $stat_users)
@section('stat_companies', $stat_companies)
@section('stat_posts', $stat_posts)
@section('stat_alerts', $stat_alerts)

@section('quanly')
    @php
        function hienTrangThaiThanhToan($st)
        {
            return match ($st) {
                'cho_thanh_toan' => 'Chờ thanh toán',
                'da_thanh_toan' => 'Đã thanh toán',
                'that_bai' => 'Thất bại',
                'cho_hoan_tien' => 'Chờ hoàn tiền',
                'da_hoan_tien' => 'Đã hoàn tiền',
                'tu_choi_hoan' => 'Từ chối hoàn',
                default => $st,
            };
        }

        function hienTrangThaiDon($st)
        {
            return match ($st) {
                'cho_xac_nhan' => 'Chờ xác nhận',
                'da_xac_nhan' => 'Đã xác nhận',
                'cho_lay_hang' => 'Chờ lấy hàng',
                'dang_giao' => 'Đang giao',
                'hoan_thanh' => 'Hoàn thành',
                'huy' => 'Hủy',
                default => $st,
            };
        }

        function hienPhuongThuc($pt)
        {
            return match ($pt) {
                'chuyen_khoan' => 'Chuyển khoản',
                'tien_mat' => 'Tiền mặt (COD)',
                default => $pt,
            };
        }
    @endphp

    <div class="notify-management">
        <div class="admin-card notify-form-card">

            @if (session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif

            <div class="notify-block">
                <h3 class="notify-block-title">Danh sách đơn hàng / thanh toán</h3>

                <form method="GET" action="{{ route('admin.thanhtoan.index') }}" class="notify-row"
                    style="margin-bottom: 16px;">
                    <div class="notify-field">
                        <label class="notify-label">Tìm theo mã thanh toán</label>
                        <input type="text" name="ma_giao_dich" class="notify-input" placeholder="Nhập mã thanh toán..."
                            value="{{ $maGiaoDich }}">
                    </div>

                    <div class="notify-field notify-field-small">
                        <label class="notify-label">&nbsp;</label>
                        <button type="submit" class="notify-btn notify-btn-secondary w-100">Tìm</button>
                    </div>

                    <div class="notify-field notify-field-small">
                        <label class="notify-label">&nbsp;</label>
                        <a href="{{ route('admin.thanhtoan.index') }}" class="notify-btn notify-btn-delete w-100"
                            style="display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            Xóa lọc
                        </a>
                    </div>
                </form>

                <div class="ttx-table-wrap">
                    <table class="ttx-table">
                        <thead class="ttx-thead">
                            <tr>
                                <th class="ttx-th">Mã thanh toán</th>
                                <th class="ttx-th">Mã đơn</th>
                                <th class="ttx-th">Khách hàng</th>
                                <th class="ttx-th">Cửa hàng</th>
                                <th class="ttx-th">Chủ shop</th>
                                <th class="ttx-th">Phương thức</th>
                                <th class="ttx-th ttx-th-right">Số tiền</th>
                                <th class="ttx-th">Trạng thái TT</th>
                                <th class="ttx-th">Trạng thái đơn</th>
                                <th class="ttx-th">Ngày tạo</th>
                                <th class="ttx-th">QR người bán</th>
                                <th class="ttx-th">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($danhSachThanhToan as $tt)
                                @php
                                    $don = $tt->donHang;
                                    $dn = $don?->doanhNghiep;
                                    $khach = $don?->user;

                                    $coTheXacNhan =
                                        $tt->trang_thai === 'cho_thanh_toan' &&
                                        ($tt->phuong_thuc !== 'tien_mat' ||
                                            ($don && $don->trang_thai === 'hoan_thanh'));

                                    $qrUrl = null;
                                    if ($dn && $dn->ngan_hang && $dn->so_tai_khoan && $dn->chu_tai_khoan) {
                                        $qrUrl =
                                            'https://img.vietqr.io/image/' .
                                            $dn->ngan_hang .
                                            '-' .
                                            $dn->so_tai_khoan .
                                            '-qr_only.png?amount=' .
                                            (int) ($tt->so_tien ?? 0) .
                                            '&addInfo=' .
                                            urlencode('Thanh toan ' . $tt->ma_giao_dich . ' - DH' . ($don?->id ?? '')) .
                                            '&accountName=' .
                                            urlencode($dn->chu_tai_khoan);
                                    }
                                @endphp
                                <tr>
                                    <td class="ttx-td">{{ $tt->ma_giao_dich }}</td>
                                    <td class="ttx-td">#{{ $don?->id ?? '---' }}</td>
                                    <td class="ttx-td">{{ $khach?->name ?? '---' }}</td>
                                    <td class="ttx-td">{{ $dn?->ten_cua_hang ?? '---' }}</td>
                                    <td class="ttx-td">{{ $dn?->user?->name ?? '---' }}</td>
                                    <td class="ttx-td">{{ hienPhuongThuc($tt->phuong_thuc) }}</td>
                                    <td class="ttx-td ttx-td-right">{{ number_format($tt->so_tien, 0, ',', '.') }}₫</td>
                                    <td class="ttx-td">{{ hienTrangThaiThanhToan($tt->trang_thai) }}</td>
                                    <td class="ttx-td">{{ hienTrangThaiDon($don?->trang_thai) }}</td>
                                    <td class="ttx-td">{{ optional($tt->created_at)->format('d/m/Y H:i') }}</td>
                                    <td class="ttx-td">
                                        @if ($qrUrl)
                                            <img src="{{ $qrUrl }}" alt="QR người bán" class="ttx-qr-img">
                                        @else
                                            <span class="text-muted">Chưa có</span>
                                        @endif
                                    </td>
                                    <td class="ttx-td">
                                        <form method="POST" action="{{ route('admin.thanhtoan.confirm') }}">
                                            @csrf
                                            <input type="hidden" name="thanh_toan_id" value="{{ $tt->id }}">

                                            <button type="submit" class="notify-btn notify-btn-primary"
                                                {{ $coTheXacNhan ? '' : 'disabled' }}>
                                                Xác nhận
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="ttx-td" style="text-align:center;">
                                        Không có đơn hàng / thanh toán nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper">
                    {{ $danhSachThanhToan->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
