 @extends('user.dashboard')

 @section('title', 'Dashboard cá nhân')
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
 @section('main')
     <div class="dashboard-main userdash-main">
         <div class="ud-stat-grid">
             <div class="ud-stat-card ud-blue">
                 <div class="ud-stat-top">
                     <div class="ud-stat-icon"><i class="bi bi-bag-check-fill"></i></div>
                     <span class="ud-stat-badge">Đơn hàng</span>
                 </div>
                 <div class="ud-stat-label">Tổng đơn hàng</div>
                 <div class="ud-stat-value">
                     <span class="counter" data-target="{{ $orderCount ?? 0 }}">0</span>
                 </div>
                 <div class="ud-stat-note">Tổng số đơn bạn đã tạo</div>
             </div>

             <div class="ud-stat-card ud-orange">
                 <div class="ud-stat-top">
                     <div class="ud-stat-icon"><i class="bi bi-hourglass-split"></i></div>
                     <span class="ud-stat-badge">Đang chờ</span>
                 </div>
                 <div class="ud-stat-label">Chờ xác nhận</div>
                 <div class="ud-stat-value">
                     <span class="counter" data-target="{{ $pendingOrdersCount ?? 0 }}">0</span>
                 </div>
                 <div class="ud-stat-note">Đơn đang chờ shop xác nhận</div>
             </div>

             <div class="ud-stat-card ud-green">
                 <div class="ud-stat-top">
                     <div class="ud-stat-icon"><i class="bi bi-cart4"></i></div>
                     <span class="ud-stat-badge">Giỏ hàng</span>
                 </div>
                 <div class="ud-stat-label">Sản phẩm trong giỏ</div>
                 <div class="ud-stat-value">
                     <span class="counter" data-target="{{ $cartCount ?? 0 }}">0</span>
                 </div>
                 <div class="ud-stat-note">Các sản phẩm bạn đang quan tâm</div>
             </div>

             <div class="ud-stat-card ud-amber">
                 <div class="ud-stat-top">
                     <div class="ud-stat-icon"><i class="bi bi-bell-fill"></i></div>
                     <span class="ud-stat-badge">Thông báo</span>
                 </div>
                 <div class="ud-stat-label">Chưa đọc</div>
                 <div class="ud-stat-value">
                     <span class="counter" data-target="{{ $unreadNotificationsCount ?? 0 }}">0</span>
                 </div>
                 <div class="ud-stat-note">Các cập nhật mới nhất từ hệ thống</div>
             </div>
         </div>

         <div class="ud-grid">
             <div class="ud-card ud-orders-card">
                 <div class="ud-card-header">
                     <div>
                         <div class="ud-card-title">Đơn hàng gần đây</div>
                         <div class="ud-card-subtitle">Theo dõi nhanh trạng thái đơn hàng của bạn</div>
                     </div>
                     <a href="{{ route('donhang.daMua') }}" class="ud-chip-link">Xem tất cả</a>
                 </div>

                 @if (isset($recentOrders) && $recentOrders->count())
                     <div class="ud-table-wrap">
                         <table class="ud-table">
                             <thead>
                                 <tr>
                                     <th>Mã đơn</th>
                                     <th>Ngày đặt</th>
                                     <th class="text-right">Tổng tiền</th>
                                     <th class="text-center">Trạng thái</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @foreach ($recentOrders as $order)
                                     <tr>
                                         <td class="ud-order-code">#{{ $order->id }}</td>
                                         <td>{{ \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') }}</td>
                                         <td class="text-right">{{ number_format($order->tong_tien, 0, ',', '.') }}₫</td>
                                         <td class="text-center">
                                             @php
                                                 $statusClass = match ($order->trang_thai) {
                                                     'cho_xac_nhan' => 'pending',
                                                     'da_xac_nhan', 'cho_lay_hang' => 'pending',
                                                     'dang_giao' => 'shipping',
                                                     'hoan_thanh' => 'done',
                                                     'huy' => 'cancel',
                                                     default => 'pending',
                                                 };
                                             @endphp

                                             <span class="ud-status-pill {{ $statusClass }}">
                                                 @switch($order->trang_thai)
                                                     @case('cho_xac_nhan')
                                                         Chờ xác nhận
                                                     @break

                                                     @case('da_xac_nhan')
                                                         Đã xác nhận
                                                     @break

                                                     @case('cho_lay_hang')
                                                         Chờ lấy hàng
                                                     @break

                                                     @case('dang_giao')
                                                         Đang giao
                                                     @break

                                                     @case('hoan_thanh')
                                                         Hoàn thành
                                                     @break

                                                     @case('huy')
                                                         Đã hủy
                                                     @break

                                                     @default
                                                         Không rõ
                                                 @endswitch
                                             </span>
                                         </td>
                                     </tr>
                                 @endforeach
                             </tbody>
                         </table>
                     </div>
                 @else
                     <div class="ud-empty">
                         <i class="bi bi-bag-x"></i>
                         <div>Bạn chưa có đơn hàng nào</div>
                     </div>
                 @endif
             </div>

             <div class="ud-side-stack">
                 <div class="ud-card">
                     <div class="ud-card-header">
                         <div>
                             <div class="ud-card-title">Thông báo mới</div>
                             <div class="ud-card-subtitle">Các hoạt động mới nhất của tài khoản</div>
                         </div>
                         <span class="ud-chip-muted">{{ $unreadNotificationsCount ?? 0 }} chưa đọc</span>
                     </div>

                     @if (isset($recentNotifications) && $recentNotifications->count())
                         <div class="ud-notify-list">
                             @foreach ($recentNotifications as $notify)
                                 @php
                                     $href = $notify->link ?? null;
                                     if ($href) {
                                         if (\Illuminate\Support\Str::startsWith($href, ['http://', 'https://'])) {
                                         } elseif (\Illuminate\Support\Str::startsWith($href, ['/'])) {
                                             $href = url($href);
                                         } else {
                                             $href = url($href);
                                         }
                                     }
                                 @endphp

                                 <a class="ud-notify-item" href="{{ $href ?: 'javascript:void(0)' }}">
                                     <span class="ud-notify-dot"></span>
                                     <div class="ud-notify-main">
                                         <div class="ud-notify-text">{!! $notify->noi_dung !!}</div>
                                         <div class="ud-notify-time">
                                             {{ \Carbon\Carbon::parse($notify->created_at)->diffForHumans() }}
                                         </div>
                                     </div>
                                 </a>
                             @endforeach
                         </div>
                     @else
                         <div class="ud-empty small">
                             <i class="bi bi-bell-slash"></i>
                             <div>Hiện chưa có thông báo nào</div>
                         </div>
                     @endif
                 </div>

                 <div class="ud-card">
                     <div class="ud-card-header">
                         <div>
                             <div class="ud-card-title">Lối tắt</div>
                             <div class="ud-card-subtitle">Các thao tác thường dùng</div>
                         </div>
                     </div>

                     <div class="ud-shortcuts">
                         <a href="{{ route('donhang.daMua') }}" class="ud-shortcut">
                             <i class="bi bi-receipt-cutoff"></i>
                             <span>Đơn đã mua</span>
                         </a>
                         <a href="{{ route('giohang.index') }}" class="ud-shortcut">
                             <i class="bi bi-cart3"></i>
                             <span>Giỏ hàng</span>
                         </a>
                         <a href="{{ route('user.profile') }}" class="ud-shortcut">
                             <i class="bi bi-person-circle"></i>
                             <span>Thông tin cá nhân</span>
                         </a>
                         <a href="{{ route('sanpham.index') }}" class="ud-shortcut">
                             <i class="bi bi-shop"></i>
                             <span>Tiếp tục mua</span>
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <script src="{{ asset('public/js/hieuungso.js') }}"></script>
 @endsection
