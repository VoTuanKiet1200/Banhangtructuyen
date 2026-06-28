@php
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;

$thongBaos = Auth::check()
    ? ThongBao::where('user_id', Auth::id())->orderByDesc('id')->take(15)->get()
    : collect();

$coThongBaoMoi = $thongBaos->where('da_doc', 0)->count() > 0;
@endphp

<div class="notification-container">
    <a class="notification-icon" onclick="toggleThongBao()">
        <i class="bi bi-bell-fill"></i>
        <span class="dot" id="notifyDot" style="{{ $coThongBaoMoi ? '' : 'display:none' }}"></span>
    </a>

    <div id="notification-box" class="notification-box">
        <h4>Thông báo</h4>

        @forelse($thongBaos as $tb)
            @if($tb->link)
                <a href="{{ $tb->link }}"
                   class="noti-item {{ $tb->da_doc ? '' : 'chua-doc' }}"
                   onclick="danhDauDaDoc({{ $tb->id }})">
                    <p class="linktb">{{ $tb->noi_dung }}</p>
                    <small>{{ $tb->created_at->diffForHumans() }}</small>
                </a>
            @else
                <div class="noti-item {{ $tb->da_doc ? '' : 'chua-doc' }}"
                     onclick="danhDauDaDoc({{ $tb->id }})">
                    <p>{{ $tb->noi_dung }}</p>
                    <small>{{ $tb->created_at->diffForHumans() }}</small>
                </div>
            @endif
        @empty
            <p class="empty">Không có thông báo nào.</p>
        @endforelse
    </div>
</div>