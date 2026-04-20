@extends('admin.layout')
@section('title', 'Analytics Dashboard')

@section('content')
<div class="analytics-pro">
    <div class="analytics-hero table-card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="mb-1"><i class="bi bi-graph-up-arrow me-2"></i>Performance Analytics</h3>
                <p class="text-muted mb-0">Live revenue, orders, product health, category distribution, and operational score.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="live-pill"><span class="live-dot"></span> Secure Live Feed</span>
                <button class="btn btn-outline btn-sm" id="refreshAnalyticsBtn"><i class="bi bi-arrow-repeat me-1"></i>Refresh</button>
            </div>
        </div>
    </div>

    <div class="metrics-grid mb-4">
        <div class="metric-card orders">
            <div class="metric-icon"><i class="bi bi-bag-check"></i></div>
            <div class="metric-content">
                <h4 id="statTotalOrders">{{ number_format($totalOrders) }}</h4>
                <p>Total Orders</p>
                <small id="statTodayOrders">{{ $todayOrders }} today</small>
            </div>
        </div>
        <div class="metric-card revenue">
            <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="metric-content">
                <h4 id="statTotalRevenue">{{ formatCurrency($totalRevenue) }}</h4>
                <p>Total Revenue</p>
                <small id="statTodayRevenue">{{ formatCurrency($todayRevenue) }} today</small>
            </div>
        </div>
        <div class="metric-card customers">
            <div class="metric-icon"><i class="bi bi-people"></i></div>
            <div class="metric-content">
                <h4 id="statTotalCustomers">{{ number_format($totalCustomers) }}</h4>
                <p>Customers</p>
                <small id="statNewCustomers">+{{ $newCustomers }} new</small>
            </div>
        </div>
        <div class="metric-card products">
            <div class="metric-icon"><i class="bi bi-box-seam"></i></div>
            <div class="metric-content">
                <h4 id="statTotalProducts">{{ number_format($totalProducts) }}</h4>
                <p>Products</p>
                <small id="statActiveProducts">{{ $activeProducts }} active</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="table-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3><i class="bi bi-graph-up me-2"></i>Revenue Trend</h3>
                    <form method="GET" class="d-flex align-items-center gap-2">
                        <select name="days" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="7" {{ $days == 7 ? 'selected' : '' }}>7 Days</option>
                            <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Days</option>
                            <option value="90" {{ $days == 90 ? 'selected' : '' }}>90 Days</option>
                        </select>
                        <small id="analyticsLiveStatus" class="text-muted">Live refresh every 30s</small>
                    </form>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="90"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="table-card h-100">
                <div class="card-header"><h3><i class="bi bi-shield-check me-2"></i>Security & Operations Score</h3></div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    @php
                        $scoreBase = 100;
                        $scoreBase -= min(30, (int)$outOfStock * 2);
                        $scoreBase -= min(20, (int)$pendingOrders);
                        $scoreBase -= min(15, max(0, (int)$processingOrders - 10));
                        $opsScore = max(45, min(100, $scoreBase));
                    @endphp
                    <div class="score-ring" style="--score: {{ $opsScore }};">
                        <div class="score-inner">
                            <strong id="opsScoreValue">{{ $opsScore }}%</strong>
                            <small>Operational Score</small>
                        </div>
                    </div>
                    <div class="w-100 mt-3">
                        <div class="status-item"><span>Pending</span><strong id="statPendingOrders">{{ $pendingOrders }}</strong></div>
                        <div class="status-item"><span>Processing</span><strong id="statProcessingOrders">{{ $processingOrders }}</strong></div>
                        <div class="status-item"><span>Delivered</span><strong id="statDeliveredOrders">{{ $deliveredOrders }}</strong></div>
                        <div class="status-item"><span>Out of Stock</span><strong id="statOutOfStock">{{ $outOfStock }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="table-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3><i class="bi bi-clock-history me-2"></i>Recent Orders</h3>
                    <a href="{{ route('admin.orders') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>
                                    <strong style="font-size:13px;">{{ $order->customer_name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($order->customer_email, 25) }}</small>
                                </td>
                                <td><strong>{{ formatCurrency($order->total_amount) }}</strong></td>
                                <td>
                                    @php
                                        $statusClass = match($order->status) {
                                            'pending' => 'warning text-dark',
                                            'processing' => 'info text-dark',
                                            'shipped' => 'primary',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td><small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No orders yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="table-card h-100">
                <div class="card-header"><h3><i class="bi bi-trophy me-2"></i>Top Products</h3></div>
                <div class="card-body p-0">
                    <div class="top-products-list">
                        @forelse($topProducts as $index => $item)
                        <div class="top-product-item">
                            <span class="rank">{{ $index + 1 }}</span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold" style="font-size:.86rem;">{{ $item['product'] ? Str::limit($item['product']->name, 40) : 'Deleted product' }}</div>
                                <small class="text-muted">{{ $item['total_sold'] }} sold</small>
                            </div>
                            <div class="bar"><div class="fill" style="width: {{ $loop->first ? '100%' : max(18, 95 - ($index * 12)) }}%"></div></div>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted">No sales data</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="table-card h-100">
                <div class="card-header"><h3><i class="bi bi-pie-chart me-2"></i>Category Sales Mix</h3></div>
                <div class="card-body">
                    <div class="category-chart-wrap">
                        <canvas id="categoryChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-card h-100">
                <div class="card-header"><h3><i class="bi bi-lightning-charge me-2"></i>Quick Stats</h3></div>
                <div class="card-body">
                    <div class="status-item"><span>Total Categories</span><strong id="statTotalCategories">{{ $totalCategories }}</strong></div>
                    <div class="status-item"><span>Active Products</span><strong id="quickActiveProducts">{{ $activeProducts }}</strong></div>
                    <div class="status-item"><span>Out of Stock</span><strong id="quickOutOfStock">{{ $outOfStock }}</strong></div>
                    <div class="status-item"><span>New Customers</span><strong id="quickNewCustomers">+{{ $newCustomers }}</strong></div>
                    <div class="status-item"><span>Pending Orders</span><strong id="quickPendingOrders">{{ $pendingOrders }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.analytics-hero .card-body { background: radial-gradient(circle at right top, rgba(59,130,246,.18), transparent 40%), linear-gradient(180deg,#fff,#f8fafc); }
.live-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:999px; border:1px solid #bfdbfe; background:#eff6ff; color:#1e3a8a; font-size:.78rem; }
.live-dot { width:8px; height:8px; border-radius:50%; background:#22c55e; box-shadow:0 0 0 0 rgba(34,197,94,.7); animation:pulse 2s infinite; }
@keyframes pulse { 0% { box-shadow:0 0 0 0 rgba(34,197,94,.7);} 70% { box-shadow:0 0 0 8px rgba(34,197,94,0);} 100% { box-shadow:0 0 0 0 rgba(34,197,94,0);} }

.metrics-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
.metric-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px; display:flex; align-items:center; gap:12px; box-shadow:0 8px 22px rgba(2,6,23,.05); }
.metric-card.orders { background:linear-gradient(180deg,#fff,#eff6ff); }
.metric-card.revenue { background:linear-gradient(180deg,#fff,#ecfeff); }
.metric-card.customers { background:linear-gradient(180deg,#fff,#f5f3ff); }
.metric-card.products { background:linear-gradient(180deg,#fff,#f0fdf4); }
.metric-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem; }
.orders .metric-icon { background:#dbeafe; color:#1d4ed8; }
.revenue .metric-icon { background:#cffafe; color:#0e7490; }
.customers .metric-icon { background:#ede9fe; color:#6d28d9; }
.products .metric-icon { background:#dcfce7; color:#15803d; }
.metric-content h4 { margin:0; font-size:1.35rem; font-weight:800; color:#0f172a; }
.metric-content p { margin:2px 0; font-size:.82rem; color:#334155; font-weight:600; }
.metric-content small { color:#64748b; font-size:.76rem; }

.score-ring {
    width: 132px;
    aspect-ratio: 1;
    border-radius: 50%;
    background: conic-gradient(from -90deg, #22c55e 0%, #06b6d4 35%, #8b5cf6 65%, #f59e0b calc(var(--score) * 1%), #e2e8f0 0);
    display: grid;
    place-items: center;
    position: relative;
}
.score-ring::before {
    content: "";
    width: 74%;
    aspect-ratio: 1;
    background: #fff;
    border-radius: 50%;
    position: absolute;
}
.score-inner { position: relative; text-align: center; z-index: 1; }
.score-inner strong { font-size: 1.65rem; color: #0f172a; }
.score-inner small { display:block; color:#64748b; font-size:.76rem; }

.status-item { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #e2e8f0; }
.status-item:last-child { border-bottom:none; }
.status-item span { color:#64748b; font-size:.85rem; }
.status-item strong { color:#0f172a; font-size:1rem; }

.top-products-list { padding:10px 0; }
.top-product-item { display:flex; align-items:center; gap:10px; padding:10px 14px; }
.top-product-item .rank { width:26px; height:26px; border-radius:8px; background:#eef2ff; color:#3730a3; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.76rem; }
.top-product-item .bar { width:64px; height:5px; background:#e2e8f0; border-radius:99px; overflow:hidden; }
.top-product-item .fill { height:100%; background:linear-gradient(90deg,#3b82f6,#22c55e); }

.category-chart-wrap {
    max-width: 360px;
    margin: 0 auto;
    padding: 4px;
    border-radius: 14px;
    background: radial-gradient(circle at top, rgba(59,130,246,0.08), transparent 60%);
}

@media (max-width:1200px){ .metrics-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media (max-width:768px){
  .metrics-grid { grid-template-columns:1fr; }
  .analytics-hero .card-body { flex-direction:column; align-items:flex-start !important; }
  .score-ring { width:108px; }
  .score-inner strong { font-size: 1.25rem; }
  .category-chart-wrap { max-width: 260px; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart')?.getContext('2d');
    const categoryCtx = document.getElementById('categoryChart')?.getContext('2d');
    const liveStatus = document.getElementById('analyticsLiveStatus');
    const refreshBtn = document.getElementById('refreshAnalyticsBtn');
    let revenueChart = null;

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    function recalcScore(stats) {
        let score = 100;
        score -= Math.min(30, Number(stats.outOfStock || 0) * 2);
        score -= Math.min(20, Number(stats.pendingOrders || 0));
        score -= Math.min(15, Math.max(0, Number(stats.processingOrders || 0) - 10));
        score = Math.max(45, Math.min(100, score));
        document.querySelector('.score-ring')?.style.setProperty('--score', String(score));
        setText('opsScoreValue', `${score}%`);
    }

    function applyLiveStats(stats) {
        setText('statTotalOrders', stats.totalOrdersFormatted);
        setText('statTodayOrders', `${stats.todayOrders} today`);
        setText('statTotalRevenue', stats.totalRevenueFormatted);
        setText('statTodayRevenue', `${stats.todayRevenueFormatted} today`);
        setText('statTotalCustomers', stats.totalCustomersFormatted);
        setText('statNewCustomers', `+${stats.newCustomers} new`);
        setText('statTotalProducts', stats.totalProductsFormatted);
        setText('statActiveProducts', `${stats.activeProducts} active`);
        setText('statPendingOrders', stats.pendingOrders);
        setText('statProcessingOrders', stats.processingOrders);
        setText('statDeliveredOrders', stats.deliveredOrders);
        setText('statOutOfStock', stats.outOfStock);
        setText('statTotalCategories', stats.totalCategories);
        setText('quickActiveProducts', stats.activeProducts);
        setText('quickOutOfStock', stats.outOfStock);
        setText('quickNewCustomers', `+${stats.newCustomers}`);
        setText('quickPendingOrders', stats.pendingOrders);
        recalcScore(stats);
    }

    async function refreshLiveData(manual = false) {
        if (refreshBtn && manual) {
            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Refreshing';
        }
        try {
            const url = `{{ route('admin.analytics.live') }}?days={{ $days }}`;
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success) return;

            applyLiveStats(payload.stats);
            if (revenueChart) {
                revenueChart.data.labels = payload.chart.labels || [];
                revenueChart.data.datasets[0].data = payload.chart.data || [];
                revenueChart.update();
            }
            if (liveStatus) liveStatus.textContent = `Live updated: ${payload.updated_at}`;
            if (manual && typeof showToast === 'function') showToast('success', 'Analytics refreshed');
        } catch (error) {
            if (liveStatus) liveStatus.textContent = 'Live refresh failed (retrying...)';
            if (manual && typeof showToast === 'function') showToast('danger', 'Refresh failed');
        } finally {
            if (refreshBtn && manual) {
                refreshBtn.disabled = false;
                refreshBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i>Refresh';
            }
        }
    }

    if (ctx) {
        revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Revenue',
                    data: @json($chartData),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return '$' + value.toLocaleString(); }
                        }
                    }
                }
            }
        });
    }

    if (categoryCtx) {
        const categoryLabels = @json(($salesByCategory ?? collect())->pluck('name')->values());
        const categoryValues = @json(($salesByCategory ?? collect())->pluck('total_sold')->values());
        const totalCategoryUnits = categoryValues.reduce((sum, val) => sum + Number(val || 0), 0);
        const categoryColors = ['#2563eb', '#14b8a6', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4', '#84cc16', '#f97316', '#a855f7', '#0ea5e9'];

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: categoryLabels.map((_, i) => categoryColors[i % categoryColors.length]),
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 14,
                    radius: '88%'
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 14,
                            font: { size: 11, weight: '600' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = Number(context.raw || 0);
                                const percent = totalCategoryUnits > 0 ? ((value / totalCategoryUnits) * 100).toFixed(1) : '0.0';
                                return `${context.label}: ${value} units (${percent}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    refreshBtn?.addEventListener('click', () => refreshLiveData(true));
    setInterval(() => refreshLiveData(false), 30000);
});
</script>
@endpush
