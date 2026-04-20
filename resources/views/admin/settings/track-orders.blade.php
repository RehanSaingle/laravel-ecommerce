@extends('admin.layout')

@section('title', 'Track Orders')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-geo-alt me-2"></i>Track Orders</h3>
                <a href="{{ route('admin.settings') }}" class="btn btn-admin btn-admin-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-8 mx-auto">
                        <form action="{{ route('admin.settings.search-order') }}" method="GET" class="d-flex gap-2">
                            <input type="text" name="query" class="form-control" placeholder="Search by Order ID, Email or Phone" required>
                            <button type="submit" class="btn btn-admin btn-admin-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </form>
                    </div>
                </div>

                @if(request('order_id'))
                @php
                $order = App\Models\Order::find(request('order_id'));
                @endphp
                @if($order)
                <div class="order-tracking-card">
                    <div class="order-header">
                        <div>
                            <h5>Order #{{ $order->id }}</h5>
                            <p class="text-muted mb-0">{{ $order->created_at->format('M d, Y - h:i A') }}</p>
                        </div>
                        <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="order-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Customer Info</h6>
                                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                                <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Order Summary</h6>
                                <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                                <p><strong>Items:</strong> {{ $order->orderItems->count() }}</p>
                                <p><strong>Payment:</strong> {{ ucfirst($order->payment_method ?? 'COD') }}</p>
                            </div>
                        </div>
                        <hr>
                        <h6>Order Items</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="alert alert-warning">Order not found.</div>
                @endif
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <h5 class="mt-4 mb-3">Recent Orders</h5>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>
                                    <div>
                                        <strong>{{ $order->customer_name }}</strong><br>
                                        <small class="text-muted">{{ $order->customer_email }}</small>
                                    </div>
                                </td>
                                <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                <td>
                                    <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.order.detail', $order->id) }}" class="btn btn-sm btn-admin btn-admin-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($orders->hasPages())
                <div class="pagination-custom">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.order-tracking-card {
    background: linear-gradient(135deg, #f8f9fa, #fff);
    border-radius: 15px;
    padding: 25px;
    border: 1px solid #e9ecef;
}
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.order-header h5 {
    margin: 0;
    color: #333;
}
.order-body h6 {
    color: #333;
    margin-bottom: 10px;
}
.order-body p {
    margin-bottom: 5px;
    color: #666;
}
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}
.status-badge.status-pending { background: #fff3cd; color: #856404; }
.status-badge.status-processing { background: #cce5ff; color: #004085; }
.status-badge.status-shipped { background: #d1ecf1; color: #0c5460; }
.status-badge.status-delivered { background: #d4edda; color: #155724; }
.status-badge.status-cancelled { background: #f8d7da; color: #721c24; }
</style>
@endsection
