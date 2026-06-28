<aside class="sidebar-left" id="sidebarLeft" data-aos="fade-right">
    <ul>
        <p class="titel-left"></p>

        @auth
            <p class="menu-title">Mua hàng</p>

            <a href="{{ route('sanpham.index') }}">
                <li><span><i class="bi bi-bag-heart-fill"></i></span> Cửa hàng</li>
            </a>

            <a href="{{ route('donhang.daMua') }}" class="btn btn-primary">
                <li><span><i class="bi bi-receipt-cutoff"></i></span> Đơn hàng của bạn</li>
            </a>

            <a href="{{ route('user.profile') }}">
                <li><span><i class="bi bi-person-vcard-fill"></i></span> Thông tin cá nhân</li>
            </a>


            @if (Auth::user()->role === 'doanh_nghiep')
                <p class="menu-title">Quản lý cửa hàng</p>

                <a href="{{ route('doanhnghiep.thongtin') }}">
                    <li><span><i class="bi bi-info-circle-fill"></i></span> Thông tin cửa hàng</li>
                </a>

                <a href="{{ route('doanhnghiep.sanpham.index') }}">
                    <li><span><i class="bi bi-shop"></i></span> Quản lý sản phẩm</li>
                </a>

                <a href="{{ route('doanhnghiep.donhang.index') }}">
                    <li><span><i class="bi bi-box-seam"></i></span> Quản lý đơn hàng</li>
                </a>

                <a href="{{ route('doanhnghiep.thongke') }}">
                    <li><span><i class="bi bi-graph-up"></i></span> Thống kê doanh thu</li>
                </a>

                <a href="{{ route('khuyenmai.index') }}">
                    <li><span><i class="bi bi-gift-fill"></i></span> Quản lý khuyến mãi</li>
                </a>

                <a href="{{ route('doanhnghiep.baiviet.create') }}">
                    <li><span><i class="bi bi-pencil-square"></i></span> Đăng bài viết</li>
                </a>
            @endif
        @endauth
    </ul>
</aside>
