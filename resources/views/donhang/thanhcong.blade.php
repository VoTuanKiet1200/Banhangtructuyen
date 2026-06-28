@extends('layouts.app')

@section('full')
    <style>
        .thankyou-wrapper {
            max-width: 100%;
            height: 650px;
            margin: 50px auto;
            background: #fff;
            padding: 40px 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;

        }

        .thankyou-content {
            position: relative;
            z-index: 1;
        }

        .thankyou-title {
            font-size: 50px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #333;
        }

        .thankyou-text {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 20px;
        }

        .thankyou-highlight {
            font-weight: 700;
            color: #2e7d32;
        }

        .transaction-code {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 22px;
            font-weight: 600;
            color: #444;
        }

        .thankyou-btn {
            display: inline-block;
            background: #222;
            color: #fff;
            padding: 14px 34px;
            border-radius: 28px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: 0.25s;
        }

        .thankyou-btn:hover {
            background: #000;
            transform: translateY(-2px);
        }

        .thankyou-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 18px 0 22px;
        }

        .anhthanhcong {
            width: 250px;
            height: 250px;
            object-fit: contain;
            display: block;
        }

        @media (max-width: 576px) {
            .thankyou-wrapper {
                padding: 30px 20px;
            }

            .thankyou-title {
                font-size: 24px;
            }
        }
    </style>


    <div class="thankyou-wrapper">

        <div class="thankyou-content">


            <h1 class="thankyou-title">Cảm ơn bạn đã đặt hàng!</h1>

            <p class="thankyou-text">
                Đơn hàng
                <span class="thankyou-highlight">#{{ $donHang->id }}</span>
                đã được chấp nhận và đang được xử lý.
            </p>
            <div class="thankyou-image">
                <img class="anhthanhcong"
                    src="{{ asset('https://i.pinimg.com/736x/37/10/ca/3710ca1c16cd64cb51980d70e9894a04.jpg') }}"
                    alt="">
            </div>
            @if ($donHang->thanhToan && $donHang->thanhToan->ma_giao_dich)
                <div class="transaction-code">
                    Mã giao dịch: {{ $donHang->thanhToan->ma_giao_dich }}
                </div>
            @endif

            <div style="margin-top: 20px;">
                <a class="thankyou-btn" href="{{ route('sanpham.index') }}">
                    Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
@endsection
