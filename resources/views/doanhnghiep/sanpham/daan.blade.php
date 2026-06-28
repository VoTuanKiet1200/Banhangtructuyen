@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnsanpham.css') }}">
@section('quanly')
    <style>
        .dnsp-btn-back {
            background: #f3f4f6;
            color: #374151;
        }

        .dnsp-btn-back:hover {
            background: #e5e7eb;
            text-decoration: none;
        }
    </style>
    <div class="dnsp-wrapper">

        <div class="dnsp-card dnsp-header-card">
            <div class="dnsp-header-top">
                <div>
                    <h3 class="dnsp-page-title">
                        <i class="bi bi-eye-slash-fill"></i>
                        Sản phẩm đã ẩn
                    </h3>
                    <p class="dnsp-page-subtitle">
                        Danh sách các sản phẩm đã bị vô hiệu hóa
                    </p>
                </div>

                {{-- NÚT QUAY VỀ --}}
                <div>
                    <a href="{{ route('doanhnghiep.sanpham.index') }}" class="dnsp-btn dnsp-btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Quay về
                    </a>
                </div>
            </div>
        </div>

        <div class="dnsp-card dnsp-table-card">

            <div class="dnsp-toolbar">
                <form method="GET" class="dnsp-search-form">
                    <div class="dnsp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Tìm sản phẩm..."
                            class="dnsp-search-input">
                    </div>

                    <button class="dnsp-search-btn">Tìm</button>
                </form>
            </div>

            <div class="dnsp-table-wrap">
                <table class="dnsp-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sanPhams as $sp)
                            <tr>
                                <td>{{ $sp->id }}</td>

                                <td class="dnsp-name-cell">
                                    <span class="dnsp-name">{{ $sp->ten_san_pham }}</span>
                                </td>

                                <td>{{ number_format($sp->gia) }} đ</td>

                                <td>
                                    <span class="dnsp-status dnsp-status-hidden">
                                        Đã ẩn
                                    </span>
                                </td>

                                <td>
                                    <form action="{{ route('doanhnghiep.sanpham.hienlai', $sp->id) }}" method="POST"
                                        onsubmit="return confirm('Hiện lại sản phẩm này?')">
                                        @csrf

                                        <button class="dnsp-action-hienlai" title="Hiện lại">

                                            <span><i class="bi bi-eye-fill"> </i> Hiện lại</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    Không có sản phẩm nào bị ẩn
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="dnsp-pagination-wrap">
                {{ $sanPhams->links() }}
            </div>

        </div>
    </div>
@endsection
