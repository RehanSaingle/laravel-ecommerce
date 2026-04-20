@extends('frontend.layout')

@section('content')



<!-- Main About Content (Amazon Clean Style) -->
<section class="bg-white py-4 py-md-5">
    <div class="container-fluid amz-container-custom">
        <div class="row align-items-center">
            <!-- Text Column -->
            <div class="col-lg-6 mb-4 mb-lg-0 order-2 order-lg-1 pe-lg-5">
                <h1 class="amz-page-title mb-3">About Luxe Essence</h1>
                <p class="amz-body-text mb-3">
                    Welcome to <strong>Luxe Essence</strong>, your premier destination for the world's most exquisite and authentic fragrances. Founded with a passion for perfumery, our mission is to make luxury scents accessible to fragrance lovers everywhere, with the convenience and reliability you expect from a top-tier online retailer.
                </p>
                <p class="amz-body-text mb-4">
                    We believe that a fragrance is more than just a scent—it's a signature, a memory, and a statement. That’s why we partner directly with authorized distributors to ensure that every bottle we ship is <strong>100% authentic</strong>. No compromises, no imitations.
                </p>
                
                <h3 class="amz-section-subtitle mb-2">Our Leadership Principles</h3>
                <ul class="amz-list-custom mb-4">
                    <li><strong>Customer Obsession:</strong> We start with the customer and work backwards. Your satisfaction is our ultimate goal.</li>
                    <li><strong>Commitment to Quality:</strong> From designer perfumes to rare luxury attars, we curate only the best.</li>
                    <li><strong>Fast & Secure Delivery:</strong> We understand the excitement of a new fragrance. We ensure it reaches you swiftly and safely.</li>
                </ul>

                <a href="{{ route('products') }}" class="btn-amz-gold">Explore Our Collection</a>
            </div>

            <!-- Image Column -->
            <div class="col-lg-6 mb-4 mb-lg-0 order-1 order-lg-2">
                <div class="amz-image-showcase">
                    <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1000&q=80" alt="Luxe Essence Perfume Collection" class="img-fluid rounded border amz-shadow-sm w-100" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Amazon Gray Background Grid (Our Values/Features) -->
<section class="amz-gray-wrapper py-4 py-md-5">
    <div class="container-fluid amz-container-custom">
        <h2 class="amz-page-title text-center mb-4">The Luxe Essence Promise</h2>
        <div class="row g-3 g-md-4">
            <!-- Card 1 -->
            <div class="col-12 col-md-4">
                <div class="amz-value-card h-100">
                    <div class="amz-icon-circle mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4 class="amz-card-title">100% Authenticity</h4>
                    <p class="amz-card-text">Every product in our inventory is sourced directly from brands or authorized distributors. We guarantee the authenticity of every spray.</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-12 col-md-4">
                <div class="amz-value-card h-100">
                    <div class="amz-icon-circle mb-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h4 class="amz-card-title">Premium Packaging</h4>
                    <p class="amz-card-text">Perfumes are delicate. We use industry-leading protective packaging to ensure your luxury item arrives in pristine, gift-ready condition.</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-12 col-md-4">
                <div class="amz-value-card h-100">
                    <div class="amz-icon-circle mb-3">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4 class="amz-card-title">Dedicated Support</h4>
                    <p class="amz-card-text">Have a question about a batch code or need a scent recommendation? Our dedicated customer service team is always ready to help.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats / Milestones (Amazon White Box Style) -->
<section class="bg-white py-5 border-top">
    <div class="container-fluid amz-container-custom">
        <div class="amz-stats-container border rounded p-4 p-md-5">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3 amz-stat-item">
                    <div class="amz-stat-number">50+</div>
                    <div class="amz-stat-label">Luxury Brands</div>
                </div>
                <div class="col-6 col-md-3 amz-stat-item">
                    <div class="amz-stat-number">500+</div>
                    <div class="amz-stat-label">Products</div>
                </div>
                <div class="col-6 col-md-3 amz-stat-item border-md-none">
                    <div class="amz-stat-number">10K+</div>
                    <div class="amz-stat-label">Happy Customers</div>
                </div>
                <div class="col-6 col-md-3 amz-stat-item">
                    <div class="amz-stat-number">10+</div>
                    <div class="amz-stat-label">Years of Trust</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* ---------------------------------------------------
   AMAZON STYLE ABOUT PAGE CSS
