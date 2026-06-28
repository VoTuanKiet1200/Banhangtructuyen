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
        <h1>Chính sách</h1>

        <p>
            Chúng tôi cam kết bảo vệ quyền lợi và thông tin cá nhân của người dùng khi sử dụng nền tảng.
        </p>

        <h3>1. Chính sách bảo mật</h3>
        <p>
            Thông tin cá nhân của người dùng như họ tên, email, số điện thoại, địa chỉ giao hàng sẽ được bảo mật
            và chỉ sử dụng cho mục đích xử lý đơn hàng, hỗ trợ khách hàng và cải thiện dịch vụ.
        </p>

        <h3>2. Chính sách mua hàng</h3>
        <p>
            Người dùng có thể xem sản phẩm, thêm vào giỏ hàng, đặt hàng và theo dõi trạng thái đơn hàng trên hệ thống.
        </p>

        <h3>3. Chính sách đổi trả</h3>
        <p>
            Sản phẩm có thể được đổi trả nếu bị lỗi, sai mô tả hoặc không đúng với đơn hàng đã đặt.
        </p>

        <h3>4. Chính sách thanh toán</h3>
        <p>
            Hệ thống hỗ trợ thanh toán bằng tiền mặt hoặc chuyển khoản tùy theo phương thức người dùng lựa chọn.
        </p>
    </div>
@endsection
