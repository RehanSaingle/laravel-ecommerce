@extends('frontend.layout')

@section('content')

<!-- Amazon Utility Header -->
<div class="amz-page-header">
    <div class="container">
        <h1 class="page-title">LUXE Privacy Notice</h1>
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
                        <li><a href="{{ route('terms') }}">Conditions of Use</a></li>
                        <li><a href="{{ route('privacy') }}" class="active fw-bold text-dark" style="border-left: 3px solid #e77600; padding-left: 8px; margin-left: -11px;">Privacy Notice</a></li>
                        <li><a href="{{ route('cookies') }}">Cookie Policy</a></li>
                        <li><a href="{{ route('returns') }}">Returns & Refunds</a></li>
                        <li><a href="{{ route('shipping') }}">Shipping Rates</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Privacy Policy Content -->
            <div class="col-lg-9 col-12 mb-4">
                
                <!-- Amazon Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3 d-none d-md-block">
                    <ol class="breadcrumb amz-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('contact') }}">Help & Customer Service</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('terms') }}">Legal Policies</a></li>
                        <li class="breadcrumb-item active">Privacy Notice</li>
                    </ol>
                </nav>

                <div class="amz-card policy-card">
                    <div class="amz-card-body">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <h2 class="amz-section-title m-0">Privacy Notice</h2>
                            <span class="amz-text-muted small fw-medium">Last Updated: March 2026</span>
                        </div>
                        
                        <p class="amz-text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                            We know that you care how information about you is used and shared, and we appreciate your trust that we will do so carefully and sensibly. This Privacy Notice describes how LUXE Essence collects and processes your personal information through our website, products, and services.
                        </p>
                        
                        <hr class="amz-divider mb-4">
                        
                        <!-- Policy Block 1 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">1. What Personal Information About Customers Does LUXE Collect?</h3>
                            <p class="amz-text-muted" style="font-size: 0.95rem;">We collect your personal information in order to provide and continually improve our products and services. Here are the types of personal information we collect:</p>
                            <ul class="amz-list">
                                <li><strong>Information You Give Us:</strong> We receive and store any information you provide in relation to your orders. This includes your name, delivery address, email, and phone number.</li>
                                <li><strong>Automatic Information:</strong> We automatically collect and store certain types of information about your use of our site, such as cookies, IP addresses, and browsing history to improve your shopping experience.</li>
                                <li><strong>Payment Information:</strong> Processed securely through our payment partners. We do not store full credit card details on our local servers.</li>
                            </ul>
                        </div>

                        <!-- Policy Block 2 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">2. For What Purposes Does LUXE Use Your Personal Information?</h3>
                            <ul class="amz-list">
                                <li><strong>Purchase and delivery of products:</strong> We use your personal information to take and handle orders, deliver products, and process payments.</li>
                                <li><strong>Communicate with you:</strong> We use your personal information to communicate with you in relation to LUXE Services via different channels (e.g., phone, email, chat).</li>
                                <li><strong>Recommendations and personalization:</strong> To recommend products that might be of interest to you and identify your preferences.</li>
                                <li><strong>Fraud Prevention:</strong> To prevent and detect fraud and abuse in order to protect the security of our customers.</li>
                            </ul>
                        </div>

                        <!-- Highlight Security Box -->
                        <div class="amz-security-box mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark d-flex align-items-center">
                                <i class="bi bi-shield-lock-fill text-success me-2 fs-4"></i> How Secure Is Information About Me?
                            </h3>
                            <p class="amz-text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                                We design our systems with your security and privacy in mind. We work to protect the security of your personal information during transmission by using encryption protocols and software (SSL). We maintain physical, electronic, and procedural safeguards in connection with the collection, storage, and disclosure of personal customer information.
                            </p>
                        </div>
                        
                        <!-- Policy Block 3 -->
                        <div class="policy-block mb-4">
                            <h3 class="fw-bold fs-5 mb-2 text-dark">3. What Are Your Rights?</h3>
                            <p class="amz-text-muted" style="font-size: 0.95rem;">You have choices about the collection and use of your data. You can choose not to provide certain information, but then you might not be able to take advantage of many of the LUXE Services.</p>
                            <ul class="amz-list mb-0">
                                <li>Right to access the personal data we hold about you.</li>
                                <li>Right to request the correction of inaccurate data.</li>
                                <li>Right to request the deletion of your data (subject to legal obligations).</li>
                                <li>Right to opt-out of marketing communications at any time.</li>
                            </ul>
                        </div>
                        
                        <hr class="amz-divider mb-4">
                        
                        <!-- Contact / Action Box -->
                        <div class="amz-action-box text-center">
                            <h4 class="fw-bold text-dark fs-5 mb-2">Have questions about your privacy?</h4>
                            <p class="amz-text-muted mb-3" style="font-size: 0.9rem;">If you have any concern about privacy at LUXE, please contact us with a thorough description, and we will try to resolve it.</p>
                            
                            <a href="mailto:{{ $siteSettings['contact_email'] ?? 'buyquickly6195@gmail.com' }}" class="btn-amz-secondary text-decoration-none">
                                <i class="bi bi-envelope-check me-2"></i> Contact Privacy Team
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

    /* Security Highlight Box */
    .amz-security-box {
        background: #fcfcfc;
        border: 1px solid var(--amz-border);
        border-left: 4px solid #067d62; /* Amazon Trust Green */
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
        .amz-security-box { padding: 15px; }
        .amz-security-box h3 { font-size: 1.1rem !important; }
        .amz-security-box i { font-size: 1.2rem !important; }
        
        /* Full width buttons on mobile */
        .amz-action-box { padding: 20px 15px; }
        .btn-amz-secondary { width: 100%; text-align: center; padding: 12px; font-size: 1rem; }
    }
</style>
@endpush
