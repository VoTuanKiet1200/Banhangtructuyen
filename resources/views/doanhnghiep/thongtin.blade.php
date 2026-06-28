@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnthongtin.css') }}">

@section('quanly')
    <div class="dninfo-wrapper">

        <div class="dninfo-header-card" data-aos="fade-down">
            <div class="dninfo-header-left">
                <h2 class="dninfo-title">
                    <i class="bi bi-building"></i>
                    Thông tin doanh nghiệp
                </h2>
                <p class="dninfo-subtitle">
                    Quản lý thông tin cửa hàng, logo nhận diện và tài khoản thanh toán.
                </p>
            </div>

            <div class="dninfo-header-right">
                <div class="dninfo-pill dntong">
                    <span class="label">Tổng đơn hàng</span>
                    <span class="value">{{ $totalOrders }}</span>
                </div>
                <div class="dninfo-pill sptong muted">
                    <span class="label">Tổng sản phẩm</span>
                    <span class="value">{{ $totalProducts }}</span>
                </div>
            </div>
        </div>

        <div class="dninfo-grid">

            <div class="dninfo-card" data-aos="fade-right">
                <div class="dninfo-card-header">
                    <div>
                        <h3 class="dninfo-card-title">
                            <i class="bi bi-shop"></i>
                            Thông tin cửa hàng
                        </h3>
                        <p class="dninfo-card-subtitle">
                            Các thông tin cơ bản giúp khách hàng nhận diện và liên hệ với bạn.
                        </p>
                    </div>
                    <span class="dninfo-status-badge {{ $doanhNghiep->trang_thai }}">
                        @php
                            $labelTrangThai =
                                [
                                    'hoat_dong' => 'Đang hoạt động',
                                    'tam_khoa' => 'Tạm khóa',
                                    'cho_duyet' => 'Chờ duyệt',
                                ][$doanhNghiep->trang_thai] ?? ucfirst(str_replace('_', ' ', $doanhNghiep->trang_thai));
                        @endphp
                        {{ $labelTrangThai }}
                    </span>
                </div>

                <div class="dninfo-body">
                    <div class="dninfo-row">
                        <span class="dninfo-label">Tên cửa hàng</span>
                        <span class="dninfo-value">{{ $doanhNghiep->ten_cua_hang }}</span>
                    </div>

                    <div class="dninfo-row">
                        <span class="dninfo-label">Mô tả</span>
                        <span class="dninfo-value">
                            {{ $doanhNghiep->mo_ta ?? 'Chưa có mô tả' }}
                        </span>
                    </div>

                    <div class="dninfo-row">
                        <span class="dninfo-label">Địa chỉ</span>
                        <span class="dninfo-value">
                            {{ $doanhNghiep->dia_chi ?? 'Chưa cập nhật' }}
                        </span>
                    </div>

                    <div class="dninfo-row">
                        <span class="dninfo-label">Số điện thoại</span>
                        <span class="dninfo-value">
                            {{ $doanhNghiep->so_dien_thoai ?? 'Chưa cập nhật' }}
                        </span>
                    </div>
                </div>

                <div class="dninfo-footer">
                    <a href="{{ route('doanhnghiep.edit', $doanhNghiep->id) }}" class="dninfo-edit-btn">
                        <i class="bi bi-pencil-square"></i>
                        Chỉnh sửa thông tin
                    </a>
                </div>
            </div>

            <div class="dninfo-card dninfo-logo-card" data-aos="fade-left">
                <div class="dninfo-card-header">
                    <div>
                        <h3 class="dninfo-card-title">
                            <i class="bi bi-image"></i>
                            Logo cửa hàng
                        </h3>
                        <p class="dninfo-card-subtitle">
                            Hình ảnh nhận diện sẽ xuất hiện trên trang cửa hàng và sản phẩm.
                        </p>
                    </div>
                </div>

                <div class="dninfo-logo-wrap">
                    @if ($doanhNghiep->logo)
                        <img src="{{ asset('public/storage/' . $doanhNghiep->logo) }}" alt="Logo cửa hàng"
                            class="dninfo-logo-img">
                    @else
                        <div class="dninfo-logo-placeholder">
                            <i class="bi bi-image-alt"></i>
                            <span>Chưa cập nhật logo</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="dninfo-card dninfo-full-card dninfo-bank-card-wrap" data-aos="fade-up">
                <div class="dninfo-bank-header">
                    <div class="dninfo-bank-header-left">
                        <div class="dninfo-bank-icon">
                            <i class="bi bi-bank"></i>
                        </div>

                        <div>
                            <h3 class="dninfo-card-title">Thông tin ngân hàng</h3>
                            <p class="dninfo-card-subtitle">
                                Dùng cho thanh toán, rút tiền và đối soát giao dịch trên hệ thống.
                            </p>
                        </div>
                    </div>

                    <span class="dninfo-bank-badge">
                        <i class="bi bi-shield-check"></i>
                        Bảo mật
                    </span>
                </div>

                <div class="dninfo-bank-layout">
                    {{-- BANK CARD --}}
                    <div class="dninfo-bank-main-card">
                        <div class="dninfo-bank-main-top">
                            <div>
                                <span class="dninfo-bank-small-text">Tài khoản nhận thanh toán</span>
                                <h4>{{ $doanhNghiep->ngan_hang ?? 'Chưa cập nhật ngân hàng' }}</h4>
                            </div>

                            <div class="dninfo-bank-chip">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>
                        </div>

                        <div class="dninfo-bank-number-box">
                            <span class="dninfo-bank-label">Số tài khoản</span>

                            <div class="dninfo-bank-number-row">
                                <strong class="dninfo-bank-number">
                                    {{ $doanhNghiep->so_tai_khoan ?? 'Chưa cập nhật' }}
                                </strong>

                                @if (!empty($doanhNghiep->so_tai_khoan))
                                    <button type="button" class="dninfo-copy-btn"
                                        data-copy="{{ $doanhNghiep->so_tai_khoan }}">
                                        <i class="bi bi-copy"></i>
                                        Copy
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="dninfo-bank-info-grid">
                            <div class="dninfo-bank-info-item">
                                <span>Chủ tài khoản</span>
                                <strong>{{ $doanhNghiep->chu_tai_khoan ?? 'Chưa cập nhật' }}</strong>
                            </div>

                            <div class="dninfo-bank-info-item">
                                <span>Ngân hàng</span>
                                <strong>{{ $doanhNghiep->ngan_hang ?? 'Chưa cập nhật' }}</strong>
                            </div>
                        </div>

                        <div class="dninfo-bank-note">
                            <i class="bi bi-info-circle"></i>
                            <span>
                                Vui lòng kiểm tra kỹ thông tin ngân hàng trước khi thực hiện giao dịch.
                            </span>
                        </div>
                    </div>

                    {{-- SUPPORT CARD --}}
                    <div class="dninfo-support-card">
                        <div class="dninfo-support-head">
                            <div class="dninfo-support-icon">
                                <i class="bi bi-headset"></i>
                            </div>

                            <div>
                                <h4>Hỗ trợ & liên hệ</h4>
                                <p>Cần hỗ trợ rút tiền hoặc đối soát giao dịch?</p>
                            </div>
                        </div>

                        <div class="dninfo-support-list">
                            <a href="mailto:support@gmail.com" class="dninfo-support-item">
                                <i class="bi bi-envelope"></i>
                                <div>
                                    <span>Email hỗ trợ</span>
                                    <strong>support@gmail.com</strong>
                                </div>
                            </a>

                            <a href="tel:0123456789" class="dninfo-support-item">
                                <i class="bi bi-telephone"></i>
                                <div>
                                    <span>Hotline</span>
                                    <strong>0123 456 789</strong>
                                </div>
                            </a>

                            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
                                class="dninfo-support-item">
                                <i class="bi bi-facebook"></i>
                                <div>
                                    <span>Facebook</span>
                                    <strong>facebook.com/admin</strong>
                                </div>
                            </a>
                        </div>

                        <div class="dninfo-support-footer">
                            <i class="bi bi-clock-history"></i>
                            Thời gian hỗ trợ: <strong>8:00 – 21:00</strong>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <script src="{{ asset('public/js/hieuungso.js') }}"></script>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
    </script>
    <script>
        document.querySelectorAll('.dninfo-copy-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                const text = this.getAttribute('data-copy');

                navigator.clipboard.writeText(text).then(() => {
                    const oldText = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check2"></i> Đã copy';

                    setTimeout(() => {
                        this.innerHTML = oldText;
                    }, 1500);
                });
            });
        });
    </script>
@endsection
