@extends('frontend.layout')

@section('content')

<style>
    /* --- CSS Variables (Luxury Theme) --- */
    :root {
        --primary-gold: #d4af37;
        --primary-gold-hover: #b5952f;
        --text-dark: #222;
        --text-muted: #777;
        --bg-light: #f9f9f9;
        --border-radius: 12px;
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* --- Royal Slider --- */
    .royal-slider {
        position: relative;
        height: 50vh;
        overflow: hidden;
        background: #111;
    }
    .royal-slide {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .royal-slide.active {
        opacity: 1;
        z-index: 2;
    }
    .royal-slide-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        transform: scale(1.05);
        transition: transform 6s ease-out;
    }
    .royal-slide.active .royal-slide-bg {
        transform: scale(1);
    }
    .royal-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
    }
    .royal-content {
        position: relative;
        z-index: 3;
        color: #fff;
        padding: 0 20px;
    }
    .royal-subtitle {
        color: var(--primary-gold);
        font-size: 0.9rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        display: block;
        margin-bottom: 10px;
    }
    .royal-content h2 {
        font-size: 3.5rem;
        font-weight: 300;
        margin-bottom: 15px;
    }
    .royal-nav {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 10px;
    }
    .royal-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        background: rgba(255,255,255,0.4);
        border: none;
        cursor: pointer;
        transition: var(--transition);
    }
    .royal-dot.active {
        background: var(--primary-gold);
        transform: scale(1.3);
    }

    /* --- Product Cards --- */
    .section-padding { padding: 80px 0; background-color: var(--bg-light); }
    
    .product-card {
        background: #fff;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: var(--transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }
    
    /* Image Section */
    .product-image {
        position: relative;
        width: 100%;
        aspect-ratio: 4/5; /* Forces all images to be the exact same size */
        overflow: hidden;
        background: #eee;
    }
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-image img {
        transform: scale(1.08);
    }
    
    /* Badges & Floating Buttons */
    .discount-badge {
        position: absolute;
        top: 15px; left: 15px;
        background: var(--primary-gold);
        color: #fff;
        padding: 5px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 20px;
        z-index: 2;
    }
    .remove-wishlist {
        position: absolute;
        top: 15px; right: 15px;
        background: rgba(255,255,255,0.9);
        color: #dc3545;
        border: none;
        width: 35px; height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        cursor: pointer;
        z-index: 2;
        transition: var(--transition);
    }
    .remove-wishlist:hover {
        background: #dc3545;
        color: #fff;
    }

    /* Product Info */
    .product-info {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        text-align: center;
    }
    .product-category {
        color: var(--text-muted);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
    }
    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-gold);
        margin-bottom: 15px;
    }
    .old-price {
        font-size: 0.9rem;
        color: #aaa;
        text-decoration: line-through;
        font-weight: 400;
        margin-right: 5px;
    }

    /* Action Buttons */
    .card-actions {
        margin-top: auto;
        display: flex;
        gap: 10px;
    }
    .btn-gold {
        background: var(--primary-gold);
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 500;
        width: 100%;
        transition: var(--transition);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }
    .btn-gold:hover {
        background: var(--primary-gold-hover);
        color: #fff;
    }
    
    /* UX Toast Notification */
    #ux-toast {
        visibility: hidden;
        min-width: 250px;
        background-color: #333;
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 16px;
        position: fixed;
        z-index: 1050;
        left: 50%;
        bottom: 30px;
        transform: translateX(-50%);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        opacity: 0;
        transition: opacity 0.3s, bottom 0.3s;
    }
    #ux-toast.show {
        visibility: visible;
        opacity: 1;
        bottom: 50px;
    }

    /* --- 📱 MEDIA QUERIES --- */
    
    /* Tablet */
    @media (max-width: 991px) {
        .royal-slider { height: 40vh; }
        .royal-content h2 { font-size: 2.8rem; }
        .product-image { aspect-ratio: 1/1; } /* Slightly squarer on tablet */
    }

    /* Mobile */
    @media (max-width: 767px) {
        .section-padding { padding: 40px 0; }
        .royal-slider { height: 35vh; }
        .royal-content h2 { font-size: 2rem; }
        .royal-subtitle { font-size: 0.8rem; }
        
        .product-info { padding: 15px 10px; }
        .product-name { font-size: 0.95rem; }
        .product-price { font-size: 1rem; }
        
        /* Two columns on mobile */
        .col-6 { padding: 0 8px; }
        .row { margin: 0 -8px; }
        
        .btn-gold { padding: 10px; font-size: 0.85rem; }
        .remove-wishlist { width: 30px; height: 30px; font-size: 0.8rem; top: 10px; right: 10px; }
        .discount-badge { top: 10px; left: 10px; padding: 4px 8px; font-size: 0.65rem; }
    }
</style>

