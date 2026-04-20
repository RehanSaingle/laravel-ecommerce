@extends('frontend.layout')

@section('content')

@push('styles')
<style>
/* Categories Section */
.categories-section {
    background: #232F3E;
    padding: 10px 0;
    overflow: hidden;
}

.categories-section .container {
    max-width: 100%;
    padding: 0;
    overflow: hidden;
}

.categories-slider {
    display: flex;
    gap: 20px;
    padding: 10px 0;
    animation: scrollCategories 20s linear infinite;
    width: max-content;
}

.categories-slider:hover {
    animation-play-state: paused;
}

@keyframes scrollCategories {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.categories-slider::-webkit-scrollbar {
    display: none;
}

.category-circle {
    text-align: center;
    text-decoration: none;
    flex: 0 0 70px;
    transition: all 0.3s ease;
    width: 70px;
}

.category-circle:hover {
    transform: translateY(-5px);
}

.category-circle-img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #FF9900;
    background: #232F3E;
    padding: 2px;
    margin: 0 auto 5px;
    transition: all 0.3s ease;
}

.category-circle:hover .category-circle-img {
    border-color: #FFB84D;
    transform: scale(1.1);
}

.category-circle-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.category-circle-placeholder {
    width: 100%;
    height: 100%;
    background: #37475A;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FF9900;
}

.category-circle-placeholder i {
    font-size: 2rem;
    color: var(--primary-gold);
}

.category-circle span {
    color: white;
    font-size: 0.8rem;
    font-weight: 500;
    letter-spacing: 0.5px;
    display: block;
}

@media (max-width: 768px) {
    .categories-slider {
        gap: 15px;
        padding: 8px 0;
    }
    
    .category-circle {
        flex: 0 0 60px;
        width: 60px;
    }
    
    .category-circle-img {
        width: 45px;
        height: 45px;
        padding: 2px;
    }
    
    .category-circle-placeholder i {
        font-size: 1rem;
    }
    
    .category-circle span {
        font-size: 0.5rem;
    }
    
    .shop-slider {
        height: 210px;
        margin-top: 0;
    }
    
    .shop-content h2 {
        font-size: 1.5rem;
    }
    
    .section-title p {
        display: none;
    }
    
    .section-title h2 {
        font-size: 1.1rem;
        margin-bottom: 0;
    }
    
    .section-title .title-accent {
        width: 30px;
        margin-bottom: 8px;
    }
}

/* Section Title - Bold Maroon */
.section-title {
    text-align: center;
    margin-bottom: 25px;
}

.section-title .title-accent {
    display: inline-block;
    width: 50px;
    height: 3px;
    background: #8B0000;
    margin-bottom: 12px;
}

.section-title h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #8B0000;
    margin-bottom: 8px;
}

.section-title p {
    font-size: 0.9rem;
    color: #8B0000;
    font-weight: 500;
}

/* Product Cards - Modern */
.product-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.35s ease;
    height: 100%;
}

.product-card:hover {
    transform: translateY(-5px);
}

.product-image {
    position: relative;
    overflow: hidden;
    background: #FAFAFA;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 200px;
    width: 100%;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    padding: 0;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

.product-info {
    padding: 10px;
}

.product-category {
    font-size: 0.6rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 3px;
}

.product-name {
    font-size: 0.75rem;
    font-weight: 600;
    color: #222;
    margin-bottom: 4px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-rating {
    font-size: 0.6rem;
    color: #FFB800;
    margin-bottom: 4px;
}

.product-rating span {
    color: #888;
    font-size: 0.55rem;
    margin-left: 3px;
}

.product-price {
    margin-bottom: 4px;
}

.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.65rem;
    margin-right: 5px;
}

.current-price {
    font-weight: 700;
    color: #0D0D0D;
    font-size: 0.8rem;
}

/* Product Badge - Top Right */
.product-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: linear-gradient(135deg, #FF9900, #FFA500);
    color: #0D0D0D;
    padding: 3px 8px;
    border-radius: 15px;
    font-size: 0.6rem;
    font-weight: 700;
    z-index: 5;
}

.wishlist-icon-btn {
    position: absolute;
    top: 8px;
    left: 8px;
    width: 28px;
    height: 28px;
    background: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 10;
}

.wishlist-icon-btn i {
    font-size: 0.85rem;
    color: #e74c3c;
}

.product-card:hover .wishlist-icon-btn {
    opacity: 1;
    transform: scale(1);
}

.wishlist-icon-btn:hover {
    background: #e74c3c;
}

.wishlist-icon-btn:hover i {
    color: white;
}

/* Product Overlay - View Details Button */
.product-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.7);
    padding: 10px;
    text-align: center;
    opacity: 0;
    transform: translateY(100%);
    transition: all 0.3s ease;
    z-index: 3;
}

