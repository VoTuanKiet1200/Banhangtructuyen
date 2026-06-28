@extends('layouts.app')

@section('title', 'Trang cá nhân - ' . ($user->name ?? $user->username))

@section('full')
<link rel="stylesheet" href="{{ asset('public/css/profile_user.css') }}">
<div class="profile-top-section">
    <div class="cover-photo">
        <img src="{{ $user->anh_bia 
        ? asset('storage/app/public/' . $user->anh_bia) 
        : asset('public/uploads/default.png') }}"
            alt="Ảnh bìa">

        @if(Auth::check() && Auth::id() === $user->id)
        <form method="POST" action="{{ route('user.update.cover') }}" enctype="multipart/form-data" class="update-cover-form">
            @csrf
            <label for="anh_bia_input" class="btn-change-cover">
                <i class="bi bi-camera"></i> Đổi ảnh bìa
            </label>
            <input type="file" id="anh_bia_input" name="anh_bia" accept="image/*" onchange="this.form.submit()" hidden>
        </form>
        @endif
    </div>
    <div class="profile-header">
        <div class="avatar-wrapper">
            <img src="{{ $user->anh_dai_dien ? asset('storage/app/public/' . $user->anh_dai_dien) : asset('public/uploads/default.png') }}" alt="Ảnh đại diện" class="avatar"> @if(Auth::check() && Auth::id() === $user->id)
            <form method="POST" action="{{ route('user.update.avatar') }}" enctype="multipart/form-data" class="update-avatar-form"> @csrf
                <label for="anh_dai_dien_input" class="btn-change-avatar"> <i class="bi bi-camera"></i>
                </label> <input type="file" id="anh_dai_dien_input" name="anh_dai_dien" accept="image/*" onchange="this.form.submit()" hidden>
            </form>
            @endif
        </div>
        <div class="profile-info">
            <h2>{{ $user->name ?? $user->username }}</h2> @if(Auth::check() && Auth::id() !== $user->id) <div class="friend-action"> </div> @endif
        </div>
    </div>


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

                    @if(Auth::check() && Auth::id() === $user->id)
                    <a class="update-profile" href="{{ route('user.profile') }}">
                        Chỉnh sửa thông tin
                    </a>
                    @endif
                </div>

            </div>
        </div>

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

                    @if(Auth::check() && Auth::id() === $user->id)
                    <a class="update-profile" href="{{ route('user.profile') }}">
                        Chỉnh sửa thông tin
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>


    @endsection