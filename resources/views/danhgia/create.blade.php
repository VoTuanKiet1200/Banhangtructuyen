@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/danhgia.css') }}">

@section('title','Đánh giá sản phẩm')

@section('full')
<div class="dg-container dg-create">
    <a href="{{ route('danhgia.index') }}" class="dg-back">Quay lại danh sách</a>

    <div class="dg-review-card">
        @php
        $raw = $item->hinh_anh ?? null;
        $images = $raw ? json_decode($raw, true) : [];
        if (is_string($images)) $images = json_decode($images, true);
        if (!is_array($images)) $images = [];
        $firstImage = $images[0] ?? null;

        $src = $firstImage
        ? asset('public/storage/' . ltrim($firstImage,'/'))
        : asset('public/uploads/default.png');
        @endphp

        <div class="dg-product">
            <div class="dg-product-thumb">
                <img src="{{ $src }}" alt="{{ $item->ten_san_pham }}">
            </div>

            <div class="dg-product-info">
                <h3 class="dg-product-name">{{ $item->ten_san_pham }}</h3>
                <div class="dg-product-meta">Đơn #{{ $item->don_hang_id }}</div>

                <form action="{{ route('danhgia.store') }}" method="POST" enctype="multipart/form-data" class="dg-form">
                    @csrf
                    <input type="hidden" name="don_hang_id" value="{{ $item->don_hang_id }}">
                    <input type="hidden" name="san_pham_id" value="{{ $item->san_pham_id }}">

                    <div class="dg-rating">
                        @for($i=5;$i>=1;$i--)
                        <input type="radio"
                            id="star{{ $item->san_pham_id }}_{{ $i }}"
                            name="so_sao"
                            value="{{ $i }}"
                            required>
                        <label for="star{{ $item->san_pham_id }}_{{ $i }}">
                            <i class="bi bi-star-fill"></i>
                        </label>
                        @endfor
                    </div>

                    <textarea name="noi_dung"
                        rows="4"
                        class="dg-textarea form-control"
                        placeholder="Viết đánh giá của bạn..."></textarea>

                    <div class="dg-actions">
                        <input type="file" name="hinh_anh" accept="image/*" class="dg-file form-control">
                        <button class="dg-submit btn btn-primary" type="submit">Gửi đánh giá</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection