@extends('frontend.layout')

@section('content')

<!-- Amazon Utility Header -->
<div class="amz-page-header">
    <div class="container">
        <h1 class="page-title">Shipping Rates & Policies</h1>
    </div>
</div>

<section class="amz-policy-section">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-lg-9 col-12 mb-4">
                
                <!-- Amazon Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3 d-none d-md-block">
                    <ol class="breadcrumb amz-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('contact') }}">Help & Customer Service</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('shipping') }}">Shipping & Delivery</a></li>
                        <li class="breadcrumb-item active">Shipping Rates & Policies</li>
                    </ol>
                </nav>

                <div class="amz-card policy-card">
                    <div class="amz-card-body">
                        
                        <h2 class="amz-section-title mb-2">Delivery Information</h2>
                        <p class="amz-text-muted mb-4">Find out everything you need to know about delivery times, methods, and packaging for your LUXE orders.</p>
                        
                        <!-- Amazon Style Grid Info Blocks -->
                        <div class="row g-3 mb-5">
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-truck"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0">Free Shipping</h6>
                                        <p class="amz-text-muted small m-0 mt-1">On eligible orders over $100</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-lightning-charge"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0">Fast Delivery</h6>
                                        <p class="amz-text-muted small m-0 mt-1">Receive in 3-5 business days</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="amz-info-box">
                                    <div class="icon-wrapper"><i class="bi bi-box2-heart"></i></div>
                                    <div class="info-content">
                                        <h6 class="fw-bold m-0">Secure Packaging</h6>
                                        <p class="amz-text-muted small m-0 mt-1">Premium protection & wrapping</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="amz-divider">
                        
                        <!-- Amazon Style Table -->
                        <div class="policy-block mb-4 mt-4">
                            <h3 class="fw-bold fs-5 mb-3 text-dark">Estimated Delivery Timeframes</h3>
                            <p class="amz-text-muted mb-3" style="font-size: 0.9rem;">Delivery speeds vary depending on the shipping destination and the shipping method selected at checkout.</p>
                            
                            <div class="table-responsive amz-table-wrapper">
                                <table class="table amz-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Shipping Destination</th>
                                            <th>Standard Delivery</th>
                                            <th>Express Delivery</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium text-dark">Local (Same City)</td>
                                            <td>2-3 Business Days</td>
                                            <td>1 Business Day</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-dark">National (Cross State)</td>
                                            <td>3-5 Business Days</td>
                                            <td>2-3 Business Days</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-dark">International</td>
                                            <td>7-14 Business Days</td>
                                            <td>5-7 Business Days</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="amz-divider">

                        <!-- Amazon Bullet Points Policy -->
                        <div class="policy-block mb-4 mt-4">
                            <h3 class="fw-bold fs-5 mb-3 text-dark">Packaging Details</h3>
                            <ul class="amz-list">
                                <li>All products are securely packed in damage-resistant materials to ensure safe transit.</li>
                                <li><strong>Premium gift wrapping</strong> is available during the checkout process for a small additional fee.</li>
                                <li>We are committed to sustainability; our packaging materials are 100% recyclable and eco-friendly.</li>
                                <li>Discrete packaging is used to maintain your privacy.</li>
                            </ul>
                        </div>
                        
                        <div class="policy-block mt-4 amz-highlight-box">
                            <h3 class="fw-bold fs-6 mb-2 text-dark"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Track Your Package</h3>
                            <p class="amz-text-muted m-0" style="font-size: 0.9rem;">
                                Once your order has been dispatched, you will receive a shipment confirmation email containing a tracking link. You can easily monitor your delivery by visiting our <a href="{{ route('track') }}" class="amz-link fw-medium">Track Order</a> page.
                            </p>
                        </div>
                        
                    </div>
                </div>
            </div>
            
            <!-- Mobile Sticky Sidebar Links (Amazon Help Style) -->
            <div class="col-lg-3 col-12">
                <div class="amz-sidebar-menu">
                    <h4 class="sidebar-title">Related Topics</h4>
                    <ul class="sidebar-links">
                        <li><a href="{{ route('returns') }}">Returns & Replacements</a></li>
                        <li><a href="{{ route('track') }}">Track Your Package</a></li>
                        <li><a href="{{ route('checkout') }}">Payment Methods</a></li>
                        <li><a href="{{ route('contact') }}">Contact Customer Service</a></li>
                    </ul>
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
        --amz-table-header: #f0f2f2;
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

    /* SAFE MARGINS FOR MOBILE (Fixes Hidden Content Issue) */
    .amz-policy-section {
        padding-top: 30px; 
        padding-bottom: 90px; /* Essential for mobile toolbars */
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
    .amz-card-body { padding: 30px; }
    .amz-section-title { font-size: 1.6rem; font-weight: 700; color: var(--amz-text); }
    .amz-text-muted { color: #565959; }
    
    .amz-divider { border-top: 1px solid var(--amz-border); margin: 0; opacity: 1; }

    /* Links */
    .amz-link { color: var(--amz-link); text-decoration: none; cursor: pointer; }
    .amz-link:hover { color: var(--amz-link-hover); text-decoration: underline; }

    /* Info Boxes (Amazon Grid style) */
    .amz-info-box {
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 15px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        background: #fff;
        transition: background 0.2s;
    }
    .amz-info-box:hover { background: #f7f8fa; }
    .icon-wrapper {
        width: 40px; height: 40px;
        background: #f0f2f2;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: var(--amz-text); font-size: 1.2rem;
        flex-shrink: 0;
    }

    /* Amazon Table */
    .amz-table-wrapper {
        border: 1px solid var(--amz-border);
        border-radius: 6px;
        overflow: hidden;
    }
    .amz-table { margin: 0; font-size: 0.9rem; }
    .amz-table thead { background: var(--amz-table-header); border-bottom: 1px solid var(--amz-border); }
    .amz-table th { color: #565959; font-weight: 600; padding: 12px 15px; border: none; }
    .amz-table td { padding: 12px 15px; color: #565959; border-bottom: 1px solid #f0f2f2; }
    .amz-table tr:last-child td { border-bottom: none; }

    /* Amazon Lists */
    .amz-list { padding-left: 20px; color: var(--amz-text); font-size: 0.95rem; line-height: 1.6; }
    .amz-list li { margin-bottom: 8px; }

    /* Highlight Box */
    .amz-highlight-box {
        background: #fcfcfc;
        border: 1px solid var(--amz-border);
        border-left: 4px solid #e77600; /* Amazon Orange highlight */
        padding: 15px 20px;
        border-radius: 4px;
    }

    /* Sidebar Menu */
    .amz-sidebar-menu {
        background: #fff;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        padding: 20px;
    }
    .sidebar-title { font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid var(--amz-border); padding-bottom: 10px; margin-bottom: 10px; }
    .sidebar-links { list-style: none; padding: 0; margin: 0; }
    .sidebar-links li { margin-bottom: 12px; }
    .sidebar-links li:last-child { margin-bottom: 0; }
    .sidebar-links a { color: var(--amz-link); text-decoration: none; font-size: 0.9rem; display: block; }
    .sidebar-links a:hover { color: var(--amz-link-hover); text-decoration: underline; }

    /* ==============================================
       MOBILE RESPONSIVENESS (APP-LIKE SCALING)
    ============================================== */
    @media (max-width: 768px) {
        /* Fixing the padding for mobile headers/footers */
        .amz-policy-section {
            padding-top: 20px !important; 
            padding-bottom: 90px !important; 
        }

        .page-title { font-size: 1.25rem; }
        
        .amz-card { border-radius: 6px; border: none; border-bottom: 1px solid var(--amz-border); border-top: 1px solid var(--amz-border); }
        .amz-card-body { padding: 20px 15px; }
        .amz-section-title { font-size: 1.3rem; }
        
        /* Adjusting Grid for Mobile */
        .amz-info-box { padding: 12px; gap: 12px; border-radius: 6px; }
        .icon-wrapper { width: 35px; height: 35px; font-size: 1.1rem; }
        
        /* Mobile Table */
        .policy-block h3 { font-size: 1.1rem !important; }
        .amz-table th, .amz-table td { padding: 10px; font-size: 0.8rem; }
        
        /* Mobile Highlight Box */
        .amz-highlight-box { padding: 15px; }
        
        /* Sidebar spacing */
        .amz-sidebar-menu { margin-top: 20px; border-radius: 6px; border-left: none; border-right: none; }
    }
</style>
@endpush
