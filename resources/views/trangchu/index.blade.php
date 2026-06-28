@extends('layouts.app')

@section('title', 'Trang chủ')
<link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
<link rel="stylesheet" href="{{ asset('public/css/like.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/binhluan.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/chat.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/baiviet.css') }}">

@section('content')
    <div class="feed">
        @auth
            <div id="post-container">
                @foreach ($baiviets as $post)
                    @include('trangchu.partials.card', ['post' => $post])
                @endforeach
            </div>

            <div id="post-loading" style="text-align:center; padding:20px; display:none;">
                <img src="{{ asset('public/loading/loading.gif') }}" width="40">
            </div>
        @endauth
        @guest
            <div class="post-box">Vui lòng đăng nhập để xem bảng tin.</div>
        @endguest

    </div>
@endsection

<div id="commentOverlay" class="overlay" style="display:none;">
    <div class="overlay-content">

        <div id="comments-area">
            <div id="loading-spinner" class="loading-spinner">
                <div class="spinner"></div>
                <p>Đang tải bình luận...</p>
            </div>
        </div>

        @auth
            <form id="commentForm" class="binh_luan" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="post_id" id="commentPostId">
                <div id="previewImagebl" class="preview-box" style="display:none;">
                    <img src="" alt="Ảnh bình luận" class="preview-img">
                    <button type="button" id="removePreviewbl" title="Xóa ảnh">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>
                <div class="comment-input-area">
                    <label for="commentImage" class="add-image-btn" title="Thêm ảnh">
                        <i class="bi bi-image"></i>
                    </label>
                    <input type="file" id="commentImage" name="hinh_anh" accept="image/*" style="display:none;">
                    <textarea class="viet_bl" name="noi_dung" rows="1" placeholder="Viết bình luận..."></textarea>
                    <button type="submit" class="gui_bl"><i class="bi bi-send"></i></button>
                </div>
            </form>

        @endauth

    </div>
</div>
<script>
    document.addEventListener('click', function(e) {
        const item = e.target.closest('.image-item');
        if (!item) return;

        const postBox = item.closest('.post-box');
        if (!postBox) return;

        const postId = postBox.dataset.postId;
        const url = "{{ route('baiviet.chitiet', ':id') }}".replace(':id', postId);
        window.location.href = url;
    });
</script>

<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.comment-btn');
        if (!btn) return;

        const postId = btn.dataset.postId;
        if (!postId) return;

        const baseUrl = "{{ route('baiviet.chitiet', ':id') }}".replace(':id', postId);
        window.location.href = baseUrl;
    });
</script>

<script>
    document.addEventListener('click', function(e) {

        if (e.target.matches('.auto-play-video')) {
            const postBox = e.target.closest('.post-box');
            if (!postBox) return;

            const postId = postBox.dataset.postId;
            const video = e.target;
            const rect = video.getBoundingClientRect();
            const clickInControls = e.clientY > rect.bottom - 45;
            if (clickInControls) return;
            window.location.href = "{{ url('baiviet') }}/" + postId;
        }
    });
</script>

<script>
    let offset = 10;

    let isLoading = false;
    let stopLoading = false;

    const PAGE_SIZE = 10;
    const MAX_POSTS_IN_DOM = 40;

    async function loadMorePosts() {
        if (isLoading || stopLoading) return;

        isLoading = true;
        const loadingEl = document.getElementById('post-loading');
        const container = document.getElementById('post-container');

        loadingEl.style.display = 'block';

        try {
            const res = await fetch("{{ url('baiviet/load-more') }}?offset=" + offset);
            if (!res.ok) {
                throw new Error('Lỗi mạng: ' + res.status);
            }

            const data = await res.json();


            if (!data || data.count === 0) {
                stopLoading = true;
                loadingEl.innerHTML = "<p style='color:#888;'>Bạn đã xem hết bài viết</p>";
                return;
            }

            container.insertAdjacentHTML('beforeend', data.html);

            if (window.initAutoPlay) {
                window.initAutoPlay(container);
            }
            offset += (data.count ?? PAGE_SIZE);
            while (container.children.length > MAX_POSTS_IN_DOM) {
                container.removeChild(container.firstElementChild);
            }

        } catch (err) {
            console.error(err);


        } finally {

            if (!stopLoading) {
                loadingEl.style.display = 'none';
            }
            isLoading = false;
        }
    }


    window.addEventListener('scroll', () => {
        if (stopLoading || isLoading) return;

        const scrollPos = window.innerHeight + window.scrollY;
        const docHeight = document.documentElement.scrollHeight;


        if (scrollPos >= docHeight - 600) {
            loadMorePosts();
        }
    });
</script>

<script>
    function toggleContent(btn) {
        const p = btn.previousElementSibling;
        const full = p.getAttribute('data-full');

        if (!btn.dataset.expanded) {
            p.textContent = full;
            btn.textContent = 'Thu gọn';
            btn.dataset.expanded = 'true';
        } else {
            p.textContent = full.substring(0, 150) + '...';
            btn.textContent = 'Xem thêm';
            btn.removeAttribute('data-expanded');
        }
    }
</script>
<script>
    window.baseUrl = "{{ url('/') }}";
</script>
<script src="{{ asset('public/js/video-autoplay.js') }}"></script>
<script src="{{ asset('public/js/follow.js') }}"></script>
<script src="{{ asset('public/js/noidung.js') }}"></script>
