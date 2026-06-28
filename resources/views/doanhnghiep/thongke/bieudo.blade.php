@extends('doanhnghiep.quanly')
<link rel="stylesheet" href="{{ asset('public/css/dnthongke.css') }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@section('quanly')
    <div class="tk-page">
        <div class="tk-overview">
            @php
                $tongDoanhThuDisplay = $tongDoanhThu ?? 0;

                if ($tongDoanhThuDisplay >= 1000000) {
                    $tongDoanhThuDisplay =
                        rtrim(rtrim(number_format($tongDoanhThuDisplay / 1000000, 1, ',', ''), '0'), ',') . ' tr';
                } elseif ($tongDoanhThuDisplay >= 1000) {
                    $tongDoanhThuDisplay =
                        rtrim(rtrim(number_format($tongDoanhThuDisplay / 1000, 1, ',', ''), '0'), ',') . ' k';
                } else {
                    $tongDoanhThuDisplay = number_format($tongDoanhThuDisplay, 0, ',', '.');
                }
            @endphp

            <div class="tk-card tk-revenue">
                <div class="tk-card-top">
                    <div class="tk-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="tk-tag">Doanh thu</div>
                </div>
                <div class="tk-label">Tổng doanh thu</div>
                <h3 class="tk-value">{{ $tongDoanhThuDisplay }}</h3>
                <div class="tk-desc">Tổng giá trị từ các đơn hoàn thành</div>
            </div>

            <div class="tk-card tk-done">
                <div class="tk-card-top">
                    <div class="tk-icon">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                    <div class="tk-tag">Hoàn thành</div>
                </div>
                <div class="tk-label">Đơn hoàn thành</div>
                <h3 class="tk-value">{{ $tongDonHoanThanh ?? 0 }}</h3>
                <div class="tk-desc">Số đơn đã giao thành công</div>
            </div>

            <div class="tk-card tk-processing">
                <div class="tk-card-top">
                    <div class="tk-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="tk-tag">Đang xử lý</div>
                </div>
                <div class="tk-label">Đơn đang xử lý</div>
                <h3 class="tk-value">{{ $tongDonChoXuLy ?? 0 }}</h3>
                <div class="tk-desc">Đơn chờ xác nhận, lấy hàng hoặc giao hàng</div>
            </div>

            <div class="tk-card tk-cancel">
                <div class="tk-card-top">
                    <div class="tk-icon">
                        <i class="bi bi-bag-x-fill"></i>
                    </div>
                    <div class="tk-tag">Đơn hủy</div>
                </div>
                <div class="tk-label">Đơn hủy</div>
                <h3 class="tk-value">{{ $tongDonHuy ?? 0 }}</h3>
                <div class="tk-desc">Tổng số đơn không hoàn tất</div>
            </div>
        </div>

        <div class="tk-grid">
            <div class="tk-panel">
                <div class="tk-panel-header">
                    <h5 class="tk-panel-title">
                        <i class="bi bi-bar-chart-fill text-primary"></i>
                        Doanh thu theo ngày
                    </h5>

                    <form method="GET" action="{{ url()->current() }}" class="tk-filter-form">
                        <select name="thang" class="tk-filter-select" onchange="this.form.submit()">
                            @for ($thang = 1; $thang <= 12; $thang++)
                                <option value="{{ $thang }}"
                                    {{ (int) ($thangHienTai ?? now()->month) === $thang ? 'selected' : '' }}>
                                    Tháng {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}
                                </option>
                            @endfor
                        </select>

                        <select name="nam" class="tk-filter-select" onchange="this.form.submit()">
                            @for ($nam = now()->year; $nam >= now()->year - 5; $nam--)
                                <option value="{{ $nam }}"
                                    {{ (int) ($namHienTai ?? now()->year) === $nam ? 'selected' : '' }}>
                                    {{ $nam }}
                                </option>
                            @endfor
                        </select>
                    </form>
                </div>

                <div class="tk-chart-wrap">
                    <canvas id="doanhThuChart"></canvas>
                </div>
            </div>
            <div class="tk-panel">
                <div class="tk-panel-header">
                    <h5 class="tk-panel-title">
                        <i class="bi bi-trophy-fill text-warning"></i>
                        Sản phẩm bán chạy
                    </h5>
                    <span class="tk-panel-badge">Top 4</span>
                </div>

                <div class="top-product-list">
                    @forelse($topSanPham as $index => $sp)
                        <div class="top-product-item">
                            <div class="top-product-rank">#{{ $index + 1 }}</div>

                            <div class="top-product-image">
                                <img src="{{ asset('public/storage/' . ($sp->anh_dau_tien ?? 'default.png')) }}"
                                    alt="{{ $sp->ten_san_pham }}">
                            </div>

                            <div class="top-product-info">
                                <div class="top-product-name">{{ $sp->ten_san_pham }}</div>
                                <div class="top-product-meta">
                                    Đã bán: {{ $sp->da_ban }} sản phẩm
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="top-product-empty">Chưa có dữ liệu sản phẩm bán chạy</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="tk-bottom">
            <div class="tk-panel">
                <div class="tk-panel-header">
                    <h5 class="tk-panel-title">
                        <i class="bi bi-calendar-check-fill text-warning"></i>
                        Doanh thu theo tháng
                    </h5>
                    <span class="tk-panel-badge">Năm {{ $namHienTai ?? date('Y') }}</span>
                </div>
                <div class="tk-chart-wrap">
                    <canvas id="doanhThuThangChart"></canvas>
                </div>
            </div>

            <div class="tk-panel">
                <div class="tk-panel-header">
                    <h5 class="tk-panel-title">
                        <i class="bi bi-cash-coin text-success"></i>
                        Doanh thu nhanh
                    </h5>
                    <span class="tk-panel-badge">Gần đây</span>
                </div>

                <div class="tk-note-list">
                    <div class="tk-note-item">
                        <i class="bi bi-calendar-day"></i>
                        <div>
                            <p class="tk-note-title">Hôm nay</p>
                            <p class="tk-note-text">{{ number_format($doanhThuHomNay ?? 0, 0, ',', '.') }}đ</p>
                        </div>
                    </div>

                    <div class="tk-note-item">
                        <i class="bi bi-calendar-week"></i>
                        <div>
                            <p class="tk-note-title">7 ngày gần nhất</p>
                            <p class="tk-note-text">{{ number_format($doanhThu7Ngay ?? 0, 0, ',', '.') }}đ</p>
                        </div>
                    </div>

                    <div class="tk-note-item">
                        <i class="bi bi-calendar3"></i>
                        <div>
                            <p class="tk-note-title">28 ngày gần nhất</p>
                            <p class="tk-note-text">{{ number_format($doanhThu28Ngay ?? 0, 0, ',', '.') }}đ</p>
                        </div>
                    </div>
                    <div class="tk-note-item tk-hoanthanh">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <p class="tk-note-title">Đơn hoàn thành hôm nay</p>
                            <p class="tk-note-text">{{ $donHoanThanhHomNay ?? 0 }} đơn</p>
                        </div>
                    </div>

                    <div class="tk-note-item tk-huy">
                        <i class="bi bi-x-circle-fill"></i>
                        <div>
                            <p class="tk-note-title ">Đơn hủy hôm nay</p>
                            <p class="tk-note-text">{{ $donHuyHomNay ?? 0 }} đơn</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const labelsNgay = @json($labelsNgay ?? []);
            const dataDoanhThuNgay = @json($dataDoanhThuNgay ?? []);
            const labelsThang = @json($labelsThang ?? []);
            const dataDoanhThuThang = @json($dataDoanhThuThang ?? []);

            Chart.defaults.font.size = 11;
            Chart.defaults.font.family = "Inter, sans-serif";
            Chart.defaults.color = '#6b7280';

            const chartOptions = (isCurrency = false) => ({
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15,23,42,0.92)',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                const val = context.parsed.y ?? 0;
                                return isCurrency ?
                                    Number(val).toLocaleString('vi-VN') + ' ₫' :
                                    Number(val).toLocaleString('vi-VN');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 10
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#eef2f7'
                        },
                        ticks: {
                            callback: function(value) {
                                return Number(value).toLocaleString('vi-VN');
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('doanhThuChart'), {
                type: 'bar',
                data: {
                    labels: labelsNgay,
                    datasets: [{
                        label: 'Doanh thu',
                        data: dataDoanhThuNgay,
                        backgroundColor: '#6366f1',
                        borderRadius: 10,
                        barThickness: 14,
                        hoverBackgroundColor: '#4f46e5'
                    }]
                },
                options: chartOptions(true)
            });

            const ctx3 = document.getElementById('doanhThuThangChart').getContext('2d');
            const grad3 = ctx3.createLinearGradient(0, 0, 0, 320);
            grad3.addColorStop(0, 'rgba(245, 158, 11, 0.28)');
            grad3.addColorStop(1, 'rgba(245, 158, 11, 0.02)');

            new Chart(ctx3, {
                type: 'line',
                data: {
                    labels: labelsThang,
                    datasets: [{
                        label: 'Doanh thu theo tháng',
                        data: dataDoanhThuThang,
                        borderColor: '#f59e0b',
                        backgroundColor: grad3,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f59e0b',
                        fill: true,
                        tension: 0.38
                    }]
                },
                options: chartOptions(true)
            });
        });
    </script>

    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
    </script>
@endsection
