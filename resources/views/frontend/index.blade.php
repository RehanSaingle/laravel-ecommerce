@extends('frontend.layout')

@section('content')

@php
    use Illuminate\Support\Str;

    $heroSection = \App\Models\HomepageSection::where('section_type', 'hero_slider')->where('is_active', true)->first();
    $heroPayload = $heroSection ? (json_decode($heroSection->content, true) ?: []) : [];
    $heroAutoplay = (int) data_get($heroSection, 'settings.autoplay', 1);
    $heroDelay = (int) data_get($heroSection, 'settings.delay', 6000);

    $defaultSlides = [
        [
            'title' => 'Luxe Essence',
            'subtitle' => 'Signature Collection',
            'description' => 'Timeless elegance meets cinematic luxury. Discover fragrances designed to feel bold, rich, and unforgettable in every frame.',
            'button_text' => 'Discover Now',
            'button_link' => '#shop',
            'image' => 'products/e694c255-990f-452a-919d-45d4f3e15d8d.png',
            'is_active' => true,
        ],
        [
            'title' => 'Midnight Elegance',
            'subtitle' => 'Premium Fragrance',
            'description' => 'A deep, dramatic hero slide with luxury tones, rich contrast, and polished visual storytelling for a premium storefront feel.',
            'button_text' => 'Shop Collection',
            'button_link' => '#shop',
            'image' => 'products/d1ceebca-553c-4f0a-8deb-e26e4efdc467.png',
            'is_active' => true,
        ],
        [
            'title' => 'Golden Aura',
            'subtitle' => 'Luxury Experience',
            'description' => 'High-impact imagery, cinematic depth, and a boutique-style presentation that makes the homepage feel expensive and polished.',
            'button_text' => 'Explore Range',
            'button_link' => '#shop',
            'image' => 'products/f4d25dac-e4fe-41db-b782-6aaeca0c4792.png',
            'is_active' => true,
        ],
    ];

    $sourceSlides = $heroPayload['slides'] ?? $defaultSlides;
    $slides = collect($sourceSlides)
        ->filter(fn ($slide) => !empty($slide['is_active']))
        ->map(function ($slide, $index) use ($defaultSlides) {
            $fallback = $defaultSlides[$index % count($defaultSlides)];
            $rawImage = $slide['image'] ?? $fallback['image'];
            $isExternal = Str::startsWith((string) $rawImage, ['http://', 'https://']);

            return [
                'title' => $slide['title'] ?? $fallback['title'],
                'subtitle' => $slide['subtitle'] ?? $fallback['subtitle'],
                'description' => $slide['description'] ?? $fallback['description'],
                'button_text' => $slide['button_text'] ?? $fallback['button_text'],
                'button_link' => $slide['button_link'] ?? $fallback['button_link'],
                'image_url' => $isExternal ? $rawImage : asset(ltrim((string) $rawImage, '/')),
            ];
        })
        ->values();

    if ($slides->isEmpty()) {
        $slides = collect($defaultSlides)->map(function ($slide) {
            $slide['image_url'] = asset(ltrim((string) $slide['image'], '/'));
            return $slide;
        });
    }
@endphp

<div class="hero-slider-new" id="heroSlider" data-autoplay="{{ $heroAutoplay }}" data-delay="{{ $heroDelay }}">
    <div class="hero-slides-wrapper">
        @foreach($slides as $index => $slide)
        <div class="hero-slide-new {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
            <div class="hero-slide-bg" style="background-image: url('{{ $slide['image_url'] }}')"></div>
            <div class="hero-slide-overlay-new"></div>
            <div class="hero-slide-inner">
                <div class="hero-content-wrapper">
                    <span class="hero-label">{{ $slide['subtitle'] ?? 'New Collection' }}</span>
                    <h1 class="hero-title">{{ $slide['title'] ?? 'Luxe Essence' }}</h1>
                    <p class="hero-desc">{{ $slide['description'] ?? 'Discover timeless luxury fragrances' }}</p>
                    <a href="{{ $slide['button_link'] ?? '#shop' }}" class="hero-cta-btn">
                        {{ $slide['button_text'] ?? 'Explore Now' }}
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <div class="hero-meta-strip">
                        <span><i class="bi bi-stars"></i> 4K Premium Visuals</span>
                        <span><i class="bi bi-bag-heart"></i> Luxury Fragrance</span>
                        <span><i class="bi bi-shield-check"></i> Curated Collection</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="hero-nav-btn hero-prev" aria-label="Previous slide">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="hero-nav-btn hero-next" aria-label="Next slide">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="hero-indicators" id="heroIndicators"></div>
