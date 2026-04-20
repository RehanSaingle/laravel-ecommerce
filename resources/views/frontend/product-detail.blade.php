@extends('frontend.layout')

@section('content')

<section class="product-top-slider">
    <div class="product-top-slider-track">
        <div class="product-top-slide active" style="background-image:url('{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=85' }}')">
            <div class="product-top-overlay"></div>
            <div class="product-top-copy">
                <span>Signature Perfume</span>
                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
            </div>
        </div>
        @foreach($product->images as $img)
        <div class="product-top-slide" style="background-image:url('{{ asset($img->image) }}')">
            <div class="product-top-overlay"></div>
            <div class="product-top-copy">
                <span>Luxury Visual</span>
                <h2>{{ $product->name }}</h2>
                <p>Premium product photography in a clean, full-width presentation.</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="section-padding product-page">
<div class="container-fluid px-3 px-xl-5">

<div class="row align-items-start g-4">

<!-- ================= IMAGE ================= -->
<div class="col-lg-6 mb-4">

    <img id="mainImage"
         src="{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80' }}"
         class="img-fluid product-main-img">

    <div class="thumb-box mt-2">
        @if($product->image)
            <img src="{{ asset($product->image) }}" class="thumb active" onclick="changeImage(this.src)">
        @endif

        @foreach($product->images as $img)
            <img src="{{ asset($img->image) }}" class="thumb" onclick="changeImage(this.src)">
        @endforeach
    </div>

</div>

<!-- ================= INFO ================= -->
<div class="col-lg-6">

    <h2>{{ $product->name }}</h2>

    <div class="price">
        {{ formatCurrency($product->price) }}
    </div>

    <p class="text-muted">{{ $product->description }}</p>

    <div class="product-specs-card mb-3">
        <h5 class="mb-2">Product Information</h5>
        <div class="spec-grid">
            <div><span class="spec-label">SKU:</span> <span class="spec-value">{{ $product->sku ?: 'N/A' }}</span></div>
            <div><span class="spec-label">Category:</span> <span class="spec-value">{{ $product->category->name ?? 'N/A' }}</span></div>
            <div><span class="spec-label">Stock:</span> <span class="spec-value">{{ $product->stock }} {{ $product->allow_backorder ? '(Backorder available)' : '' }}</span></div>
            <div><span class="spec-label">Weight:</span> <span class="spec-value">{{ $product->weight ? $product->weight.' kg' : 'N/A' }}</span></div>
        </div>

    </div>

    <div class="qty-box">
        <button onclick="decreaseQty()">-</button>
        <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}">
        <button onclick="increaseQty()">+</button>
    </div>

    @php
        $parseOptions = function ($value) {
            if (is_array($value)) {
                return array_values(array_filter(array_map('trim', $value)));
            }

            $raw = trim((string) $value);
            if ($raw === '') {
                return [];
            }

            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }

            return array_values(array_filter(array_map('trim', explode(',', $raw))));
        };

        $sizes = $parseOptions($product->sizes);
        $colors = $parseOptions($product->colors);
    @endphp

    @if(count($sizes) > 0)
    <div class="option-group">
        <label class="option-label">Select Size</label>
        <div class="option-wrap" id="sizeOptions">
            @foreach($sizes as $size)
                <button type="button" class="option-btn option-size" data-value="{{ $size }}">{{ $size }}</button>
            @endforeach
        </div>
    </div>
    @endif

    @if(count($colors) > 0)
    <div class="option-group">
        <label class="option-label">Select Color</label>
        <div class="option-wrap" id="colorOptions">
            @foreach($colors as $color)
                <button type="button" class="option-btn option-color" data-value="{{ $color }}">{{ $color }}</button>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ================= BUTTONS ================= -->
    <div class="action-buttons">

        <button type="button" class="btn btn-cart add-to-cart-btn" data-id="{{ $product->id }}">
            🛒 Add to Cart
        </button>

        <form action="{{ route('cart.buy-now') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" id="buyNowQty" value="1">
            <input type="hidden" name="selected_size" id="buyNowSize" value="">
            <input type="hidden" name="selected_color" id="buyNowColor" value="">

                <button type="submit" class="btn btn-buy">⚡ Buy Now</button>
        </form>

        <button class="btn btn-wish wishlist-btn" data-id="{{ $product->id }}">
            ❤️ Wishlist
        </button>

    </div>

</div>

</div>

<!-- ================= RELATED ================= -->
@if($relatedProducts->count() > 0)
<div class="mt-5">
<h3>Related Products</h3>

<div class="row g-3">

