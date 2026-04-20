@extends('admin.layout')

@section('title', 'Payment Settings')

@section('content')
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3><i class="bi bi-credit-card me-2"></i>Payment Settings</h3>
        <a href="{{ route('admin.settings') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Settings Hub
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST" id="paymentSettingsForm">
            @csrf

            <h6 class="mb-3">Payment Methods</h6>
            <div class="row g-3 mb-3">
                @php
                    $methods = [
                        'payment_method_cod' => 'Cash on Delivery',
                        'payment_method_bank' => 'Bank Transfer',
                        'payment_method_stripe' => 'Stripe',
                        'payment_method_paypal' => 'PayPal',
                        'payment_method_easypaisa' => 'Easypaisa',
                        'payment_method_jazzcash' => 'JazzCash',
                    ];
                @endphp

                @foreach($methods as $key => $label)
                    <div class="col-md-4">
                        <div class="form-check form-switch p-3 border rounded h-100">
                            <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked(($settings[$key] ?? '0') == '1')>
                            <label class="form-check-label ms-2">{{ $label }}</label>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Payment Currency</label>
                    <input type="text" name="payment_currency" class="form-control" value="{{ $settings['payment_currency'] ?? 'USD' }}" maxlength="10">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mode</label>
                    <select name="payment_test_mode" class="form-select">
                        <option value="0" @selected(($settings['payment_test_mode'] ?? '0') === '0')>Live</option>
                        <option value="1" @selected(($settings['payment_test_mode'] ?? '0') === '1')>Test</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">COD Message</label>
                    <input type="text" name="payment_cod_message" class="form-control" value="{{ $settings['payment_cod_message'] ?? '' }}" maxlength="200">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Min Order Amount</label>
                    <input type="number" step="0.01" min="0" name="payment_min_order_amount" class="form-control" value="{{ $settings['payment_min_order_amount'] ?? '0' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max COD Amount</label>
                    <input type="number" step="0.01" min="0" name="payment_max_cod_amount" class="form-control" value="{{ $settings['payment_max_cod_amount'] ?? '0' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Auto Capture</label>
                    <select name="payment_auto_capture" class="form-select">
                        <option value="1" @selected(($settings['payment_auto_capture'] ?? '1') === '1')>Enabled</option>
                        <option value="0" @selected(($settings['payment_auto_capture'] ?? '1') === '0')>Manual</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Require Billing Phone</label>
                    <select name="payment_require_billing_phone" class="form-select">
                        <option value="1" @selected(($settings['payment_require_billing_phone'] ?? '1') === '1')>Required</option>
                        <option value="0" @selected(($settings['payment_require_billing_phone'] ?? '1') === '0')>Optional</option>
                    </select>
                </div>
            </div>

            <hr class="my-3">

            <h6 class="mb-3">Bank Transfer Details</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ $settings['bank_name'] }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account Name</label>
                    <input type="text" name="bank_account_name" class="form-control" value="{{ $settings['bank_account_name'] }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account Number</label>
                    <input type="text" name="bank_account_number" class="form-control" value="{{ $settings['bank_account_number'] }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Payment Instructions</label>
                    <textarea name="payment_instructions" class="form-control" rows="4">{{ $settings['payment_instructions'] }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Refund Policy Notes</label>
                    <textarea name="payment_refund_policy" class="form-control" rows="3">{{ $settings['payment_refund_policy'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary" id="savePaymentBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2"></span>
                    <i class="bi bi-check2-circle me-1"></i>Save Payment Settings
                </button>
                <button type="button" class="btn btn-outline" id="validatePaymentBtn"><i class="bi bi-shield-check me-1"></i>Validate Rules</button>
                <span class="text-muted small" id="paymentStatus">Ready</span>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('paymentSettingsForm');
    const btn = document.getElementById('savePaymentBtn');
    const status = document.getElementById('paymentStatus');
    const validateBtn = document.getElementById('validatePaymentBtn');

    form?.addEventListener('submit', async function (e) {
        e.preventDefault();
        btn.disabled = true;
        btn.querySelector('.spinner-border')?.classList.remove('d-none');
        if (status) status.textContent = 'Saving...';

        try {
            await apiFetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            showToast('success', 'Payment settings saved');
            if (status) status.textContent = 'Saved';
        } catch (err) {
            showToast('danger', err.message || 'Failed to save');
            if (status) status.textContent = 'Failed';
        } finally {
            btn.disabled = false;
            btn.querySelector('.spinner-border')?.classList.add('d-none');
        }
    });

    validateBtn?.addEventListener('click', function () {
        const min = parseFloat(form.querySelector('[name="payment_min_order_amount"]')?.value || '0');
        const maxCod = parseFloat(form.querySelector('[name="payment_max_cod_amount"]')?.value || '0');
        if (maxCod > 0 && maxCod < min) {
            showToast('danger', 'Max COD amount cannot be less than minimum order amount');
            return;
        }
        showToast('success', 'Payment rules look valid');
    });
});
</script>
@endpush
