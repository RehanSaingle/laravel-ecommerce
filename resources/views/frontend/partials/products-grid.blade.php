@foreach($products as $product)
<div class="col-6 col-md-6 col-lg-2">
    <div class="product-card">
        <div class="product-image">
            @if($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-first" loading="lazy">
            @if($product->images && $product->images->count() > 0)
            <img src="{{ asset($product->images->first()->image) }}" alt="{{ $product->name }}" class="img-second" loading="lazy">
            @endif
            @else
            <img src="https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80" alt="{{ $product->name }}" class="img-first" loading="lazy">
            @endif
            
            @if($product->discount_percentage > 0)
            <span class="product-badge">{{ $product->discount_percentage }}% OFF</span>
            @endif
            
            <button class="wishlist-icon-btn add-to-wishlist" data-id="{{ $product->id }}">
                <i class="bi bi-heart"></i>
            </button>
            
            <div class="product-overlay">
                <a href="{{ route('product.detail', $product->slug) }}" class="btn btn-sm btn-light">View Details</a>
            </div>
        </div>
        
        <div class="product-info">
            <p class="product-category">{{ $product->category->name ?? 'Luxury' }}</p>
            <h3 class="product-name">{{ $product->name }}</h3>
            
            <div class="product-rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
                <span>(42)</span>
            </div>
            
            <div class="product-price">
                @if($product->discount_percentage > 0)
                    <span class="old-price">{{ formatCurrency($product->price) }}</span>
                    <span class="current-price">{{ formatCurrency($product->price - ($product->price * $product->discount_percentage / 100)) }}</span>
                @elseif($product->compare_price)
                    <span class="old-price">{{ formatCurrency($product->compare_price) }}</span>
                    <span class="current-price">{{ formatCurrency($product->price) }}</span>
                @else
                    <span class="current-price">{{ formatCurrency($product->price) }}</span>
                @endif
            </div>
            
            <div class="btn-group-product">
                <button type="button" class="btn btn-add-cart add-to-cart" data-id="{{ $product->id }}">
                    <i class="bi bi-cart-plus"></i>Add
                </button>
                <button type="button" class="btn btn-buy-now buy-now" data-id="{{ $product->id }}">
                    <i class="bi bi-lightning-charge-fill"></i>Buy
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach
