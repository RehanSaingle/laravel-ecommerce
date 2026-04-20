@extends('frontend.layout')

@section('content')



<!-- Header Section -->
<section class="bg-white py-4 border-bottom">
    <div class="container-fluid amz-container-custom">
        <h1 class="amz-page-title mb-2">Hello. What can we help you with?</h1>
        <p class="amz-body-text text-muted mb-0">Our customer service team is available to assist you with orders, product inquiries, and more.</p>
    </div>
</section>

<!-- Contact Info Cards (Amazon Grid Style) -->
<section class="amz-gray-wrapper py-4 py-md-5">
    <div class="container-fluid amz-container-custom">
        <div class="row g-3 g-md-4">
            <!-- Location -->
            <div class="col-12 col-md-4">
                <div class="amz-contact-card h-100">
                    <div class="amz-card-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="amz-card-content">
                        <h4 class="amz-card-title">Our Location</h4>
                        <p class="amz-card-text">{{ $siteSettings['address'] ?? '123 Luxury Lane, Paris, France' }}</p>
                    </div>
                </div>
            </div>
            <!-- Phone -->
            <div class="col-12 col-md-4">
                <div class="amz-contact-card h-100">
                    <div class="amz-card-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div class="amz-card-content">
                        <h4 class="amz-card-title">Call Us</h4>
                        <p class="amz-card-text">{{ $siteSettings['contact_phone'] ?? '03072480451' }}</p>
                        <a href="tel:{{ preg_replace('/[^0-9\+]/', '', $siteSettings['contact_phone'] ?? '03072480451') }}" class="amz-link-teal amz-text-sm">Click to call</a>
                    </div>
                </div>
            </div>
            <!-- Email -->
            <div class="col-12 col-md-4">
                <div class="amz-contact-card h-100">
                    <div class="amz-card-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="amz-card-content">
                        <h4 class="amz-card-title">Email Us</h4>
                        <p class="amz-card-text">{{ $siteSettings['contact_email'] ?? 'buyquickly6195@gmail.com' }}</p>
                        <a href="mailto:{{ $siteSettings['contact_email'] ?? 'buyquickly6195@gmail.com' }}" class="amz-link-teal amz-text-sm">Send an email</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Support Info -->
<section class="bg-white py-4 py-md-5">
    <div class="container-fluid amz-container-custom">
        <div class="row g-4 g-lg-5">
            
            <!-- Contact Form -->
            <div class="col-lg-8">
                <h2 class="amz-section-title mb-4">Send Us a Message</h2>
                <div class="amz-form-container">
                    <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="amz-form-label">Your Name</label>
                                <input type="text" class="amz-input-field" name="name" placeholder="e.g. John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="amz-form-label">Your Email</label>
                                <input type="email" class="amz-input-field" name="email" placeholder="e.g. john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="amz-form-label">Subject</label>
                                <input type="text" class="amz-input-field" name="subject" placeholder="What is this regarding?">
                            </div>
                            <div class="col-12">
                                <label class="amz-form-label">Message</label>
                                <textarea class="amz-input-field" name="message" rows="5" placeholder="Please provide details..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-amz-gold w-100 py-2" style="font-size: 15px;" id="contactSubmitBtn">
                                    Submit Message
                                </button>
                            </div>
                            <div class="col-12">
                                <small class="text-muted" id="contactFormStatus"></small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Side Support Panel -->
            <div class="col-lg-4">
                <div class="amz-support-panel">
                    <h3 class="amz-panel-title">Need quick help?</h3>
                    <p class="amz-text-sm text-muted mb-4">Our support agents are available on WhatsApp for instant assistance regarding your orders.</p>
                    
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '03072480451') }}" target="_blank" class="btn-amz-secondary w-100 mb-4 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-whatsapp text-success" style="font-size: 1.2rem;"></i> Chat on WhatsApp
                    </a>

                    <hr class="amz-divider">

                    <h4 class="amz-panel-subtitle mt-4 mb-3">Business Hours</h4>
                    <ul class="amz-hours-list">
                        <li>
                            <span class="day">Monday - Friday</span>
                            <span class="time">9:00 AM - 8:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Saturday</span>
                            <span class="time">10:00 AM - 6:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Sunday</span>
                            <span class="time">11:00 AM - 5:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Map Section (Full Width clean border) -->
<section class="amz-map-section border-top">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916255989997!2d2.292292615509614!3d48.85837097928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sEiffel%20Tower!5e0!3m2!1sen!2s!4v1234567890" 
            width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</section>

@endsection