@foreach($relatedProducts as $related)
<div class="col-6 col-md-3">

    <div class="related-card">

        <img src="{{ preg_match('/^https?:\/\//', $related->image) ? $related->image : asset(ltrim($related->image, '/')) }}">

        <h6>{{ $related->name }}</h6>

        <p>{{ formatCurrency($related->price) }}</p>

        <div class="related-actions">

            <form action="{{ route('cart.buy-now') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $related->id }}">
                <input type="hidden" name="quantity" value="1">

                <button class="btn btn-buy-small">
                    ⚡ Buy
                </button>
            </form>

        </div>

    </div>

</div>
@endforeach

</div>
</div>
@endif

</div>
</section>

<!-- ================= CUSTOMER REVIEWS ================= -->
<div class="mt-5 review-section">

<h3>Customer Reviews</h3>

@forelse($product->reviews as $review)
    <div class="review-card">

        <div style="display:flex;justify-content:space-between;">
            <strong>{{ $review->customer_name }}</strong>
            <small>{{ $review->created_at->format('d M Y') }}</small>
        </div>

        <div style="color:#f59e0b;">
            @for($i=1;$i<=5;$i++) ★ @endfor
        </div>

        <p>{{ $review->comment }}</p>

    </div>
@empty
    <p>No reviews yet. Be first to review!</p>
@endforelse

<div class="mt-3">
<form action="{{ route('review.store', $product->id) }}" method="POST">
@csrf

<input type="text" name="customer_name" class="form-control mb-2" placeholder="Name" required>

<input type="email" name="customer_email" class="form-control mb-2" placeholder="Email" required>

<select name="rating" class="form-control mb-2">
    <option value="5">★★★★★</option>
    <option value="4">★★★★</option>
    <option value="3">★★★</option>
    <option value="2">★★</option>
    <option value="1">★</option>
</select>

<textarea name="comment" class="form-control mb-2" rows="3" placeholder="Write review"></textarea>

<button class="btn btn-buy">Submit Review</button>
</form>
</div>

</div>

@endsection

<!-- ================= CSS ================= -->
<style>

.product-page{margin-top:60px;}

.product-top-slider{
    width:100%;
    min-height: min(72vh, 720px);
    position:relative;
    overflow:hidden;
    background:#0f1117;
}

.product-top-slider-track,
.product-top-slide{
    position:absolute;
    inset:0;
}

.product-top-slide{
    opacity:0;
    background-size:cover;
    background-position:center;
    transform: scale(1.05);
    transition: opacity .8s ease, transform 1.2s ease;
}

.product-top-slide.active{
    opacity:1;
    transform: scale(1);
}

.product-top-overlay{
    position:absolute;
    inset:0;
    background: linear-gradient(90deg, rgba(7,8,12,.92) 0%, rgba(7,8,12,.65) 45%, rgba(7,8,12,.2) 100%);
}

.product-top-copy{
    position:relative;
    z-index:2;
    height:100%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding: clamp(2rem, 5vw, 4rem);
    max-width: 700px;
    color:#fff;
}

.product-top-copy span{
    display:inline-flex;
    width:max-content;
    padding:.45rem .8rem;
    border-radius:999px;
    border:1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.08);
    text-transform:uppercase;
    letter-spacing:.14em;
    font-size:.72rem;
    margin-bottom:1rem;
}

.product-top-copy h2{
    font-size: clamp(2.2rem, 5vw, 5rem);
    font-weight:800;
    line-height:.95;
    margin:0 0 1rem;
}

.product-top-copy p{
    font-size: clamp(.98rem, 1.6vw, 1.15rem);
    line-height:1.75;
    color:rgba(255,255,255,.86);
    max-width: 56ch;
}

.product-main-img{
    margin-top: 20px;
    width:100%;
    max-height:450px;
    object-fit:contain;
}

.thumb-box{display:flex;gap:6px;flex-wrap:wrap;}
.thumb{width:55px;height:55px;object-fit:cover;border-radius:8px;cursor:pointer;}

.price{font-size:1.6rem;font-weight:bold;}

.qty-box{display:flex;gap:5px;align-items:center;margin:10px 0;}

.option-group{margin:10px 0 14px;}
.option-label{display:block;font-weight:700;font-size:.88rem;margin-bottom:7px;color:#111827;}
.option-wrap{display:flex;flex-wrap:wrap;gap:8px;}
.option-btn{
    border:1px solid #d1d5db;
    background:#fff;
    color:#111827;
    border-radius:999px;
    padding:6px 12px;
    font-size:.82rem;
    font-weight:700;
    cursor:pointer;
}
.option-btn.active{
    background:#111827;
    color:#fff;
    border-color:#111827;
}

.product-specs-card{
    border:1px solid #eceff3;
    background:#fff;
    border-radius:14px;
    padding:14px;
}

.spec-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:8px 14px;
}

.spec-label{
    font-size:.82rem;
    font-weight:700;
    color:#6b7280;
    text-transform:uppercase;
    letter-spacing:.04em;
}

