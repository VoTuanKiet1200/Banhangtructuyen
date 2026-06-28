@php
    use Illuminate\Support\Facades\Auth;
    use App\Models\GioHang;

    $gioHangMini = collect();

    if (Auth::check()) {
        GioHang::where('user_id', Auth::id())
            ->where(function ($q) {
                $q->whereDoesntHave('sanPham')->orWhereHas('sanPham', function ($sp) {
                    $sp->where('trang_thai', 'an');
                });
            })
            ->delete();

        $gioHangMini = GioHang::where('user_id', Auth::id())
            ->with('sanPham')
            ->whereHas('sanPham', function ($q) {
                $q->where('trang_thai', '!=', 'an');
            })
            ->latest('updated_at')
            ->get();
    }

    $tongSoLuongGioHang = $gioHangMini->sum('so_luong');
@endphp
<div class="cart-container">
    <div class="cart-icon" id="cartIcon" onclick="toggleCart()">
        <i class="bi bi-cart3"></i>
        <span class="dot" id="cartDotgh">{{ $tongSoLuongGioHang ?? 0 }}</span>
    </div>

    <div id="cart-box" class="cart-box">
        <h4>Giỏ hàng</h4>
        <div id="cartStockAlert" class="cart-stock-alert" style="display:none;"></div>
        <div class="cart-select-all" onclick="event.stopPropagation()">
            <input type="checkbox" id="cartSelectAll">
            <label for="cartSelectAll">Chọn tất cả</label>
        </div>

        @forelse($gioHangMini as $item)
            <div class="cart-item"
                onclick="goToProduct('{{ route('sanpham.chitiet', ['id' => $item->sanPham->id, 'slug' => $item->sanPham->ten_san_pham_slug]) }}')">

                <div class="cart-check" onclick="event.stopPropagation()">
                    @php
                        $km = $item->sanPham->khuyenMaiHienTai()->first();
                        $giaTinh = $km ? $item->sanPham->gia_sau_khuyen_mai : $item->sanPham->gia;
                    @endphp

                    <input type="checkbox" class="cart-select" value="{{ $item->id }}"
                        data-unit="{{ $giaTinh }}" data-qty="{{ $item->so_luong }}">
                </div>

                <img src="{{ asset('public/storage/' . $item->sanPham->anh_dau_tien) }}" alt="Ảnh sản phẩm">

                <div class="cart-info">
                    <p>{{ $item->sanPham->ten_san_pham }}</p>

                    <div class="quantity-control" data-id="{{ $item->id }}"
                        data-max="{{ $item->sanPham->so_luong }}" onclick="event.stopPropagation()">
                        <form action="{{ route('giohang.giam', $item->id) }}" method="POST" class="inline-form"
                            onsubmit="return updateQuantity(event, this)">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="qty-btn">−</button>
                        </form>

                        <span class="qty">{{ $item->so_luong }}</span>

                        <form action="{{ route('giohang.tang', $item->id) }}" method="POST" class="inline-form"
                            onsubmit="return updateQuantity(event, this)">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="qty-btn">+</button>
                        </form>
                    </div>

                    <small class="item-total">
                        {{ number_format($giaTinh * $item->so_luong, 0, ',', '.') }}₫
                        @if ($km)
                            <span class="km-badge">Khuyến mãi</span>
                        @endif
                    </small>
                </div>

                <form action="{{ route('giohang.xoa', $item->id) }}" method="POST" class="cart-delete-form"
                    onsubmit="event.stopPropagation(); return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng không?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-cart-delete" title="Xóa" onclick="event.stopPropagation();">
                        <i class="bi bi-x"></i>
                    </button>
                </form>
            </div>
        @empty
            <div class="cart-empty">
                <i class="bi bi-cart-x cart-empty-icon"></i>
                <p class="empty">Giỏ hàng trống.</p>
            </div>
        @endforelse

        <div class="cart-footer" onclick="event.stopPropagation()">
            <div class="selected-summary">
                <span class="selected-dachon">Đã chọn: <b id="selectedCount">0</b></span> |
                <span class="selected-tong">Tổng: <b id="selectedTotal">0₫</b></span>
            </div>

            <div class="checkout-alert" id="checkoutAlert" style="display:none;">
                Vui lòng chọn sản phẩm muốn xem.
            </div>

            <form id="checkoutSelectedForm" method="POST" action="{{ route('donhang.thanhtoanGioHang') }}">
                @csrf
                <div id="selectedInputs"></div>
                <button type="submit" id="btnCheckoutSelected" class="btn-checkout-nv" disabled>
                    <i class="bi bi-cart-check"></i> Mua sản phẩm
                </button>
            </form>
        </div>
    </div>
</div>