.product-card:hover .product-overlay {
    opacity: 1;
    transform: translateY(0);
}

.product-overlay .btn {
    font-size: 0.7rem;
    padding: 6px 16px;
    border-radius: 20px;
}

/* Product Hover Second Image */
.product-image {
    position: relative;
}

.product-image .img-second {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    opacity: 0;
    transition: opacity 0.4s ease;
    background: #FAFAFA;
    z-index: 1;
}

.product-image .img-first {
    transition: opacity 0.4s ease;
    position: relative;
    z-index: 2;
}

.product-card:hover .product-image .img-second {
    opacity: 1;
}

.product-card:hover .product-image .img-first {
    opacity: 0;
}

/* Mobile filter categories - very small and compact */
@media (max-width: 767px) {
    .filter-categories {
        max-height: 80px;
        overflow-y: auto;
        padding: 5px 8px;
        background: #f5f5f5;
        border-radius: 6px;
        margin-bottom: 8px;
    }
    
    .filter-categories .form-check {
        margin-bottom: 1px;
        padding: 0;
    }
    
    .filter-categories .form-check-input {
        width: 12px;
        height: 12px;
        margin-right: 4px;
    }
    
    .filter-categories .form-check-label {
        font-size: 0.65rem;
    }
    
    .filter-categories h6 {
        font-size: 0.65rem;
        margin-bottom: 3px;
        font-weight: 600;
    }
}

/* Shop Slider */
.shop-slider {
    position: relative;
    overflow: hidden;
    height: 200px;
    margin-top: 0;
    background: #131921;
}

.shop-slider::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #FF9900;
    z-index: 10;
}

.shop-slider-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
}

.shop-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: all 0.6s ease;
}

.shop-slide.active {
    opacity: 1;
}

.shop-slide-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
}

.shop-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.3);
}

.shop-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    padding: 20px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.shop-subtitle {
    font-size: 0.65rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #FF9900;
    margin-bottom: 4px;
}

.shop-content h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 4px;
    color: white;
}

.shop-content p {
    font-size: 0.7rem;
    color: rgba(255,255,255,0.85);
    margin: 0;
}

.shop-nav {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 10;
}

.shop-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    padding: 0;
}

.shop-dot.active {
    background: #FF9900;
    transform: scale(1.3);
}

@media (min-width: 768px) {
    .shop-slider {
        height: 260px;
    }
    .shop-subtitle {
        font-size: 0.85rem;
        letter-spacing: 4px;
    }
    .shop-content h2 {
        font-size: 2.2rem;
        letter-spacing: 4px;
    }
    .shop-content p {
        font-size: 1rem;
    }
}

@media (min-width: 992px) {
    .shop-slider {
        height: 420px;
    }
    .shop-subtitle {
        font-size: 1rem;
        letter-spacing: 5px;
    }
    .shop-content h2 {
        font-size: 3rem;
        letter-spacing: 6px;
    }
    .shop-content p {
        font-size: 1.2rem;
    }
    .shop-nav {
        bottom: 25px;
    }
    .shop-dot {
        width: 12px;
        height: 12px;
    }
}

@media (max-width: 576px) {
    .shop-slider {
        height: 200px;
    }
    .shop-subtitle {
        font-size: 0.6rem;
        letter-spacing: 2px;
    }
    .shop-content h2 {
        font-size: 1.2rem;
        letter-spacing: 2px;
    }
    .shop-content p {
        font-size: 0.7rem;
    }
}

/* Product Buttons - Smaller Height, Wider */
.btn-group-product {
    display: flex;
    gap: 6px;
    margin-top: 8px;
}

.btn-group-product .btn {
    padding: 3px 14px;
    font-size: 0.55rem;
    font-weight: 600;
    border-radius: 4px;
    text-transform: uppercase;
    line-height: 1.2;
    flex: 1;
}