--------------------------------------------------- */

/* Layout & Containers */
.amz-container-custom {
    max-width: 1300px;
    padding-left: 20px;
    padding-right: 20px;
}

.amz-gray-wrapper {
    background-color: #E3E6E6; /* Amazon standard gray background */
    border-top: 1px solid #D5D9D9;
    border-bottom: 1px solid #D5D9D9;
}

/* Typography */
.amz-page-title {
    font-size: 28px;
    font-weight: 700;
    color: #0F1111;
    font-family: Arial, sans-serif;
    line-height: 1.2;
}

.amz-section-subtitle {
    font-size: 18px;
    font-weight: 700;
    color: #0F1111;
    font-family: Arial, sans-serif;
}

.amz-body-text {
    font-size: 15px;
    color: #0F1111;
    line-height: 1.6;
    font-family: Arial, sans-serif;
}

.amz-link-teal {
    color: #007185;
    text-decoration: none;
}

.amz-link-teal:hover {
    color: #C45500;
    text-decoration: underline;
}

/* Breadcrumbs */
.amz-breadcrumb-bar {
    background-color: #fff;
    padding: 10px 0;
    border-bottom: 1px solid #D5D9D9;
    font-size: 13px;
    font-family: Arial, sans-serif;
}

.amz-breadcrumb-sep {
    color: #555;
    margin: 0 5px;
    font-size: 14px;
}

.amz-breadcrumb-current {
    color: #C45500;
    font-weight: 700;
}

/* Lists */
.amz-list-custom {
    list-style: none;
    padding-left: 0;
}

.amz-list-custom li {
    position: relative;
    padding-left: 15px;
    margin-bottom: 10px;
    font-size: 14px;
    color: #0F1111;
    line-height: 1.5;
}

.amz-list-custom li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: #0F1111;
    font-weight: bold;
}

/* Cards (Amazon UI style) */
.amz-value-card {
    background: #FFFFFF;
    border: 1px solid #D5D9D9;
    border-radius: 4px;
    padding: 30px 20px;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.amz-value-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transform: translateY(-2px);
}

.amz-icon-circle {
    width: 60px;
    height: 60px;
    background: #F0F2F2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 26px;
    color: #007185;
}

.amz-card-title {
    font-size: 18px;
    font-weight: 700;
    color: #0F1111;
    margin-bottom: 10px;
}

.amz-card-text {
    font-size: 14px;
    color: #565959;
    line-height: 1.5;
    margin-bottom: 0;
}

/* Stats Section */
.amz-stats-container {
    background: #fff;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}

.amz-stat-item {
    border-right: 1px solid #E3E6E6;
}

.amz-stat-item:last-child {
    border-right: none;
}

.amz-stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #C45500; /* Amazon Orange/Brown */
    margin-bottom: 5px;
}

.amz-stat-label {
    font-size: 14px;
    font-weight: 600;
    color: #565959;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Button */
.btn-amz-gold {
    display: inline-block;
    background: #FFD814;
    border: 1px solid #FCD200;
    border-radius: 100px;
    padding: 10px 24px;
    color: #0F1111;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
    box-shadow: 0 2px 5px rgba(213,217,217,0.5);
}

.btn-amz-gold:hover {
    background: #F7CA00;
    border-color: #F2C200;
    color: #0F1111;
    text-decoration: none;
}

.amz-shadow-sm {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .amz-container-custom {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .amz-page-title {
        font-size: 24px;
    }
    
    .amz-body-text {
        font-size: 14px;
    }
    
    .amz-stat-item {
        border-right: none; /* Remove borders on mobile for cleaner stack */
        border-bottom: 1px solid #E3E6E6;
        padding-bottom: 15px;
    }
    
    .amz-stat-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .amz-value-card {
        padding: 20px 15px;
    }
    
    .amz-stat-number {
        font-size: 26px;
    }
}
</style>
@endpush