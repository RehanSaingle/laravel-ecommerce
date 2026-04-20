@extends('frontend.layout')

@section('title', 'My Account - Luxe Essence')

@section('content')
<!-- Dashboard Slider -->
<div class="royal-slider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">My Account</span>
                <h2>Welcome, {{ explode(' ', $user->name)[0] }}!</h2>
                <p>Manage your orders & profile</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Orders</span>
                <h2>Your Orders</h2>
                <p>Track your purchases</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Profile</span>
                <h2>Account Settings</h2>
                <p>Update your information</p>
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
/* Dashboard Amazon Style */
.dash-section {
    background: #f5f5f5;
    padding: 30px 0 50px;
}

/* Stats Cards */
.stat-card {
    background: white;
    border-radius: 12px;
    padding: 25px 20px;
    text-align: center;
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
    height: 100%;
}

.stat-card:hover {
    border-color: #FF9900;
    transform: translateY(-3px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #FFF8E7;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.5rem;
    color: #FF9900;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #0F1111;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.85rem;
    color: #565959;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Sidebar */
.dash-sidebar {
    background: white;
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    overflow: hidden;
}

.sidebar-profile {
    background: #232F3E;
    padding: 25px 20px;
    text-align: center;
    color: white;
}

.sidebar-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #FF9900;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    font-size: 1.8rem;
    font-weight: 700;
    color: #131921;
}

.sidebar-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 4px;
}

.sidebar-email {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.7);
}

.sidebar-nav {
    padding: 15px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #0F1111;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 4px;
    transition: all 0.2s ease;
    font-size: 0.9rem;
}

.sidebar-nav a i {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    border-radius: 8px;
    margin-right: 12px;
    color: #FF9900;
    font-size: 1rem;
    transition: all 0.2s ease;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: #FFF8E7;
    color: #0F1111;
}

.sidebar-nav a:hover i,
.sidebar-nav a.active i {
    background: #FF9900;
    color: #131921;
}

.sidebar-nav a.logout-link {
    color: #c40000;
    margin-top: 10px;
    border-top: 1px solid #e0e0e0;
    padding-top: 20px;
}

.sidebar-nav a.logout-link i {
    background: #fce8e6;
    color: #c40000;
}

.sidebar-nav a.logout-link:hover {
    background: #fce8e6;
}

/* Orders Section */
.orders-section {
    background: white;
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    padding: 25px;
}

.orders-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #FF9900;
    flex-wrap: wrap;
    gap: 10px;
}

.orders-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0F1111;
    margin: 0;
}

.order-card {
    background: #f7f8f8;
    border-radius: 10px;
    padding: 18px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
    transition: all 0.2s ease;
}

.order-card:hover {
    border-color: #FF9900;
}

.order-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
    flex-wrap: wrap;
    gap: 8px;
}

.order-id {
    font-weight: 700;
    color: #0F1111;
    font-size: 1rem;
}

.order-date {
    font-size: 0.8rem;
    color: #565959;
    margin-top: 3px;
}

