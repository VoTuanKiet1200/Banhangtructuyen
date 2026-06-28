@extends('doanhnghiep.quanly')

@section('title', 'Quản lý sản phẩm')
<link rel="stylesheet" href="{{ asset('public/css/dnsanpham.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="{{ asset('public/vendor/font-awesome/css/all.min.css') }}" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('quanly')

    <div class="dnsp-wrapper">

        <div class="dnsp-card dnsp-header-card">
            <div class="dnsp-header-top">
                <div class="dnsp-header-left" data-aos="zoom-in">
                    <h2 class="dnsp-page-title">
                        <i class="bi bi-box-seam"></i>
                        Quản lý sản phẩm
                    </h2>
                    <p class="dnsp-page-subtitle">
                        Theo dõi tồn kho, cập nhật thông tin sản phẩm và xem đánh giá của khách hàng.
                    </p>
                </div>

                <div class="dnsp-header-stats" data-aos="zoom-in">
                    <div class="dnsp-stat-pill">
                        <span class="label">Tổng sản phẩm</span>
                        <span class="value">{{ $tongSanPham }}</span>
                    </div>
                    <div class="dnsp-stat-pill">
                        <span class="label">Còn hàng</span>
                        <span class="value">{{ $tongConHang }}</span>
                    </div>
                    <div class="dnsp-stat-pill">
                        <span class="label">Hết hàng</span>
                        <span class="value">{{ $tongHetHang }}</span>
                    </div>
                </div>
            </div>

            <div class="dnsp-header-bottom">
                <div class="dnsp-actions">
                    <a href="{{ route('doanhnghiep.sanpham.dangsanpham') }}" class="dnsp-btn dnsp-btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        <span>Thêm sản phẩm</span>
                    </a>
                    <a href="{{ route('doanhnghiep.sanpham.daan') }}" class="dnsp-btn dnsp-btn-warning">
                        <i class="bi bi-eye-slash"></i>
                        <span>Đã vô hiệu hóa</span>
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="dn-alert dn-alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="dn-alert dn-alert-error">{{ session('error') }}</div>
        @endif

        <div class="dnsp-card dnsp-table-card">

            <div class="dnsp-toolbar">
                <form action="{{ route('doanhnghiep.sanpham.index') }}" method="GET" class="dnsp-search-form">
                    <div class="dnsp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="keyword" value="{{ $keyword ?? request('keyword') }}"
                            class="dnsp-search-input" placeholder="Tìm theo tên sản phẩm...">
                    </div>
                    <button type="submit" class="dnsp-search-btn">Tìm kiếm</button>
                    @if (request('keyword'))
                        <a href="{{ route('doanhnghiep.sanpham.index') }}" class="dnsp-search-clear">Xóa lọc</a>
                    @endif
                </form>

                <form action="{{ url()->current() }}" method="GET" class="dnsp-page-jump-form">
                    @if (request('keyword'))
                        <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                    @endif
                    <label for="pageInput" class="dnsp-page-label">Nhảy đến trang:</label>
                    <input type="number" id="pageInput" name="page" min="1" max="{{ $sanPhams->lastPage() }}"
                        value="{{ $sanPhams->currentPage() }}" class="dnsp-page-input">
                    <button type="submit" class="dnsp-page-go">Go</button>
                </form>
            </div>

            <div class="dnsp-table-wrap">
                <table class="dnsp-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Loại</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Trạng thái</th>
                            <th>Ngày đăng</th>
                            <th>Hành động</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanPhams as $sp)
                            <tr>
                                <td>{{ ($sanPhams->currentPage() - 1) * $sanPhams->perPage() + $loop->iteration }}</td>

                                <td>
                                    @php
                                        $firstImage = $sp->anh_dau_tien ?? 'img/no-image.png';
                                    @endphp

                                    <img src="{{ asset('public/storage/' . ltrim($firstImage, '/')) }}"
                                        class="dnsp-product-img" alt="{{ $sp->ten_san_pham ?? 'Ảnh sản phẩm' }}">
                                </td>

                                <td class="dnsp-name-cell">
                                    <span class="dnsp-name">{{ $sp->ten_san_pham }}</span>
                                </td>

                                <td>{{ $sp->loaiSanPham->ten_loai ?? 'Không xác định' }}</td>

                                <td>{{ number_format($sp->gia) }}₫</td>

                                <td>{{ $sp->so_luong }}</td>

                                <td>
                                    @if ($sp->so_luong == 0)
                                        <span class="dnsp-status dnsp-status-out">Hết hàng</span>
                                    @elseif($sp->trang_thai == 'an')
                                        <span class="dnsp-status dnsp-status-hidden">Ẩn</span>
                                    @else
                                        <span class="dnsp-status dnsp-status-instock">Còn hàng</span>
                                    @endif
                                </td>

                                <td>{{ $sp->created_at->format('d/m/Y') }}</td>


                                <td>
                                    <div class="dnsp-action-group">
                                        <a href="{{ route('doanhnghiep.sanpham.edit', $sp->id) }}"
                                            class="dnsp-action-btn dnsp-action-edit" title="Chỉnh sửa">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Chỉnh sửa</span>
                                        </a>
                                        <form action="{{ route('doanhnghiep.sanpham.an', $sp->id) }}" method="POST"
                                            onsubmit="return {{ $sp->trang_thai == 'an' ? 'false' : "confirm('Bạn có chắc muốn ẩn sản phẩm này?')" }}">
                                            @csrf

                                            <button type="submit"
                                                class="dnsp-action-delete {{ $sp->trang_thai == 'an' ? 'disabled' : '' }}"
                                                title="{{ $sp->trang_thai == 'an' ? 'Sản phẩm đã bị ẩn' : 'Ẩn sản phẩm' }}"
                                                {{ $sp->trang_thai == 'an' ? 'disabled' : '' }}>

                                                <i
                                                    class="bi {{ $sp->trang_thai == 'an' ? 'bi-eye' : 'bi-eye-slash-fill' }}"></i>
                                                <span>{{ $sp->trang_thai == 'an' ? 'Đã ẩn' : 'Vô hiệu' }}</span>
                                            </button>
                                        </form>
                                        <a href="{{ route('doanhnghiep.sanpham.danhgia', $sp->id) }}"
                                            class="dnsp-review-link">
                                            <i class="bi bi-chat-dots-fill"></i>
                                            <span>Đánh giá</span>
                                        </a>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Chưa có sản phẩm nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="dnsp-pagination-wrap">
                {{ $sanPhams->withQueryString()->links() }}
            </div>

        </div>
    </div>


    <script src="{{ asset('public/js/hieuungso.js') }}"></script>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
    </script>
@endsection
