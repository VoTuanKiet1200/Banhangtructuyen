@extends('layouts.app')
@section('title', 'Yêu cầu hoàn tiền')
<link rel="stylesheet" href="{{ asset('public/css/hoantien.css') }}">
@section('full')
    <div class="refund-container">
        <div class="refund-card">
            <h3 class="refund-title">Yêu cầu hoàn tiền cho đơn #{{ $donHang->id }}</h3>

            @if (session('error'))
                <div class="refund-alert">{{ session('error') }}</div>
            @endif

            <form class="refund-form" method="POST" action="{{ route('donhang.hoantien.send', $donHang->id) }}">
                @csrf

                <div class="refund-group">
                    <label>Ngân hàng nhận hoàn</label>
                    <input type="text" name="ngan_hang_hoan" class="refund-input" required>
                </div>

                <div class="refund-group">
                    <label>Số tài khoản nhận hoàn</label>
                    <input type="text" name="so_tai_khoan_hoan" class="refund-input" required>
                </div>

                <div class="refund-group">
                    <label>Chủ tài khoản</label>
                    <input type="text" name="chu_tai_khoan_hoan" class="refund-input" required>
                </div>

                <div class="refund-group">
                    <label>Ghi chú (tuỳ chọn)</label>
                    <input type="text" name="refund_note" class="refund-input">
                </div>

                <div class="refund-actions">
                    <button class="refund-btn refund-btn-danger" type="submit"
                        onclick="return confirm('Gửi yêu cầu hoàn tiền?')">
                        Gửi yêu cầu hoàn tiền
                    </button>
                    <a href="{{ route('donhang.daMua') }}" class="refund-btn refund-btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
@endsection
