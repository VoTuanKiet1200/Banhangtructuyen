@extends('layouts.app')
@section('title', 'Sản phẩm của ' . $doanhNghiep->ten_cua_hang)

<link rel="stylesheet" href="{{ asset('public/css/spcuadn.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="{{ asset('public/vendor/font-awesome/css/all.min.css') }}" />

@section('full')
    <div class="dn-page">
        <div class="dn-container" data-aos="fade-up">
            <section class="dn-hero">
                @if (!empty($doanhNghiep->anh_bia))
                    <div class="dn-hero-cover">
                        <img src="{{ asset('storage/app/public/' . $doanhNghiep->anh_bia) }}" alt="Ảnh bìa doanh nghiệp">
                    </div>
                @endif

                <div class="dn-hero-overlay"></div>

                <div class="dn-hero-inner">
                    <div class="dn-brand">
                        @if (!empty($doanhNghiep->logo))
                            <img src="{{ asset('storage/app/public/' . $doanhNghiep->logo) }}" alt="Logo doanh nghiệp"
                                class="dn-logo">
                        @else
                            <div class="dn-logo dn-logo-placeholder">
                                <i class="fa-solid fa-store"></i>
                            </div>
                        @endif
                    </div>

                    <div class="dn-content">
                        <div class="dn-chip-row">
                            <span class="dn-chip">
                                <i class="fa-solid fa-shop"></i>
                                Cửa hàng
                            </span>

                            @if (!empty($doanhNghiep->dia_chi))
                                <span class="dn-chip">
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $doanhNghiep->dia_chi }}
                                </span>
                            @endif
                        </div>

                        <h1 class="dn-title">{{ $doanhNghiep->ten_cua_hang }}</h1>

                        <p class="dn-desc">
                            {{ $doanhNghiep->mo_ta ?: 'Khám phá các sản phẩm nổi bật của cửa hàng với giao diện hiện đại, dễ xem và rõ giá hơn.' }}
                        </p>

                        <div class="dn-stats">
                            <div class="dn-stat">
                                <strong>{{ number_format($sanPhams->total(), 0, ',', '.') }}</strong>
                                <span>Sản phẩm</span>
                            </div>
                            <div class="dn-stat">
                                <strong>{{ number_format($sanPhams->count(), 0, ',', '.') }}</strong>
                                <span>Đang hiển thị</span>
                            </div>
                            <div class="dn-stat">
                                <strong>{{ number_format($sanPhams->lastPage(), 0, ',', '.') }}</strong>
                                <span>Trang</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="dn-toolbar">
                <div class="dn-toolbar-left">
                    <p class="dn-toolbar-subtitle">Danh sách sản phẩm</p>
                    <h2 class="dn-toolbar-title">Sản phẩm của cửa hàng</h2>
                </div>

                <div class="dn-toolbar-right">
                    <span class="dn-total-pill">
                        <i class="fa-solid fa-box-open"></i>
                        {{ number_format($sanPhams->total(), 0, ',', '.') }} sản phẩm
                    </span>
                </div>
            </div>

            <div class="sp-grid">
                @forelse ($sanPhams as $sp)
                    @php
                        $images = json_decode($sp->hinh_anh, true);
                        if (is_string($images)) {
                            $images = json_decode($images, true);
                        }

                        $image =
                            is_array($images) && isset($images[0])
                                ? asset('storage/app/public/' . $images[0])
                                : asset('public/uploads/noimage.png');

                        $giaGoc = (float) $sp->gia;
                        $giaMoi = isset($sp->gia_sau_khuyen_mai) ? (float) $sp->gia_sau_khuyen_mai : $giaGoc;
                    @endphp

                    <article class="sp-card">
                        <div class="sp-thumb">
                            <img src="{{ $image }}" alt="{{ $sp->ten_san_pham }}" class="sp-img">

                            @if ($sp->khuyenMaiHienTai)
                                <span class="sp-sale-badge">
                                    <i class="fa-solid fa-bolt"></i>
                                    Đang giảm
                                </span>
                            @endif

                            @if (($sp->trang_thai ?? '') === 'het_hang')
                                <span class="sp-stock sp-stock-out">Hết hàng</span>
                            @else
                                <span class="sp-stock sp-stock-in">Còn hàng</span>
                            @endif
                        </div>

                        <div class="sp-info">
                            <h3 class="sp-title">{{ $sp->ten_san_pham }}</h3>

                            <div class="sp-meta">
                                <span>
                                    <i class="fa-solid fa-fire"></i>
                                    Đã bán {{ number_format($sp->da_ban ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($sp->khuyenMaiHienTai)
                                <div class="sp-price-wrap">
                                    <span class="sp-old">{{ number_format($giaGoc, 0, ',', '.') }}₫</span>
                                    <span class="sp-new">{{ number_format($giaMoi, 0, ',', '.') }}₫</span>
                                </div>
                            @else
                                <div class="sp-price-wrap">
                                    <span class="sp-price">{{ number_format($giaGoc, 0, ',', '.') }}₫</span>
                                </div>
                            @endif

                            <a href="{{ route('sanpham.chitiet', ['id' => $sp->id, 'slug' => $sp->ten_san_pham_slug]) }}"
                                class="sp-btn">
                                <span>Xem chi tiết</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="dn-empty">
                        <div class="dn-empty-icon">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h3>Chưa có sản phẩm</h3>
                        <p>Doanh nghiệp này hiện chưa đăng sản phẩm nào.</p>
                    </div>
                @endforelse
            </div>

            <div class="dnorder-pagination-wrap">
                {{ $sanPhams->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
