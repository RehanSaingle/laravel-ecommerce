@extends('admin.layout')

@section('title', 'Shipping Settings')

@section('content')
<style>
.shipping-page {
    --primary-gold: #c5a880;
    --primary-dark: #1a1a1a;
    --gradient-start: #667eea;
    --gradient-end: #764ba2;
}

.shipping-tabs .nav-link {
    color: #6b7280;
    border: none;
    padding: 10px 14px;
    font-weight: 600;
    font-size: 12px;
    transition: all 0.2s;
    border-radius: 8px;
    margin: 0 2px;
}
.shipping-tabs .nav-link:hover {
    color: var(--primary-gold);
    background: rgba(197, 168, 128, 0.1);
}
.shipping-tabs .nav-link.active {
    color: white;
    background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.shipping-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 12px;
    transition: all 0.2s;
    background: white;
}
.shipping-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border-color: var(--primary-gold);
}
.method-toggle {
    width: 44px;
    height: 24px;
}
.method-toggle:checked {
    background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
    border-color: var(--gradient-start);
}
.zone-badge {
    font-size: 0.65rem;
    padding: 3px 8px;
    border-radius: 20px;
}
.rate-calculator {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border: 1px dashed #7dd3fc;
    border-radius: 12px;
    padding: 14px;
}
.rate-result {
    background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
    color: white;
    border-radius: 10px;
    padding: 16px;
    text-align: center;
}
.rule-condition {
    background: linear-gradient(90deg, #fef3c7, #fde68a);
    border-left: 4px solid #f59e0b;
    padding: 12px;
    border-radius: 0 8px 8px 0;
    margin-bottom: 8px;
}
.delivery-preview {
    background: linear-gradient(135deg, #1f2937, #111827);
    color: white;
    border-radius: 12px;
    padding: 14px;
}
.preview-timeline {
    display: flex;
    justify-content: space-between;
    position: relative;
    padding: 10px 0;
}
.preview-timeline::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 15%;
    right: 15%;
    height: 3px;
    background: #4b5563;
}
.preview-step {
    text-align: center;
    position: relative;
    z-index: 1;
    flex: 1;
}
.preview-step-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #4b5563;
    margin: 0 auto 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: bold;
    transition: all 0.3s;
}
.preview-step.active .preview-step-dot {
    background: linear-gradient(135deg, #34d399, #10b981);
    box-shadow: 0 0 15px rgba(52, 211, 153, 0.5);
}
.preview-step.active .preview-step-label {
    color: #34d399;
    font-weight: 600;
}
.preview-step-label {
    font-size: 0.65rem;
    color: #9ca3af;
}
.method-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 10px;
    transition: all 0.2s;
    background: linear-gradient(135deg, #fafafa, #fff);
}
.method-card.active {
    border-color: var(--gradient-start);
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    box-shadow: 0 0 20px rgba(102, 126, 234, 0.15);
}
.btn-shipping-primary {
    background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.2s;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}
.btn-shipping-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}
.btn-shipping-outline {
    background: transparent;
    color: var(--gradient-start);
    border: 2px solid var(--gradient-start);
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.2s;
}
.btn-shipping-outline:hover {
    background: var(--gradient-start);
    color: white;
}
.icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}
.progress-shipping {
    height: 6px;
    border-radius: 3px;
    background: #e5e7eb;
    overflow: hidden;
}
.progress-shipping-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
    transition: width 0.3s;
}
.stat-card-mini {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: 12px;
    padding: 14px;
    text-align: center;
    border: 1px solid #e2e8f0;
    height: 100%;
}
.stat-icon-mini {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-size: 1.2rem;
}
.stat-value-mini {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1f2937;
}
.stat-label-mini {
    font-size: 0.7rem;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
}