.btn-add-cart {
    background: linear-gradient(135deg, #22c55e, #16a34a) !important;
    color: white !important;
    border: none !important;
}

.btn-add-cart:hover {
    background: linear-gradient(135deg, #16a34a, #22c55e) !important;
    transform: scale(1.02);
}

.btn-buy-now {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    color: white !important;
    border: none !important;
}

.btn-buy-now:hover {
    background: linear-gradient(135deg, #dc2626, #ef4444) !important;
    transform: scale(1.02);
}

.btn-add-cart i, .btn-buy-now i {
    font-size: 0.65rem;
    margin-right: 3px;
}

@media (max-width: 576px) {
    .btn-group-product {
        gap: 4px;
        margin-top: 5px;
    }
    .btn-group-product .btn {
        padding: 2px 10px;
        font-size: 0.5rem;
    }
}

@media (min-width: 768px) {
    .btn-group-product .btn {
        padding: 4px 18px;
        font-size: 0.6rem;
    }
    .product-image {
        height: 220px;
    }
    .product-image img {
        padding: 0;
    }
}

@media (min-width: 992px) {
    .product-image {
        height: 240px;
    }
    .product-image img {
        padding: 0;
    }
}

@media (max-width: 576px) {
    .product-image {
        height: 160px;
    }
    .product-image img {
        padding: 0;
    }
    .product-info {
        padding: 8px;
    }
    .product-name {
        font-size: 0.7rem;
    }
    .current-price {
        font-size: 0.75rem;
    }
}
</style>
@endpush

<!-- Shop Slider -->
<div class="shop-slider">
    <div class="shop-slider-wrapper">
        <div class="shop-slide active">
            <div class="shop-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=1920&q=80');"></div>
            <div class="shop-overlay"></div>
            <div class="shop-content">
                <span class="shop-subtitle">Our Collection</span>
                <h2>All Perfumes</h2>
                <p>Explore our exclusive range of premium fragrances</p>
            </div>
        </div>
        <div class="shop-slide">
            <div class="shop-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="shop-overlay"></div>
            <div class="shop-content">
                <span class="shop-subtitle">Free Delivery</span>
                <h2>Shop Now</h2>
                <p>On orders above $50</p>
            </div>
        </div>
        <div class="shop-slide">
            <div class="shop-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="shop-overlay"></div>
            <div class="shop-content">
                <span class="shop-subtitle">Premium</span>
                <h2>Luxury Brands</h2>
                <p>Authentic designer perfumes</p>
            </div>
        </div>
        <div class="shop-slide">
            <div class="shop-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="shop-overlay"></div>
            <div class="shop-content">
                <span class="shop-subtitle">New Arrivals</span>
                <h2>Latest Scents</h2>
                <p>Discover trending fragrances</p>
            </div>
        </div>
        <div class="shop-slide">
            <div class="shop-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?w=1920&q=80');"></div>
            <div class="shop-overlay"></div>
            <div class="shop-content">
                <span class="shop-subtitle">Exclusive</span>
                <h2>Limited Edition</h2>
                <p>Rare & exclusive perfumes</p>
            </div>
        </div>
    </div>
    <div class="shop-nav">
        <button class="shop-dot active" data-slide="0"></button>
        <button class="shop-dot" data-slide="1"></button>
        <button class="shop-dot" data-slide="2"></button>
        <button class="shop-dot" data-slide="3"></button>
        <button class="shop-dot" data-slide="4"></button>
    </div>
</div>

<!-- Categories Slider -->
<section class="categories-section">
    <div class="container">
        <div class="categories-slider">
            @foreach($categories as $category)
            <a href="{{ route('products', ['category' => $category->id]) }}" class="category-circle">
                <div class="category-circle-img">
                    @if($category->image)
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                    @else
                    <div class="category-circle-placeholder">
                        <i class="bi bi-flower2"></i>
                    </div>
                    @endif
                </div>
                <span>{{ $category->name }}</span>
            </a>
            @endforeach
            @foreach($categories as $category)
            <a href="{{ route('products', ['category' => $category->id]) }}" class="category-circle">
                <div class="category-circle-img">
                    @if($category->image)
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                    @else
                    <div class="category-circle-placeholder">
                        <i class="bi bi-flower2"></i>
                    </div>
                    @endif
                </div>
                <span>{{ $category->name }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="section-padding">
    <div class="container-fluid px-4">
        <div class="section-title">
            <span class="title-accent"></span>
            <h2>Our Premium Collection</h2>
            <p>Discover the finest fragrances curated for you</p>
        </div>

        <form id="shopFilters" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1">Search</label>
                <input type="search" name="search" class="form-control" placeholder="Search perfumes..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Category</label>
                <select name="category" class="form-select">
                    <option value="">All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Sort</label>
                <select name="sort" class="form-select">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Latest</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price Low</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price High</option>
                    <option value="popular" @selected(request('sort') === 'popular')>Popular</option>
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold flex-grow-1">Apply</button>
                <a href="{{ route('products') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div id="shopResults" data-endpoint="{{ route('products') }}">
            <div id="shopGridShell">
                <div id="shopGridLoading" class="text-center py-5 d-none">
                    <div class="spinner-border text-warning" role="status"></div>
                    <p class="mt-3 mb-0 text-muted">Loading products...</p>
                </div>
                <div id="shopGridContent">
                    <div class="row g-3" id="productGrid">
                        @if($products->isEmpty())
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h3>No Products Found</h3>
                                <p>Try adjusting your filters or search criteria</p>
                                <a href="{{ route('products') }}" class="btn btn-gold mt-3">View All Products</a>
                            </div>
                        </div>
                        @else
                            @include('frontend.partials.products-grid', compact('products'))
                        @endif
                    </div>

                    <div id="productsPagination" class="pagination d-flex justify-content-center mt-4">
                        @if($products->hasPages())
                            {{ $products->links() }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Disable the old inline function-based handlers
console.log('Products page loaded - using event listeners');

// Buy Now Function
function buyNow(productId, btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass"></i>...';
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("cart.buy-now") }}';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    const productIdInput = document.createElement('input');
    productIdInput.type = 'hidden';
    productIdInput.name = 'product_id';
    productIdInput.value = productId;
    form.appendChild(productIdInput);
    
    const quantityInput = document.createElement('input');
    quantityInput.type = 'hidden';
    quantityInput.name = 'quantity';
    quantityInput.value = '1';
    form.appendChild(quantityInput);
    
    document.body.appendChild(form);
    form.submit();
}
 
// Shop Slider
(function() {
    const slides = document.querySelectorAll('.shop-slide');
    const dots = document.querySelectorAll('.shop-dot');
    let currentSlide = 0;
    let slideInterval;

    if (slides.length === 0) return;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        if (slides[index]) slides[index].classList.add('active');
        if (dots[index]) dots[index].classList.add('active');
        currentSlide = index;
    }

    function nextSlide() {
        showSlide((currentSlide + 1) % slides.length);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        });
    });

    slideInterval = setInterval(nextSlide, 5000);
})();