@push('styles')
<style>
/* ---------------------------------------------------
   AMAZON STYLE CONTACT PAGE CSS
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
}

.amz-section-title {
    font-size: 24px;
    font-weight: 700;
    color: #0F1111;
    font-family: Arial, sans-serif;
}

.amz-body-text {
    font-size: 14px;
    color: #565959;
    font-family: Arial, sans-serif;
}

.amz-text-sm {
    font-size: 13px;
}

.amz-link-teal {
    color: #007185;
    text-decoration: none;
    font-family: Arial, sans-serif;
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

/* Contact Cards (Amazon UI) */
.amz-contact-card {
    background: #FFFFFF;
    border: 1px solid #D5D9D9;
    border-radius: 8px;
    padding: 20px;
    display: flex;
    align-items: flex-start;
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.03);
}

.amz-contact-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}

.amz-card-icon {
    width: 45px;
    height: 45px;
    background: #F0F2F2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
    font-size: 20px;
    color: #007185;
}

.amz-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F1111;
    margin-bottom: 5px;
}

.amz-card-text {
    font-size: 14px;
    color: #0F1111;
    line-height: 1.4;
    margin-bottom: 5px;
}

/* Amazon Style Form Elements */
.amz-form-container {
    background: #fff;
}

.amz-form-label {
    font-size: 14px;
    font-weight: 700;
    color: #0F1111;
    margin-bottom: 6px;
    display: block;
    font-family: Arial, sans-serif;
}

.amz-input-field {
    width: 100%;
    background-color: #FFFFFF;
    border: 1px solid #888C8C;
    border-radius: 3px;
    padding: 8px 12px;
    font-size: 14px;
    color: #0F1111;
    box-shadow: 0 1px 2px rgba(15,17,17,.15) inset;
    transition: all 0.2s ease;
    outline: none;
    font-family: Arial, sans-serif;
}

.amz-input-field:focus {
    border-color: #007185;
    box-shadow: 0 0 0 3px #C8F3FA, 0 1px 2px rgba(15,17,17,.15) inset;
}

/* Buttons */
.btn-amz-gold {
    display: inline-block;
    background: #FFD814;
    border: 1px solid #FCD200;
    border-radius: 100px;
    padding: 10px 24px;
    color: #0F1111;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: background 0.2s;
    box-shadow: 0 2px 5px rgba(213,217,217,0.5);
    cursor: pointer;
}

.btn-amz-gold:hover {
    background: #F7CA00;
    border-color: #F2C200;
}

.btn-amz-secondary {
    display: inline-block;
    background: #FFFFFF;
    border: 1px solid #D5D9D9;
    border-radius: 100px;
    padding: 10px 24px;
    color: #0F1111;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: background 0.2s;
    box-shadow: 0 2px 5px rgba(213,217,217,0.5);
    cursor: pointer;
}

.btn-amz-secondary:hover {
    background: #F7FAFA;
    color: #0F1111;
}

/* Side Support Panel */
.amz-support-panel {
    background: #F7FAFA; /* Amazon light gray box */
    border: 1px solid #D5D9D9;
    border-radius: 8px;
    padding: 25px;
    height: 100%;
}

.amz-panel-title {
    font-size: 18px;
    font-weight: 700;
    color: #0F1111;
    margin-bottom: 10px;
}

.amz-panel-subtitle {
    font-size: 15px;
    font-weight: 700;
    color: #0F1111;
}

.amz-divider {
    border-top: 1px solid #D5D9D9;
    margin: 20px 0;
    opacity: 1;
}

/* Business Hours List */
.amz-hours-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.amz-hours-list li {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #0F1111;
    padding: 8px 0;
    border-bottom: 1px dashed #D5D9D9;
}

.amz-hours-list li:last-child {
    border-bottom: none;
}

.amz-hours-list .day {
    font-weight: 600;
}

.amz-hours-list .time {
    color: #565959;
}

/* Map Section */
.amz-map-section {
    line-height: 0;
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
    
    .amz-section-title {
        font-size: 20px;
    }

    .amz-support-panel {
        padding: 20px;
    }
    
    .amz-contact-card {
        padding: 15px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('contactSubmitBtn');
    const status = document.getElementById('contactFormStatus');

    form?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const original = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        if (status) status.textContent = 'Sending your message...';

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Unable to send message');
            }

            form.reset();
            if (status) status.textContent = data.message;
        } catch (error) {
            if (status) status.textContent = error.message || 'Failed to submit form';
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = original;
        }
    });
});
</script>
@endpush
