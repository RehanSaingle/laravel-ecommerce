@extends('frontend.layout')

@section('content')

@push('styles')
<style>
    /* --- CSS Variables (Luxury Theme) --- */
    :root {
        --primary-gold: #d4af37;
        --primary-gold-hover: #b5952f;
        --bg-light: #fdfdfd;
        --text-dark: #1a1a1a;
        --text-muted: #666666;
        --border-radius: 12px;
        --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* --- Royal Slider (Reused & Polished) --- */
    .royal-slider {
        position: relative;
        height: 45vh;
        overflow: hidden;
        background: #111;
    }
    .royal-slide {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        z-index: 1;
    }
    .royal-slide.active {
        opacity: 1;
        z-index: 2;
    }
    .royal-slide-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        transform: scale(1.05);
        transition: transform 6s ease-out;
    }
    .royal-slide.active .royal-slide-bg {
        transform: scale(1);
    }
    .royal-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
    }
    .royal-content {
        position: relative;
        z-index: 3;
        color: #fff;
        padding: 0 20px;
    }
    .royal-subtitle {
        color: var(--primary-gold);
        font-size: 0.9rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        display: block;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .royal-content h2 {
        font-size: 3.5rem;
        font-weight: 300;
        margin-bottom: 15px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .royal-content p {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    .royal-nav {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 12px;
    }
    .royal-dot {
        width: 12px; height: 12px;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        border: 2px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        padding: 0;
    }
    .royal-dot.active {
        background: transparent;
        border-color: var(--primary-gold);
        transform: scale(1.3);
    }

    /* --- FAQ Section & Accordion UI --- */
    .faq-section {
        padding: 80px 0;
        background-color: var(--bg-light);
    }
    .faq-header-text {
        color: var(--primary-gold);
        letter-spacing: 3px;
        font-size: 0.85rem;
        font-weight: 700;
    }
    
    .faq-accordion .accordion-item {
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.03) !important;
        border-radius: var(--border-radius) !important;
        margin-bottom: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        transition: var(--transition);
        overflow: hidden;
    }
    .faq-accordion .accordion-item:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        transform: translateY(-2px);
    }
    
    /* Active State for Accordion Card */
    .faq-accordion .accordion-item:has(.accordion-button:not(.collapsed)) {
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.1);
        border-color: rgba(212, 175, 55, 0.2) !important;
    }

    /* Accordion Button (Question) */
    .faq-accordion .accordion-button {
        padding: 20px 24px;
        font-weight: 600;
        font-size: 1.05rem;
        color: var(--text-dark);
        background: #ffffff;
        border-radius: var(--border-radius) !important;
        box-shadow: none !important;
        transition: var(--transition);
    }
    
    /* Custom Gold Chevron */
    .faq-accordion .accordion-button::after {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23d4af37'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        transition: transform 0.4s ease;
    }

    /* When Opened */
    .faq-accordion .accordion-button:not(.collapsed) {
        background: linear-gradient(135deg, rgba(212,175,55,0.05) 0%, rgba(212,175,55,0.01) 100%);
        color: var(--primary-gold);
    }
    .faq-accordion .accordion-button:not(.collapsed) i {
        transform: scale(1.1);
    }

    /* Accordion Body (Answer) */
    .faq-accordion .accordion-body {
        padding: 0 24px 24px 24px;
        color: var(--text-muted);
        line-height: 1.8;
        font-size: 0.95rem;
        border-top: none;
    }
    
    /* Icons */
    .faq-icon {
        color: var(--primary-gold);
        font-size: 1.2rem;
        margin-right: 12px;
        transition: var(--transition);
    }

    /* Call to action */
    .btn-gold-solid {
        background: var(--primary-gold);
        color: #fff;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 0.9rem;
        border: none;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
    }
    .btn-gold-solid:hover {
        background: var(--primary-gold-hover);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
    }

    /* --- 📱 MEDIA QUERIES --- */
    @media (max-width: 991px) {
        .royal-slider { height: 40vh; }
        .royal-content h2 { font-size: 2.8rem; }
    }

    @media (max-width: 767px) {
        .faq-section { padding: 50px 0; }
        .royal-slider { height: 35vh; }
        .royal-content h2 { font-size: 2.2rem; }
        .royal-subtitle { font-size: 0.8rem; }
        
        .faq-accordion .accordion-button {
            padding: 16px 18px;
            font-size: 0.95rem;
        }
        .faq-accordion .accordion-body {
            padding: 0 18px 18px 18px;
            font-size: 0.9rem;
        }
        .faq-icon {
            font-size: 1.1rem;
            margin-right: 10px;
        }
    }
