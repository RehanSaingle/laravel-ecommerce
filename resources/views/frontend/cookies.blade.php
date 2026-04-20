@extends('frontend.layout')

@section('content')

<!-- Cookies Slider -->
<div class="royal-slider">
    <div class="royal-slider-wrapper">
        <div class="royal-slide active">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Privacy</span>
                <h2>Cookie Policy</h2>
                <p>How we use cookies</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Data</span>
                <h2>Your Privacy</h2>
                <p>We protect your data</p>
            </div>
        </div>
        <div class="royal-slide">
            <div class="royal-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=1920&q=80');"></div>
            <div class="royal-overlay"></div>
            <div class="royal-content">
                <span class="royal-subtitle">Secure</span>
                <h2>Safe Browsing</h2>
                <p>Secure experience guaranteed</p>
            </div>
        </div>
    </div>
    <div class="royal-nav">
        <button class="royal-dot active"></button>
        <button class="royal-dot"></button>
        <button class="royal-dot"></button>
    </div>
</div>

<section class="section-padding" style="background: #fafafa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="policy-card bg-white rounded-4 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="icon-circle mx-auto">
                            <i class="bi bi-cookie"></i>
                        </div>
                    </div>
                    <div class="text-center mb-5">
                        <span class="text-gold text-uppercase fw-bold" style="letter-spacing: 3px; font-size: 0.85rem;">Cookie Policy</span>
                        <p class="text-muted small mt-2">How We Use Cookies</p>
                    </div>
                    
                    <div class="policy-section mb-4">
                        <h5 class="fw-bold"><i class="bi bi-question-circle text-gold me-2"></i>What Are Cookies?</h5>
                        <p class="text-muted">Cookies are small text files stored on your device when you visit our website. They help us provide a better browsing experience and remember your preferences.</p>
                    </div>
                    
                    <div class="policy-section mb-4">
                        <h5 class="fw-bold"><i class="bi bi-gear text-gold me-2"></i>How We Use Cookies</h5>
                        <ul class="text-muted">
                            <li><strong>Essential Cookies:</strong> Required for the website to function properly</li>
                            <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</li>
                            <li><strong>Preference Cookies:</strong> Remember your settings and preferences</li>
                            <li><strong>Marketing Cookies:</strong> Used to deliver relevant advertisements</li>
                        </ul>
                    </div>
                    
                    <div class="policy-section mb-4">
                        <h5 class="fw-bold"><i class="bi bi-sliders text-gold me-2"></i>Managing Cookies</h5>
                        <p class="text-muted">You can control or delete cookies through your browser settings. Please note that disabling certain cookies may affect website functionality.</p>
                    </div>
                    
                    <div class="policy-section">
                        <h5 class="fw-bold"><i class="bi bi-envelope text-gold me-2"></i>Questions?</h5>
                        <p class="text-muted">If you have questions about our cookie policy, please <a href="{{ route('contact') }}" class="text-gold">contact us</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.icon-circle {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-gold), var(--rose-gold));
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: #000;
}
.policy-section h5 { color: #333; }
</style>
@endpush
