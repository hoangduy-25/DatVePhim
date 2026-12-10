@extends('layouts.admin')

@section('title', 'Báo cáo & Doanh thu — PTFilm Admin')
@section('page_title', 'Báo cáo & Doanh thu')
@section('page_subtitle', 'Thống kê doanh thu theo thời gian, phim và cụm rạp (UC-55 → UC-57)')

@section('content')
<div class="space-y-6" x-data="{ mode: 'daily' }">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                <span>Doanh thu tháng 12</span>
                <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">
                {{ number_format($stats['kpis']['monthly_revenue'], 0, ',', '.') }}đ
            </div>
            <div class="text-xs text-emerald-600 font-medium mt-1">+12,7% so với tháng trước</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                <span>Tổng vé đã bán</span>
                <i data-lucide="ticket" class="w-4 h-4 text-blue-600"></i>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">
                {{ number_format($stats['kpis']['tickets_sold'], 0, ',', '.') }}
            </div>
            <div class="text-xs text-slate-500 mt-1">Tỉ lệ lấp đầy TB: 74%</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                <span>Phim đang chiếu</span>
                <i data-lucide="film" class="w-4 h-4 text-slate-700"></i>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['kpis']['active_movies'] }}</div>
            <div class="text-xs text-slate-500 mt-1">2 phim sắp khởi chiếu</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                <span>Yêu cầu hoàn tiền</span>
                <i data-lucide="rotate-ccw" class="w-4 h-4 text-amber-600"></i>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">{{ $stats['kpis']['pending_refunds'] }}</div>
            <div class="text-xs mt-1">
                <a href="{{ route('admin.bookings.index') }}?tab=refunds" class="text-[#1e5bf0] font-medium hover:underline">Xử lý ngay →</a>
            </div>
        </div>
    </div>

    <!-- Revenue Chart (UC-55) -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Biểu đồ doanh thu (triệu VNĐ)</h2>
                <p class="text-xs text-slate-500">Tổng hợp từ các đơn đặt vé đã thanh toán</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="inline-flex rounded-lg bg-slate-100 p-1 text-xs font-medium">
                    <button @click="mode = 'daily'; window.updateRevenueChart('daily')"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer"
                            :class="mode === 'daily' ? 'bg-white text-slate-900 shadow-sm font-semibold' : 'text-slate-600'">
                        7 ngày gần nhất
                    </button>
                    <button @click="mode = 'monthly'; window.updateRevenueChart('monthly')"
                            class="px-3 py-1.5 rounded-md transition cursor-pointer"
                            :class="mode === 'monthly' ? 'bg-white text-slate-900 shadow-sm font-semibold' : 'text-slate-600'">
                        6 tháng gần nhất
                    </button>
                </div>
                <button @click="showToast('Đang xuất file bao_cao_doanh_thu_PTFilm.xlsx (Demo)', 'success')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Xuất Excel</span>
                </button>
            </div>
        </div>
        <div class="h-72">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Revenue by Movie & Cinema (UC-56) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Doanh thu theo Phim</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-sm text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th>Tên phim</th>
                            <th class="text-right">Số vé</th>
                            <th class="text-right">Lấp đầy</th>
                            <th class="text-right">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($stats['by_movie'] as $row)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $row['title'] }}</td>
                                <td class="text-right text-slate-600">{{ number_format($row['tickets']) }}</td>
                                <td class="text-right">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">{{ $row['occupancy'] }}%</span>
                                </td>
                                <td class="text-right font-bold text-slate-900">{{ number_format($row['revenue'], 0, ',', '.') }}đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Doanh thu theo Cụm rạp</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($stats['by_cinema'] as $c)
                    <div class="p-4 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-bold text-slate-900">{{ $c['name'] }}</div>
                            <div class="text-slate-500 mt-0.5">{{ $c['city'] }} · {{ number_format($c['tickets']) }} vé</div>
                        </div>
                        <div class="font-extrabold text-slate-900">{{ number_format($c['revenue'], 0, ',', '.') }}đ</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const stats = @js($stats);
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: stats.daily_labels,
            datasets: [{
                label: 'Doanh thu (triệu VNĐ)',
                data: stats.daily_values,
                backgroundColor: '#1e5bf0',
                borderRadius: 6,
                maxBarThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    window.updateRevenueChart = function(mode) {
        if (mode === 'daily') {
            chart.data.labels = stats.daily_labels;
            chart.data.datasets[0].data = stats.daily_values;
        } else {
            chart.data.labels = stats.monthly_labels;
            chart.data.datasets[0].data = stats.monthly_values;
        }
        chart.update();
    };
});
</script>
@endpush
