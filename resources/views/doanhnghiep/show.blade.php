@extends('layouts.app')

@section('title', 'Trang cá nhân - ' . ($user->name ?? $user->username))

@section('full')

    <link rel="stylesheet" href="{{ asset('public/css/profile.css') }}">

    <link rel="stylesheet" href="{{ asset('public/css/binhluan.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/like.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/baiviet.css') }}">

    <div class="profile-top-section">

        <div class="cover-photo">
            @php
                $shop = $user->doanh_nghiep ?? null;
            @endphp

            @if ($shop)
                <div class="profile-top-section">
                    <div class="cover-photo">

                        <img src="{{ $shop->anh_bia ? asset('storage/app/public/' . $shop->anh_bia) : asset('images/default-cover.jpg') }}"
                            alt="Ảnh bìa cửa hàng">

                        @if (Auth::id() === $shop->user_id)
                            <form method="POST" action="{{ route('doanhnghiep.updateCover', $shop->id) }}"
                                enctype="multipart/form-data" class="update-cover-form">
                                @csrf

                                <label for="anh_bia_input" class="btn-change-cover">
                                    <i class="bi bi-camera"></i> Đổi ảnh bìa
                                </label>

                                <input type="file" id="anh_bia_input" name="anh_bia" accept="image/*"
                                    onchange="this.form.submit()" hidden>
                            </form>
                        @endif

                    </div>
                </div>
            @endif

        </div>

        @php

            $shop = $user->doanh_nghiep;

            $displayName = $shop->ten_cua_hang ?? ($user->name ?? $user->username);

            $displayAvatar =
                $shop && $shop->logo
                    ? asset('storage/app/public/' . $shop->logo)
                    : ($user->anh_dai_dien
                        ? asset('storage/app/public/' . $user->anh_dai_dien)
                        : asset('public/uploads/default.png'));
        @endphp

        <div class="profile-header">
            <div class="avatar-wrapper">
                <img src="{{ $displayAvatar }}" alt="{{ $displayName }}" class="avatar">


                @if (Auth::check() && Auth::id() === $user->id)
                    <form method="POST" action="{{ route('doanhnghiep.updateLogo', $shop->id) }}"
                        enctype="multipart/form-data">
                        @csrf

                        <label for="logo_input" class="btn-change-avatar">
                            <i class="bi bi-camera"></i>
                        </label>

                        <input type="file" id="logo_input" name="logo" accept="image/*" onchange="this.form.submit()"
                            hidden>
                    </form>
                @endif
            </div>

            <div class="profile-info">
                <h2>{{ $displayName }}</h2>

                <div class="profile-info-actions">
                    <p class="follower-text">
                        <strong id="follower-count">
                            {{ $user->followers()->count() }}
                        </strong> người theo dõi
                    </p>

                    @auth
                        @if (auth()->id() !== $user->id)
                            @php
                                $isFollowing = auth()
                                    ->user()
                                    ->following()
                                    ->where('following_user_id', $user->id)
                                    ->exists();
                            @endphp

                            <button class="follow-btn btn btn-sm {{ $isFollowing ? 'btn-secondary' : 'btn-primary' }}"
                                data-id="{{ $user->id }}">
                                {{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi' }}
                            </button>
                        @endif
                    @endauth

                    @if ($shop)
                        <a class="shop-link-profile"
                            href="{{ route('doanhnghiep.sanpham.sanphamcuadn', [
                                'id' => $shop->id,
                                'ten_cua_hang_slug' => $shop->ten_cua_hang_slug,
                            ]) }}">
                            Sản phẩm
                        </a>
                    @endif
                </div>
            </div>
        </div>


    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-container-tong">
        <div class="profile-left">
            <div class="left-box">
                <div class="user-details">
                    <div class="section-header">
                        <h3>Giới thiệu</h3>
                    </div>

                    <ul class="user-info-list">
                        <li><i class="bi bi-envelope"></i> <span>{{ $user->email }}</span></li>
                        <li><i class="bi bi-telephone"></i> <span>{{ $user->so_dien_thoai ?? 'Chưa cập nhật' }}</span></li>
                        <li><i class="bi bi-geo-alt"></i> <span>{{ $user->dia_chi ?? 'Chưa cập nhật' }}</span></li>
                        <li><i class="bi bi-calendar-date"></i>
                            <span>
                                {{ optional($user->ngay_sinh ? \Carbon\Carbon::parse($user->ngay_sinh) : null)?->format('d/m/Y') ?? 'Chưa cập nhật' }}
                            </span>
                        </li>
                        <li><i class="bi bi-clock-history"></i>
                            <span>Tham gia từ {{ $user->created_at?->format('d/m/Y') ?? 'Không rõ' }}</span>
                        </li>
                    </ul>

                    @if (Auth::check() && Auth::id() === $user->id)
                        <a class="update-profile" href="{{ route('doanhnghiep.thongtin') }}">
                            Chỉnh sửa thông tin
                        </a>
                    @endif
                </div>

            </div>


        </div>


        <div class="profile-container">
            <div class="user-posts">
                <h3>Bài viết của {{ $user->name ?? $user->username }}</h3>
                @forelse($baiviets as $post)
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
                                    class="avatar-bv"
                                    alt="{{ $shop->ten_cua_hang ?? ($post->user->name ?? $post->user->username) }}">

                                <strong>{{ $shop->ten_cua_hang ?? ($post->user->name ?? $post->user->username) }}</strong>
                            </a>

                            <span class="ngay-tao">
                                {{ \Carbon\Carbon::parse($post->ngay_dang ?? $post->created_at)->format('d/m/Y') }}
                            </span>

                            @if (Auth::id() === $post->user->id)
                                <div class="xoa_bd">
                                    <form method="POST" action="{{ route('baiviet.destroy', $post->id) }}"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này không?')"
                                        style="display:inline;">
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

                        <p class="post-content" data-full='@json($post->noi_dung)'
                            data-short='@json($short)'>
                            {{ $short }}
                        </p>

                        @if (strlen($post->noi_dung) > 150)
                            <span class="xem-them-btn" onclick="toggleContent(this)">Xem thêm</span>
                        @endif

                        @if ($post->sanPham)
                            <p>
                                @if ($post->sanPham->trang_thai !== 'an')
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

                        @if (!empty($post->hinh_anh))
                            @php

                                $images = is_array($post->hinh_anh)
                                    ? $post->hinh_anh
                                    : json_decode($post->hinh_anh, true);
                                $images = $images ?? [];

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

                            @if ($count > 0)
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
                        @endif

                        @if (!empty($post->video))
                            <div class="video-wrapper">
                                <video class="auto-play-video" controls muted>
                                    <source src="{{ asset('storage/app/public/' . $post->video) }}" type="video/mp4">
                                </video>
                            </div>
                        @endif

                        <p class="luotxem">{{ $post->luot_xem }} lượt xem</p>

                        @include('luotthich.reaction', ['post' => $post])

                    </div>
                @empty
                    <p>Người dùng này chưa có bài viết nào.</p>
                @endforelse

            </div>

        </div>
    </div>


@endsection
<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.comment-btn');
        if (btn) {
            const postId = btn.dataset.postId;
            if (!postId) return;

            const url = "{{ route('baiviet.chitiet', ':id') }}".replace(':id', postId);
            window.location.href = url;
            return;
        }

        const imageItem = e.target.closest('.image-item');
        if (imageItem) {
            const postBox = imageItem.closest('.post-box');
            if (!postBox) return;

            const postId = postBox.dataset.postId;
            if (!postId) return;

            const url = "{{ route('baiviet.chitiet', ':id') }}".replace(':id', postId);
            window.location.href = url;
            return;
        }
    });
</script>
<script>
    window.baseUrl = "{{ url('/') }}";
</script>
<script src="{{ asset('public/js/follow.js') }}"></script>
<script src="{{ asset('public/js/noidung.js') }}"></script>
<script src="{{ asset('public/js/video-autoplay.js') }}"></script>