</div>

<style>
.hero-slider-new {
    position: relative;
    margin-top: -20px;
    min-height: min(100vh, 980px);
    overflow: hidden;
    border-radius: 0;
}
.hero-slide-new {
    position: absolute;
    inset: 0;
    opacity: 0;
    transform: scale(1.02);
    transition: opacity .8s ease, transform 1.1s ease;
}
.hero-slide-new.active {
    opacity: 1;
    transform: scale(1);
    z-index: 2;
}
.hero-slide-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    filter: saturate(1.05) contrast(1.05);
    transform: scale(1.08);
}
.hero-slide-overlay-new {
    position: absolute;
    inset: 0;
    background: transparent;
}
.hero-slide-inner {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
    padding: clamp(72px, 10vw, 140px) clamp(18px, 5vw, 64px);
}
.hero-content-wrapper {
    max-width: 720px;
    color: #fff;
    text-shadow: 0 8px 30px rgba(0,0,0,.35);
}
.hero-label {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .45rem .85rem;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 999px;
    background: rgba(255,255,255,.08);
    backdrop-filter: blur(14px);
    letter-spacing: .14em;
    text-transform: uppercase;
    font-size: .72rem;
    margin-bottom: 1rem;
}
.hero-title {
    font-size: clamp(2.7rem, 6vw, 6.6rem);
    line-height: .92;
    font-weight: 800;
    letter-spacing: -.04em;
    margin-bottom: 1rem;
    max-width: 12ch;
}
.hero-desc {
    font-size: clamp(1rem, 1.7vw, 1.2rem);
    line-height: 1.75;
    max-width: 56ch;
    color: rgba(255,255,255,.88);
    margin-bottom: 1.65rem;
}
.hero-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: .65rem;
    padding: .95rem 1.35rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #d7b56d, #f6e0a3);
    color: #111;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 12px 30px rgba(0,0,0,.22);
}
.hero-meta-strip {
    display: flex;
    flex-wrap: wrap;
    gap: .65rem;
    margin-top: 1rem;
}
.hero-meta-strip span {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .5rem .75rem;
    border-radius: 999px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.12);
    backdrop-filter: blur(10px);
    font-size: .85rem;
}
.hero-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 3;
}
@media (max-width: 767px) {
    .hero-slider-new { min-height: 82vh; }
    .hero-title { max-width: 100%; }
    .hero-desc { max-width: 100%; }
}
</style>

@include('frontend.partials.dynamic-home-sections', ['sections' => $sections])

<!-- 2. TRUST & FEATURES BANNER -->
{{-- <section class="features-banner py-4">
    <div class="container-fluid px-3 px-xl-5">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3 feature-item">
                <div class="feature-icon"><i class="bi bi-truck"></i></div>
                <span class="feature-title">Free Delivery</span>
                <span class="feature-desc">On orders over $100</span>
            </div>
            <div class="col-6 col-md-3 feature-item">
                <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                <span class="feature-title">100% Authentic</span>
                <span class="feature-desc">Guaranteed original</span>
            </div>
            <div class="col-6 col-md-3 feature-item">
                <div class="feature-icon"><i class="bi bi-gift"></i></div>
                <span class="feature-title">Gift Wrapping</span>
                <span class="feature-desc">Elegant packaging</span>
            </div>
            <div class="col-6 col-md-3 feature-item">
                <div class="feature-icon"><i class="bi bi-headset"></i></div>
                <span class="feature-title">24/7 Support</span>
                <span class="feature-desc">Dedicated assistance</span>
            </div>
        </div>
    </div>
</section> --}}