.order-status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending { background: #FFF3CD; color: #856404; }
.status-processing { background: #CCE5FF; color: #004085; }
.status-shipped { background: #D1ECF1; color: #0C5460; }
.status-delivered { background: #D4EDDA; color: #155724; }
.status-cancelled { background: #F8D7DA; color: #721C24; }

.order-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.order-total {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0F1111;
}

.btn-view-order {
    background: #FF9900;
    color: #131921;
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-view-order:hover {
    background: #E68A00;
    color: #131921;
}

/* Quick Actions */
.quick-btn {
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.btn-new-order {
    background: #FF9900;
    color: #131921;
    border: none;
}

.btn-new-order:hover {
    background: #E68A00;
    color: #131921;
}

.btn-track {
    background: white;
    color: #0F1111;
    border: 1px solid #d5d9d9;
}

.btn-track:hover {
    background: #f7f8f8;
    border-color: #0F1111;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 50px 20px;
}

.empty-icon {
    font-size: 4rem;
    color: #d5d9d9;
    margin-bottom: 20px;
}

.empty-title {
    font-size: 1.2rem;
    color: #0F1111;
    margin-bottom: 10px;
}

.empty-text {
    color: #565959;
    margin-bottom: 20px;
}

/* Mobile Responsive */
@media (max-width: 991px) {
    .dash-section {
        padding: 20px 0 40px;
    }
    
    .stat-card {
        padding: 20px 15px;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .stat-label {
        font-size: 0.75rem;
    }
    
    .dash-sidebar {
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .stat-card {
        padding: 15px 10px;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1rem;
    }
    
    .stat-number {
        font-size: 1.3rem;
    }
    
    .stat-label {
        font-size: 0.7rem;
    }
    
    .orders-section {
        padding: 15px;
    }
    
    .orders-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-card {
        padding: 15px;
    }
    
    .order-top {
        flex-direction: column;
    }
    
    .order-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .btn-view-order {
        width: 100%;
        justify-content: center;
    }
    
    .quick-actions {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .quick-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<section class="dash-section">
    <div class="container">
        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div class="stat-number">{{ $orders->total() }}</div>
                    <div class="stat-label">Total Orders</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-number">{{ $orders->whereIn('status', ['pending', 'processing'])->count() }}</div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="stat-number">{{ $orders->whereIn('status', ['shipped'])->count() }}</div>
                    <div class="stat-label">Shipped</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-number">{{ $orders->whereIn('status', ['delivered'])->count() }}</div>
                    <div class="stat-label">Delivered</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="dash-sidebar">
                    <div class="sidebar-profile">
                        <div class="sidebar-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="sidebar-name">{{ $user->name }}</div>
                        <div class="sidebar-email">{{ $user->email }}</div>
                    </div>
                    <div class="sidebar-nav">
                        <a href="{{ route('user.dashboard') }}" class="active">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a href="{{ route('user.profile') }}">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="{{ route('user.dashboard') }}">
                            <i class="bi bi-box-seam"></i> My Orders
                        </a>
                        <a href="{{ route('wishlist') }}">
                            <i class="bi bi-heart"></i> Wishlist
                        </a>
                        <a href="{{ route('products') }}">
                            <i class="bi bi-bag"></i> Continue Shopping
                        </a>
                        <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>

            <!-- Orders -->
            <div class="col-lg-9">
                <div class="orders-section">
                    <div class="orders-header">
                        <h3 class="orders-title">Recent Orders</h3>
                        <div class="quick-actions">
                            <a href="{{ route('products') }}" class="quick-btn btn-new-order">
                                <i class="bi bi-plus"></i> New Order
                            </a>
                            <a href="{{ route('track') }}" class="quick-btn btn-track">
                                <i class="bi bi-search"></i> Track Order
                            </a>
                        </div>
                    </div>

                    @if($orders->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-bag-x"></i>
                        </div>
                        <h4 class="empty-title">No orders yet</h4>
                        <p class="empty-text">Start exploring our luxury fragrances and place your first order!</p>
                        <a href="{{ route('products') }}" class="btn btn-new-order px-4 py-2">
                            <i class="bi bi-bag"></i> Browse Products
                        </a>
                    </div>
                    @else
                        @foreach($orders as $order)
                        <div class="order-card">
                            <div class="order-top">
                                <div>
                                    <div class="order-id">Order #{{ $order->id }}</div>
                                    <div class="order-date">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                                <span class="order-status status-{{ $order->status }}">
                                    <i class="bi @if($order->status === 'pending') bi-clock @elseif($order->status === 'processing') bi-gear @elseif($order->status === 'shipped') bi-truck @elseif($order->status === 'delivered') bi-check-circle @elseif($order->status === 'cancelled') bi-x-circle @endif"></i>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="order-bottom">
                                <div class="order-total">Total: Rs. {{ number_format($order->total_amount, 0) }}</div>
                                <a href="{{ route('user.order.detail', $order->id) }}" class="btn-view-order">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach

                        @if($orders->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $orders->links() }}
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
