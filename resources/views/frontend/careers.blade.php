@extends('frontend.layout')

@section('content')

<!-- Amazon Jobs Header -->


<section class="amz-careers-section">
    <div class="container amz-mobile-container">
        
        <!-- Filters & Results count (Amazon Style) -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="amz-section-title m-0">Open Positions (4)</h2>
            <div class="amz-filter-dropdown">
                <span class="amz-text-muted me-2 small fw-medium">Sort by:</span>
                <select class="amz-select-sm">
                    <option>Most Relevant</option>
                    <option>Most Recent</option>
                </select>
            </div>
        </div>
        
        <div class="row g-3">
            
            <!-- Job Card 1 -->
            <div class="col-12">
                <div class="amz-job-card">
                    <div class="job-card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-sm-12">
                                <h3 class="job-title"><a href="mailto:careers@luxeessence.com">Sales Associate</a></h3>
                                <div class="job-meta">
                                    <span><i class="bi bi-geo-alt-fill me-1"></i> On-site</span>
                                    <span class="meta-divider">|</span>
                                    <span><i class="bi bi-briefcase-fill me-1"></i> Full-time</span>
                                    <span class="meta-divider">|</span>
                                    <span class="text-success fw-bold">Retail & Stores</span>
                                </div>
                                <p class="job-desc mt-2 mb-md-0">
                                    Help customers discover their perfect fragrance while delivering exceptional service. You will be the frontline ambassador of the Luxe brand, ensuring every visitor has a premium shopping experience.
                                </p>
                            </div>
                            <div class="col-md-4 col-sm-12 text-md-end mt-3 mt-md-0">
                                <a href="mailto:careers@luxeessence.com" class="btn-amz-yellow d-inline-block w-sm-100">Apply Now</a>
                                <p class="amz-text-muted small mt-2 mb-0">Posted 2 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Card 2 -->
            <div class="col-12">
                <div class="amz-job-card">
                    <div class="job-card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-sm-12">
                                <h3 class="job-title"><a href="mailto:careers@luxeessence.com">Marketing Manager</a></h3>
                                <div class="job-meta">
                                    <span><i class="bi bi-laptop me-1"></i> Remote</span>
                                    <span class="meta-divider">|</span>
                                    <span><i class="bi bi-briefcase-fill me-1"></i> Full-time</span>
                                    <span class="meta-divider">|</span>
                                    <span class="text-primary fw-bold">Marketing & PR</span>
                                </div>
                                <p class="job-desc mt-2 mb-md-0">
                                    Lead our digital marketing campaigns, oversee social media strategies, and grow our brand presence across all channels. Experience in the luxury or cosmetics sector is highly preferred.
                                </p>
                            </div>
                            <div class="col-md-4 col-sm-12 text-md-end mt-3 mt-md-0">
                                <a href="mailto:careers@luxeessence.com" class="btn-amz-yellow d-inline-block w-sm-100">Apply Now</a>
                                <p class="amz-text-muted small mt-2 mb-0">Posted 5 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Card 3 -->
            <div class="col-12">
                <div class="amz-job-card">
                    <div class="job-card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-sm-12">
                                <h3 class="job-title"><a href="mailto:careers@luxeessence.com">Customer Support Specialist</a></h3>
                                <div class="job-meta">
                                    <span><i class="bi bi-building me-1"></i> Hybrid</span>
                                    <span class="meta-divider">|</span>
                                    <span><i class="bi bi-clock-fill me-1"></i> Part-time</span>
                                    <span class="meta-divider">|</span>
                                    <span class="text-info fw-bold">Customer Service</span>
                                </div>
                                <p class="job-desc mt-2 mb-md-0">
                                    Provide excellent support to our valued customers via phone, email, and live chat. Resolve order issues swiftly and maintain our high standards of customer satisfaction.
                                </p>
                            </div>
                            <div class="col-md-4 col-sm-12 text-md-end mt-3 mt-md-0">
                                <a href="mailto:careers@luxeessence.com" class="btn-amz-yellow d-inline-block w-sm-100">Apply Now</a>
                                <p class="amz-text-muted small mt-2 mb-0">Posted 1 week ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Card 4 -->
            <div class="col-12">
                <div class="amz-job-card">
                    <div class="job-card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-sm-12">
                                <h3 class="job-title"><a href="mailto:careers@luxeessence.com">Warehouse Associate</a></h3>
                                <div class="job-meta">
                                    <span><i class="bi bi-geo-alt-fill me-1"></i> On-site</span>
                                    <span class="meta-divider">|</span>
                                    <span><i class="bi bi-briefcase-fill me-1"></i> Full-time</span>
                                    <span class="meta-divider">|</span>
                                    <span class="text-warning text-darken fw-bold">Fulfillment & Operations</span>
                                </div>
                                <p class="job-desc mt-2 mb-md-0">
                                    Manage inventory, pack delicate orders with precision, and ensure timely shipments to our customers. A keen eye for detail and reliability are essential.
                                </p>
                            </div>
                            <div class="col-md-4 col-sm-12 text-md-end mt-3 mt-md-0">
                                <a href="mailto:careers@luxeessence.com" class="btn-amz-yellow d-inline-block w-sm-100">Apply Now</a>
                                <p class="amz-text-muted small mt-2 mb-0">Posted 2 weeks ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
        <!-- General Application Box -->
        <div class="amz-action-box mt-5">
            <div class="row align-items-center">
                <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                    <h4 class="fw-bold text-dark fs-5 mb-1">Don't see a role for you?</h4>
                    <p class="amz-text-muted m-0" style="font-size: 0.95rem;">Send your resume to us. We are always looking for top talent and will keep you in mind for future opportunities.</p>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <a href="mailto:careers@luxeessence.com" class="btn-amz-secondary">Submit Resume</a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
    /* Amazon Jobs Core Variables */
    :root {
        --amz-bg: #eaeded;
        --amz-dark: #232f3e;
        --amz-header-bg: #131921;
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

    /* Jobs Header Banner */
    .amz-jobs-header {
        background: var(--amz-header-bg);
        padding: 60px 0;
        color: white;
        background-image: radial-gradient(circle at right center, #232f3e 0%, #131921 100%);
    }
    .jobs-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; }
    .jobs-subtitle { font-size: 1.1rem; color: #ccc; max-width: 600px; margin: 0 auto; }

    /* Search Bar */
    .jobs-search-bar { max-width: 700px; margin: 0 auto; }
    .jobs-search-bar .form-control { padding: 15px; font-size: 1.05rem; box-shadow: none !important; }
    .jobs-search-bar .input-group-text { border-radius: 4px 0 0 4px; padding: 0 15px; }
    .btn-amz-search {
        background: #f3a847; /* Classic Amazon Orange */
        border: 1px solid #a88734;
        border-radius: 0 4px 4px 0;
        color: #111;
        font-weight: 600;
        padding: 0 25px;
        transition: background 0.2s;
    }
    .btn-amz-search:hover { background: #f0c14b; }

    /* SAFE MARGINS FOR DESKTOP & MOBILE */
    .amz-careers-section {
        padding-top: 40px; 
        padding-bottom: 90px; /* Essential padding for mobile bottom toolbars */
        min-height: 70vh;
    }

    /* Filter & Titles */
    .amz-section-title { font-size: 1.5rem; font-weight: 700; color: var(--amz-text); }
    .amz-select-sm {
        padding: 5px 30px 5px 10px;
        border: 1px solid #888c8c;
        border-radius: 4px;
        background: #f7f8fa;
        font-size: 0.9rem;
        color: var(--amz-text);
        box-shadow: 0 1px 2px rgba(15,17,17,0.15) inset;
    }
    .amz-select-sm:focus { border-color: #e77600; outline: none; box-shadow: 0 0 0 3px rgba(231,118,0,0.2) inset; }

    /* Job Cards */
    .amz-job-card {
        background: #fff;
        border: 1px solid var(--amz-border);
        border-radius: 8px;
        transition: box-shadow 0.2s;
    }
    .amz-job-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-color: #888c8c; }
    .job-card-body { padding: 25px; }
    
    .job-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 8px; }
    .job-title a { color: var(--amz-link); text-decoration: none; }
    .job-title a:hover { color: var(--amz-link-hover); text-decoration: underline; }

    .job-meta { font-size: 0.85rem; color: #565959; font-weight: 500; display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .meta-divider { color: #d5d9d9; font-size: 0.8rem; }
    
    .job-desc { color: var(--amz-text); font-size: 0.95rem; line-height: 1.5; }
    .text-darken { color: #b17e00 !important; }

    /* Buttons */
    .btn-amz-yellow {
        background: var(--amz-btn);
        border: 1px solid #fcd200;
        border-radius: 8px;
        color: var(--amz-text);
        font-weight: 500;
        font-size: 0.95rem;
        padding: 8px 30px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 1px 3px rgba(15,17,17,0.1);
    }
    .btn-amz-yellow:hover { background: var(--amz-btn-hover); color: var(--amz-text); }

    .amz-action-box {
        background: #fff;
        border: 1px solid var(--amz-border);
        border-left: 4px solid var(--amz-dark);
        border-radius: 4px;
        padding: 25px 30px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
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
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 1px 3px rgba(15,17,17,0.05);
    }
    .btn-amz-secondary:hover { background: #e3e6e6; color: var(--amz-text); }

    /* ==============================================
       BULLETPROOF MOBILE RESPONSIVENESS
    ============================================== */
    @media (max-width: 768px) {
        
        /* Mobile Margins (Prevents Hiding behind navigation bars) */
        .amz-careers-section {
            padding-top: 20px !important; 
            padding-bottom: 95px !important; 
        }

        .amz-mobile-container { padding: 0 10px; }
        
        /* Header Mobile Scaling */
        .amz-jobs-header { padding: 40px 15px; }
        .jobs-title { font-size: 1.8rem; }
        .jobs-subtitle { font-size: 0.95rem; }
        
        /* Mobile Search Bar */
        .jobs-search-bar .form-control { padding: 12px; font-size: 1rem; border-left: 1px solid #ced4da !important; border-radius: 4px 0 0 4px; }
        .jobs-search-bar .input-group-text { display: none; /* Hide icon on mobile to save space */ }
        .btn-amz-search { padding: 0 15px; font-size: 0.95rem; }

        /* Edge-to-Edge Cards */
        .amz-job-card { border-radius: 6px; border-left: none; border-right: none; border-color: #d5d9d9; margin-bottom: -1px; }
        .job-card-body { padding: 20px 15px; }
        
        /* Text Sizing */
        .job-title { font-size: 1.15rem; }
        .job-meta { font-size: 0.8rem; gap: 5px; }
        .job-desc { font-size: 0.9rem; }
        
        /* Buttons Full Width Mobile */
        .w-sm-100 { width: 100% !important; text-align: center; padding: 12px; margin-top: 10px; font-size: 1rem; }
        .btn-amz-secondary { width: 100%; text-align: center; padding: 12px; font-size: 1rem; }
        
        /* Bottom Action Box */
        .amz-action-box { padding: 20px 15px; border-left: none; border-right: none; }
    }
</style>
@endpush