/* Responsive */
@media (max-width: 768px) {
    .shipping-tabs {
        display: flex;
        overflow-x: auto;
        padding-bottom: 10px;
        gap: 4px;
    }
    .shipping-tabs .nav-link {
        white-space: nowrap;
        padding: 8px 12px;
        font-size: 11px;
    }
    .shipping-tabs .nav-link i {
        margin-right: 4px !important;
    }
    .shipping-card {
        padding: 12px;
        margin-bottom: 10px;
    }
    .method-card {
        padding: 12px;
    }
    .stat-card-mini {
        padding: 10px;
    }
    .stat-value-mini {
        font-size: 1.2rem;
    }
    .preview-timeline {
        flex-wrap: wrap;
    }
    .preview-step {
        flex: 0 0 20%;
        margin-bottom: 10px;
    }
    .rate-result .display-4 {
        font-size: 2rem !important;
    }
}

@media (max-width: 576px) {
    .card-header {
        flex-direction: column !important;
        align-items: flex-start !important;
    }
    .card-header .d-flex {
        width: 100%;
        justify-content: space-between;
    }
    .tab-content {
        padding: 12px !important;
    }
    .row {
        margin: 0 -8px;
    }
    .row > div {
        padding: 0 8px;
    }
    .btn-shipping-primary, .btn-shipping-outline {
        padding: 8px 14px;
        font-size: 12px;
    }
}

/* Compact Table */
.compact-table {
    font-size: 12px;
}
.compact-table th {
    padding: 10px 8px !important;
    font-size: 10px;
    text-transform: uppercase;
    background: #f8fafc;
}
.compact-table td {
    padding: 10px 8px !important;
    vertical-align: middle;
}

/* Toggle Switch Modern */
.form-switch .form-check-input {
    width: 44px;
    height: 22px;
    cursor: pointer;
}
.form-switch .form-check-input:checked {
    background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
    border-color: var(--gradient-start);
}

/* Input Modern */
.form-control, .form-select {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 13px;
    transition: all 0.2s;
}
.form-control:focus, .form-select:focus {
    border-color: var(--gradient-start);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
}
.input-group-text {
    border-radius: 8px 0 0 8px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
}

