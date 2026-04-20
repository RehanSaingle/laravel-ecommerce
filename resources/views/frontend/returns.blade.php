@extends('frontend.layout')

@section('content')

<!-- Amazon Utility Header -->
<div class="amz-page-header">
    <div class="container">
        <h1 class="page-title">Returns & Replacements</h1>
    </div>
</div>

<section class="amz-policy-section">
    <div class="container amz-mobile-container">
        <div class="row justify-content-center">
            
            <div class="col-lg-9 col-12 mb-4">
                
                <!-- Amazon Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3 d-none d-md-block">
                    <ol class="breadcrumb amz-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('contact') }}">Help & Customer Service</a></li>
                        <li class="breadcrumb-item active">Returns & Refunds Policy</li>
                    </ol>
                </nav>

                <div class="amz-card policy-card">
                    <div class="amz-card-body">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h2 class="amz-section-title m-0">Returns Policy</h2>
                            <span class="amz-text-muted small fw-medium">Last Updated: March 2026</span>
                        </div>
                        <p class="amz-text-muted mb-4">We want you to be completely satisfied with your LUXE purchase. Learn about our simple and hassle-free return process below.</p>
                        
                        <!-- Amazon Style Info Grid -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-calendar-check"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0 text-dark">30 Days Return</h6>
                                        <p class="amz-text-muted small m-0 mt-1">From the date of delivery</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-shield-check text-success"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0 text-dark">100% Refund</h6>
                                        <p class="amz-text-muted small m-0 mt-1">Money back guarantee</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-box-seam"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0 text-dark">Free & Easy</h6>
                                        <p class="amz-text-muted small m-0 mt-1">Hassle-free process</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="amz-divider">
                        
                        <!-- Policy Block: Eligibility -->
                        <div class="policy-block mb-4 mt-4">
                            <h3 class="fw-bold fs-5 mb-3 text-dark">Return Eligibility</h3>
                            <p class="amz-text-muted" style="font-size: 0.95rem;">To be eligible for a return, your item must meet the following criteria:</p>
                            <ul class="amz-list">
                                <li>Product must be returned within <strong>30 days</strong> of delivery.</li>
                                <li>Product must be in original, unused condition.</li>
                                <li>Product must be in the original packaging with all tags attached.</li>
                                <li>Valid proof of purchase (Order ID or receipt) is required.</li>
                            </ul>
                        </div>

                        <!-- Warning Block: Non-Returnable -->
                        <div class="amz-warning-box mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">
                                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Non-Returnable Items
                            </h3>
                            <p class="amz-text-muted mb-2" style="font-size: 0.9rem;">For health, hygiene, and safety reasons, the following items cannot be returned:</p>
                            <ul class="amz-list mb-0 text-dark fw-medium">
                                <li>Opened, unsealed, or used perfume bottles.</li>
                                <li>Products missing their original packaging or serial numbers.</li>
                                <li>Gift cards, samples, and promotional free items.</li>
                                <li>Any product purchased more than 30 days ago.</li>
                            </ul>
                        </div>
                        
                        <hr class="amz-divider">

                        <!-- Policy Block: Process -->
                        <div class="policy-block mb-4 mt-4">
                            <h3 class="fw-bold fs-5 mb-3 text-dark">How to return an item</h3>
                            <ol class="amz-list ordered-list">
                                <li><strong>Contact Support:</strong> Reach out to our support team with your Order Number and reason for return.</li>
                                <li><strong>Get Authorization:</strong> Receive a Return Merchandise Authorization (RMA) and a prepaid shipping label.</li>
                                <li><strong>Pack & Ship:</strong> Pack the product securely in its original packaging and drop it off at the designated courier.</li>
                                <li><strong>Receive Refund:</strong> Once we receive and inspect the item, your refund will be processed to your original payment method within 7-10 business days.</li>
                            </ol>
                        </div>
                        
                        <!-- Amazon Style Action Box -->
                        <div class="amz-action-box mt-5 text-center">
                            <h4 class="fw-bold text-dark fs-5 mb-2">Ready to return an item?</h4>
                            <p class="amz-text-muted mb-3" style="font-size: 0.9rem;">Have your Order ID ready to speed up the process.</p>
                            
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="mailto:{{ $siteSettings['contact_email'] ?? 'buyquickly6195@gmail.com' }}" class="btn-amz-yellow text-decoration-none">
                                    <i class="bi bi-envelope me-2"></i> Email Support
                                </a>
                                <a href="tel:{{ $siteSettings['contact_phone'] ?? '03072480451' }}" class="btn-amz-secondary text-decoration-none">
                                    <i class="bi bi-telephone me-2"></i> Call Us Now
                                </a>
                            </div>
                            <p class="mt-3 amz-text-muted small">Or reach us directly at <strong>{{ $siteSettings['contact_phone'] ?? '03072480451' }}</strong></p>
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
        --amz-btn: #ffd814;
        --amz-btn-hover: #f7ca00;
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

    /* Main Card */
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

    /* Info Boxes (Amazon Grid style) */
    .amz-info-box {
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        transition: background 0.2s;
        height: 100%;
    }
    .amz-info-box:hover { background: #f7f8fa; }
    .icon-wrapper {
        width: 45px; height: 45px;
        background: #f0f2f2;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: var(--amz-text); font-size: 1.3rem;
        flex-shrink: 0;
    }

    /* Amazon Lists */
    .amz-list { padding-left: 20px; color: var(--amz-text); font-size: 0.95rem; line-height: 1.6; }
    .amz-list li { margin-bottom: 10px; }
    .ordered-list { padding-left: 20px; }
    .ordered-list li::marker { font-weight: 700; color: var(--amz-text); }

    /* Warning Box */
    .amz-warning-box {
        background: #fffafa;
        border: 1px solid #f2c7c7;
        border-left: 4px solid #c40000;
        padding: 20px;
        border-radius: 4px;
    }

    /* Action Box / Buttons */
    .amz-action-box {
        background: #f7f8fa;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 30px 20px;
    }
    
    .btn-amz-yellow {
        background: var(--amz-btn);
        border: 1px solid #fcd200;
        border-radius: 8px;
        color: var(--amz-text);
        font-weight: 500;
        font-size: 0.95rem;
        padding: 10px 25px;
        cursor: pointer;
        display: inline-block;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(15,17,17,0.1);
    }
    .btn-amz-yellow:hover { background: var(--amz-btn-hover); color: var(--amz-text); }
    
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
        /* Essential mobile bottom margin */
        .amz-policy-section {
            padding-top: 20px !important; 
            padding-bottom: 95px !important; 
        }

        .amz-mobile-container { padding: 0 10px; }
        
        .page-title { font-size: 1.25rem; }
        
        /* Edge to Edge Card on Mobile */
        .amz-card { border-radius: 6px; border-left: none; border-right: none; }
        .amz-card-body { padding: 20px 15px; }
        .amz-section-title { font-size: 1.4rem; }
        
        /* Grid Adjustments */
        .amz-info-box { padding: 12px; gap: 12px; border-radius: 6px; }
        .icon-wrapper { width: 35px; height: 35px; font-size: 1.1rem; }
        
        /* Warning & Action boxes */
        .amz-warning-box { padding: 15px; }
        .amz-action-box { padding: 20px 15px; }
        
        /* Full width buttons on small screens */
        .btn-amz-yellow, .btn-amz-secondary { width: 100%; text-align: center; padding: 12px; font-size: 1rem; }
    }
</style>
@endpush
