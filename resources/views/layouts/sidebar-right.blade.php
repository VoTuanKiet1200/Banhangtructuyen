<aside class="sidebar-right" id="sidebarRight" data-aos="fade-left">
    <ul>
        <div class="followed-shops-box">
            <div class="followed-shops-title">Cửa hàng đã theo dõi</div>

            @forelse ($shopsFollowed ?? [] as $shop)
                <a href="{{ route('doanhnghiep.show', ['id' => $shop->user_id, 'ten_cua_hang_slug' => $shop->ten_cua_hang_slug]) }}"
                    class="followed-shop-link">
                    <img src="{{ $shop->logo ? asset('storage/app/public/' . $shop->logo) : asset('public/uploads/default.png') }}"
                        alt="{{ $shop->ten_cua_hang }}" class="followed-shop-avatar">
                    <p class="followed-shop-name">{{ $shop->ten_cua_hang }}</p>
                </a>

            @empty
                <div class="followed-shops-empty">Bạn chưa theo dõi cửa hàng nào</div>
            @endforelse
        </div>

    </ul>
</aside>
