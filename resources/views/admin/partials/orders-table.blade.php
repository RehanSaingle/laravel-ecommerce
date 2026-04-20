<style>
:root {
    --order-primary: linear-gradient(135deg, #667eea, #764ba2);
    --order-success: linear-gradient(135deg, #10b981, #34d399);
    --order-warning: linear-gradient(135deg, #f59e0b, #fbbf24);
    --order-danger: linear-gradient(135deg, #ef4444, #f87171);
    --order-info: linear-gradient(135deg, #06b6d4, #22d3ee);
}

.orders-hero {
    background: white;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
    border: 1px solid #e5e7eb;
}

.stat-order {
    border-radius: 12px;
    padding: 14px;
    text-align: center;
    color: white;
}

.order-select {
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.order-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    outline: none;
}

.order-select.pending { background: #fef3c7; color: #92400e; }
.order-select.processing { background: #dbeafe; color: #1e40af; }
.order-select.shipped { background: #e0e7ff; color: #5b21b6; }
.order-select.delivered { background: #d1fae5; color: #065f46; }
.order-select.cancelled { background: #fee2e2; color: #991b1b; }

.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.status-badge.pending { background: #fef3c7; color: #92400e; }
.status-badge.processing { background: #dbeafe; color: #1e40af; }
.status-badge.shipped { background: #e0e7ff; color: #5b21b6; }
.status-badge.delivered { background: #d1fae5; color: #065f46; }
.status-badge.cancelled { background: #fee2e2; color: #991b1b; }

.payment-select {
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 11px;
}
.payment-select.paid { background: #d1fae5; color: #065f46; }
.payment-select.pending { background: #fee2e2; color: #991b1b; }
.payment-select.failed { background: #fee2e2; color: #991b1b; }

.payment-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
}
.payment-badge.paid { background: #10b981; color: white; }
.payment-badge.pending { background: #f59e0b; color: white; }
.payment-badge.failed { background: #ef4444; color: white; }

.order-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}
.order-action-btn.edit {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
}
.order-action-btn.edit:hover {
    background: #667eea;
    color: white;
}

.quick-update {
    display: flex;
    align-items: center;
    gap: 8px;
}
.quick-update select {
    min-width: 110px;
}

.search-box {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 13px;
    transition: all 0.2s;
}
.search-box:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    outline: none;
}

@media (max-width: 768px) {
    .quick-update {
        flex-direction: column;
        align-items: flex-start;
    }
    .quick-update select {
        width: 100%;
    }
}
</style>

<div class="orders-hero">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="stat-order" style="background: var(--order-primary);">
                <h4 class="mb-0">{{ $orders->total() }}</h4>
                <small>Total Orders</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-order" style="background: var(--order-warning);">
                <h4 class="mb-0">{{ $orders->where('status', 'pending')->count() }}</h4>
                <small>Pending</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-order" style="background: var(--order-success);">
                <h4 class="mb-0">{{ $orders->where('status', 'delivered')->count() }}</h4>
                <small>Delivered</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-order" style="background: var(--order-danger);">
                <h4 class="mb-0">{{ $orders->where('status', 'cancelled')->count() }}</h4>
                <small>Cancelled</small>
            </div>
        </div>
    </div>
</div>

<table class="table table-hover mb-0">
    <thead>
        <tr>
            <th style="width: 60px;">#ID</th>
            <th>Customer</th>
            <th style="width: 80px;">Items</th>
            <th style="width: 100px;">Total</th>
            <th style="min-width: 130px;">Order Status</th>
            <th style="min-width: 130px;">Payment</th>
            <th style="width: 90px;">Date</th>
            <th style="width: 60px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td><strong>#{{ $order->id }}</strong></td>
            <td>
                <div>
                    <strong style="font-size: 13px;">{{ $order->customer_name }}</strong>
                    <br><small class="text-muted">{{ $order->customer_email }}</small>
                </div>
            </td>
            <td>
                <span class="badge bg-secondary">{{ $order->orderItems->count() ?? 0 }}</span>
            </td>
            <td>
                <strong>${{ number_format($order->total_amount ?? 0, 2) }}</strong>
            </td>
            <td>
                <div class="quick-update">
                    <select class="order-select {{ $order->status ?? 'pending' }} quick-status" 
                            data-id="{{ $order->id }}" 
                            data-previous="{{ $order->status }}">
                        <option value="pending" {{ ($order->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ ($order->status ?? 'pending') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ ($order->status ?? 'pending') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ ($order->status ?? 'pending') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ ($order->status ?? 'pending') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <span class="status-badge {{ $order->status ?? 'pending' }}">
                        <i class="bi bi-{{ $order->status == 'delivered' ? 'check-circle' : ($order->status == 'cancelled' ? 'x-circle' : ($order->status == 'shipped' ? 'truck' : 'clock')) }}"></i>
                    </span>
                </div>
            </td>
            <td>
                <div class="quick-update">
                    <select class="payment-select quick-payment" 
                            data-id="{{ $order->id }}" 
                            data-previous="{{ $order->payment_status ?? 'pending' }}">
                        <option value="paid" {{ ($order->payment_status ?? 'pending') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="pending" {{ ($order->payment_status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ ($order->payment_status ?? 'pending') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    @if(($order->payment_method ?? ''))
                    <small class="text-muted">{{ $order->payment_method }}</small>
                    @endif
                </div>
            </td>
            <td>{{ $order->created_at ? $order->created_at->format('M d') : 'N/A' }}</td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.order.detail', $order->id) }}" class="order-action-btn edit">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-2">No orders yet</p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>