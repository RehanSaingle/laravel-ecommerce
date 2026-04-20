@extends('frontend.layout')

@section('content')
<!-- Cart Slider -->
<div class="royal-slider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Your Cart</span>
                <h2>Shopping Cart</h2>
                <p>Review your selected items</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Secure</span>
                <h2>Safe Checkout</h2>
                <p>Your data is protected</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Easy</span>
                <h2>Simple Process</h2>
                <p>Quick & hassle-free shopping</p>
            </div>
        </div>
    </div>
    <div class="royal-nav">
        <button class="royal-dot active"></button>
        <button class="royal-dot"></button>
        <button class="royal-dot"></button>
    </div>
</div>

<!-- Cart Section -->
<section class="section-padding">
    <div class="container">
        @if(Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @if(empty($cart))
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: var(--primary-gold); opacity: 0.5;"></i>
            <h2 class="mt-4">Your cart is empty</h2>
            <p class="text-muted">Add some beautiful fragrances to your cart!</p>
            <a href="{{ route('products') }}" class="btn btn-gold mt-3">Shop Now</a>
        </div>
        @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0">
                    <div class="card-body">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if(isset($item['image']) && $item['image'])
                                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <div style="width: 60px; height: 60px; background: var(--champagne); display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-flower1" style="color: var(--primary-gold);"></i>
                                            </div>
                                            @endif
                                            <div class="ms-3">
                                                <h6 class="mb-0">{{ $item['name'] }}</h6>
                                                @if(!empty($item['selected_size']) || !empty($item['selected_color']))
                                                <small class="text-muted d-block">
                                                    @if(!empty($item['selected_size'])) Size: {{ $item['selected_size'] }} @endif
                                                    @if(!empty($item['selected_size']) && !empty($item['selected_color'])) | @endif
                                                    @if(!empty($item['selected_color'])) Color: {{ $item['selected_color'] }} @endif
                                                </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ formatCurrency($item['price']) }}</td>
                                    <td>
                                        <input type="number" class="form-control quantity-input" 
                                            value="{{ $item['quantity'] }}" 
                                            data-cart-key="{{ $id }}"
                                            data-product-id="{{ $item['id'] }}"
                                            min="1" 
                                            style="width: 70px;">
                                    </td>
                                    <td>{{ formatCurrency($item['price'] * $item['quantity']) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger remove-item" data-cart-key="{{ $id }}" data-product-id="{{ $item['id'] }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="mb-4">Order Summary</h5>
                        @php
                        $subtotal = 0;
                        foreach($cart as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                        @endphp
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>{{ formatCurrency($subtotal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="text-gold">{{ formatCurrency($subtotal) }}</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-gold w-100">Proceed to Checkout</a>
                        <a href="{{ route('products') }}" class="btn btn-outline-gold w-100 mt-3">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
        const cartKey = this.getAttribute('data-cart-key');
        const productId = this.getAttribute('data-product-id');
        const quantity = parseInt(this.value);
        
        if (quantity < 1) {
            this.value = 1;
            return;
        }
        
        fetch('{{ route('cart.update') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ cart_key: cartKey, product_id: productId, quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                location.reload();
            }
        })
        .catch(error => {
            location.reload();
        });
    });
});

document.querySelectorAll('.remove-item').forEach(button => {
    button.addEventListener('click', function() {
        const cartKey = this.getAttribute('data-cart-key');
        const productId = this.getAttribute('data-product-id');
        
        fetch('{{ route('cart.remove') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ cart_key: cartKey, product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            location.reload();
        });
    });
});
</script>
@endpush