<!-- Wishlist Slider -->
<div class="royal-slider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Favorites</span>
                <h2>My Wishlist</h2>
                <p>Your favorite perfumes saved</p>
            </div>
        </div>
        <!-- Add more slides if needed, or keep just one as a beautiful header -->
    </div>
</div>

<section class="section-padding">
    <div class="container" id="wishlist-container">
        @if(empty($wishlist) || count($wishlist) == 0)
        <!-- Empty State -->
        <div class="text-center py-5 empty-state">
            <i class="bi bi-heart" style="font-size: 5rem; color: #ddd;"></i>
            <h2 class="mt-4" style="font-weight: 300;">Your wishlist is empty</h2>
            <p class="text-muted mb-4">Discover our collection and save your favorite fragrances.</p>
            <a href="{{ route('products') }}" class="btn btn-gold" style="width: auto; display: inline-flex; padding: 12px 30px;">Browse Products</a>
        </div>
        @else
        <div class="row" id="wishlist-grid">
            @foreach(\App\Models\Product::whereIn('id', $wishlist)->get() as $product)
            <div class="col-lg-3 col-md-4 col-6 mb-4 wishlist-item-wrapper" id="wishlist-item-{{ $product->id }}">
                <div class="product-card">
                    <div class="product-image">
                        @if($product->discount_percentage > 0)
                            <span class="discount-badge">{{ $product->discount_percentage }}% OFF</span>
                        @endif
                        
                        <!-- UX Fix: Remove button moved to image top-right -->
                        <button class="remove-wishlist" data-id="{{ $product->id }}" title="Remove from wishlist">
                            <i class="bi bi-trash"></i>
                        </button>

                        <a href="{{ route('product.detail', $product->slug) }}">
                            @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            @else
                            <img src="https://images.unsplash.com/photo-1541643600914-78b084683601?w=400&q=80" alt="{{ $product->name }}">
                            @endif
                        </a>
                    </div>
                    
                    <div class="product-info">
                        <p class="product-category">{{ $product->category->name ?? 'Luxury' }}</p>
                        <h3 class="product-name" title="{{ $product->name }}">{{ $product->name }}</h3>
                        
                        <div class="product-price">
                            @if($product->discount_percentage > 0)
                                <span class="old-price">{{ formatCurrency($product->price) }}</span>
                                {{ formatCurrency($product->price - ($product->price * $product->discount_percentage / 100)) }}
                            @elseif($product->compare_price)
                                <span class="old-price">{{ formatCurrency($product->compare_price) }}</span>
                                {{ formatCurrency($product->price) }}
                            @else
                                {{ formatCurrency($product->price) }}
                            @endif
                        </div>

                        <!-- UX Fix: Full width add to cart button -->
                        <div class="card-actions">
                            <button class="btn btn-gold add-to-cart" data-id="{{ $product->id }}">
                                <i class="bi bi-bag-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<!-- Custom Toast Notification HTML -->
<div id="ux-toast"><i class="bi bi-check-circle me-2"></i> <span id="toast-msg"></span></div>

@endsection

@push('scripts')
<script>
// --- UX Function: Custom Toast Notification instead of alert() ---
function showToast(message) {
    var toast = document.getElementById("ux-toast");
    document.getElementById("toast-msg").innerText = message;
    toast.className = "show";
    setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3000);
}

// --- Add to Cart UX ---
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');
        const originalText = this.innerHTML;
        
        // UX: Show loading state
        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
        this.disabled = true;

        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        })
        .then(response => response.json())
        .then(data => {
            // Revert button
            this.innerHTML = '<i class="bi bi-check2"></i> Added';
            this.style.backgroundColor = '#28a745'; // Turn green temporarily
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '';
                this.disabled = false;
            }, 2000);

            if (data.success) {
                if(document.getElementById('cartCount')) {
                    document.getElementById('cartCount').textContent = data.cart_count;
                }
                showToast('Product added to your cart!');
            }
        }).catch(err => {
            this.innerHTML = originalText;
            this.disabled = false;
            showToast('Error adding to cart.');
        });
    });
});

// --- Remove from Wishlist UX ---
document.querySelectorAll('.remove-wishlist').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const productId = this.getAttribute('data-id');
        const itemWrapper = document.getElementById('wishlist-item-' + productId);
        
        // UX: Disable button while processing
        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
        this.disabled = true;

        fetch('{{ route('wishlist.remove') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // UX Fix: Smoothly fade out and remove instead of reloading page
                itemWrapper.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                itemWrapper.style.opacity = "0";
                itemWrapper.style.transform = "scale(0.9)";
                
                setTimeout(() => {
                    itemWrapper.remove();
                    showToast('Removed from wishlist');
                    
                    // If wishlist is empty, reload to show empty state (or dynamically insert empty state HTML)
                    if(document.querySelectorAll('.wishlist-item-wrapper').length === 0) {
                        location.reload(); 
                    }
                }, 400);
            }
        });
    });
});
</script>
@endpush