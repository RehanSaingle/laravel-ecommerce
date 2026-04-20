@extends('frontend.layout')

@section('title', 'Order #' . $order->id . ' - Luxe Essence')

@section('content')

<!-- Order Detail Slider -->
<div class="royal-slider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Order</span>
                <h2>Order Details</h2>
                <p>View your order information</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Status</span>
                <h2>Track Order</h2>
                <p>Check your order status</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Delivery</span>
                <h2>Shipping Info</h2>
                <p>Your order is on its way</p>
            </div>
        </div>
    </div>
    <div class="royal-nav">
        <button class="royal-dot active"></button>
        <button class="royal-dot"></button>
        <button class="royal-dot"></button>
    </div>
</div>

<style>
    .order-detail-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .order-header {
        border-bottom: 2px solid #D4AF37;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    
    .order-id {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: #D4AF37;
    }
    
    .status-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
    }
    
    .info-card {
        background: #FAFAFA;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
    }
    
    .info-card h6 {
        color: #D4AF37;
        font-family: 'Montserrat', sans-serif;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }
    
    .product-item {
        background: #FAFAFA;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
    }
    
    .product-item img {
        border-radius: 10px;
        object-fit: cover;
    }
</style>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">My Account</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Orders</a></li>
            <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
        </ol>
    </nav>
    
    <div class="order-detail-card">
        <div class="order-header d-flex justify-content-between align-items-center">
            <div>
                <span class="order-id">Order #{{ $order->id }}</span>
                <small class="text-muted d-block">Placed on {{ $order->created_at->format('F d, Y at h:i A') }}</small>
            </div>
            <span class="status-badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="info-card">
                    <h6><i class="bi bi-person me-2"></i>Customer Details</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p class="mb-0"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="info-card">
                    <h6><i class="bi bi-geo-alt me-2"></i>Shipping Address</h6>
                    <p class="mb-0">{{ $order->shipping_address }}</p>
                </div>
            </div>
        </div>
        
        <h5 class="mb-4">Order Items</h5>
        
        @foreach($order->orderItems as $item)
        <div class="product-item">
            <div class="row align-items-center">
                <div class="col-md-2">
                    @if($item->product && $item->product->image)
                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="img-fluid" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <h6 class="mb-1">{{ $item->product->name ?? 'Product Deleted' }}</h6>
                    <small class="text-muted">Qty: {{ $item->quantity }}</small>
                </div>
                <div class="col-md-4 text-end">
                    <strong class="text-gold">{{ formatCurrency($item->price * $item->quantity, 0) }}</strong>
                    <small class="text-muted d-block">{{ formatCurrency($item->price, 0) }} each</small>
                </div>
            </div>
        </div>
        @endforeach
        
        <div class="row mt-4">
            <div class="col-md-6">
                @if($order->status === 'pending')
                    <p class="text-muted"><i class="bi bi-info-circle me-2"></i>Your order is being reviewed and will be processed soon.</p>
                @elseif($order->status === 'processing')
                    <p class="text-info"><i class="bi bi-gear me-2"></i>Your order is being prepared for shipment.</p>
                @elseif($order->status === 'shipped')
                    <p class="text-primary"><i class="bi bi-truck me-2"></i>Your order has been shipped and is on its way!</p>
                @elseif($order->status === 'delivered')
                    <p class="text-success"><i class="bi bi-check-circle me-2"></i>Your order has been delivered. Thank you for shopping with us!</p>
                @elseif($order->status === 'cancelled')
                    <p class="text-danger"><i class="bi bi-x-circle me-2"></i>This order has been cancelled.</p>
                @endif
            </div>
            <div class="col-md-6">
                <div class="text-end">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>{{ formatCurrency($order->total_amount, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong class="fs-5">Total:</strong>
                        <strong class="fs-5 text-gold">{{ formatCurrency($order->total_amount, 0) }}</strong>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
            <a href="{{ route('track') }}" class="btn btn-gold ms-2">
                <i class="bi bi-search me-2"></i>Track Order
            </a>
        </div>
    </div>
</div>
@endsection
