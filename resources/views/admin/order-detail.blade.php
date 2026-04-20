@extends('admin.layout')

@section('title', 'Order Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-receipt me-2"></i>Order #{{ $order->id }}</h3>
                <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body">
                <!-- Order Status Pipeline -->
                <div class="order-status-pipeline mb-4">
                    <h6 class="mb-3">Order Status</h6>
                    <div class="pipeline">
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                            $currentIndex = array_search($order->status, $statuses);
                        @endphp
                        @foreach($statuses as $index => $status)
                        <div class="pipeline-step {{ $index <= $currentIndex ? 'completed' : '' }} {{ $index == $currentIndex ? 'current' : '' }}">
                            <div class="step-icon">
                                @if($status == 'pending')
                                    <i class="bi bi-clock"></i>
                                @elseif($status == 'processing')
                                    <i class="bi bi-gear"></i>
                                @elseif($status == 'shipped')
                                    <i class="bi bi-truck"></i>
                                @elseif($status == 'delivered')
                                    <i class="bi bi-check-circle"></i>
                                @endif
                            </div>
                            <div class="step-label">{{ ucfirst($status) }}</div>
                        </div>
                        @if($index < count($statuses) - 1)
                        <div class="pipeline-connector {{ $index < $currentIndex ? 'completed' : '' }}"></div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h5 class="mb-3">Order Items</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->product && $item->product->image)
                                    <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 12px;">
                                    @else
                                    <div style="width: 50px; height: 50px; background: var(--champagne); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                        <i class="bi bi-flower1" style="color: var(--primary-gold);"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $item->product->name ?? 'Product #' . $item->product_id }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td><strong>${{ number_format($item->price * $item->quantity, 2) }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="text-end mt-3">
                    <div class="mb-2">
                        <span>Subtotal: </span>
                        <strong>${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                    <div class="mb-2">
                        <span>Shipping: </span>
                        <strong>Free</strong>
                    </div>
                    <div>
                        <span>Total: </span>
                        <strong class="text-gold" style="font-size: 1.3rem;">${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="table-card mb-4">
            <div class="card-header">
                <h3><i class="bi bi-person me-2"></i>Customer Info</h3>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            </div>
        </div>
        
        <div class="table-card mb-4">
            <div class="card-header">
                <h3><i class="bi bi-geo-alt me-2"></i>Shipping Address</h3>
            </div>
            <div class="card-body">
                <p>{{ $order->shipping_address }}</p>
            </div>
        </div>
        
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-pencil-square me-2"></i>Update Status</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.order.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-admin btn-admin-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('admin.orders') }}" class="btn btn-admin btn-admin-info w-100">
                <i class="bi bi-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.order-status-pipeline {
    background: var(--bg-main);
    border-radius: var(--border-radius);
    padding: 20px;
    border: 1px solid var(--border-color);
}

.pipeline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

.pipeline-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
    z-index: 1;
}

.step-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1.2rem;
    margin-bottom: 8px;
    transition: var(--transition);
    border: 2px solid #e9ecef;
}

.pipeline-step.completed .step-icon {
    background: var(--gradient-teal);
    color: white;
    border-color: var(--accent-teal);
}

.pipeline-step.current .step-icon {
    background: var(--gradient-gold);
    color: white;
    border-color: var(--primary-gold);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.step-label {
    font-size: 0.85rem;
    font-weight: 500;
    color: #6c757d;
    text-align: center;
}

.pipeline-step.completed .step-label {
    color: var(--accent-teal);
    font-weight: 600;
}

.pipeline-step.current .step-label {
    color: var(--primary-gold);
    font-weight: 600;
}

.pipeline-connector {
    flex: 1;
    height: 2px;
    background: #e9ecef;
    position: relative;
    top: -25px;
    z-index: 0;
}

.pipeline-connector.completed {
    background: var(--gradient-teal);
}
</style>
@endpush