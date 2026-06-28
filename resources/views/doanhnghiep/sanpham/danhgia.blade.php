@extends('doanhnghiep.quanly')
@section('quanly')
    <style>
        .review-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            font-family: "Poppins", sans-serif;
            color: #333;
        }

        .review-container h3 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 30px;
            position: relative;
        }

        .review-container h3::after {
            content: "";
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #ff7b00, #ffbb00);
            display: block;
            margin: 8px auto 0;
            border-radius: 2px;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .review-item {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            padding: 18px 22px;
            transition: 0.3s ease;
        }

        .review-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.12);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .review-name {
            font-weight: 600;
            color: #222;
        }

        .review-stars {
            color: #ffb400;
            font-size: 18px;
        }

        .review-content {
            color: #444;
            font-size: 15px;
            margin-bottom: 6px;
            line-height: 1.6;
        }

        .review-time {
            font-size: 13px;
            color: #777;
        }

        .reply-box {
            margin-top: 14px;
            padding: 14px 16px;
            background: #f7f9fc;
            border-radius: 10px;
        }

        .reply-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .reply-shop {
            font-weight: 600;
            color: #2f6fed;
        }

        .reply-badge {
            display: inline-block;
            background: #eaf1ff;
            color: #2f6fed;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 999px;
        }

        .reply-content {
            margin: 0;
            color: #333;
            line-height: 1.6;
        }

        .reply-form {
            margin-top: 14px;
            padding: 14px;
            background: #fafafa;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .reply-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .reply-textarea {
            width: 100%;
            min-height: 90px;
            border: 1px solid #d7dbe3;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            resize: vertical;
            outline: none;
        }

        .reply-textarea:focus {
            border-color: #2f6fed;
            box-shadow: 0 0 0 3px rgba(47, 111, 237, 0.12);
        }

        .reply-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn-reply,
        .btn-update,
        .btn-delete,
        .btn-toggle-edit {
            border: none;
            border-radius: 8px;
            padding: 9px 14px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 500;
            width: 100px;
            height: 40px;
        }

        .btn-reply,
        .btn-update {
            background: #2f6fed;
            color: #fff;
        }

        .btn-toggle-edit {
            background: #f59e0b;
            color: #fff;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
        }

        .edit-reply-form {
            display: none;
            margin-top: 12px;
        }

        .alert-box {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #eaf8ee;
            color: #1f7a35;
            border: 1px solid #bfe5c8;
        }

        .alert-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f2b8b5;
        }

        .dark-mode .review-item {
            background: #2b2b2b;
            color: #eee;
            box-shadow: none;
        }

        .dark-mode .review-content {
            color: #ccc;
        }

        .dark-mode .review-name {
            color: #fff;
        }

        .dark-mode .review-time {
            color: #aaa;
        }

        .dark-mode .review-container h3 {
            color: #fff;
        }

        .dark-mode .review-item:hover {
            background-color: #444;
        }

        .dark-mode .reply-box,
        .dark-mode .reply-form {
            background: #363636;
            border-color: #4a4a4a;
        }

        .dark-mode .reply-content {
            color: #eee;
        }

        .dark-mode .reply-textarea {
            background: #2b2b2b;
            color: #fff;
            border-color: #555;
        }
    </style>

    <div class="review-container" data-aos="fade-up">
        <h3>Đánh giá cho sản phẩm: {{ $sanPham->ten_san_pham }}</h3>

        @if (session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-box alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($sanPham->danhGia->isEmpty())
            <p style="text-align:center; color:#666;">Chưa có đánh giá nào.</p>
        @else
            <div class="review-list">
                @foreach ($sanPham->danhGia as $dg)
                    <div class="review-item" data-aos="fade-up">
                        <div class="review-header">
                            <span class="review-name">{{ $dg->user->name ?? 'Người dùng' }}</span>
                            <span class="review-stars">
                                {!! str_repeat('<i class="bi bi-star-fill"></i>', $dg->so_sao) !!}
                            </span>
                        </div>

                        <p class="review-content">{{ $dg->noi_dung }}</p>
                        <small class="review-time">{{ $dg->created_at->diffForHumans() }}</small>

                        @if ($dg->traLoi)
                            <div class="reply-box">
                                <div class="reply-header">
                                    <div>
                                        <span class="reply-shop">
                                            {{ $sanPham->doanhNghiep->ten_cua_hang ?? 'Doanh nghiệp' }}
                                        </span>
                                        <span class="reply-badge">Phản hồi của shop</span>
                                    </div>
                                    <small class="review-time">
                                        {{ $dg->traLoi->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                <p class="reply-content">{{ $dg->traLoi->noi_dung }}</p>

                                @if (auth()->check() && (auth()->id() === $dg->traLoi->user_id || auth()->user()->role === 'admin'))
                                    <div class="reply-actions">
                                        <button type="button" class="btn-toggle-edit"
                                            onclick="toggleEditReply({{ $dg->id }})">
                                            Sửa phản hồi
                                        </button>

                                        <form action="{{ route('danhgia.reply.destroy', $dg->id) }}" method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa phản hồi này không?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Xóa phản hồi</button>
                                        </form>
                                    </div>

                                    <form id="edit-reply-{{ $dg->id }}" class="reply-form edit-reply-form"
                                        action="{{ route('danhgia.reply.update', $dg->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <label for="edit_noi_dung_{{ $dg->id }}">Sửa phản hồi</label>
                                        <textarea id="edit_noi_dung_{{ $dg->id }}" name="noi_dung" class="reply-textarea" required>{{ $dg->traLoi->noi_dung }}</textarea>
                                        <div class="reply-actions">
                                            <button type="submit" class="btn-update">Cập nhật phản hồi</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @else
                            @if (auth()->check() && auth()->user()->role === 'doanh_nghiep')
                                <form class="reply-form" action="{{ route('danhgia.reply.store', $dg->id) }}"
                                    method="POST">
                                    @csrf
                                    <label for="noi_dung_{{ $dg->id }}">Trả lời đánh giá</label>
                                    <textarea id="noi_dung_{{ $dg->id }}" name="noi_dung" class="reply-textarea"
                                        placeholder="Nhập phản hồi của doanh nghiệp..." required></textarea>

                                    <div class="reply-actions">
                                        <button type="submit" class="btn-reply">Gửi phản hồi</button>
                                    </div>
                                </form>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        function toggleEditReply(id) {
            const form = document.getElementById('edit-reply-' + id);
            if (!form) return;
            form.style.display = form.style.display === 'block' ? 'none' : 'block';
        }
    </script>
@endsection