@if(($siteSettings['home_categories_enabled'] ?? '1') == '1')
<!-- 3. CATEGORY SECTION -->
<section class="section-padding py-5">
    <div class="container-fluid px-3 px-xl-5">
        <div class="section-header text-center mb-5">
            <span class="sub-heading">Curated Collections</span>
            <h2 class="display-5">Explore By Category</h2>
            <div class="header-divider"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 custom-grid-xl-8 g-3 g-md-4 justify-content-center">
            @foreach($categories as $category)
            <div class="col">
                <a href="{{ route('products', ['category' => $category->id]) }}" class="text-decoration-none">
                    <div class="category-card-modern">
                        <div class="category-img">
                            <img src="{{ $category->image ? asset($category->image) : 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80' }}" alt="{{ $category->name }}" loading="lazy">
                        </div>
                        <div class="category-overlay-modern">
                            <div class="overlay-content">
                                <h5>{{ $category->name }}</h5>
                                <span class="cat-link">
                                    {{ $category->products_count ?? 0 }} Products 
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ========================================== -->
<!-- 4. NEW ARRIVALS (DARK ELEGANCE) -->
<!-- ========================================== -->
<section class="section-padding py-5 bg-dark-luxury" id="new-arrivals">
    <div class="container-fluid px-3 px-xl-5">
        <div class="section-header text-center mb-5">
            <span class="sub-heading text-gold">Just In</span>
            <h2 class="display-5 text-white">New Arrivals</h2>
            <div class="header-divider"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 custom-grid-xl-8 g-3 g-md-4">
            @foreach($featuredProducts->take(8) as $product)
            <div class="col">
                <div class="product-card-dark">
                    <div class="product-image-dark">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-first">
                            @if($product->images && $product->images->count() > 0)
                                <img src="{{ asset($product->images->first()->image) }}" alt="{{ $product->name }}" class="img-second">
                            @endif
                        @else
                            <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600&q=80" alt="{{ $product->name }}" class="img-first">
                        @endif
                        
                        <span class="badge-new">NEW</span>
                        <button class="wishlist-btn-dark add-to-wishlist" data-id="{{ $product->id }}"><i class="bi bi-heart"></i></button>
                        
                        <!-- REPLACED ADD TO CART WITH BUY NOW & DETAILS -->
                        <div class="hover-actions-split">
                            <form action="{{  route("cart.buy-now")  }}" method="POST" class="w-50 m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn-action-buy w-100">Buy Now</button>
                            </form>
                            <a href="{{ route('product.detail', $product->slug) }}" class="btn-action-detail w-50">Details</a>
                        </div>
                    </div>
                    <div class="product-info-dark text-center">
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-none">
                            <h3 class="product-name-dark text-truncate">{{ $product->name }}</h3>
                        </a>
                        <div class="price-dark"><span class="current">{{ formatCurrency($product->price) }}</span></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>



