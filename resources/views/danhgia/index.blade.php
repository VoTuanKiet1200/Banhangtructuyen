@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/danhgiads.css') }}">

@section('title', 'Đánh giá sản phẩm đã mua')

@section('full')
    <div class="containerdg dg-container">
        <h2 class="td">Sản phẩm chờ đánh giá</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($items->count() === 0)
            <div class="alert alert-info">Bạn không có sản phẩm nào cần đánh giá.</div>
        @endif

        @foreach ($items as $it)
            <div class="dg-card">
                <div class="dg-row">
                    <div class="dg-thumb">
                        @php
                            $raw = $it->hinh_anh ?? null;
                            $images = $raw ? json_decode($raw, true) : [];
                            if (is_string($images)) {
                                $images = json_decode($images, true);
                            }
                            if (!is_array($images)) {
                                $images = [];
                            }
                            $firstImage = $images[0] ?? null;

                            $src = $firstImage
                                ? asset('public/storage/' . ltrim($firstImage, '/'))
                                : asset('public/uploads/default.png');
                        @endphp
                        <img src="{{ $src }}" alt="{{ $it->ten_san_pham }}">
                    </div>

                    <div class="dg-info">
                        <div class="dg-title">{{ $it->ten_san_pham }}</div>
                        <div class="dg-meta">
                            Đơn #{{ $it->don_hang_id }} • {{ \Carbon\Carbon::parse($it->ngay_mua)->format('d/m/Y') }}
                        </div>

                        <div style="margin-top:20px;">
                            <a class="btn btn-primary"
                                href="{{ route('danhgia.create', ['donHang' => $it->don_hang_id, 'sanPham' => $it->san_pham_id]) }}">
                                Đánh giá sản phẩm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
