@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="dashboard-pro">
    <div class="dashboard-hero table-card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="mb-1"><i class="bi bi-grid-1x2-fill me-2"></i>Business Overview</h3>
                <p class="text-muted mb-0">Realtime operational insights connected to live database metrics.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="live-pill"><span class="live-dot"></span> Live</span>
                <button class="btn btn-outline btn-sm" id="refreshDashboardBtn"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                <a href="{{ route('admin.analytics') }}" class="btn btn-primary btn-sm"><i class="bi bi-graph-up-arrow me-1"></i>Analytics</a>
            </div>
        </div>
    </div>

    <div class="metrics-grid mb-4">
        <div class="metric-card orders">
            <div class="metric-icon"><i class="bi bi-bag-check"></i></div>
            <div class="metric-content">
                <h4 id="dashTotalOrders">{{ number_format($totalOrders ?? ($stats['total_orders'] ?? 0)) }}</h4>
                <p>Total Orders</p>
                <small id="dashTodayOrders">{{ $todayOrders ?? ($stats['orders_today'] ?? 0) }} today</small>
            </div>
        </div>
        <div class="metric-card revenue">
            <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="metric-content">
                <h4 id="dashTotalRevenue">{{ formatCurrency($totalRevenue ?? ($stats['total_revenue'] ?? 0)) }}</h4>
                <p>Total Revenue</p>
                <small id="dashTodayRevenue">{{ formatCurrency($todayRevenue ?? ($stats['revenue_today'] ?? 0)) }} today</small>
            </div>
        </div>
        <div class="metric-card customers">
            <div class="metric-icon"><i class="bi bi-people"></i></div>
            <div class="metric-content">
                <h4 id="dashTotalCustomers">{{ number_format($totalCustomers ?? ($stats['total_customers'] ?? 0)) }}</h4>
                <p>Customers</p>
                <small id="dashNewCustomers">+{{ $newCustomers ?? ($stats['new_customers'] ?? 0) }} new</small>
            </div>
        </div>
        <div class="metric-card products">
            <div class="metric-icon"><i class="bi bi-box-seam"></i></div>
            <div class="metric-content">
                <h4 id="dashTotalProducts">{{ number_format($totalProducts ?? ($stats['total_products'] ?? 0)) }}</h4>
                <p>Products</p>
                <small id="dashActiveProducts">{{ $activeProducts ?? ($stats['active_products'] ?? 0) }} active</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="table-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3><i class="bi bi-clock-history me-2"></i>Recent Orders</h3>
                    <a href="{{ route('admin.orders') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="customer-avatar">{{ strtoupper(substr($order->customer_name ?? 'C', 0, 1)) }}</div>
                                            <div>
                                                <div class="fw-semibold" style="font-size:.86rem;">{{ $order->customer_name }}</div>
                                                <small class="text-muted">{{ Str::limit($order->customer_email ?? '', 28) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($order->status) {
                                                'pending' => 'bg-warning text-dark',
                                                'processing' => 'bg-info text-dark',
                                                'shipped' => 'bg-primary',
                                                'delivered' => 'bg-success',
                                                'cancelled' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td><strong>{{ formatCurrency($order->total_amount) }}</strong></td>
                                    <td><small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small></td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">No recent orders</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="table-card mb-4">
                <div class="card-header"><h3><i class="bi bi-lightning me-2"></i>Quick Actions</h3></div>
                <div class="card-body p-3">
                    <div class="action-grid">
                        <a href="{{ route('admin.products') }}" class="action-box"><i class="bi bi-plus-circle"></i><span>Add Product</span></a>
                        <a href="{{ route('admin.categories') }}" class="action-box"><i class="bi bi-folder-plus"></i><span>Add Category</span></a>
                        <a href="{{ route('admin.orders') }}" class="action-box"><i class="bi bi-truck"></i><span>View Orders</span></a>
                        <a href="{{ route('admin.settings') }}" class="action-box"><i class="bi bi-gear"></i><span>Settings</span></a>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="card-header"><h3><i class="bi bi-bar-chart me-2"></i>Operational Status</h3></div>
                <div class="card-body p-3">
                    <div class="status-item"><span>Pending Orders</span><strong id="dashPendingOrders">{{ $pendingOrders ?? ($stats['pending_orders'] ?? 0) }}</strong></div>
                    <div class="status-item"><span>Low Stock</span><strong id="dashLowStock">{{ $lowStockProducts ?? ($stats['low_stock'] ?? 0) }}</strong></div>
                    <div class="status-item"><span>Out of Stock</span><strong id="dashOutStock">{{ $outOfStockProducts ?? ($stats['outOfStockProducts'] ?? 0) }}</strong></div>
                    <div class="status-item"><span>Processing</span><strong id="dashProcessing">{{ $processingOrders ?? ($stats['processingOrders'] ?? 0) }}</strong></div>
                    <div class="status-item"><span>Delivered</span><strong id="dashDelivered">{{ $deliveredOrders ?? ($stats['completedOrders'] ?? 0) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-hero .card-body { background: radial-gradient(circle at top right, rgba(37,99,235,0.16), transparent 35%), linear-gradient(180deg, #fff, #f8fafc); }
.live-pill { display:inline-flex; align-items:center; gap:6px; border:1px solid #bfdbfe; background:#eff6ff; color:#1e3a8a; border-radius:999px; padding:5px 10px; font-size:.78rem; }
.live-dot { width:8px; height:8px; border-radius:50%; background:#22c55e; box-shadow:0 0 0 0 rgba(34,197,94,0.7); animation:pulse 2s infinite; }
@keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(34,197,94,.7)} 70%{box-shadow:0 0 0 8px rgba(34,197,94,0)} 100%{box-shadow:0 0 0 0 rgba(34,197,94,0)} }

.metrics-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
.metric-card { border-radius:14px; padding:14px; border:1px solid #e2e8f0; background:#fff; display:flex; gap:12px; align-items:center; box-shadow:0 10px 22px rgba(2,6,23,.05); }
.metric-card.orders { background:linear-gradient(180deg,#fff,#eff6ff); }
.metric-card.revenue { background:linear-gradient(180deg,#fff,#ecfeff); }
.metric-card.customers { background:linear-gradient(180deg,#fff,#f5f3ff); }
.metric-card.products { background:linear-gradient(180deg,#fff,#f0fdf4); }
.metric-icon { width:50px; height:50px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
.orders .metric-icon { background:#dbeafe; color:#1d4ed8; }
.revenue .metric-icon { background:#cffafe; color:#0e7490; }
.customers .metric-icon { background:#ede9fe; color:#6d28d9; }
.products .metric-icon { background:#dcfce7; color:#15803d; }
.metric-content h4 { margin:0; font-size:1.35rem; font-weight:800; color:#0f172a; }
.metric-content p { margin:2px 0; color:#334155; font-weight:600; font-size:.82rem; }
.metric-content small { color:#64748b; font-size:.76rem; }

.customer-avatar { width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; }
.action-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.action-box { display:flex; align-items:center; gap:8px; justify-content:center; padding:12px 10px; border-radius:10px; background:#f8fafc; border:1px solid #e2e8f0; color:#0f172a; text-decoration:none; font-size:.82rem; font-weight:600; }
.action-box:hover { background:#eef2ff; border-color:#c7d2fe; color:#3730a3; }
.status-item { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #e2e8f0; }
.status-item:last-child { border-bottom:none; }
.status-item span { color:#64748b; font-size:.85rem; }
.status-item strong { color:#0f172a; font-size:1rem; }

@media (max-width:1200px){ .metrics-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media (max-width:768px){
  .metrics-grid { grid-template-columns:1fr; }
  .dashboard-hero .card-body { flex-direction:column; align-items:flex-start !important; }
  .action-grid { grid-template-columns:1fr; }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const refreshBtn = document.getElementById('refreshDashboardBtn');

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    async function refreshDashboard() {
        if (refreshBtn) {
            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Refreshing';
        }
        try {
            const res = await fetch('{{ route('admin.dashboard') }}?ajax=1', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const data = await res.json();

            setText('dashTotalOrders', Number(data.total_orders || data.totalOrders || 0).toLocaleString());
            setText('dashTodayOrders', `${data.orders_today || data.todayOrders || 0} today`);
            setText('dashTotalRevenue', new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Number(data.total_revenue || data.totalRevenue || 0)));
            setText('dashTodayRevenue', `${new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Number(data.revenue_today || data.todayRevenue || 0))} today`);
            setText('dashTotalCustomers', Number(data.total_customers || data.totalCustomers || 0).toLocaleString());
            setText('dashNewCustomers', `+${data.new_customers || 0} new`);
            setText('dashTotalProducts', Number(data.total_products || data.totalProducts || 0).toLocaleString());
            setText('dashActiveProducts', `${data.active_products || data.activeProducts || 0} active`);
            setText('dashPendingOrders', data.pending_orders || data.pendingOrders || 0);
            setText('dashLowStock', data.low_stock || data.lowStockProducts || 0);
            setText('dashOutStock', data.outOfStockProducts || 0);
            setText('dashProcessing', data.processingOrders || 0);
            setText('dashDelivered', data.completedOrders || 0);

            if (typeof showToast === 'function') showToast('success', 'Dashboard refreshed');
        } catch (error) {
            if (typeof showToast === 'function') showToast('danger', 'Dashboard refresh failed');
        } finally {
            if (refreshBtn) {
                refreshBtn.disabled = false;
                refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Refresh';
            }
        }
    }

    refreshBtn?.addEventListener('click', refreshDashboard);
    setInterval(refreshDashboard, 45000);
});
</script>
@endpush