/* Badge Modern */
.badge-modern {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
</style>

<div class="shipping-page">
<div class="row">
    <div class="col-12">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 pb-2">
                <div>
                    <h4 class="mb-0"><i class="bi bi-truck me-2" style="color: var(--gradient-start);"></i>Shipping Settings</h4>
                    <p class="text-muted mb-0 small">Manage shipping methods, rates, zones & rules</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-shipping-outline btn-sm" onclick="resetToDefaults()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i><span class="d-none d-sm-inline">Reset</span>
                    </button>
                    <a href="{{ route('admin.settings') }}" class="btn btn-admin btn-admin-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i><span class="d-none d-sm-inline">Back</span>
                    </a>
                </div>
            </div>
            
            @if(session('success'))
            <div class="alert alert-success m-3 py-2">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
            @endif

            <ul class="nav nav-tabs shipping-tabs px-2" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#methods" type="button">
                        <i class="bi bi-box-seam"></i><span class="d-none d-md-inline">Methods</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rates" type="button">
                        <i class="bi bi-calculator"></i><span class="d-none d-md-inline">Rates</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#zones" type="button">
                        <i class="bi bi-globe"></i><span class="d-none d-md-inline">Zones</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rules" type="button">
                        <i class="bi bi-funnel"></i><span class="d-none d-md-inline">Rules</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#delivery" type="button">
                        <i class="bi bi-clock-history"></i><span class="d-none d-md-inline">Delivery</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content p-2 p-md-3">
                <!-- METHODS TAB -->
                <div class="tab-pane fade show active" id="methods">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        <div class="row mb-3 g-2">
                            <div class="col-6 col-md-3">
                                <div class="stat-card-mini">
                                    <div class="stat-icon-mini" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <div class="stat-value-mini">{{ $activeMethods }}</div>
                                    <div class="stat-label-mini">Active</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-card-mini">
                                    <div class="stat-icon-mini" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669;">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="stat-value-mini">${{ number_format(floatval($settings['flat_rate_price'] ?? 10), 0) }}</div>
                                    <div class="stat-label-mini">Base Rate</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-card-mini">
                                    <div class="stat-icon-mini" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706;">
                                        <i class="bi bi-gift"></i>
                                    </div>
                                    <div class="stat-value-mini">${{ number_format(floatval($settings['free_shipping_threshold'] ?? 100), 0) }}</div>
                                    <div class="stat-label-mini">Free Over</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-card-mini">
                                    <div class="stat-icon-mini" style="background: linear-gradient(135deg, #fce7f3, #fbcfe8); color: #db2777;">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <div class="stat-value-mini">{{ $estimatedDays }}d</div>
                                    <div class="stat-label-mini">Est. Days</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="mb-2 fw-bold"><i class="bi bi-toggle-on me-1" style="color: var(--gradient-start);"></i> Shipping Methods</h6>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="method-card {{ ($settings['shipping_method_flat'] ?? '1') == '1' ? 'active' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="icon-box" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                                                <i class="bi bi-box"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold" style="font-size: 13px;">Standard Shipping</h6>
                                                <small class="text-muted">5-7 business days</small>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input method-toggle" type="checkbox" name="shipping_method_flat" value="1" {{ ($settings['shipping_method_flat'] ?? '1') == '1' ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="method-card {{ ($settings['shipping_method_express'] ?? '1') == '1' ? 'active' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="icon-box" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669;">
                                                <i class="bi bi-lightning-charge"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold" style="font-size: 13px;">Express Shipping</h6>
                                                <small class="text-muted">2-3 business days</small>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input method-toggle" type="checkbox" name="shipping_method_express" value="1" {{ ($settings['shipping_method_express'] ?? '1') == '1' ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="mb-2 mt-3 fw-bold"><i class="bi bi-currency-dollar me-1" style="color: var(--gradient-start);"></i> Base Rates</h6>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-1" style="font-size: 12px;">Standard Rate ($)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="flat_rate_price" class="form-control" value="{{ $settings['flat_rate_price'] ?? 10 }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-1" style="font-size: 12px;">Express Rate ($)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="express_rate_price" class="form-control" value="{{ $settings['express_rate_price'] ?? 25 }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-1" style="font-size: 12px;">Free Shipping Threshold</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="free_shipping_threshold" class="form-control" value="{{ $settings['free_shipping_threshold'] ?? 100 }}" step="0.01" min="0">
                                </div>
                            </div>
                        </div>

                        <h6 class="mb-2 mt-3 fw-bold"><i class="bi bi-info-circle me-1" style="color: var(--gradient-start);"></i> Instructions</h6>
                        <textarea name="shipping_instructions" class="form-control form-control-sm" rows="2" placeholder="Special shipping instructions...">{{ $settings['shipping_instructions'] ?? '' }}</textarea>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-shipping-outline btn-sm" onclick="testRates()">
                                <i class="bi bi-calculator me-1"></i>Test
                            </button>
                            <button type="submit" class="btn btn-shipping-primary btn-sm">
                                <i class="bi bi-check-lg me-1"></i>Save
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RATES TAB -->
                <div class="tab-pane fade" id="rates">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="rate-calculator mb-3">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-calculator me-1"></i>Rate Calculator</h6>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 12px;">Order Total ($)</label>
                                    <input type="number" class="form-control form-control-sm" id="calcOrderTotal" placeholder="0.00" step="0.01">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 12px;">Weight (kg)</label>
                                    <input type="number" class="form-control form-control-sm" id="calcWeight" placeholder="0.00" step="0.01">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 12px;">Method</label>
                                    <select class="form-select form-select-sm" id="calcMethod">
                                        <option value="standard">Standard</option>
                                        <option value="express">Express</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-shipping-primary btn-sm w-100" onclick="calculateRate()">
                                    <i class="bi bi-calculator me-1"></i>Calculate
                                </button>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-sliders me-1"></i>Advanced</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Weight Surcharge/kg</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" value="{{ floatval($settings['weight_surcharge'] ?? 0) }}" step="0.01" name="weight_surcharge">
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Fragile Surcharge</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" value="{{ floatval($settings['fragile_surcharge'] ?? 0) }}" step="0.01" name="fragile_surcharge">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-1">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_weight_based_shipping'] ?? 0) == '1' ? 'checked' : '' }} name="enable_weight_based_shipping" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Weight-based pricing</label>
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_fragile_surcharge'] ?? 0) == '1' ? 'checked' : '' }} name="enable_fragile_surcharge" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Fragile handling</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="rate-result mb-3">
                                <small class="opacity-75 d-block mb-1">Calculated Rate</small>
                                <div class="display-5 fw-bold" id="rateDisplay">$0.00</div>
                                <small id="rateBreakdown"></small>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-clock me-1"></i>Estimated Delivery</h6>
                                <div class="d-flex justify-content-between align-items-center mb-2 py-2 border-bottom">
                                    <span><i class="bi bi-box me-1"></i>Standard</span>
                                    <span class="badge-modern bg-secondary">5-7 days</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 py-2 border-bottom">
                                    <span><i class="bi bi-lightning-charge me-1"></i>Express</span>
                                    <span class="badge-modern bg-success">2-3 days</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span><i class="bi bi-gift me-1"></i>Free</span>
                                    <span class="badge-modern bg-primary">Above ${{ number_format(floatval($settings['free_shipping_threshold'] ?? 100), 0) }}</span>
                                </div>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-list-ol me-1"></i>Rate Tiers</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm compact-table">
                                        <thead>
                                            <tr><th>Order Value</th><th>Rate</th><th>Status</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr><td>$0 - $50</td><td>${{ number_format(floatval($settings['flat_rate_price'] ?? 10), 2) }}</td><td><span class="badge-modern bg-success">Active</span></td></tr>
                                            <tr><td>$50 - $100</td><td>${{ number_format(max(0, floatval($settings['flat_rate_price'] ?? 10) - 2), 2) }}</td><td><span class="badge-modern bg-warning text-dark">Reduced</span></td></tr>
                                            <tr><td>$100+</td><td>Free</td><td><span class="badge-modern bg-primary">Free</span></td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ZONES TAB -->
                <div class="tab-pane fade" id="zones">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="shipping-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-bold"><i class="bi bi-geo me-1"></i>Shipping Zones</h6>
                                    <button class="btn btn-shipping-primary btn-sm" onclick="addZone()">
                                        <i class="bi bi-plus-lg me-1"></i>Add Zone
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-sm compact-table">
                                        <thead>
                                            <tr><th>Zone</th><th>Regions</th><th>Rate</th><th>Days</th><th>Status</th><th>Actions</th></tr>
                                        </thead>
                                        <tbody>
                                            @forelse($shippingZones as $zone)
                                            <tr>
                                                <td><strong>{{ $zone->name }}</strong></td>
                                                <td>
                                                    @foreach($zone->regions as $region)
                                                    <span class="zone-badge bg-primary">{{ $region }}</span>
                                                    @endforeach
                                                </td>
                                                <td>${{ number_format($zone->rate, 2) }}</td>
                                                <td>{{ $zone->estimated_days }}</td>
                                                <td>
                                                    <span class="badge-modern bg-{{ $zone->is_active ? 'success' : 'secondary' }}">
                                                        {{ $zone->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary py-1 px-2" onclick="editZone({{ $zone->id }}, '{{ $zone->name }}', '{{ json_encode($zone->regions) }}', {{ $zone->rate }}, {{ $zone->estimated_days }}, {{ $zone->is_active ? 1 : 0 }})">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.settings.shipping.zone.destroy', $zone->id) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr><td colspan="6" class="text-center text-muted">No zones configured</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-exclude me-1"></i>Excluded Locations</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="zone-badge bg-secondary">Antarctica</span>
                                    <span class="zone-badge bg-secondary">Falkland Islands</span>
                                    <span class="zone-badge bg-secondary">French Southern Terr.</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-pie-chart me-1"></i>Coverage</h6>
                                <div class="progress-shipping mb-2">
                                    <div class="progress-shipping-bar" style="width: 85%;"></div>
                                </div>
                                <div class="d-flex justify-content-between text-muted small">
                                    <span>85% Coverage</span>
                                </div>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-airplane me-1"></i>International</h6>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 11px;">Multiplier</label>
                                    <input type="number" class="form-control form-control-sm" value="2.0" step="0.1" min="1" name="international_multiplier">
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" name="enable_international" value="1" {{ ($settings['enable_international_shipping'] ?? 0) == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" style="font-size: 12px;">Enable International</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RULES TAB -->
                <div class="tab-pane fade" id="rules">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="shipping-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-bold"><i class="bi bi-funnel me-1"></i>Shipping Rules</h6>
                                    <button class="btn btn-shipping-primary btn-sm" onclick="addRule()">
                                        <i class="bi bi-plus-lg me-1"></i>Add Rule
                                    </button>
                                </div>

                                @forelse($shippingRules as $rule)
                                <div class="rule-condition">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong style="font-size: 13px;">{{ $rule->name }}</strong>
                                            <p class="mb-0 text-muted small">
                                                @if($rule->condition_type === 'order_total')
                                                    Order {{ str_replace('_', ' ', $rule->operator) }} ${{ number_format($rule->condition_value, 2) }}
                                                @elseif($rule->condition_type === 'weight')
                                                    Weight > {{ $rule->condition_value }}kg
                                                @endif
                                                →
                                                @if($rule->action_type === 'free_shipping')
                                                    <span class="text-success">Free Shipping</span>
                                                @elseif($rule->action_type === 'fixed_rate')
                                                    ${{ number_format($rule->action_value, 2) }}
                                                @else
                                                    {{ $rule->action_value }}% Off
                                                @endif
                                            </p>
                                        </div>
                                        <form method="POST" action="{{ route('admin.settings.shipping.rule.destroy', $rule->id) }}" onsubmit="return confirm('Delete?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <p class="text-muted text-center py-3">No rules configured</p>
                                @endforelse
                            </div>

                            <div class="shipping-card mt-3">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-truck me-1"></i>Carrier Settings</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Primary Carrier</label>
                                        <select class="form-select form-select-sm">
                                            <option>USPS</option>
                                            <option>FedEx</option>
                                            <option>UPS</option>
                                            <option>DHL</option>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Backup</label>
                                        <select class="form-select form-select-sm">
                                            <option>None</option>
                                            <option>USPS</option>
                                            <option>FedEx</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Auto-select best rate</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-gear me-1"></i>Advanced</h6>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_estimated_delivery'] ?? 1) == 1 ? 'checked' : '' }} name="enable_estimated_delivery" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Est. Delivery</label>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_tracking'] ?? 1) == 1 ? 'checked' : '' }} name="enable_tracking" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Order Tracking</label>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_pickup'] ?? 0) == 1 ? 'checked' : '' }} name="enable_pickup" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Store Pickup</label>
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" {{ ($settings['enable_fragile_handling'] ?? 0) == 1 ? 'checked' : '' }} name="enable_fragile_handling" value="1">
                                    <label class="form-check-label" style="font-size: 12px;">Fragile Handling</label>
                                </div>
                            </div>

                            <div class="shipping-card mt-3">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Fees</h6>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 11px;">Signature Required</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" value="{{ floatval($settings['signature_required_fee'] ?? 0) }}" step="0.01" name="signature_required_fee">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label mb-1" style="font-size: 11px;">Insurance (%)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" value="{{ floatval($settings['insurance_percentage'] ?? 0) }}" step="0.1" name="insurance_percentage">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DELIVERY TAB -->
                <div class="tab-pane fade" id="delivery">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-clock-history me-1"></i>Delivery Days</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Standard (Days)</label>
                                        <input type="number" class="form-control form-control-sm" value="{{ $settings['standard_delivery_days'] ?? 7 }}" min="1" name="standard_delivery_days">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Express (Days)</label>
                                        <input type="number" class="form-control form-control-sm" value="{{ $settings['express_delivery_days'] ?? 3 }}" min="1" name="express_delivery_days">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Processing</label>
                                        <input type="number" class="form-control form-control-sm" value="{{ $settings['processing_days'] ?? 1 }}" min="0" name="processing_days">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">International</label>
                                        <input type="number" class="form-control form-control-sm" value="{{ $settings['international_delivery_days'] ?? 14 }}" min="1" name="international_delivery_days">
                                    </div>
                                </div>
                            </div>

                            <div class="shipping-card mt-3">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-calendar-check me-1"></i>Delivery Windows</h6>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Saturday Delivery</label>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label" style="font-size: 12px;">Sunday Delivery</label>
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Same Day (before 12 PM)</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="delivery-preview mb-3">
                                <h6 class="mb-2">Delivery Timeline</h6>
                                <div class="preview-timeline">
                                    <div class="preview-step active">
                                        <div class="preview-step-dot">1</div>
                                        <div class="preview-step-label">Order</div>
                                    </div>
                                    <div class="preview-step active">
                                        <div class="preview-step-dot">2</div>
                                        <div class="preview-step-label">Process</div>
                                    </div>
                                    <div class="preview-step active">
                                        <div class="preview-step-dot">3</div>
                                        <div class="preview-step-label">Ship</div>
                                    </div>
                                    <div class="preview-step">
                                        <div class="preview-step-dot">4</div>
                                        <div class="preview-step-label">Out</div>
                                    </div>
                                    <div class="preview-step">
                                        <div class="preview-step-dot">5</div>
                                        <div class="preview-step-label">Delivered</div>
                                    </div>
                                </div>
                            </div>

                            <div class="shipping-card">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-bell me-1"></i>Notifications</h6>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Shipment Email</label>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Delivery Email</label>
                                </div>
                                <div class="form-check form-switch form-check-sm mb-2">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label" style="font-size: 12px;">SMS Notifications</label>
                                </div>
                                <div class="form-check form-switch form-check-sm">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label" style="font-size: 12px;">Include Tracking #</label>
                                </div>
                            </div>

                            <div class="shipping-card mt-3">
                                <h6 class="mb-2 fw-bold"><i class="bi bi-box-seam me-1"></i>Package</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Default Box</label>
                                        <select class="form-select form-select-sm">
                                            <option>Small</option>
                                            <option selected>Medium</option>
                                            <option>Large</option>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label mb-1" style="font-size: 11px;">Max Items/Box</label>
                                        <input type="number" class="form-control form-control-sm" value="5" min="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
function calculateRate() {
    const orderTotal = parseFloat(document.getElementById('calcOrderTotal').value) || 0;
    const weight = parseFloat(document.getElementById('calcWeight').value) || 0;
    const method = document.getElementById('calcMethod').value;
    
    let baseRate = {{ floatval($settings['flat_rate_price'] ?? 10) }};
    if (method === 'express') {
        baseRate = {{ floatval($settings['express_rate_price'] ?? 25) }};
    }
    
    const freeThreshold = {{ floatval($settings['free_shipping_threshold'] ?? 100) }};
    const weightSurcharge = {{ floatval($settings['weight_surcharge'] ?? 0) }};
    
    let totalRate = baseRate;
    let breakdown = '';
    
    if (orderTotal >= freeThreshold && freeThreshold > 0) {
        totalRate = 0;
        breakdown = 'Free shipping applied';
    } else {
        if (weight > 1) {
            const weightCost = (weight - 1) * weightSurcharge;
            totalRate += weightCost;
            breakdown = 'Base $' + baseRate.toFixed(2) + ' + Weight $' + weightCost.toFixed(2);
        } else {
            breakdown = 'Base rate: $' + baseRate;
        }
    }
    
    document.getElementById('rateDisplay').textContent = '$' + totalRate.toFixed(2);
    document.getElementById('rateBreakdown').textContent = breakdown;
}

function addZone() {
    document.getElementById('zoneId').value = '';
    document.getElementById('zoneForm').reset();
    document.getElementById('zoneForm').action = '{{ route("admin.settings.shipping.zone.store") }}';
    document.getElementById('zoneModalLabel').textContent = 'Add Zone';
    new bootstrap.Modal(document.getElementById('zoneModal')).show();
}

function editZone(id, name, regions, rate, days, active) {
    document.getElementById('zoneId').value = id;
    document.getElementById('zoneName').value = name;
    document.getElementById('zoneRate').value = rate;
    document.getElementById('zoneDays').value = days;
    document.getElementById('zoneActive').checked = active === 1;
    
    try {
        const regionArray = JSON.parse(regions);
        document.getElementById('zoneRegions').value = regionArray.join(', ');
    } catch(e) {
        document.getElementById('zoneRegions').value = regions;
    }
    
    document.getElementById('zoneForm').action = '/admin/settings/shipping/zones/' + id;
    document.getElementById('zoneMethod').value = 'PUT';
    document.getElementById('zoneModalLabel').textContent = 'Edit Zone';
    new bootstrap.Modal(document.getElementById('zoneModal')).show();
}

function addRule() {
    document.getElementById('ruleForm').reset();
    new bootstrap.Modal(document.getElementById('ruleModal')).show();
}

function saveRule() {
    const form = document.getElementById('ruleFormData');
    const formData = new FormData(form);
    
    fetch('{{ route("admin.settings.shipping.rule.store") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('ruleModal')).hide();
            location.reload();
        }
    })
    .catch(err => console.error(err));
}

function testRates() {
    document.querySelector('.shipping-tabs button[data-bs-target="#rates"]').click();
}

function resetToDefaults() {
    if (confirm('Reset all shipping settings?')) {
        window.location.href = '{{ route("admin.settings.shipping") }}?reset=1';
    }
}
</script>

<!-- Zone Modal -->
<div class="modal fade" id="zoneModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="zoneModalLabel">Add Zone</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="zoneForm" action="{{ route('admin.settings.shipping.zone.store') }}" onsubmit="document.getElementById('zoneRegionsArray').value = JSON.stringify(document.getElementById('zoneRegions').value.split(',').map(r => r.trim()).filter(r => r));">
                @csrf
                <input type="hidden" name="_method" value="POST" id="zoneMethod">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Zone Name</label>
                        <input type="text" name="name" id="zoneName" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Regions (comma)</label>
                        <input type="text" id="zoneRegions" class="form-control form-control-sm" placeholder="US, CA, UK" required>
                        <input type="hidden" name="regions" id="zoneRegionsArray" value="[]">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Rate ($)</label>
                        <input type="number" name="rate" id="zoneRate" class="form-control form-control-sm" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Est. Days</label>
                        <input type="number" name="estimated_days" id="zoneDays" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="zoneActive" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-shipping-primary btn-sm">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rule Modal -->
<div class="modal fade" id="ruleModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Add Rule</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="ruleFormData">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Rule Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Condition</label>
                        <select name="condition_type" class="form-select form-select-sm" required>
                            <option value="order_total">Order Total</option>
                            <option value="weight">Weight</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Operator</label>
                        <select name="operator" class="form-select form-select-sm" required>
                            <option value="greater_than">Greater Than</option>
                            <option value="less_than">Less Than</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Value</label>
                        <input type="number" name="condition_value" class="form-control form-control-sm" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Action</label>
                        <select name="action_type" class="form-select form-select-sm" required>
                            <option value="free_shipping">Free Shipping</option>
                            <option value="fixed_rate">Fixed Rate</option>
                            <option value="percentage_discount">Discount %</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Action Value</label>
                        <input type="number" name="action_value" class="form-control form-control-sm" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-shipping-primary btn-sm" onclick="saveRule()">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection