@extends('layouts.app')

@section('title', 'Dashboard cá nhân')

<link rel="stylesheet" href="{{ asset('public/css/userdashborad.css') }}">

@section('full')
    @php

        $user = $user ?? auth()->user();
        $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();

    @endphp

    <div class="dashboard-wrapper">
        <div class="dashboard-layout">
            <aside class="dashboard-sidebar">
                <div class="sidebar-user-mini">
                    <img src="{{ $user->anh_dai_dien ? asset('public/storage/' . $user->anh_dai_dien) : asset('images/default-avatar.png') }}"
                        class="sidebar-avatar" alt="Avatar">
                    <div>
                        <div class="sidebar-user-name">{{ $user->name }}</div>
                    </div>
                </div>

                <div>
                    <div class="sidebar-section-title">Tài khoản</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('user.dashboard') }}"
                                class="sidebar-link {{ $currentRoute === 'user.dashboard' ? 'active' : '' }}">
                                <span class="icon"><i class="bi bi-house-door-fill"></i></span>
                                <span>Trang tổng quan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.profile') }}"
                                class="sidebar-link {{ $currentRoute === 'user.profile' ? 'active' : '' }}">
                                <span class="icon"><i class="bi bi-person-fill-gear"></i></i></span>
                                <span>Thông tin cá nhân</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('password.change') }}"
                                class="sidebar-link {{ $currentRoute === 'password.change' ? 'active' : '' }}">
                                <span class="icon"><i class="bi bi-server"></i></span>
                                <span>Đổi mật khẩu</span>
                            </a>
                        </li>


                    </ul>

                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('donhang.daMua') }}"
                                class="sidebar-link {{ $currentRoute === 'donhang.daMua' ? 'active' : '' }}">
                                <span class="icon"><i class="bi bi-cart4"></i></span>
                                <span>Đơn hàng</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('followed.shops') }}"
                                class="sidebar-link {{ $currentRoute === 'followed.shops' ? 'active' : '' }}">
                                <span class="icon"><i class="bi bi-person-circle"></i></span>
                                <span>Cửa hàng đã follow</span>
                            </a>
                        </li>
                        <li> <a href="https://www.facebook.com" target="_blank" class="sidebar-link"> <span
                                    class="icon"><i class="bi bi-chat-dots"></i></span> <span>Liên hệ admin</span> </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="sidebar-link logout-btnds">
                                    <span class="icon"><i class="bi bi-box-arrow-right"></i></span>
                                    <span>Đăng xuất</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-footer-text">
                    Gợi ý: bạn có thể map các menu này sang route thật sau.
                </div>
            </aside>

            <div class="dashboard-main">
                @hasSection('main')
                    @yield('main')
                @else
                    @include('user.main')
                @endif
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
@endsection
