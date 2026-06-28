@extends('layouts.app')

@section('content')
    <style>
        .phu-container {
            max-width: 950px;
            margin: 40px auto;
            padding: 35px 45px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            color: #222;
            line-height: 1.7;
        }

        .phu-container h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e5e5;
            color: #111;
        }

        .phu-container h3 {
            font-size: 20px;
            font-weight: 600;
            margin-top: 28px;
            margin-bottom: 10px;
            color: #222;
        }

        .phu-container p {
            font-size: 16px;
            margin-bottom: 14px;
            color: #444;
            text-align: justify;
        }

        @media (max-width: 768px) {
            .phu-container {
                margin: 20px 12px;
                padding: 24px 20px;
            }

            .phu-container h1 {
                font-size: 26px;
            }

            .phu-container h3 {
                font-size: 18px;
            }

            .phu-container p {
                font-size: 15px;
            }
        }
    </style>
    <div class="phu-container">
        <h1>Điều khoản sử dụng</h1>

        <p>
            Khi sử dụng nền tảng, người dùng đồng ý tuân thủ các điều khoản và quy định của hệ thống.
        </p>

        <h3>1. Tài khoản người dùng</h3>
        <p>
            Người dùng cần cung cấp thông tin chính xác khi đăng ký tài khoản và chịu trách nhiệm bảo mật tài khoản của
            mình.
        </p>

        <h3>2. Quy định đăng bài và bán hàng</h3>
        <p>
            Người bán không được đăng sản phẩm vi phạm pháp luật, hàng giả, hàng cấm hoặc nội dung gây ảnh hưởng xấu đến
            người khác.
        </p>

        <h3>3. Quy định đặt hàng</h3>
        <p>
            Người mua cần kiểm tra kỹ thông tin sản phẩm, số lượng, địa chỉ giao hàng và phương thức thanh toán trước khi
            đặt hàng.
        </p>

        <h3>4. Trách nhiệm của người dùng</h3>
        <p>
            Người dùng không được sử dụng hệ thống để lừa đảo, spam, gây rối hoặc thực hiện các hành vi trái pháp luật.
        </p>
    </div>
@endsection
