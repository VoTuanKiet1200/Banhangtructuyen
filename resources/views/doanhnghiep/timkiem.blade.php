@extends('layouts.app')

@section('title', 'Tìm kiếm doanh nghiệp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('public/css/dntimkiem.css') }}">
@endpush

@section('full')
    <div class="dn-search-tong">
        <div class="dn-search-page">
            <div class="dn-search-header">
                <div class="dn-search-heading">
                    <h1>Tìm kiếm doanh nghiệp</h1>
                    <p>Khám phá cửa hàng đang hoạt động trên hệ thống.</p>
                </div>

                <form action="{{ route('doanhnghiep.timkiem') }}" method="GET" class="dn-search-form">
                    <div class="dn-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}"
                            placeholder="Nhập tên doanh nghiệp, chủ shop hoặc địa chỉ...">
                    </div>
                    <button type="submit" class="dn-search-btn">Tìm kiếm</button>
                </form>

                @if (($keyword ?? '') !== '')
                    <div class="dn-search-keyword">
                        Kết quả cho: <strong>{{ $keyword }}</strong>
                    </div>
                @endif
            </div>

            @if ($doanhNghieps->count() > 0)
                <div class="dn-search-grid">
                    @foreach ($doanhNghieps as $shop)
                        <article class="dn-search-card">
                            <div class="dn-search-card-top">
                                <img src="{{ $shop->logo
                                    ? asset('storage/app/public/' . $shop->logo)
                                    : ($shop->user->anh_dai_dien
                                        ? asset('storage/app/public/' . $shop->user->anh_dai_dien)
                                        : asset('public/uploads/default.png')) }}"
                                    alt="{{ $shop->ten_cua_hang }}" class="dn-search-card-avatar">

                                <div class="dn-search-card-info">
                                    <h3 class="dn-search-card-name">{{ $shop->ten_cua_hang }}</h3>

                                    @if (!empty($shop->dia_chi))
                                        <p class="dn-search-card-address">
                                            <i class="bi bi-geo-alt"></i>
                                            <span>{{ $shop->dia_chi }}</span>
                                        </p>
                                    @endif

                                    @if (!empty($shop->mo_ta))
                                        <p class="dn-search-card-desc">
                                            {{ \Illuminate\Support\Str::limit($shop->mo_ta, 90) }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="dn-search-card-actions">
                                <a href="{{ route('doanhnghiep.show', ['id' => $shop->user_id, 'ten_cua_hang_slug' => $shop->ten_cua_hang_slug]) }}"
                                    class="dn-search-card-btn">
                                    Xem cửa hàng
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="dn-search-pagination">
                    {{ $doanhNghieps->links() }}
                </div>
            @else
                <div class="dn-search-empty">
                    <div class="dn-search-empty-icon">
                        <i class="bi bi-shop-window"></i>
                    </div>
                    <h3>Không tìm thấy doanh nghiệp nào</h3>
                    <p>Hãy thử lại với từ khóa khác ngắn hơn hoặc gần đúng hơn.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
