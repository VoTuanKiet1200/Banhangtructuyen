@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/sanphamds.css') }}">
@section('title', 'Danh sách sản phẩm')

@section('full')
    <div class="page-wrapper">
        <div class="product-list-container">


            <form action="{{ route('sanpham.index') }}" method="GET" class="search-barsp">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm sản phẩm..."
                    class="search-inputsp">

                @if (request('loai'))
                    <input type="hidden" name="loai" value="{{ request('loai') }}">
                @endif

                <button type="submit" class="search-btnsp"><i class="bi bi-search"></i></button>
            </form>


            @if ($loaiSanPhams->isNotEmpty())
                <div class="category-bar">

                    <a href="{{ route('sanpham.index') }}" class="category-item all {{ request('loai') ? '' : 'active' }}">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                        <span>Tất cả</span>
                    </a>

                    @php
                        $iconMap = [
                            'do-choi' => 'bi-controller',
                            'cong-nghe' => 'bi-cpu',
                            'thuc-pham' => 'bi-basket',
                            'thoi-trang' => 'bi-bag',
                            'lam-dep' => 'bi-heart',
                            'gia-dung' => 'bi-house',
                            'sach' => 'bi-book',
                            'phu-kien' => 'bi-smartwatch',
                            'do-gia-dung' => 'bi-house-gear',
                            'the-thao' => 'bi-bicycle',
                            'me-be' => 'bi-emoji-smile',
                            'noi-that' => 'bi-lamp',
                            'o-to-xe-may' => 'bi-car-front',
                            'thu-cung' => 'bi-house-heart',
                            'suc-khoe' => 'bi-heart-pulse',
                            'trang-suc' => 'bi-gem',
                        ];
                    @endphp

                    @foreach ($loaiSanPhams as $loai)
                        @php
                            $loaiParam = $loai->ten_loai_slug ?: $loai->id;

                            $isActive =
                                request('loai') == $loaiParam ||
                                (is_numeric(request('loai')) && (int) request('loai') === (int) $loai->id);

                            $icon = $iconMap[$loai->ten_loai_slug] ?? 'bi-tag';
                        @endphp

                        <a href="{{ route('sanpham.index', ['loai' => $loaiParam]) }}"
                            class="category-item {{ $isActive ? 'active' : '' }}">
                            <i class="bi {{ $icon }}"></i>
                            <span>{{ $loai->ten_loai }}</span>
                        </a>
                    @endforeach

                </div>
            @endif
            @if ($sanPhams->isEmpty())
                <p class="empty-text">Không tìm thấy sản phẩm nào phù hợp.</p>
            @else
                <div id="product-container" class="product-grid">
                    @foreach ($sanPhams as $sp)
                        @include('sanpham.partials.card', ['sp' => $sp])
                    @endforeach
                </div>

                <div id="loading" style="text-align:center; padding:20px; display:none;">
                    <img src="{{ asset('public/loading/loading.gif') }}" width="40">
                </div>

            @endif

        </div>
    </div>
    <script>
        let offsetSP = 20;
        let isLoadingSP = false;
        let stopLoadingSP = false;

        const keywordSP = @json(request('keyword'));
        const loaiSP = @json(request('loai'));

        const PAGE_SIZE_SP = 20;
        const MAX_PRODUCTS_IN_DOM = 80;

        async function loadMoreProducts() {
            if (isLoadingSP || stopLoadingSP) return;

            isLoadingSP = true;
            const loadingEl = document.getElementById('loading');
            const container = document.getElementById('product-container');
            loadingEl.innerHTML = 'Đang tải...';
            loadingEl.style.display = 'block';

            try {
                const params = new URLSearchParams({
                    offset: offsetSP,
                    keyword: keywordSP || '',
                    loai: loaiSP || ''
                });

                const res = await fetch("{{ route('sanpham.loadmore') }}?" + params.toString());
                if (!res.ok) throw new Error('Lỗi mạng: ' + res.status);

                const data = await res.json();

                if (data && data.success && data.count > 0) {
                    container.insertAdjacentHTML('beforeend', data.html);

                    offsetSP += (data.count ?? PAGE_SIZE_SP);
                    while (container.children.length > MAX_PRODUCTS_IN_DOM) {
                        container.removeChild(container.firstElementChild);
                    }
                    loadingEl.style.display = 'none';
                } else {
                    stopLoadingSP = true;
                    loadingEl.innerHTML = "<p style='color:#888; text-align:center; margin:12px 0;'>Hết sản phẩm</p>";
                    loadingEl.style.display = 'block';
                }
            } catch (err) {
                console.error(err);
                loadingEl.innerHTML =
                    "<p style='color:#d33; text-align:center; margin:12px 0;'>Có lỗi khi tải. Cuộn lại để thử lại.</p>";
                loadingEl.style.display = 'block';
            } finally {
                isLoadingSP = false;
            }
        }

        window.addEventListener('scroll', () => {
            if (stopLoadingSP || isLoadingSP) return;

            if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight - 300) {
                loadMoreProducts();
            }
        });
    </script>

    <script>
        console.log("LOAD-MORE URL:", "{{ route('sanpham.loadmore') }}");
    </script>


@endsection