const shopFilters = document.getElementById('shopFilters');
const shopGridLoading = document.getElementById('shopGridLoading');
const shopGridContent = document.getElementById('shopGridContent');
const productGrid = document.getElementById('productGrid');
const productsPagination = document.getElementById('productsPagination');
const shopEndpoint = document.getElementById('shopResults')?.dataset.endpoint;

async function fetchProducts(url = shopEndpoint, pushState = true) {
    if (!url) return;

    if (shopGridLoading) shopGridLoading.classList.remove('d-none');
    if (shopGridContent) shopGridContent.style.opacity = '0.35';

    try {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (productGrid) productGrid.innerHTML = data.html || '';
        if (productsPagination) productsPagination.innerHTML = data.pagination || '';
        if (pushState) history.pushState({}, '', url);
    } catch (error) {
        console.error(error);
        window.location.href = url;
    } finally {
        if (shopGridLoading) shopGridLoading.classList.add('d-none');
        if (shopGridContent) shopGridContent.style.opacity = '1';
    }
}

if (shopFilters) {
    let timer;
    shopFilters.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(() => {
            fetchProducts(`${shopEndpoint}?${new URLSearchParams(new FormData(shopFilters)).toString()}`);
        }, 250);
    });

    shopFilters.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchProducts(`${shopEndpoint}?${new URLSearchParams(new FormData(shopFilters)).toString()}`);
    });
}

