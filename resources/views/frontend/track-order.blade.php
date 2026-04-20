@extends('frontend.layout')

@section('content')
<section class="track-hero-slider">
    <div class="track-hero-slide active" style="background-image:url('https://images.unsplash.com/photo-1545239351-1141bd82e8a6?w=2560&q=95&fm=jpg&fit=crop');">
        <div class="track-hero-overlay"></div>
        <div class="track-hero-inner">
            <div class="container-fluid px-3 px-xl-5">
                <div class="track-hero-card">
                    <span class="track-hero-tag">Track Order</span>
                    <h1>Beautiful Order Tracking</h1>
                    <p>Check your order progress in a clean, modern, 4K-style layout.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="track-hero-slide" style="background-image:url('https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=2560&q=95&fm=jpg&fit=crop');">
        <div class="track-hero-overlay"></div>
        <div class="track-hero-inner">
            <div class="container-fluid px-3 px-xl-5">
                <div class="track-hero-card">
                    <span class="track-hero-tag">Fast Shipping</span>
                    <h1>Real Time Status</h1>
                    <p>Fresh and premium tracking visuals for every device.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="track-hero-slide" style="background-image:url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=2560&q=95&fm=jpg&fit=crop');">
        <div class="track-hero-overlay"></div>
        <div class="track-hero-inner">
            <div class="container-fluid px-3 px-xl-5">
                <div class="track-hero-card">
                    <span class="track-hero-tag">Premium Support</span>
                    <h1>Elegant Customer Care</h1>
                    <p>Luxury-grade visuals with a neat, responsive presentation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 mb-5">
                <div class="track-order-form">
                    <div class="form-header text-center mb-4">
                        <div class="form-icon mb-3">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h2>Enter Your Order Details</h2>
                    </div>
                    <form action="{{ route('track') }}" method="GET" class="search-form">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-hash me-2"></i>Order Number, Email or Phone *</label>
                            <input type="text" name="query" class="form-control" placeholder="e.g., #1234 or email@example.com" value="{{ request('query') }}" required>
                            <small class="text-muted">Found in your confirmation email</small>
                        </div>
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-search me-2"></i>Track Order
                        </button>
                    </form>

                    @if(request('query') && !$order)
                    <div class="alert alert-danger mt-3">Order not found. Please check your order number, email, or phone number.</div>
                    @endif

                    @if($order)
                    <div class="order-result mt-4">
                        <div class="result-header">
                            <h4>Order #{{ $order->id }}</h4>
                            <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="result-body">
                            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y - h:i A') }}</p>
                            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                            <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                            <p><strong>Total:</strong> {{ formatCurrency($order->total_amount) }}</p>
                            <p><strong>Payment:</strong> {{ ucfirst($order->payment_method ?? 'COD') }}</p>
                        </div>
                        <div class="order-timeline mt-3">
                            <div class="timeline-step {{ in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']) ? 'active' : '' }}">
                                <i class="bi bi-check-circle"></i>
                                <span>Order Placed</span>
                            </div>
                            <div class="timeline-step {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'active' : '' }}">
                                <i class="bi bi-gear"></i>
                                <span>Processing</span>
                            </div>
                            <div class="timeline-step {{ in_array($order->status, ['shipped', 'delivered']) ? 'active' : '' }}">
                                <i class="bi bi-truck"></i>
                                <span>Shipped</span>
                            </div>
                            <div class="timeline-step {{ $order->status == 'delivered' ? 'active' : '' }}">
                                <i class="bi bi-house"></i>
                                <span>Delivered</span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12">
                <h2 class="text-center mb-4"><i class="bi bi-list-check me-2"></i>Order Status Guide</h2>
                <div class="order-status-timeline">
                    <div class="status-step active">
                        <div class="status-icon"><i class="bi bi-check"></i></div>
                        <div class="status-content">
                            <h4>Order Confirmed</h4>
                            <p>Your order has been received and is being processed</p>
                        </div>
                    </div>
                    <div class="status-step">
                        <div class="status-icon"><i class="bi bi-box-seam"></i></div>
                        <div class="status-content">
                            <h4>Processing</h4>
                            <p>Your order is being prepared for shipment</p>
                        </div>
                    </div>
                    <div class="status-step">
                        <div class="status-icon"><i class="bi bi-truck"></i></div>
                        <div class="status-content">
                            <h4>Shipped</h4>
                            <p>Your order is on its way to you</p>
                        </div>
                    </div>
                    <div class="status-step">
                        <div class="status-icon"><i class="bi bi-house"></i></div>
                        <div class="status-content">
                            <h4>Delivered</h4>
                            <p>Your order has been delivered</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="help-card text-center">
                    <div class="help-icon mb-3">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h4>Email Support</h4>
                    <p>buyquickly6195@gmail.com</p>
                    <small class="text-muted">Response within 24 hours</small>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="help-card text-center">
                    <div class="help-icon mb-3">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h4>WhatsApp</h4>
                    <p>03072480451</p>
                    <small class="text-muted">Quick responses</small>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="help-card text-center">
                    <div class="help-icon mb-3">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p>03072480451</p>
                    <small class="text-muted">Mon - Fri, 9AM - 6PM</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
    .track-hero-slider {
        position: relative;
        width: 100%;
        min-height: 48vh;
        overflow: hidden;
        background: #0f1117;
    }
    .track-hero-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transform: scale(1.04);
        transition: opacity .9s ease, transform 1.2s ease;
    }
    .track-hero-slide.active {
        opacity: 1;
        transform: scale(1);
    }
    .track-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(8,8,10,.72) 0%, rgba(8,8,10,.38) 45%, rgba(8,8,10,.12) 100%);
    }
    .track-hero-inner {
        position: relative;
        z-index: 2;
        min-height: inherit;
        display: flex;
        align-items: center;
        color: #fff;
    }
    .track-hero-card {
        max-width: 720px;
        padding: clamp(2rem, 5vw, 4rem) 0;
    }
    .track-hero-tag {
        display:inline-flex;
        padding:.45rem .8rem;
        border-radius:999px;
        border:1px solid rgba(255,255,255,.15);
        background: rgba(255,255,255,.08);
        letter-spacing:.16em;
        text-transform:uppercase;
        font-size:.72rem;
        margin-bottom:1rem;
    }
    .track-hero-card h1 {
        font-size: clamp(2.3rem, 5vw, 5rem);
        font-weight:800;
        margin:0 0 .8rem;
    }
    .track-hero-card p {
        max-width: 56ch;
        color: rgba(255,255,255,.84);
        font-size: 1.05rem;
        line-height: 1.75;
    }
    .track-hero-card, .track-hero-card h1, .track-hero-card p {
        text-shadow: none;
    }
    .track-order-form {
        background: white;
        padding: 40px;
        border-radius: 20px;
    border: 1px solid rgba(0,0,0,0.05);
}
.form-header {
    border-bottom: 2px solid var(--champagne);
    padding-bottom: 20px;
}
.form-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-gold), var(--rose-gold));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
.form-icon i {
    font-size: 2rem;
    color: white;
}
.track-order-form h2 {
    color: var(--deep-black);
    margin: 0;
}
.track-order-form .form-label {
    color: var(--deep-black);
    font-weight: 600;
}
.track-order-form .form-label i {
    color: var(--primary-gold);
}
.track-order-form .form-control {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 12px 15px;
}
.track-order-form .form-control:focus {
    border-color: var(--primary-gold);
}
.order-status-timeline {
    position: relative;
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 20px;
    border: 1px solid rgba(0,0,0,0.05);
}
.order-status-timeline::before {
    content: '';
    position: absolute;
    top: 35px;
    left: 29px;
    width: 2px;
    height: calc(100% - 70px);
    background: #e0e0e0;
}
.status-step {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    position: relative;
}
.status-step:last-child {
    margin-bottom: 0;
}
.status-icon {
    width: 60px;
    height: 60px;
    background: #e0e0e0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    z-index: 1;
}
.status-icon i {
    font-size: 1.5rem;
    color: white;
}
.status-step.active .status-icon {
    background: linear-gradient(135deg, var(--primary-gold), var(--rose-gold));
}
.status-content h4 {
    color: var(--deep-black);
    margin-bottom: 5px;
}
.status-content p {
    color: #666;
    margin: 0;
    font-size: 0.9rem;
}
.help-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}
.help-card:hover {
    transform: translateY(-5px);
}
.help-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--champagne), var(--soft-pink));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
.help-icon i {
    font-size: 1.8rem;
    color: var(--primary-gold);
}
.help-card h4 {
    color: var(--deep-black);
    margin-bottom: 10px;
}
.help-card p {
    color: var(--primary-gold);
    margin: 0;
    font-weight: 600;
}
.order-result {
    background: white;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid rgba(0,0,0,0.05);
}
.result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}
.result-header h4 {
    margin: 0;
    color: var(--deep-black);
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
.result-body p {
    margin-bottom: 8px;
    color: #666;
}
.order-timeline {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}
.timeline-step {
    text-align: center;
    color: #ccc;
    flex: 1;
}
.timeline-step.active {
    color: var(--primary-gold);
}
.timeline-step i {
    font-size: 1.5rem;
    display: block;
    margin-bottom: 5px;
}
.timeline-step span {
    font-size: 0.8rem;
}
@media (max-width: 768px) {
    .track-order-form {
        padding: 20px;
    }
    .form-header {
        padding-bottom: 15px;
    }
    .form-icon {
        width: 50px;
        height: 50px;
    }
    .form-icon i {
        font-size: 1.5rem;
    }
    .track-order-form h2 {
        font-size: 1.3rem;
    }
    .order-status-timeline {
        padding: 20px;
    }
    .order-status-timeline::before {
        left: 19px;
    }
    .status-icon {
        width: 40px;
        height: 40px;
    }
    .status-icon i {
        font-size: 1rem;
    }
    .status-content h4 {
        font-size: 1rem;
    }
    .status-content p {
        font-size: 0.8rem;
    }
    .help-card {
        padding: 20px;
    }
    .help-icon {
        width: 50px;
        height: 50px;
    }
    .help-icon i {
        font-size: 1.5rem;
    }
    .help-card h4 {
        font-size: 1.1rem;
    }
    .help-card p {
        font-size: 0.9rem;
    }
    .help-card small {
        font-size: 0.75rem;
    }
    .result-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .result-header h4 {
        font-size: 1.1rem;
    }
    .order-timeline {
        flex-wrap: wrap;
        gap: 10px;
    }
    .timeline-step {
        flex: 0 0 calc(50% - 5px);
    }
    .timeline-step i {
        font-size: 1.2rem;
    }
    .timeline-step span {
        font-size: 0.7rem;
    }
}
    </style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.track-hero-slide');
    if (slides.length > 1) {
        let index = 0;
        setInterval(() => {
            slides[index].classList.remove('active');
            index = (index + 1) % slides.length;
            slides[index].classList.add('active');
        }, 4500);
    }
});
</script>
@endpush
