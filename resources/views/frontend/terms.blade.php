@extends('frontend.layout')

@section('content')

<!-- Amazon Utility Header -->
<div class="amz-page-header">
    <div class="container">
        <h1 class="page-title">Conditions of Use</h1>
    </div>
</div>

<section class="amz-policy-section">
    <div class="container amz-mobile-container">
        <div class="row justify-content-center">
            
            <!-- Sidebar for Legal Docs (Desktop Only) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="amz-sidebar-menu sticky-sidebar">
                    <h4 class="sidebar-title">Legal & Policies</h4>
                    <ul class="sidebar-links">
                        <li><a href="{{ route('terms') }}" class="active fw-bold text-dark" style="border-left: 3px solid #e77600; padding-left: 8px; margin-left: -11px;">Conditions of Use</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Notice</a></li>
                        <li><a href="{{ route('cookies') }}">Cookie Policy</a></li>
                        <li><a href="{{ route('returns') }}">Returns & Refunds</a></li>
                        <li><a href="{{ route('shipping') }}">Shipping Rates</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Terms & Conditions Content -->
            <div class="col-lg-9 col-12 mb-4">
                
                <!-- Amazon Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3 d-none d-md-block">
                    <ol class="breadcrumb amz-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('contact') }}">Help & Customer Service</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('terms') }}">Legal Policies</a></li>
                        <li class="breadcrumb-item active">Conditions of Use</li>
                    </ol>
                </nav>

                <div class="amz-card policy-card">
                    <div class="amz-card-body">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <h2 class="amz-section-title m-0">LUXE Terms & Conditions</h2>
                            <span class="amz-text-muted small fw-medium">Last Updated: March 2026</span>
                        </div>
                        
                        <div class="amz-highlight-box mb-4">
                            <p class="amz-text-muted m-0" style="font-size: 0.95rem; line-height: 1.6;">
                                <strong>Welcome to Luxe Essence.</strong> By accessing and using Luxe Essence website, features, products, or services, you agree to be bound by these Conditions of Use. Please read them carefully. If you do not agree with these conditions, please do not use our services.
                            </p>
                        </div>
                        
                        <hr class="amz-divider mb-4">
                        
                        <!-- Policy Block 1 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">1. Products & Pricing</h3>
                            <p class="amz-text-muted mb-2" style="font-size: 0.95rem;">We strive to ensure all product information is accurate. However, errors may occur.</p>
                            <ul class="amz-list">
                                <li>All products are 100% authentic and sourced directly from authorized distributors.</li>
                                <li>Prices are listed in the selected currency and are subject to change without prior notice.</li>
                                <li>We reserve the right to limit order quantities and refuse service to any customer.</li>
                                <li>Product images are for illustrative purposes; the actual product packaging may vary slightly.</li>
                            </ul>
                        </div>

                        <!-- Policy Block 2 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">2. Orders & Payment</h3>
                            <ul class="amz-list">
                                <li>All orders placed are subject to acceptance and inventory availability.</li>
                                <li>Payment must be completed at the time of the order unless Cash on Delivery (COD) is selected.</li>
                                <li>We accept major Credit/Debit Cards, COD, EasyPaisa, and JazzCash.</li>
                                <li>An order confirmation will be sent to your registered email address once the order is placed.</li>
                            </ul>
                        </div>
                        
                        <!-- Policy Block 3 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">3. Shipping & Delivery</h3>
                            <ul class="amz-list">
                                <li>We offer Free Shipping on all eligible orders above $100.</li>
                                <li>Delivery times displayed at checkout are estimates and are not guaranteed delivery dates.</li>
                                <li>The risk of loss and title for items purchased pass to you upon our delivery to the carrier.</li>
                            </ul>
                        </div>
                        
                        <!-- Policy Block 4 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">4. Returns & Refunds</h3>
                            <p class="amz-text-muted mb-2" style="font-size: 0.95rem;">Our returns are subject to our standard Returns Policy:</p>
                            <ul class="amz-list">
                                <li>We offer a 30-day return window for unopened, unused products in original packaging.</li>
                                <li>Products must have all original tags and seals attached.</li>
                                <li>Refunds are processed within 7-10 business days after the returned item is inspected.</li>
                            </ul>
                        </div>

                        <!-- Legal Warning / IP Box -->
                        <div class="amz-security-box mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark d-flex align-items-center">
                                <i class="bi bi-c-circle-fill text-primary me-2 fs-4"></i> 5. Copyright & Intellectual Property
                            </h3>
                            <p class="amz-text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                                All content included in or made available through Luxe Essence, such as text, graphics, logos, button icons, images, audio clips, and data compilations is the exclusive property of Luxe Essence or its content suppliers and is protected by international copyright laws. Unauthorized reproduction, modification, or distribution is strictly prohibited.
                            </p>
                        </div>
                        
                        <hr class="amz-divider mb-4">
                        
                        <!-- Contact / Action Box -->
                        <div class="amz-action-box text-center">
                            <h4 class="fw-bold text-dark fs-5 mb-2">Need clarification on our terms?</h4>
                            <p class="amz-text-muted mb-3" style="font-size: 0.9rem;">Our customer service team is available to help explain our policies and assist you with your account.</p>
                            
                            <a href="mailto:{{ $siteSettings['contact_email'] ?? 'buyquickly6195@gmail.com' }}" class="btn-amz-secondary text-decoration-none">
                                <i class="bi bi-headset me-2"></i> Contact Customer Service
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* Amazon Core Variables */
    :root {
        --amz-bg: #eaeded;
        --amz-dark: #232f3e;
        --amz-text: #0f1111;
        --amz-link: #007185;
        --amz-link-hover: #c45500;
        --amz-border: #d5d9d9;
        --amz-btn-sec: #f7f8fa;
        --amz-btn-sec-border: #d5d9d9;
    }

    body {
        font-family: 'Inter', Arial, sans-serif;
        background-color: var(--amz-bg);
        color: var(--amz-text);
        overflow-x: hidden;
    }

    /* Page Header */
    .amz-page-header {
        background: var(--amz-dark);
        padding: 15px 0;
        color: white;
    }
    .page-title { margin: 0; font-size: 1.4rem; font-weight: 600; color: white; }

    /* SAFE MARGINS FOR DESKTOP & MOBILE */
    .amz-policy-section {
        padding-top: 30px; 
        padding-bottom: 90px; /* Safe padding for mobile bottom toolbars */
        min-height: 70vh;
    }

    .amz-breadcrumb a { color: var(--amz-link); text-decoration: none; font-size: 0.85rem; }
    .amz-breadcrumb a:hover { text-decoration: underline; color: var(--amz-link-hover); }

    /* Main Content Card */
    .amz-card {
        background: #fff;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .amz-card-body { padding: 35px 40px; }
    .amz-section-title { font-size: 1.6rem; font-weight: 700; color: var(--amz-text); }
    .amz-text-muted { color: #565959; }
    
    .amz-divider { border-top: 1px solid var(--amz-border); margin: 0; opacity: 1; }

    /* Policy Typography & Lists */
    .policy-block h3 { color: var(--amz-text); letter-spacing: -0.3px; }
    .amz-list { padding-left: 20px; color: var(--amz-text); font-size: 0.95rem; line-height: 1.6; }
    .amz-list li { margin-bottom: 10px; }

    /* Highlight & Security Boxes */
    .amz-highlight-box {
        background: #f7f8fa;
        border-left: 4px solid var(--amz-border);
        padding: 15px 20px;
        border-radius: 0 4px 4px 0;
    }
    .amz-security-box {
        background: #fcfcfc;
        border: 1px solid var(--amz-border);
        border-left: 4px solid #007185; /* Amazon Blue */
        padding: 20px;
        border-radius: 4px;
    }

    /* Sidebar Menu */
    .sticky-sidebar { position: sticky; top: 20px; }
    .amz-sidebar-menu {
        background: #fff;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 20px;
    }
    .sidebar-title { font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid var(--amz-border); padding-bottom: 10px; margin-bottom: 15px; }
    .sidebar-links { list-style: none; padding: 0; margin: 0; }
    .sidebar-links li { margin-bottom: 12px; }
    .sidebar-links li:last-child { margin-bottom: 0; }
    .sidebar-links a { color: var(--amz-link); text-decoration: none; font-size: 0.9rem; display: block; transition: all 0.2s;}
    .sidebar-links a:hover { color: var(--amz-link-hover); text-decoration: underline; }

    /* Action Box / Buttons */
    .amz-action-box {
        background: #f7f8fa;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 30px 20px;
    }
    
    .btn-amz-secondary {
        background: var(--amz-btn-sec);
        border: 1px solid var(--amz-btn-sec-border);
        border-radius: 8px;
        color: var(--amz-text);
        font-weight: 500;
        font-size: 0.95rem;
        padding: 10px 25px;
        cursor: pointer;
        display: inline-block;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(15,17,17,0.05);
    }
    .btn-amz-secondary:hover { background: #e3e6e6; color: var(--amz-text); }

    /* ==============================================
       BULLETPROOF MOBILE RESPONSIVENESS
    ============================================== */
    @media (max-width: 768px) {
        /* Fix for mobile headers & footers (Prevents Hiding) */
        .amz-policy-section {
            padding-top: 20px !important; 
            padding-bottom: 95px !important; 
        }

        .amz-mobile-container { padding: 0 10px; }
        
        .page-title { font-size: 1.25rem; }
        
        /* Edge to Edge Mobile App Formatting */
        .amz-card { border-radius: 6px; border-left: none; border-right: none; }
        .amz-card-body { padding: 25px 15px; }
        .amz-section-title { font-size: 1.4rem; }
        
        /* Text Scaling */
        .policy-block h3 { font-size: 1.1rem !important; }
        .amz-list { font-size: 0.9rem; padding-left: 15px; }
        .amz-text-muted { font-size: 0.9rem !important; }
        
        /* Security Box Adjustment */
        .amz-security-box, .amz-highlight-box { padding: 15px; }
        .amz-security-box h3 { font-size: 1.1rem !important; }
        .amz-security-box i { font-size: 1.2rem !important; }
        
        /* Full width buttons on mobile */
        .amz-action-box { padding: 20px 15px; }
        .btn-amz-secondary { width: 100%; text-align: center; padding: 12px; font-size: 1rem; }
    }
</style>
@endpush