<!-- ========================================== -->
<!-- 6. FEATURED PRODUCTS (CLASSIC) -->
<!-- ========================================== -->
<section class="section-padding py-5 bg-light-gray" id="shop">
    <div class="container-fluid px-3 px-xl-5">
        <div class="section-header text-center mb-5">
            <span class="sub-heading">Signature Scents</span>
            <h2 class="display-5">Featured Products</h2>
            <div class="header-divider"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 custom-grid-xl-8 g-2 g-md-3 g-lg-4">
            @foreach($featuredProducts as $product)
            <div class="col">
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
                            <span class="product-badge">-{{ $product->discount_percentage }}%</span>
                        @endif
                        
                        <button class="wishlist-icon-btn add-to-wishlist" data-id="{{ $product->id }}"><i class="bi bi-heart"></i></button>
                        
                        <!-- REPLACED ADD TO CART WITH BUY NOW & DETAILS -->
                        <div class="product-overlay-split">
                            <form action="{{  route("cart.buy-now")  }}" method="POST" class="w-50 m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn-classic-buy w-100">Buy</button>
                            </form>
                            <a href="{{ route('product.detail', $product->slug) }}" class="btn-classic-detail w-50">Details</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <p class="product-category text-truncate">{{ $product->category->name ?? 'Luxury' }}</p>
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-none">
                            <h3 class="product-name text-truncate" title="{{ $product->name }}">{{ $product->name }}</h3>
                        </a>
                        <div class="price-wrapper">
                            @if($product->discount_percentage > 0)
                                <span class="current-price">{{ formatCurrency($product->price - ($product->price * $product->discount_percentage / 100)) }}</span>
                                <span class="old-price d-none d-sm-inline">{{ formatCurrency($product->price) }}</span>
                            @else
                                <span class="current-price">{{ formatCurrency($product->price) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 7. BEST SELLERS (MODERN FLOAT) -->
<!-- ========================================== -->
<section class="section-padding py-5" style="background-color: #f0f2f5;">
    <div class="container-fluid px-3 px-xl-5">
        <div class="section-header text-center mb-5">
            <span class="sub-heading text-dark">Top Choices</span>
            <h2 class="display-5">Best Sellers</h2>
            <div class="header-divider bg-dark"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 custom-grid-xl-8 g-3 g-md-4">
            @foreach($featuredProducts->reverse()->take(8) as $product)
            <div class="col">
                <div class="product-card-floating">
                    <div class="floating-img-box">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?w=600&q=80" alt="{{ $product->name }}">
                        @endif
                        <button class="wishlist-float add-to-wishlist" data-id="{{ $product->id }}"><i class="bi bi-heart"></i></button>
                    </div>
                    <div class="floating-content">
                        <p class="float-cat text-truncate">{{ $product->category->name ?? 'Premium' }}</p>
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-none">
                            <h4 class="float-title text-truncate">{{ $product->name }}</h4>
                        </a>
                        
                        <div class="float-price-row mb-2">
                            <span class="float-price">{{ formatCurrency($product->price) }}</span>
                        </div>

                        <!-- REPLACED ADD TO CART WITH BUY NOW & DETAILS -->
                        <div class="d-flex gap-2">
                            <form action="{{  route("cart.buy-now") }}" method="POST" class="m-0 flex-grow-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn-float-buy w-100">Buy Now</button>
                            </form>
                            <a href="{{ route('product.detail', $product->slug) }}" class="btn-float-detail px-2" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 8. PROMO BANNER -->


<!-- Custom Toast Notification Container -->
<div class="custom-toast-container">
    <div id="actionToast" class="toast align-items-center text-white bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex px-2 py-1">
            <div class="toast-body fs-6" id="toastMessage">Action successful!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap');

:root { --primary: #1a1a1a; --gold: #c5a880; --dark-bg: #121212; --border-color: #ebebeb; --bg-light: #fbfbfb;}
body { font-family: 'Jost', sans-serif; overflow-x: hidden; }
h1, h2, h3, h4, h5, .playfair { font-family: 'Playfair Display', serif; }
.bg-light-gray { background-color: var(--bg-light); }
.bg-dark-luxury { background-color: var(--dark-bg); }
.text-gold { color: var(--gold) !important; }
.z-index-2 { z-index: 2; }
.section-padding { padding-top: 50px; padding-bottom: 50px; }

@media (min-width: 1400px) { .custom-grid-xl-8 > * { flex: 0 0 auto; width: 12.5%; } }

.sub-heading { color: var(--gold); text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; font-weight: 500; display: block; margin-bottom: 10px; }
.header-divider { width: 60px; height: 2px; background-color: var(--gold); margin: 15px auto 0; }
.btn-luxury { display: inline-block; padding: 12px 35px; background: transparent; color: white; border: 1px solid var(--gold); text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; text-decoration: none; transition: all 0.4s ease; cursor: pointer; }
.btn-luxury:hover { background: var(--gold); color: white; border-color: var(--gold); }

.custom-toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 1055; width: auto; }
.toast { border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }

.hero-slider-new {
    position: relative;
    width: 100%;
    height: 75vh;
    min-height: 600px;
    overflow: hidden;
    background: #ffffff;
    margin-top: -20px;
    border-radius: 0;
}

.hero-slides-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
}

.hero-slide-new {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1), visibility 1.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-slide-new.active {
    opacity: 1;
    visibility: visible;
}

.hero-slide-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    transform: scale(1.02);
    transition: transform 10s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-slide-new.active .hero-slide-bg {
    transform: scale(1);
}

.hero-slide-overlay-new {
    position: absolute;
    inset: 0;
    background: transparent;
}

.hero-slide-inner {
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
    padding: 0 8%;
    z-index: 2;
}

.hero-content-wrapper {
    max-width: 650px;
    opacity: 0;
    transform: translateY(20px);
}

.hero-slide-new.active .hero-content-wrapper {
    animation: slideUpFade 0.8s ease 0.3s forwards;
}

@keyframes slideUpFade {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-label {
    display: inline-block;
    font-size: 0.85rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.9);
    margin-bottom: 1.5rem;
    padding: 0.5rem 1.25rem;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 25px;
    font-weight: 500;
}

.hero-title {
    font-size: clamp(3rem, 6vw, 4.5rem);
    font-weight: 700;
    line-height: 1.1;
    color: white;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    letter-spacing: -0.02em;
}

.hero-desc {
    font-size: 1.15rem;
    line-height: 1.6;
    color: rgba(255,255,255,0.95);
    margin-bottom: 2.5rem;
    max-width: 520px;
    font-weight: 400;
}

.hero-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2.5rem;
    background: rgba(255,255,255,0.95);
    color: #1a1a1a;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 600;
    letter-spacing: 0.25px;
    text-transform: uppercase;
    border-radius: 50px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-cta-btn:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    color: #1a1a1a;
}
.hero-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 52px;
    height: 52px;
    border: none;
    background: rgba(255,255,255,0.9);
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 10;
    color: #374151;
}