.spec-value{
    font-size:.92rem;
    font-weight:700;
    color:#111827;
}

.chip-wrap{display:flex;flex-wrap:wrap;gap:8px;}

.chip{
    padding:6px 10px;
    border-radius:999px;
    font-size:.82rem;
    font-weight:700;
    border:1px solid #e5e7eb;
}

.chip-size{background:#f8fafc;color:#0f172a;}
.chip-color{background:#111827;color:#fff;border-color:#111827;}

.action-buttons{display:flex;gap:8px;flex-wrap:wrap;}

/* ================= BUTTON COLORS ================= */
.btn-cart{
    background:linear-gradient(135deg,#16a34a,#15803d);
    color:#fff !important;
    border:none;
    font-weight:800;
}

.btn-buy{
    background:linear-gradient(135deg,#f97316,#dc2626);
    color:#fff !important;
    font-weight:800;
    border:none;
}

.btn-wish{
    background:linear-gradient(135deg,#db2777,#9d174d);
    color:#fff !important;
    border:none;
    font-weight:800;
}

/* RELATED */
.related-card{
    border:1px solid #eee;
    padding:15px;
    border-radius:12px;
    text-align:center;
    max-width:260px;
    margin:auto;
}

.related-card img{
    width:100%;
    height:180px;
    object-fit:contain;
}

/* REVIEW CENTER */
@media(min-width:992px){
    .review-section{
        max-width:700px;
        margin:40px auto;
    }
}

/* MOBILE FIX */
@media(max-width:768px){
    .product-top-slider{min-height: 42vh;}
    .product-top-copy{padding: 1.5rem;}
    .action-buttons{
        flex-wrap:nowrap;
        overflow-x:auto;
    }
    .spec-grid{grid-template-columns:1fr;}
}

.btn:hover{
    transform:translateY(-2px);
    transition:0.2s;
}

</style>

<!-- ================= JS ================= -->
<script>

function changeImage(src){
    document.getElementById('mainImage').src = src;
}

function decreaseQty(){
    let q = document.getElementById('quantity');
    if(q.value > 1) q.value--;
}

function increaseQty(){
    let q = document.getElementById('quantity');
    if(q.value < q.max) q.value++;
}

/* ================= ADD TO CART FIXED ================= */
document.addEventListener("DOMContentLoaded", function () {

    let selectedSize = '';
    let selectedColor = '';

    document.querySelectorAll('.option-size').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.option-size').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedSize = this.dataset.value || '';
            const sizeInput = document.getElementById('buyNowSize');
            if (sizeInput) sizeInput.value = selectedSize;
        });
    });

    document.querySelectorAll('.option-color').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.option-color').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedColor = this.dataset.value || '';
            const colorInput = document.getElementById('buyNowColor');
            if (colorInput) colorInput.value = selectedColor;
        });
    });

    document.querySelectorAll(".add-to-cart-btn").forEach(button => {

        button.addEventListener("click", function (e) {
            e.preventDefault();

            let productId = this.getAttribute("data-id");
            let qty = document.getElementById("quantity").value;

            if (document.querySelectorAll('.option-size').length && !selectedSize) {
                alert('Please select size first');
                return;
            }

            if (document.querySelectorAll('.option-color').length && !selectedColor) {
                alert('Please select color first');
                return;
            }

            const addUrl = @json(route('cart.add'));

            fetch(addUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: qty,
                    selected_size: selectedSize,
                    selected_color: selectedColor
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Product added ✅");
                    const cartBadge = document.querySelector('[data-cart-count]');
                    if (cartBadge && typeof data.cart_count !== 'undefined') {
                        cartBadge.textContent = data.cart_count;
                    }
                } else {
                    alert(data.message || "Failed ❌");
                }
            })
            .catch((err) => alert(err?.message || "Server error ❌"));

        });

    });

    // sync qty for buy now
    document.getElementById("quantity").addEventListener("input", function(){
        document.getElementById("buyNowQty").value = this.value;
    });

    const buyNowForm = document.querySelector('form[action="{{ route('cart.buy-now') }}"]');
    if (buyNowForm) {
        buyNowForm.addEventListener('submit', function(e) {
            if (document.querySelectorAll('.option-size').length && !selectedSize) {
                e.preventDefault();
                alert('Please select size first');
                return;
            }
            if (document.querySelectorAll('.option-color').length && !selectedColor) {
                e.preventDefault();
                alert('Please select color first');
                return;
            }
            const sizeInput = document.getElementById('buyNowSize');
            const colorInput = document.getElementById('buyNowColor');
            if (sizeInput) sizeInput.value = selectedSize;
            if (colorInput) colorInput.value = selectedColor;
        });
    }

    document.querySelectorAll('.btn-buy').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = this.closest('form');
            if (form) form.requestSubmit();
        });
    });

});

</script>