if (!window._productGridListenerAttached) {
    const container = document.querySelector('#shopResults') || document.querySelector('.container-fluid');
    if (container) {
        container.addEventListener('click', function(e) {
            const addBtn = e.target.closest('.add-to-cart');
            if (addBtn) {
                e.preventDefault();
                const productId = addBtn.getAttribute('data-id');
                const btn = addBtn;
                btn.disabled = true;

                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: productId, quantity: 1 })
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.success) {
                        const cartCountEl = document.getElementById('cartCount');
                        if (cartCountEl) cartCountEl.textContent = data.cart_count;
                        btn.innerHTML = '<i class="bi bi-check me-1"></i> Added';
                        setTimeout(()=>{ btn.innerHTML = '<i class="bi bi-cart-plus"></i> Add'; btn.disabled = false; },2000);
                    } else {
                        alert('Error adding to cart');
                        btn.disabled = false;
                    }
                }).catch(err => { console.error(err); alert('Error adding to cart'); btn.disabled = false; });

                return;
            }

            const buyBtn = e.target.closest('.buy-now');
            if (buyBtn) {
                e.preventDefault();
                const productId = buyBtn.getAttribute('data-id');
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("cart.buy-now") }}';
                const csrfToken = document.createElement('input'); csrfToken.type='hidden'; csrfToken.name='_token'; csrfToken.value='{{ csrf_token() }}'; form.appendChild(csrfToken);
                const productIdInput = document.createElement('input'); productIdInput.type='hidden'; productIdInput.name='product_id'; productIdInput.value = productId; form.appendChild(productIdInput);
                const quantityInput = document.createElement('input'); quantityInput.type='hidden'; quantityInput.name='quantity'; quantityInput.value='1'; form.appendChild(quantityInput);
                document.body.appendChild(form); form.submit();
                return;
            }

            const wishBtn = e.target.closest('.add-to-wishlist');
            if (wishBtn) {
                e.preventDefault();
                const productId = wishBtn.getAttribute('data-id');
                fetch('{{ route("wishlist.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: productId })
                }).then(response => response.json()).then(data => {
                    if (data && data.success) {
                        const el = document.getElementById('wishlistCount'); if (el) el.textContent = data.wishlist_count;
                        alert('Added to wishlist!');
                    }
                }).catch(err => console.error(err));
                return;
            }
        });
    }
    window._productGridListenerAttached = true;
}

// AJAX pagination: intercept pagination links and fetch fragments
document.addEventListener('click', function(e) {
    const link = e.target.closest('.pagination a');
    if (link) {
        e.preventDefault();
        fetchProducts(link.href);
    }
});

window.addEventListener('popstate', function() {
    fetchProducts(window.location.href, false);
});
</script>
@endpush

@push('styles')
<style>
/* Features Banner */
.features-banner {
    background: linear-gradient(135deg, var(--rich-burgundy), #8B2942);
    padding: 15px 0;
    color: white;
}

.features-banner .row > div {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 8px;
}

.features-banner i {
    font-size: 1.3rem;
    color: var(--primary-gold);
}

.features-banner span {
    font-size: 0.8rem;
    font-weight: 500;
}

@media (max-width: 767px) {
    .features-banner .row > div {
        flex-direction: column;
        text-align: center;
    }
    
    .features-banner i {
        font-size: 1.1rem;
    }
    
    .features-banner span {
        font-size: 0.7rem;
    }
}

/* Pagination Styles - Small & Clean */
.pagination {
    gap: 5px;
}

.pagination .page-item .page-link {
    padding: 5px 10px;
    font-size: 0.8rem;
    border-radius: 6px;
    border: 1px solid rgba(255, 215, 0, 0.3);
    background: transparent;
    color: #FF9900;
    transition: all 0.3s ease;
    min-width: 36px;
    text-align: center;
    line-height: 1.2;
}

.pagination .page-item .page-link:hover {
    background: rgba(255, 215, 0, 0.2);
    border-color: #FF9900;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #FF9900, #FFA500);
    color: #0D0D0D;
    border-color: #FF9900;
    font-weight: 600;
}

.pagination .page-item.disabled .page-link {
    color: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.1);
}

.pagination svg, .pagination i {
    width: 12px;
    height: 12px;
    font-size: 0.7rem;
    display: inline-block;
}

@media (max-width: 576px) {
    .pagination .page-item .page-link {
        padding: 4px 8px;
        font-size: 0.75rem;
        min-width: 32px;
    }
    .pagination svg, .pagination i {
        font-size: 0.65rem;
    }
}
</style>
