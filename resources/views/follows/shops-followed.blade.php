@extends('user.dashboard')
<link rel="stylesheet" href="{{ asset('public/css/dsfollow.css') }}">

@section('main')
    <div class="dsfollow-page">
        <div class="dsfollow-container">
            <div class="dsfollow-header">
                <div>
                    <h2 class="dsfollow-title">Cửa hàng đã follow</h2>
                    <p class="dsfollow-subtitle">
                        Danh sách những cửa hàng bạn đang theo dõi
                    </p>
                </div>

                @if ($shops->count() > 0)
                    <div class="dsfollow-count">
                        {{ $shops->total() }} cửa hàng
                    </div>
                @endif
            </div>

            @if ($shops->count() > 0)
                <div class="dsfollow-list">
                    @foreach ($shops as $shop)
                        <a href="{{ route('doanhnghiep.show', [
                            'id' => $shop->following_user_id,
                            'ten_cua_hang_slug' => $shop->ten_cua_hang_slug,
                        ]) }}"
                            class="dsfollow-card">

                            <div class="dsfollow-avatar-wrap">
                                @if ($shop->logo)
                                    <img src="{{ asset('public/storage/' . $shop->logo) }}" alt="{{ $shop->ten_cua_hang }}"
                                        class="dsfollow-avatar">
                                @elseif($shop->anh_dai_dien)
                                    <img src="{{ asset('public/storage/' . $shop->anh_dai_dien) }}"
                                        alt="{{ $shop->ten_cua_hang }}" class="dsfollow-avatar">
                                @else
                                    <div class="dsfollow-avatar dsfollow-avatar-text">
                                        {{ strtoupper(mb_substr($shop->ten_cua_hang, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="dsfollow-info">
                                <h5 class="dsfollow-shop-name">{{ $shop->ten_cua_hang }}</h5>
                                <p class="dsfollow-shop-desc">Xem trang cửa hàng</p>
                            </div>

                            <div class="dsfollow-arrow">
                                →
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="dsfollow-pagination">
                    {{ $shops->links() }}
                </div>
            @else
                <div class="dsfollow-empty">
                    <div class="dsfollow-empty-icon">♡</div>
                    <h4>Bạn chưa follow cửa hàng nào</h4>
                    <p>Hãy khám phá và theo dõi những cửa hàng bạn yêu thích nhé.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
