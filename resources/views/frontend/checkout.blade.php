@extends('frontend.layout')

@section('content')
@php
    $subtotal = 0;
    $totalDiscount = 0;
    $enabledPaymentMethods = [];

    if (($siteSettings['payment_method_cod'] ?? $siteSettings['payment_cod_enabled'] ?? '1') === '1') {
        $enabledPaymentMethods['cod'] = 'Cash on Delivery (COD)';
    }
    if (($siteSettings['payment_method_bank'] ?? $siteSettings['payment_bank_enabled'] ?? '1') === '1') {
        $enabledPaymentMethods['bank'] = 'Bank Transfer';
    }
    if (($siteSettings['payment_method_easypaisa'] ?? $siteSettings['payment_easypaisa_enabled'] ?? '0') === '1') {
        $enabledPaymentMethods['easypaisa'] = 'Easypaisa';
    }
    if (($siteSettings['payment_method_jazzcash'] ?? $siteSettings['payment_jazzcash_enabled'] ?? '0') === '1') {
        $enabledPaymentMethods['jazzcash'] = 'JazzCash';
    }
    if (($siteSettings['payment_method_paypal'] ?? '0') === '1') {
        $enabledPaymentMethods['paypal'] = 'PayPal';
    }
    if (($siteSettings['payment_method_stripe'] ?? '0') === '1') {
        $enabledPaymentMethods['stripe'] = 'Stripe';
    }

    if (empty($enabledPaymentMethods)) {
        $enabledPaymentMethods['cod'] = 'Cash on Delivery (COD)';
    }

    foreach($cart as $item) {
        $subtotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        if(isset($item['discount_percentage']) && $item['discount_percentage'] > 0) {
            $totalDiscount += (($item['original_price'] ?? $item['price']) - ($item['price'] ?? 0)) * ($item['quantity'] ?? 1);
        }
    }
@endphp