</style>
@endpush

<!-- Help Center Slider -->
<div class="royal-slider" id="faqSlider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Help Center</span>
                <h2>FAQ</h2>
                <p>Find your answers here</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Support</span>
                <h2>Questions?</h2>
                <p>We have the answers</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Info</span>
                <h2>Learn More</h2>
                <p>Everything about our products</p>
            </div>
        </div>
    </div>
    <div class="royal-nav">
        <button class="royal-dot active" data-slide="0"></button>
        <button class="royal-dot" data-slide="1"></button>
        <button class="royal-dot" data-slide="2"></button>
    </div>
</div>

<section class="faq-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                
                <!-- Section Header -->
                <div class="text-center mb-5">
                    <span class="text-uppercase faq-header-text">Support</span>
                    <h2 class="fw-bold mt-2 mb-3" style="font-size: 2.2rem; color: var(--text-dark);">Frequently Asked Questions</h2>
                    <p class="text-muted" style="font-size: 1.1rem;">Find quick answers to common questions about our products, shipping, and returns.</p>
                </div>
                
                <!-- Floating Accordion -->
                <div class="accordion faq-accordion" id="faqAccordion">
                    
                    <!-- FAQ Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                <i class="bi bi-box-seam faq-icon"></i> How do I track my order?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can track your order using our <a href="{{ route('track') }}" style="color: var(--primary-gold); font-weight: 500; text-decoration: none;">Track Order</a> page. Simply enter your order number and email to see the current status of your delivery in real-time.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="bi bi-arrow-return-left faq-icon"></i> What is your return policy?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer a 30-day hassle-free return policy. If you're not satisfied with your purchase, you can return the product in its original, unopened condition for a full refund or exchange.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="bi bi-patch-check faq-icon"></i> Are your perfumes 100% authentic?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We guarantee 100% authenticity on all our products. We source directly from authorized distributors and brand partners. Every product is verified before shipping.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="bi bi-truck faq-icon"></i> Do you offer free shipping?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we offer complimentary free shipping on all orders above $100. For orders below $100, a standard flat-rate shipping fee applies based on your delivery address.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                <i class="bi bi-clock-history faq-icon"></i> How long does delivery take?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Standard delivery typically takes 3-5 business days for local orders and 7-14 days for international shipping. Express overnight shipping options are available at checkout.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                <i class="bi bi-pencil-square faq-icon"></i> Can I change or cancel my order?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Orders can be modified or cancelled within 1 hour of placing them. After that window, the order enters processing and cannot be changed. Please contact our support team immediately if you need adjustments.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                <i class="bi bi-credit-card faq-icon"></i> What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept all major payment methods securely, including Visa, MasterCard, Cash on Delivery (COD), EasyPaisa, JazzCash, and direct bank transfers.
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bottom CTA -->
                <div class="text-center mt-5 pt-3">
                    <p class="text-muted mb-3" style="font-size: 1.05rem;">Still have questions? We're here to help.</p>
                    <a href="{{ route('contact') }}" class="btn-gold-solid">
                        <i class="bi bi-chat-dots-fill me-2" style="font-size: 1.1rem;"></i> Contact Support
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // UX Enhancement: Make the Royal Slider Functional
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('.royal-slide');
        const dots = document.querySelectorAll('.royal-dot');
        let currentSlide = 0;
        let slideInterval;

        function goToSlide(n) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        // Auto-play slider
        slideInterval = setInterval(nextSlide, 5000);

        // Clickable dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(slideInterval); // Pause auto-play when user clicks
                goToSlide(index);
                slideInterval = setInterval(nextSlide, 5000); // Restart auto-play
            });
        });
    });
</script>
@endpush