<div class="post-box" data-post-id="{{ $post->id }}">
    <div class="post-header">
        <a href="{{ route('doanhnghiep.show', [
            'id' => $post->user->id,
            'ten_cua_hang_slug' => Str::slug(optional($post->user->doanh_nghiep)->ten_cua_hang ?? 'doanh-nghiep'),
        ]) }}"
            style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">


            @php
                $shop = $post->user->doanh_nghiep;
            @endphp

            <img src="{{ $shop && $shop->logo
                ? asset('storage/app/public/' . $shop->logo)
                : ($post->user->anh_dai_dien
                    ? asset('storage/app/public/' . $post->user->anh_dai_dien)
                    : asset('public/uploads/default.png')) }}"
                class="avatar-bv" alt="{{ $shop->ten_cua_hang ?? ($post->user->name ?? $post->user->username) }}">

            <strong class="namech">{{ $shop->ten_cua_hang ?? ($post->user->name ?? $post->user->username) }}</strong>

        </a>
        @php
            $isFollowing = auth()->check()
                ? auth()->user()->following()->where('following_user_id', $post->user->id)->exists()
                : false;
        @endphp

        @if (auth()->check() && auth()->id() !== $post->user->id && $post->user->role === 'doanh_nghiep')
            <button class="follow-btn btn btn-sm {{ $isFollowing ? 'btn-secondary' : 'btn-primary' }}"
                data-id="{{ $post->user->id }}">
                {{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi' }}
            </button>
        @endif
        <span class="ngay-tao">{{ \Carbon\Carbon::parse($post->ngay_dang)->format('d/m/Y') }}</span>

        @if (Auth::id() === $post->user->id)
            <div class="xoa_bd">
                <form method="POST" action="{{ route('baiviet.destroy', $post->id) }}"
                    onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này không?')" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn_xoabd" type="submit"><i class="bi bi-trash-fill"></i></button>
                </form>
            </div>
        @endif
    </div>

    @php
        $short = Str::limit($post->noi_dung, 150);
    @endphp

    <p class="post-content" data-full='@json($post->noi_dung)' data-short='@json($short)'>
        {{ $short }}</p>

    @if (strlen($post->noi_dung) > 150)
        <span class="xem-them-btn" onclick="toggleContent(this)">Xem thêm</span>
    @endif
    @if ($post->sanPham)
        <p>
            @if ($post->sanPham->trang_thai === 'con_hang')
                <a class="product-link"
                    href="{{ route('sanpham.chitiet', [
                        'id' => $post->sanPham->id,
                        'slug' => Str::slug($post->sanPham->ten_san_pham),
                    ]) }}"
                    rel="noopener">
                    <i class="bi bi-box-seam"></i>
                    <span>Đi tới sản phẩm</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @else
                <span class="product-link product-disabled">
                    <i class="bi bi-box-seam"></i>
                    <span>Sản phẩm đã ngừng bán</span>
                </span>
            @endif
        </p>
    @endif

    @if ($post->hinh_anh)
        @php
            $images = $post->hinh_anh ?? [];
            $count = count($images);
            $displayCount = $count > 4 ? 4 : $count;
            $wrapperClass = 'image-gallery ';
            if ($count === 1) {
                $wrapperClass .= 'count-1';
            } elseif ($count === 2) {
                $wrapperClass .= 'count-2';
            } elseif ($count === 3) {
                $wrapperClass .= 'count-3';
            } elseif ($count === 4) {
                $wrapperClass .= 'count-4';
            } else {
                $wrapperClass .= 'count-5plus';
            }
        @endphp

        <div class="{{ $wrapperClass }}">
            @for ($i = 0; $i < $displayCount; $i++)
                <div class="image-item">
                    <img src="{{ asset('storage/app/public/' . $images[$i]) }}" alt="Ảnh bài viết">
                    @if ($i === 3 && $count > 4)
                        <div class="more-overlay">+{{ $count - 4 }}</div>
                    @endif
                </div>
            @endfor
        </div>
    @endif

    @if ($post->video)
        <div class="video-wrapper">
            <video class="auto-play-video" controls muted>
                <source src="{{ asset('storage/app/public/' . $post->video) }}" type="video/mp4">
            </video>
        </div>
    @endif


    <p class="luotxem">{{ $post->luot_xem }} lượt xem</p>

    @include('luotthich.reaction', ['post' => $post])

</div>
