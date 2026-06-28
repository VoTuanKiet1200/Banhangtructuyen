@php
    $meId = auth()->id();
    $daThich = $meId ? $post->luotThich->contains('user_id', $meId) : false;
    $tongLike = $post->like_count ?? 0;
    $iconLike = '<img src="' . asset('public/uploads/icons/love.png') . '" alt="Thích" class="icon-cx">';
@endphp

<div class="reaction-summary" {{ $tongLike == 0 ? 'style=display:none;' : '' }}>
    <span class="reaction-icon">{!! $iconLike !!}</span>
    <span class="reaction-count">{{ $tongLike }}</span>
</div>

<div class="post-actions">
    <div class="reaction-box">
        <button type="button" class="like-btn {{ $daThich ? 'liked' : '' }}" data-liked="{{ $daThich ? 1 : 0 }}"
            data-post-id="{{ $post->id }}" data-like-url="{{ route('like', $post->id) }}"
            data-unlike-url="{{ route('unlike', $post->id) }}">

            {!! $daThich ? $iconLike . ' Đã thích' : '<i class="bi bi-heart-fill"></i> Thích' !!}
        </button>
    </div>

    <button type="button" class="comment-btn" data-post-id="{{ $post->id }}">
        <i class="bi bi-chat"></i> Bình luận
    </button>
</div>
<script>
    document.addEventListener("click", async function(e) {

        const btn = e.target.closest(".like-btn");
        if (!btn) return;

        if (btn.dataset.loading === "1") return;
        btn.dataset.loading = "1";
        btn.disabled = true;

        try {
            const postBox = btn.closest(".post-box");
            const summary = postBox.querySelector(".reaction-summary");
            const countEl = summary?.querySelector(".reaction-count");

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            const isLiked = btn.dataset.liked === "1";
            const url = isLiked ? btn.dataset.unlikeUrl : btn.dataset.likeUrl;

            const res = await fetch(url, {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrf,
                },
            });

            const result = await res.json();
            if (!result.success) return;

            const likedNow = !!result.liked;
            const tong = Number(result.tong || 0);

            const iconLike = "<img src='{{ asset('public/uploads/icons/love.png') }}' class='icon-cx'>";
            btn.dataset.liked = likedNow ? "1" : "0";
            btn.classList.toggle("liked", likedNow);
            btn.innerHTML = likedNow ?
                iconLike + " Đã thích" :
                '<i class="bi bi-heart-fill"></i> Thích';
            if (tong > 0) {
                summary.style.display = "";
                countEl.textContent = tong;
            } else {
                summary.style.display = "none";
            }

        } catch (err) {
            console.error(err);
        } finally {
            btn.dataset.loading = "0";
            btn.disabled = false;
        }

    });
</script>