.hero-nav-btn:hover {
    background: rgba(255,255,255,0.95);
    box-shadow: 0 6px 28px rgba(0,0,0,0.12);
    transform: translateY(-50%) scale(1.05);
    color: #1f2937;
}

.hero-nav-btn svg {
    width: 20px;
    height: 20px;
}

.hero-prev {
    left: 3%;
}

.hero-next {
    right: 3%;
}
.hero-indicators {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.hero-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: none;
    background: rgba(255,255,255,0.4);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 0;
    backdrop-filter: blur(4px);
}

.hero-indicator.active {
    background: rgba(255,255,255,0.9);
    transform: scale(1.2);
}
.hero-indicator.active { background: #111827; width: 28px; border-radius: 4px; }
.hero-indicator:hover { background: rgba(17,24,39,0.4); }

.features-banner { background-color: var(--primary); color: white; border-bottom: 1px solid #2a2a2a;}
.feature-item { padding: 15px 0; }
.feature-icon { font-size: 1.8rem; color: var(--gold); margin-bottom: 5px; }
.feature-title { font-weight: 500; font-size: 0.9rem; text-transform: uppercase; display: block;}
.feature-desc { font-size: 0.75rem; color: #aaa; }

.category-card-modern { position: relative; overflow: hidden; aspect-ratio: 4/5; cursor: pointer; }
.category-img { width: 100%; height: 100%; }
.category-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
.category-card-modern:hover .category-img img { transform: scale(1.1); }
.category-overlay-modern { position: absolute; inset: 0; display: flex; align-items: flex-end; padding: 20px; }
.overlay-content h5 { color: white; font-size: 1.2rem; margin-bottom: 5px; }
.cat-link { color: var(--gold); font-size: 0.75rem; text-transform: uppercase; display: flex; align-items: center; gap: 5px; opacity: 0; transform: translateY(15px); transition: all 0.4s ease; }
.category-card-modern:hover .cat-link { opacity: 1; transform: translateY(0); }

/* PRODUCT CARD: CLASSIC */
.product-card { background: white; transition: all 0.4s ease; height: 100%; padding-bottom: 10px; border: 1px solid transparent; }
.product-card:hover { box-shadow: 0 15px 35px rgba(0,0,0,0.06); border-color: var(--border-color); }
.product-image { position: relative; aspect-ratio: 1/1.2; overflow: hidden; background: #f4f4f4; }
.product-image img { width: 100%; height: 100%; object-fit: cover; transition: opacity 0.5s ease, transform 0.5s ease; }
.product-image .img-second { position: absolute; top: 0; left: 0; opacity: 0; }
.product-card:hover .img-first { opacity: 0; }
.product-card:hover .img-second { opacity: 1; transform: scale(1.05); }
.product-badge { position: absolute; top: 10px; left: 10px; background: var(--primary); color: white; padding: 4px 8px; font-size: 0.7rem; z-index: 5; }
.wishlist-icon-btn { position: absolute; top: 10px; right: 10px; width: 32px; height: 32px; border-radius: 50%; background: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); opacity: 0; transform: translateY(-10px); transition: all 0.3s ease; z-index: 5; }
.product-card:hover .wishlist-icon-btn { opacity: 1; transform: translateY(0); }
.wishlist-icon-btn i { color: var(--text-muted); font-size: 1rem; }
.product-overlay-split { position: absolute; bottom: 0; left: 0; width: 100%; padding: 10px; transform: translateY(100%); transition: transform 0.4s ease; z-index: 5; display: flex; gap: 5px; }
.product-card:hover .product-overlay-split { transform: translateY(0); }
.btn-classic-buy { background: var(--primary); color: white; border: 1px solid var(--primary); padding: 8px 0; font-size: 0.8rem; text-transform: uppercase; transition: all 0.3s ease; font-weight: 500; }
.btn-classic-buy:hover { background: var(--gold); border-color: var(--gold); }
.btn-classic-detail { background: white; color: var(--primary); border: 1px solid var(--primary); padding: 8px 0; font-size: 0.8rem; text-transform: uppercase; transition: all 0.3s ease; text-align: center; text-decoration: none; font-weight: 500; }
.btn-classic-detail:hover { background: var(--primary); color: white; }
.product-info { padding: 12px 10px 0; text-align: center; }
.product-category { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 3px; }
.product-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--primary); margin-bottom: 6px; }
.price-wrapper { font-size: 1rem; }
.current-price { font-weight: 500; color: var(--primary); }
.old-price { font-size: 0.85rem; color: var(--text-muted); text-decoration: line-through; margin-left: 5px; }

/* PRODUCT CARD: DARK ELEGANCE */
.product-card-dark { background: #1a1a1a; height: 100%; border: 1px solid #2a2a2a; transition: all 0.4s ease; overflow: hidden; }
.product-card-dark:hover { border-color: var(--gold); box-shadow: 0 10px 30px rgba(197, 168, 128, 0.15); transform: translateY(-5px); }
.product-image-dark { position: relative; aspect-ratio: 1/1.2; overflow: hidden; }
.product-image-dark img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; opacity: 0.85; }
.product-card-dark:hover .product-image-dark img { transform: scale(1.08); opacity: 1; }
.badge-new { position: absolute; top: 12px; left: 12px; background: var(--gold); color: #000; font-size: 0.65rem; font-weight: bold; padding: 4px 10px; letter-spacing: 1px; }
.wishlist-btn-dark { position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.5); border: 1px solid #444; color: white; width: 34px; height: 34px; border-radius: 50%; transition: all 0.3s ease; z-index: 5; }
.hover-actions-split { position: absolute; bottom: 0; left: 0; width: 100%; padding: 15px; transition: all 0.4s ease; display: flex; gap: 8px; justify-content: center; opacity: 0; transform: translateY(14px); }
.product-card-dark:hover .hover-actions-split { opacity: 1; transform: translateY(0); }
.btn-action-buy { background: rgba(22, 163, 74, 0.92); border: 1px solid rgba(34, 197, 94, 0.95); color: #fff; padding: 9px 0; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; transition: all 0.3s ease; border-radius: 10px; box-shadow: 0 10px 24px rgba(22, 163, 74, 0.18); }
.btn-action-buy:hover { background: #16a34a; color: #fff; transform: translateY(-1px); box-shadow: 0 12px 28px rgba(22, 163, 74, 0.32); }
.btn-action-detail { background: rgba(239, 68, 68, 0.92); border: 1px solid rgba(248, 113, 113, 0.95); color: #fff; padding: 9px 0; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; transition: all 0.3s ease; text-align: center; text-decoration: none; border-radius: 10px; box-shadow: 0 10px 24px rgba(239, 68, 68, 0.18); }
.btn-action-detail:hover { background: #ef4444; color: #fff; transform: translateY(-1px); box-shadow: 0 12px 28px rgba(239, 68, 68, 0.32); }
.product-info-dark { padding: 20px 15px; }
.product-name-dark { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: white; margin-bottom: 8px; }
.price-dark { color: #e0e0e0; font-size: 1.1rem; font-weight: 500; }

/* PRODUCT CARD: FLOATING MODERN */
.product-card-floating { background: white; border-radius: 12px; padding: 10px; height: 100%; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 4px 15px rgba(0,0,0,0.04); display:flex; flex-direction: column;}
.product-card-floating:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
.floating-img-box { position: relative; border-radius: 8px; overflow: hidden; aspect-ratio: 1/1; background: #f8f9fa; margin-bottom: 12px; }
.floating-img-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.product-card-floating:hover .floating-img-box img { transform: scale(1.05); }
.wishlist-float { position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); border: none; width: 30px; height: 30px; border-radius: 50%; color: var(--text-muted); font-size: 0.9rem; transition: all 0.3s; }
.floating-content { padding: 0 5px; flex-grow: 1; display:flex; flex-direction: column; justify-content: flex-end;}
.float-cat { font-size: 0.7rem; color: #999; text-transform: uppercase; margin-bottom: 4px; }
.float-title { font-size: 1rem; font-weight: 500; color: var(--primary); margin-bottom: 6px; }
.float-price-row { display: flex; justify-content: flex-start; align-items: center; }
.float-price { font-size: 1.1rem; font-weight: 600; color: var(--primary); }
.btn-float-buy { background: var(--primary); color: white; border: 1px solid var(--primary); padding: 8px 0; border-radius: 6px; font-size: 0.8rem; font-weight: 500; transition: all 0.3s; text-transform: uppercase; }
.btn-float-buy:hover { background: var(--gold); border-color: var(--gold); }
.btn-float-detail { display: flex; align-items: center; justify-content: center; background: #f4f4f4; color: var(--primary); border: 1px solid #eee; border-radius: 6px; transition: all 0.3s; text-decoration: none; }
.btn-float-detail:hover { background: var(--primary); color: white; border-color: var(--primary); }

.story-image-wrapper { position: relative; padding-right: 30px; padding-bottom: 30px; }
.story-img { border-radius: 4px; box-shadow: 15px 15px 0px var(--gold); }
.story-experience-badge { position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; padding: 25px; text-align: center; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
.story-experience-badge h3 { color: var(--gold); font-size: 2.5rem; margin-bottom: 0; }
.story-list { list-style: none; padding: 0; }
.story-list li { margin-bottom: 12px; font-size: 1.05rem; display: flex; align-items: center; gap: 10px; color: #444; }
.story-list i { color: var(--gold); font-size: 1.2rem; }

.promo-banner-section { position: relative; padding: 120px 0; background: #000; overflow: hidden; }
.promo-bg { position: absolute; inset: 0; background-attachment: fixed; background-position: center; background-size: cover; background-repeat: no-repeat; }
.promo-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.65); }

@media (max-width: 991px) {
    .hero-slider-new { height: 60vh; min-height: 450px; }
    .story-image-wrapper { margin-bottom: 40px; padding-right: 15px; }
    .hero-prev { left: 2%; }
    .hero-next { right: 2%; }
}
@media (max-width: 768px) {
    .section-padding { padding-top: 50px; padding-bottom: 50px; }
    .hero-slider-new { height: 60vh; min-height: 450px; }
    .hero-slide-inner { padding: 0 5%; justify-content: center; text-align: center; }
    .hero-content-wrapper { max-width: 100%; }
    .hero-desc { margin-left: auto; margin-right: auto; }
    .hero-indicators { bottom: 25px; }
    .hero-nav-btn { width: 44px; height: 44px; }
    .hero-title { font-size: clamp(2rem, 5vw, 3rem); }
    .hero-desc { font-size: 0.9rem; margin-bottom: 1.5rem; }
    
    .product-overlay-split { 
        transform: translateY(0); 
        padding: 6px 4px; 
        background: rgba(26,26,26,0.85); 
        gap: 4px; 
        flex-direction: row !important;
    }
    .btn-classic-buy, .btn-classic-detail { 
        padding: 6px 4px; 
        font-size: 0.65rem; 
        border-radius: 4px;
    }
    .btn-classic-buy { 
        background: #1a1a1a; 
        color: white; 
        border: none; 
        flex: 1;
    }
    .btn-classic-detail { 
        background: #fff; 
        color: #1a1a1a; 
        border: none; 
        flex: 1;
    }
    
    .wishlist-icon-btn { opacity: 1; transform: translateY(0); width: 28px; height: 28px; }
    
    .hover-actions-split { 
        transform: translateY(0); 
        padding: 8px 6px; 
        background: rgba(26,26,26,0.85);
        gap: 4px; 
        flex-direction: row !important;
        opacity: 1;
    }
    .btn-action-buy, .btn-action-detail { 
        padding: 6px 4px; 
        font-size: 0.6rem; 
        border-radius: 4px;
        flex: 1;
    }
    
    .btn-float-buy { padding: 6px 4px; font-size: 0.7rem; flex: 1; }
    .btn-float-detail { padding: 6px 4px; width: 32px; flex: 0 0 32px; height: 32px; display: flex; align-items: center; justify-content: center; }
    .float-price-row + .d-flex { flex-direction: row !important; gap: 4px !important; }
    .promo-banner-section { padding: 80px 0; }
    
    .custom-toast-container { width: 90%; left: 5%; right: 5%; bottom: 15px; }
    .toast { width: 100%; }
}
@media (max-width: 576px) {
    .hero-slider-new { height: 45vh; min-height: 340px; }
    .hero-nav-btn { width: 34px; height: 34px; }
    .hero-nav-btn svg { width: 16px; height: 16px; }
    .hero-cta-btn { padding: 0.75rem 1.4rem; font-size: 0.78rem; }
    .display-5 { font-size: 1.8rem; }
    .product-name, .product-name-dark, .float-title { font-size: 0.9rem; margin-bottom: 4px;}
    .price-wrapper, .price-dark, .float-price { font-size: 0.9rem; }
    
    .btn-classic-buy, .btn-classic-detail { font-size: 0.6rem; padding: 5px 3px; }
    .btn-action-buy, .btn-action-detail { font-size: 0.55rem; padding: 5px 3px; }
    
    .btn-float-buy { padding: 6px 4px; font-size: 0.65rem; }
    .btn-float-detail { padding: 6px 4px; width: 32px; height: 32px; }
}
@media (max-width: 375px) {
    .hero-slider-new { height: 40vh; min-height: 300px; }
    .hero-label { font-size: 0.6rem; margin-bottom: 0.6rem; }
    .hero-indicator { width: 6px; height: 6px; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    
    const toastEl = document.getElementById('actionToast');
    const toastMessage = document.getElementById('toastMessage');
    const bsToast = new bootstrap.Toast(toastEl, { delay: 2500 }); 

    function showToast(message, isError = false) {
        toastMessage.innerHTML = message;
        if(isError) {
            toastEl.classList.replace('bg-dark', 'bg-danger');
        } else {
            toastEl.classList.replace('bg-danger', 'bg-dark');
        }
        bsToast.show();
    }

    // WISHLIST AJAX CALL (Kept unchanged)
    const wishlistButtons = document.querySelectorAll('.add-to-wishlist');
    wishlistButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-id');
            const icon = this.querySelector('i');
            
            icon.classList.replace('bi-heart', 'bi-arrow-repeat');
            icon.classList.add('spin-anim');

            fetch("{{ route('wishlist.add') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ product_id: productId })
            }).then(res => res.json()).then(data => {
                icon.classList.remove('spin-anim');
                if (data && data.success) {
                    icon.classList.replace('bi-arrow-repeat', 'bi-heart-fill');
                    icon.style.color = 'var(--gold)';
                    showToast('<i class="bi bi-check-circle me-2 text-success"></i> Added to wishlist!');
                    
                    let wishBadges = document.querySelectorAll('.wishlist-counter, a[href*="wishlist"] .badge');
                    wishBadges.forEach(b => b.innerText = (parseInt(b.innerText.trim()) || 0) + 1);
                } else {
                    icon.classList.replace('bi-arrow-repeat', 'bi-heart');
                    showToast('Failed to add to wishlist.', true);
                }
            }).catch(() => {
                icon.classList.remove('spin-anim');
                icon.classList.replace('bi-arrow-repeat', 'bi-heart');
                showToast('Please login to add to wishlist.', true);
            });
        });
    });

// PREMIUM HERO SLIDER
    const heroSlider = document.getElementById('heroSlider');
    const heroSlides = document.querySelectorAll('.hero-slide-new');
    const indicatorsContainer = document.getElementById('heroIndicators');
    const prevBtn = document.querySelector('.hero-prev');
    const nextBtn = document.querySelector('.hero-next');
    let currentHeroSlide = 0;
    let heroAutoplay = heroSlider?.dataset.autoplay === '1';
    const heroDelay = Math.max(2500, parseInt(heroSlider?.dataset.delay || '6000', 10));
    let heroInterval;

    if (heroSlides.length > 0) {
        heroSlides.forEach((_, index) => {
            const indicator = document.createElement('button');
            indicator.classList.add('hero-indicator');
            if (index === 0) indicator.classList.add('active');
            indicator.addEventListener('click', () => goToHeroSlide(index));
            indicatorsContainer.appendChild(indicator);
        });

        const indicators = document.querySelectorAll('.hero-indicator');

        function goToHeroSlide(index) {
            heroSlides[currentHeroSlide].classList.remove('active');
            indicators[currentHeroSlide].classList.remove('active');
            currentHeroSlide = index;
            if (currentHeroSlide >= heroSlides.length) currentHeroSlide = 0;
            if (currentHeroSlide < 0) currentHeroSlide = heroSlides.length - 1;
            heroSlides[currentHeroSlide].classList.add('active');
            indicators[currentHeroSlide].classList.add('active');
            resetHeroInterval();
        }

        function nextHeroSlide() {
            goToHeroSlide(currentHeroSlide + 1);
        }

        function prevHeroSlide() {
            goToHeroSlide(currentHeroSlide - 1);
        }

        function resetHeroInterval() {
            clearInterval(heroInterval);
            if (heroAutoplay) {
                heroInterval = setInterval(nextHeroSlide, heroDelay);
            }
        }

        prevBtn?.addEventListener('click', prevHeroSlide);
        nextBtn?.addEventListener('click', nextHeroSlide);

        if (heroAutoplay) {
            heroInterval = setInterval(nextHeroSlide, heroDelay);
        }
    }
});
</script>
<style>
    .spin-anim { animation: spin 1s linear infinite; display: inline-block; }
    @keyframes spin { 100% { transform: rotate(360deg); } }
</style>
@endpush
