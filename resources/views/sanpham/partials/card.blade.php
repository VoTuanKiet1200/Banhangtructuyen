<div class="product-card">
    <a href="{{ route('sanpham.chitiet', ['id' => $sp->id, 'slug' => $sp->ten_san_pham_slug]) }}" class="product-link">

        <div class="product-img">
            @php
                $firstImage = $sp->anh_dau_tien ?? 'img/no-image.png';
            @endphp

            <img src="{{ asset('public/storage/' . ltrim($firstImage, '/')) }}" alt="{{ $sp->ten_san_pham }}">
        </div>
        <div class="product-info">
            <h3>{{ $sp->ten_san_pham }}</h3>

            @if ($sp->gia_sau_khuyen_mai < $sp->gia)
                <p class="price">
                    <span class="old-price"
                        style="color:#6b7280;text-decoration:line-through;text-decoration-color:#9ca3af;font-size:14px;margin-right:6px;">
                        {{ number_format($sp->gia, 0, ',', '.') }}₫
                    </span>
                    <span class="new-price">
                        {{ number_format($sp->gia_sau_khuyen_mai, 0, ',', '.') }}₫
                    </span>
                </p>
            @else
                <p class="price">
                    {{ number_format($sp->gia, 0, ',', '.') }}₫
                </p>
            @endif

            <p class="soluong" style="{{ $sp->so_luong == 0 ? 'color:#a02929;font-weight:bold' : '' }}">
                Số lượng: {{ $sp->so_luong }}
            </p>

            <p class="daban">Đã bán: {{ $sp->da_ban }}</p>
            <p class="loai">Loại: {{ $sp->loaiSanPham->ten_loai ?? 'Không rõ loại' }}</p>
            <p class="doanhnghiep">Doanh nghiệp: {{ $sp->doanhNghiep->ten_cua_hang ?? 'Ẩn danh' }}</p>
        </div>

    </a>
</div>
