<link rel="stylesheet" href="{{ asset('public/css/nav.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<nav class="navbar">
    <div class="nav-left">
        <a href="{{ route('trangchu') }}" class="navbar-logo">
            <img src="{{ asset('public/uploads/icons/metamini.png') }}" alt="MetaMini" class="logo-img">
            <span class="logo-text">MetaMini</span>
        </a>
        <form action="{{ route('doanhnghiep.timkiem') }}" method="GET" class="shop-search-form">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm doanh nghiệp...">
            <button type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="nav-center">
        <a href="{{ route('trangchu') }}" title="Trang chủ"
            class="icon-link {{ request()->routeIs('trangchu') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
        </a>

        <a href="{{ route('sanpham.index') }}" title="Cart"
            class="icon-link {{ request()->routeIs('sanpham.index') ? 'active' : '' }}">
            <i class="bi bi-cart-fill"></i>
        </a>
    </div>

    @auth
        <div class="navbar-user">

            @include('layouts.navbar.notifications')
            @include('layouts.navbar.cart')

            <img src="{{ Auth::user()->anh_dai_dien
                ? asset('storage/app/public/' . Auth::user()->anh_dai_dien)
                : asset('public/uploads/default.png') }}"
                alt="Avatar" class="avatar1" onclick="toggleDropdown()">
            <div id="dropdownMenu" class="dropdown-menu">
                <ul>

                    @if (Auth::user()->role === 'admin')
                        <li class="dropdown-item">
                            <a href="{{ route('admin.dashboard') }}">Quản lý</a>
                        </li>
                    @endif
                    @if (Auth::user()->role === 'doanh_nghiep')
                        <li class="dropdown-item">
                            <a href="{{ route('doanhnghiep.quanly') }}">
                                <i class="bi bi-building-fill"></i> Quản lý cửa hàng
                            </a>
                        </li>
                        @php
                            $shop = \App\Models\DoanhNghiep::where('user_id', Auth::id())->first();
                        @endphp

                        @if ($shop)
                            <li class="dropdown-item">
                                <a
                                    href="{{ route('doanhnghiep.show', [
                                        'id' => Auth::id(),
                                        'ten_cua_hang_slug' => $shop->ten_cua_hang_slug,
                                    ]) }}">
                                    <i class="bi bi-shop"></i> Cửa hàng của tôi
                                </a>
                            </li>
                        @endif
                    @endif

                    @auth
                        @if (auth()->user()->role !== 'doanh_nghiep')
                            <li class="dropdown-item">
                                <a href="{{ route('doanhnghiep.create') }}">
                                    <i class="bi bi-pencil-square"></i> Đăng ký Dnghiệp
                                </a>
                            </li>
                        @endif
                    @endauth


                    <li class="dropdown-item">
                        <a href="{{ route('password.change') }}">
                            <i class="bi bi-pencil-fill"></i> Đổi mật khẩu
                        </a>
                    </li>
                    <li class="dropdown-item">
                        <a href="{{ route('user.dashboard', Auth::id()) }}">
                            <i class="bi bi-gear-fill"></i> Cài đặt
                        </a>
                    </li>


                    <li class="dropdown-item">
                        <button type="button" id="toggle-dark"><i class="bi bi-moon-stars-fill"></i> Chế độ tối</button>
                    </li>


                    <li class="dropdown-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" style="color:red;" class="logout-btn"><i
                                    class="bi bi-door-closed-fill"></i> Đăng xuất</button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    @endauth
</nav>

<div id="overlay-cart" class="overlay-cart" onclick="closeCart()"></div>
<script>
    function toggleDropdown() {
        const menu = document.getElementById("dropdownMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }
    document.addEventListener("click", function(event) {
        const menu = document.getElementById("dropdownMenu");
        const avatar = event.target.closest(".avatar1");
        if (!event.target.closest("#dropdownMenu") && !avatar) {
            menu.style.display = "none";
        }
    });
</script>
@include('layouts.navbar.scripts')