<section class="checkout-hero py-5">
    <div class="container">
        <div class="checkout-hero-card">
            <div>
                <span class="checkout-kicker">Secure Checkout</span>
                <h1 class="checkout-title">Complete Your Order</h1>
                <p class="checkout-subtitle">Clean, secure and mobile-friendly checkout for every device.</p>
            </div>
            <div class="checkout-steps">
                <span class="step active">1 Shipping</span>
                <span class="step">2 Review</span>
                <span class="step">3 Pay</span>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <form method="POST" action="{{ route('order.place') }}" class="checkout-form">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="panel-card">
                        <div class="panel-head">
                            <div class="panel-icon"><i class="bi bi-truck"></i></div>
                            <div>
                                <h2>Shipping Information</h2>
                                <p>Fill in your details to receive your order.</p>
                            </div>
                        </div>

                        <div class="panel-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control field-box" placeholder="Enter your full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="customer_email" class="form-control field-box" placeholder="your@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="customer_phone" class="form-control field-box" placeholder="03XXXXXXXXX" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">State / Province *</label>
                                    <select name="state" class="form-select field-box" required>
                                        <option value="">Select State</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Sindh">Sindh</option>
                                        <option value="Khyber Pakhtunkhwa">Khyber Pakhtunkhwa</option>
                                        <option value="Balochistan">Balochistan</option>
                                        <option value="Islamabad">Islamabad</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control field-box" placeholder="Enter city" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Shipping Address *</label>
                                    <textarea name="shipping_address" class="form-control field-box" rows="4" placeholder="Enter your complete shipping address" required></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Payment Method *</label>
                                    <select name="payment_method" class="form-select field-box" required>
                                        @foreach($enabledPaymentMethods as $methodKey => $methodLabel)
                                            <option value="{{ $methodKey }}">{{ $methodLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panel-card sticky-summary">
                        <div class="panel-head">
                            <div class="panel-icon soft"><i class="bi bi-cart-check"></i></div>
                            <div>
                                <h2>Order Summary</h2>
                                <p>Review items before placing order.</p>
                            </div>
                        </div>

                        <div class="panel-body">
                            <div class="summary-items">
                                @forelse($cart as $item)
                                <div class="summary-item">
                                    <div class="summary-thumb">
                                        <i class="bi bi-bag"></i>
                                    </div>
                                    <div class="summary-info">
                                        <h3>{{ $item['name'] ?? 'Product' }}</h3>
                                        <p>Qty: {{ $item['quantity'] ?? 1 }}</p>
                                        @if(!empty($item['selected_size']) || !empty($item['selected_color']))
                                            <p>
                                                @if(!empty($item['selected_size'])) Size: {{ $item['selected_size'] }} @endif
                                                @if(!empty($item['selected_size']) && !empty($item['selected_color'])) | @endif
                                                @if(!empty($item['selected_color'])) Color: {{ $item['selected_color'] }} @endif
                                            </p>
                                        @endif
                                    </div>
                                    <div class="summary-price">
                                        @if(isset($item['discount_percentage']) && $item['discount_percentage'] > 0)
                                            <span class="strike">{{ formatCurrency(($item['original_price'] ?? $item['price']) * ($item['quantity'] ?? 1)) }}</span>
                                            <span class="current">{{ formatCurrency(($item['price'] ?? 0) * ($item['quantity'] ?? 1)) }}</span>
                                        @else
                                            <span class="current">{{ formatCurrency(($item['price'] ?? 0) * ($item['quantity'] ?? 1)) }}</span>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <div class="empty-summary">
                                    <i class="bi bi-cart-x"></i>
                                    <p>Your cart is empty.</p>
                                </div>
                                @endforelse
                            </div>

                            <div class="price-box">
                                <div class="line">
                                    <span>Subtotal</span>
                                    <strong>{{ formatCurrency($subtotal + $totalDiscount) }}</strong>
                                </div>
                                @if($totalDiscount > 0)
                                <div class="line discount">
                                    <span>Discount</span>
                                    <strong>-{{ formatCurrency($totalDiscount) }}</strong>
                                </div>
                                @endif
                                <div class="line">
                                    <span>Shipping</span>
                                    <strong>Free</strong>
                                </div>
                                <div class="line total">
                                    <span>Total</span>
                                    <strong>{{ formatCurrency($subtotal) }}</strong>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-place-order w-100">
                                    <i class="bi bi-bag-check me-2"></i>Place Order
                                </button>
                                <a href="{{ route('cart') }}" class="btn btn-back-checkout w-100">
                                    <i class="bi bi-arrow-left me-2"></i>Back to Cart
                                </a>
                            </div>

                            <div class="secure-note">
                                <i class="bi bi-shield-lock"></i>
                                <span>Secure checkout with protected payment flow</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('styles')
<style>
.checkout-hero {
    background: linear-gradient(135deg, #0f0f12 0%, #17171d 55%, #26222a 100%);
    color: #fff;
}
.checkout-hero-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem 0;
}
.checkout-kicker {
    display: inline-block;
    font-size: .78rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: #f0d79a;
    margin-bottom: .5rem;
}
.checkout-title {
    font-size: clamp(2rem, 4vw, 3.4rem);
    font-weight: 800;
    margin-bottom: .35rem;
}
.checkout-subtitle {
    margin: 0;
    color: rgba(255,255,255,.8);
}
.checkout-steps { display: flex; gap: .5rem; flex-wrap: wrap; }
.step {
    padding: .55rem .85rem;
    border-radius: 999px;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.12);
    color: rgba(255,255,255,.78);
    font-size: .85rem;
}
.step.active { background: #f0d79a; color: #111; font-weight: 700; }
.panel-card {
    background: #fff;
    border: 1px solid #ececf2;
    border-radius: 22px;
    box-shadow: 0 12px 38px rgba(15, 15, 20, .06);
    overflow: hidden;
}
.panel-head {
    display: flex;
    gap: 1rem;
    align-items: center;
    padding: 1.25rem 1.25rem 1rem;
    border-bottom: 1px solid #f2f2f7;
}
.panel-head h2 { font-size: 1.1rem; margin: 0; font-weight: 800; color: #111; }
.panel-head p { margin: .2rem 0 0; color: #6b7280; font-size: .92rem; }
.panel-icon {
    width: 46px; height: 46px; border-radius: 14px;
    display: grid; place-items: center;
    background: linear-gradient(135deg, #f0d79a, #d7b56d);
    color: #111; flex: 0 0 auto;
}
.panel-icon.soft { background: linear-gradient(135deg, #e8f9ef, #c9f0d5); }
.panel-body { padding: 1.25rem; }
.field-box {
    border-radius: 14px;
    min-height: 48px;
    border: 1px solid #e6e7ee;
    background: #fbfbfd;
    box-shadow: none;
}
.field-box:focus {
    border-color: #d7b56d;
    box-shadow: 0 0 0 3px rgba(215, 181, 109, .15);
    background: #fff;
}
.summary-items { display: grid; gap: .85rem; }
.summary-item {
    display: grid;
    grid-template-columns: 42px 1fr auto;
    gap: .8rem;
    align-items: center;
    padding: .85rem;
    border: 1px solid #f0f0f5;
    border-radius: 16px;
    background: #fff;
}
.summary-thumb {
    width: 42px; height: 42px; border-radius: 12px;
    background: #f3f4f8; display: grid; place-items: center; color: #666;
}
.summary-info h3 { margin: 0; font-size: .98rem; font-weight: 700; color: #111; }
.summary-info p { margin: .15rem 0 0; color: #6b7280; font-size: .86rem; }
.summary-price { text-align: right; display: grid; gap: .15rem; }
.summary-price .strike { text-decoration: line-through; color: #9ca3af; font-size: .84rem; }
.summary-price .current { color: #111; font-weight: 800; }
.price-box {
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 18px;
    background: #fafafa;
    border: 1px solid #f1f1f5;
}
.price-box .line {
    display: flex; justify-content: space-between; align-items: center;
    padding: .45rem 0; color: #374151;
}
.price-box .line.total {
    margin-top: .25rem; padding-top: .85rem; border-top: 1px solid #e7e7ef;
    font-size: 1.08rem;
}
.price-box .line.discount strong { color: #16a34a; }
.btn-place-order {
    margin-top: 1rem;
    min-height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #111827, #2b2d35);
    color: #fff;
    font-weight: 800;
    border: none;
}
.btn-back-checkout {
    min-height: 52px;
    border-radius: 14px;
    background: #fff;
    color: #111;
    font-weight: 800;
    border: 1px solid #e5e7eb;
}
.btn-back-checkout:hover { background: #f8fafc; color: #111; }
.btn-place-order:hover { color: #fff; opacity: .96; }
.secure-note {
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    margin-top: .95rem; color: #6b7280; font-size: .9rem;
}
.empty-summary {
    border: 1px dashed #e4e4ec;
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    color: #6b7280;
}
.empty-summary i { font-size: 2rem; display: block; margin-bottom: .5rem; color: #b7bcc8; }
.sticky-summary { position: sticky; top: 24px; }

@media (max-width: 991px) {
    .checkout-hero-card { flex-direction: column; align-items: flex-start; }
    .sticky-summary { position: static; }
}
@media (max-width: 576px) {
    .panel-head, .panel-body { padding: 1rem; }
    .summary-item { grid-template-columns: 38px 1fr; }
    .summary-price { grid-column: 1 / -1; text-align: left; padding-left: 3rem; }
}
</style>
@endpush
