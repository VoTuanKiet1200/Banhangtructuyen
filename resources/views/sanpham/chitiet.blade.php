@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/sanphamct.css') }}">

@section('title', $sanPham->ten_san_pham)

@section('full')
    <div class="product-detail-container">
        <a href="{{ route('sanpham.index') }}" class="btn-back-product">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
        <div class="product-detail">
            @php $images = json_decode($sanPham->hinh_anh, true) ?: []; @endphp
            <div class="image-slider" id="product-{{ $sanPham->id }}">
                <button class="prev-btn"><i class="bi bi-caret-left-fill"></i></button>
                <img id="mainImage" src="{{ asset('public/storage/' . ($images[0] ?? 'default.png')) }}" alt="Ảnh sản phẩm">
                <button class="next-btn"><i class="bi bi-caret-right-fill"></i></button>
                <div class="cham-bar" id="dotBar">
                    @foreach ($images as $index => $img)
                        <span class="cham {{ $index === 0 ? 'active' : '' }}"
                            onclick="setImage({{ $index }})"></span>
                    @endforeach
                </div>
            </div>
            <div class="product-info">
                <div class="product-info-if">
                    @php
                        $avgRating = round($sanPham->danhGia->avg('so_sao'), 1);
                    @endphp

                    @if ($sanPham->danhGia->count() > 0)
                        <p class="rating-if">
                            <span>({{ $sanPham->danhGia->count() }})</span>
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $avgRating ? 'bi-star-fill text-warning' : 'bi-star' }}"></i>
                            @endfor

                        </p>
                    @else
                        <p class="rating-no-if">Chưa có đánh giá</p>
                    @endif


                    <h2>{{ $sanPham->ten_san_pham }}</h2>

                    @if ($sanPham->khuyenMaiHienTai)
                        <p class="price">
                            <span class="old-price" style="text-decoration: line-through; color: #888;">
                                {{ number_format($sanPham->gia, 0, ',', '.') }}₫
                            </span>
                            <span class="new-price" style="color: #e53935; font-weight: bold; margin-left: 8px;">
                                {{ number_format($sanPham->gia_sau_khuyen_mai, 0, ',', '.') }}₫
                            </span>
                            <small class="discount" style="color: #2e7d32; font-size: 0.9rem; margin-left: 4px;">
                                -{{ $sanPham->khuyenMaiHienTai->muc_giam }}%
                            </small>
                        </p>
                    @else
                        <p class="price">
                            {{ number_format($sanPham->gia, 0, ',', '.') }}₫
                        </p>
                    @endif


                    <p><strong>Số lượng:</strong> {{ $sanPham->so_luong }}</p>
                    <p><strong>Đã bán:</strong> {{ $sanPham->da_ban ?? 0 }}</p>


                    <div class="quantity-control-sp" id="quantityControl-sp" data-max="{{ $sanPham->so_luong }}">
                        <button type="button" class="btn-qty-sp decrease">−</button>

                        <input type="number" class="qty-sp qty-input-sp" id="qtyValue-sp" value="1" min="1"
                            max="{{ $sanPham->so_luong }}" inputmode="numeric" pattern="[0-9]*" />

                        <button type="button" class="btn-qty-sp increase">+</button>
                    </div>

                    <div class="action-buttons">
                        @csrf
                        @if ($sanPham->so_luong > 0)
                            <button type="button" class="btn btn-cart" onclick="themVaoGioHang({{ $sanPham->id }})">
                                <i class="bi bi-cart"></i>
                            </button>
                            <button type="button" class="btn btn-buy" onclick="muaNgay({{ $sanPham->id }})">
                                Mua ngay
                            </button>
                        @else
                            <button type="button" class="btn btn-out" disabled
                                style="background-color: gray; cursor: not-allowed;">
                                Hết hàng
                            </button>
                        @endif

                    </div>
                </div>
            </div>


            @if (isset($goiY) && $goiY->count() > 0)
                <div class="related-products">
                    <div class="mo-ta-container">
                        <div class="mo-ta-title" id="toggleMoTa">
                            <strong>Mô tả sản phẩm</strong>
                            <span class="toggle-icon" id="toggleIcon">
                                <i class="bi bi-caret-down-fill"></i>
                            </span>
                        </div>


                        <div class="mo-ta-noidung" id="moTaContent">
                            {!! nl2br(e($sanPham->mo_ta)) !!}
                        </div>
                    </div>
                    <div class="doanhnghiep-info">
                        <a
                            href="{{ route('doanhnghiep.sanpham.sanphamcuadn', [
                                'id' => $sanPham->doanhNghiep->id,
                                'ten_cua_hang_slug' => $sanPham->doanhNghiep->ten_cua_hang_slug,
                            ]) }}">

                            @if (!empty($sanPham->doanhNghiep->logo))
                                <img class="logodoanhnghiep"
                                    src="{{ asset('storage/app/public/' . $sanPham->doanhNghiep->logo) }}"
                                    alt="Logo doanh nghiệp">
                            @else
                                <img class="logodoanhnghiep" src="{{ asset('public/uploads/default.png') }}"
                                    alt="Logo mặc định">
                            @endif

                            <p style="margin: 0;">
                                {{ $sanPham->doanhNghiep->ten_cua_hang ?? 'Ẩn danh' }}
                            </p>
                        </a>

                    </div>
                    <h3>Các sản phẩm khác</h3>
                    <div class="related-grid">
                        @foreach ($goiY as $sp)
                            @php
                                $imgs = json_decode($sp->hinh_anh, true);
                                $img = $imgs[0] ?? 'default.png';
                            @endphp
                            <a href="{{ route('sanpham.chitiet', ['id' => $sp->id, 'slug' => $sp->ten_san_pham_slug]) }}"
                                class="related-card">
                                <img src="{{ asset('public/storage/' . $img) }}" alt="{{ $sp->ten_san_pham }}">
                                <div class="related-info">
                                    <p class="ten">{{ $sp->ten_san_pham }}</p>

                                    @if ($sp->khuyenMaiHienTai)
                                        <p class="gia">
                                            <span class="old-gia" style="text-decoration: line-through; color: #888;">
                                                {{ number_format($sp->gia, 0, ',', '.') }}₫
                                            </span>
                                            <span class="new-gia"
                                                style="color: #e53935; font-weight: bold; margin-left: 8px;">
                                                {{ number_format($sp->gia_sau_khuyen_mai, 0, ',', '.') }}₫
                                            </span>
                                            <span class="discount"
                                                style="color: #2e7d32; font-size: 0.9em; margin-left: 4px;">
                                                -{{ $sp->khuyenMaiHienTai->muc_giam }}%
                                            </span>
                                        </p>
                                    @else
                                        <p class="gia">
                                            {{ number_format($sp->gia, 0, ',', '.') }}₫
                                        </p>
                                    @endif

                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="review-section">
                <h3>Đánh giá sản phẩm</h3>
                @php
                    $tongDanhGia = $sanPham->danhGia->count();
                    $trungBinhSao = $tongDanhGia > 0 ? round($sanPham->danhGia->avg('so_sao'), 1) : 0;
                    $demSao = [
                        5 => $sanPham->danhGia->where('so_sao', 5)->count(),
                        4 => $sanPham->danhGia->where('so_sao', 4)->count(),
                        3 => $sanPham->danhGia->where('so_sao', 3)->count(),
                        2 => $sanPham->danhGia->where('so_sao', 2)->count(),
                        1 => $sanPham->danhGia->where('so_sao', 1)->count(),
                    ];
                @endphp

                <div class="rating-summary">
                    <div class="rating-left">
                        <h1>{{ number_format($trungBinhSao, 1) }}</h1>
                        <div class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $trungBinhSao ? 'bi-star-fill text-warning' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <p>{{ $tongDanhGia }} đánh giá</p>
                    </div>
                    <div class="rating-bars">
                        @foreach ([5, 4, 3, 2, 1] as $sao)
                            @php
                                $phanTram = $tongDanhGia > 0 ? ($demSao[$sao] / $tongDanhGia) * 100 : 0;
                            @endphp
                            <div class="bar-row">
                                <span style="  color: #f1be32;">{{ $sao }} <i
                                        class="bi bi-star-fill text-warning"></i></span>
                                <div class="bar">
                                    <div class="fill" style="width: {{ $phanTram }}%;"></div>
                                </div>
                                <span>{{ $demSao[$sao] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="review-list">
                    @forelse($sanPham->danhGia as $dg)
                        <div class="review-item">
                            <div class="review-header">
                                <img class="avatar_danhgia"
                                    src="{{ $dg->user->anh_dai_dien
                                        ? asset('storage/app/public/' . $dg->user->anh_dai_dien)
                                        : asset('public/uploads/default.png') }}"
                                    alt="Ảnh bìa">
                                <strong>{{ $dg->user->name ?? 'Người dùng ẩn danh' }}</strong>
                                <div class="stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $dg->so_sao ? 'filled' : '' }}"><i
                                                class="bi bi-star-fill"></i></span>
                                    @endfor
                                </div>
                                <small>{{ $dg->created_at->format('d/m/Y') }}</small>
                                @if (Auth::check() && (Auth::id() === $dg->user_id || Auth::user()->role === 'admin'))
                                    <form action="{{ route('danhgia.destroy', $dg->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-review"
                                            onclick="return confirm('Bạn có chắc muốn xóa đánh giá này không?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <p class="review-content">{{ $dg->noi_dung }}</p>
                            @if ($dg->hinh_anh)
                                <div class="review-image">
                                    <img src="{{ asset('public/storage/' . $dg->hinh_anh) }}" alt="Ảnh đánh giá"
                                        class="review-photo">
                                </div>
                            @endif
                            @if ($dg->traLoi)
                                <div class="review-reply">
                                    <div class="review-reply-header">
                                        <img class="avatar_reply"
                                            src="{{ optional(optional($dg->traLoi)->user)->anh_dai_dien
                                                ? asset('storage/app/public/' . $sanPham->doanhNghiep->logo)
                                                : asset('public/uploads/default.png') }}"
                                            alt="Ảnh doanh nghiệp">

                                        <div class="reply-info">
                                            <strong>
                                                {{ optional($sanPham->doanhNghiep)->ten_cua_hang ?? (optional($dg->traLoi->user)->name ?? 'Doanh nghiệp') }}
                                            </strong>
                                            <span class="reply-badge">Phản hồi của doanh nghiệp</span>
                                            <small>{{ $dg->traLoi->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                    </div>

                                    <p class="reply-content">{{ $dg->traLoi->noi_dung }}</p>
                                </div>
                            @endif

                        </div>

                    @empty
                        <p class="no-review">Chưa có đánh giá nào cho sản phẩm này.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
    <script>
        document.querySelectorAll('.mo-ta-title').forEach(title => {
            const icon = title.querySelector('.toggle-icon');
            const content = title.nextElementSibling;
            let isOpen = false;

            title.addEventListener('click', () => {
                isOpen = !isOpen;
                if (isOpen) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    icon.innerHTML = '<i class="bi bi-caret-up-fill"></i>';
                } else {
                    content.style.maxHeight = "0px";
                    icon.innerHTML = '<i class="bi bi-caret-down-fill"></i>';
                }

            });
        });
    </script>

    <script>
        function kiemTraSoLuongTonKho() {
            const input = document.getElementById("qtyValue-sp");
            const quantityControl = document.getElementById("quantityControl-sp");

            let quantity = parseInt(input?.value || "1", 10);
            const maxQuantity = parseInt(quantityControl?.dataset.max || "0", 10);

            if (Number.isNaN(quantity) || quantity < 1) {
                input.value = 1;
                return 1;
            }

            if (quantity > maxQuantity) {
                alert(`Số lượng vượt quá tồn kho. Hiện chỉ còn ${maxQuantity} sản phẩm.`);
                input.value = maxQuantity;
                return false;
            }

            return quantity;
        }

        function themVaoGioHang(sanPhamId) {
            const quantity = kiemTraSoLuongTonKho();

            if (quantity === false) {
                return;
            }

            fetch("{{ route('giohang.them') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        san_pham_id: sanPhamId,
                        so_luong: quantity
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        hienHieuUngBay(sanPhamId);
                        capNhatMiniGioHang();
                        hienDotGioHang(parseInt(document.getElementById("cartDotgh")?.textContent || "0") + quantity);
                    } else if (data.error) {
                        alert(data.error);
                    }
                })
                .catch(err => console.error(err));
        }


        function hienHieuUngBay(sanPhamId) {
            const productImg = document.querySelector(`#product-${sanPhamId} img`);
            const cartIcon = document.getElementById("cartIcon");
            if (!productImg || !cartIcon) return;

            const flyingImg = productImg.cloneNode(true);
            flyingImg.style.position = "fixed";
            flyingImg.style.zIndex = 9999;
            flyingImg.style.width = productImg.offsetWidth + "px";
            flyingImg.style.height = productImg.offsetHeight + "px";
            flyingImg.style.left = productImg.getBoundingClientRect().left + "px";
            flyingImg.style.top = productImg.getBoundingClientRect().top + "px";
            flyingImg.style.transition = "all 0.8s ease-in-out";
            flyingImg.style.borderRadius = "10px";
            flyingImg.style.opacity = "1";

            document.body.appendChild(flyingImg);

            const cartRect = cartIcon.getBoundingClientRect();

            setTimeout(() => {
                flyingImg.style.left = cartRect.left + "px";
                flyingImg.style.top = cartRect.top + "px";
                flyingImg.style.width = "25px";
                flyingImg.style.height = "25px";
                flyingImg.style.opacity = "0.3";
            }, 10);

            flyingImg.addEventListener("transitionend", () => {
                flyingImg.remove();


                cartIcon.classList.add("shake", "glow");
                setTimeout(() => {
                    cartIcon.classList.remove("shake", "glow");
                }, 800);
            });
        }


        function capNhatMiniGioHang() {
            fetch("{{ route('giohang.index') }}", {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(res => res.text())
                .then(html => {

                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, "text/html");
                    const newCartBox = doc.querySelector("#cart-box");
                    const currentCartBox = document.querySelector("#cart-box");
                    if (newCartBox && currentCartBox) {
                        currentCartBox.innerHTML = newCartBox.innerHTML;
                    }
                })
                .catch(err => console.error("Lỗi cập nhật giỏ hàng:", err));
        }
    </script>


    <script>
        function muaNgay(id) {
            const quantity = kiemTraSoLuongTonKho();

            if (quantity === false) {
                return;
            }

            window.location.href = "{{ url('/donhang/muangay') }}/" + id + "?so_luong=" + quantity;
        }
    </script>
    <script>
        const images = @json($images ?? []);
        let currentIndex = 0;
        const mainImage = document.getElementById('mainImage');
        const dots = document.querySelectorAll('#dotBar .cham');

        function updateImage() {
            if (images.length === 0) return;
            mainImage.src = "{{ asset('public/storage') }}/" + images[currentIndex];
            dots.forEach((dot, i) => dot.classList.toggle('active', i === currentIndex));
        }

        document.querySelector('.prev-btn').addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateImage();
        });

        document.querySelector('.next-btn').addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % images.length;
            updateImage();
        });

        function setImage(index) {
            currentIndex = index;
            updateImage();
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const quantityControl = document.getElementById("quantityControl-sp");
            if (!quantityControl) return;

            const input = document.getElementById("qtyValue-sp");
            const decreaseBtn = quantityControl.querySelector(".btn-qty-sp.decrease");
            const increaseBtn = quantityControl.querySelector(".btn-qty-sp.increase");

            let maxQuantity = parseInt(quantityControl.dataset.max || "1", 10);
            if (Number.isNaN(maxQuantity) || maxQuantity < 1) maxQuantity = 1;

            const clamp = (v) => {
                v = parseInt(v, 10);
                if (Number.isNaN(v)) v = 1;
                if (v < 1) v = 1;
                if (v > maxQuantity) v = maxQuantity;
                return v;
            };

            const syncButtons = () => {
                const v = clamp(input.value);
                decreaseBtn.disabled = (v <= 1);
                increaseBtn.disabled = (v >= maxQuantity);
            };

            const setValue = (v) => {
                v = parseInt(v, 10);

                if (Number.isNaN(v) || v < 1) {
                    v = 1;
                }

                if (v > maxQuantity) {
                    alert(`Số lượng vượt quá tồn kho. Hiện chỉ còn ${maxQuantity} sản phẩm.`);
                    input.value = maxQuantity;
                } else {
                    input.value = v;
                }

                syncButtons();
            };
            decreaseBtn.addEventListener("click", () => {
                setValue((parseInt(input.value, 10) || 1) - 1);
            });

            increaseBtn.addEventListener("click", () => {
                const cur = parseInt(input.value, 10) || 1;
                if (cur >= maxQuantity) {
                    alert(`Số lượng vượt quá tồn kho. Hiện chỉ còn ${maxQuantity} sản phẩm.`);
                    return;
                }
                setValue(cur + 1);
            });
            input.addEventListener("input", () => {
                input.value = String(input.value).replace(/[^\d]/g, "");

                if (input.value === "") return;

                const cur = parseInt(input.value, 10);

                if (cur > maxQuantity) {
                    alert(`Số lượng vượt quá tồn kho. Hiện chỉ còn ${maxQuantity} sản phẩm.`);
                    input.value = maxQuantity;
                }

                syncButtons();
            });

            input.addEventListener("change", () => setValue(input.value));
            input.addEventListener("blur", () => setValue(input.value));

            setValue(input.value || 1);
        });
    </script>


    @include('layouts.footer')
@endsection
