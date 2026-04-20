@extends('admin.layout')
@section('title', 'Email Settings')

@section('content')
@php
    $presets = [
        'gmail' => ['label' => 'Gmail / Google Workspace', 'host' => 'smtp.gmail.com', 'port' => '587', 'encryption' => 'tls'],
        'outlook' => ['label' => 'Outlook / Microsoft 365', 'host' => 'smtp.office365.com', 'port' => '587', 'encryption' => 'tls'],
        'sendgrid' => ['label' => 'SendGrid', 'host' => 'smtp.sendgrid.net', 'port' => '587', 'encryption' => 'tls'],
        'mailgun' => ['label' => 'Mailgun', 'host' => 'smtp.mailgun.org', 'port' => '587', 'encryption' => 'tls'],
    ];

    $notificationRows = [
        ['key' => 'email_order_confirmation', 'label' => 'Order Confirmation', 'desc' => 'Sent when a customer places an order.'],
        ['key' => 'email_order_shipped', 'label' => 'Order Shipped', 'desc' => 'Sent when fulfilment marks the order shipped.'],
        ['key' => 'email_order_delivered', 'label' => 'Order Delivered', 'desc' => 'Sent after delivery is completed.'],
        ['key' => 'email_newsletter_welcome', 'label' => 'Newsletter Welcome', 'desc' => 'Sent to new newsletter subscribers.'],
        ['key' => 'email_admin_new_order', 'label' => 'Admin New Order Alert', 'desc' => 'Notifies the admin about a fresh order.'],
        ['key' => 'email_admin_low_stock', 'label' => 'Admin Low Stock Alert', 'desc' => 'Warns when inventory gets low.'],
        ['key' => 'email_customer_register', 'label' => 'Customer Registration Email', 'desc' => 'Sent after a new account is created.'],
        ['key' => 'email_contact_form_notify', 'label' => 'Contact Form Notifications', 'desc' => 'Alerts admins about new contact messages.'],
        ['key' => 'email_stock_alerts', 'label' => 'Low Stock Alerts', 'desc' => 'Keeps product stock monitoring active.'],
    ];

    $encryptionValue = $settings['smtp_encryption'] ?? 'tls';
    $digestEnabled = ($settings['email_digest_enabled'] ?? '0') === '1';
@endphp

<div class="email-settings-shell">
    <div class="email-hero">
        <div>
            <span class="eyebrow">Settings Studio</span>
            <h3>Email Settings</h3>
            <p>Configure sender identity, SMTP delivery, and notification rules in one responsive panel.</p>
        </div>
        <div class="email-hero-actions">
            <a href="{{ route('admin.settings') }}" class="btn btn-ghost">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
            <button type="button" class="btn btn-ghost" id="applyPresetBtn">
                <i class="bi bi-lightning-charge me-2"></i>Apply Preset
            </button>
        </div>
    </div>

    <div class="row g-4 mt-0">
        <div class="col-xl-4 order-xl-2">
            <div class="sticky-xl-top email-summary-card">
                <div class="summary-head">
                    <span>Current Status</span>
                    <span class="badge badge-soft" id="emailStatusBadge">Ready</span>
                </div>
                <div class="summary-stack">
                    <div>
                        <small>Sender</small>
                        <strong id="summarySender">{{ $settings['email_from_name'] ?? 'Luxe Essence' }}</strong>
                    </div>
                    <div>
                        <small>Reply-To</small>
                        <strong id="summaryReply">{{ $settings['email_reply_to'] ?? $settings['email_from_address'] ?? '' }}</strong>
                    </div>
                    <div>
                        <small>SMTP</small>
                        <strong id="summarySmtp">{{ $settings['smtp_host'] ?? 'Not set' }}</strong>
                    </div>
                    <div>
                        <small>Digest</small>
                        <strong id="summaryDigest">{{ $digestEnabled ? 'Enabled' : 'Disabled' }}</strong>
                    </div>
                </div>

                <div class="email-checklist">
                    <div class="check-item {{ !empty($settings['email_from_address']) ? 'ok' : '' }}">From address</div>
                    <div class="check-item {{ !empty($settings['smtp_host']) ? 'ok' : '' }}">SMTP host</div>
                    <div class="check-item {{ !empty($settings['smtp_username']) ? 'ok' : '' }}">SMTP username</div>
                    <div class="check-item {{ !empty($settings['smtp_password']) ? 'ok' : '' }}">SMTP password</div>
                </div>

                <div class="alert alert-light border mb-0">
                    <strong>Tip:</strong> use a preset, save, then run a real test email from your mail provider dashboard.
                </div>
            </div>
        </div>

        <div class="col-xl-8 order-xl-1">
            <form action="{{ route('admin.settings.update') }}" method="POST" id="emailSettingsForm" class="email-panel" enctype="multipart/form-data">
                @csrf

                <div class="panel-block">
                    <div class="panel-title">
                        <h5>Sender Identity</h5>
                        <span>Branding and reply settings</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">From Name</label>
                            <input type="text" name="email_from_name" class="form-control" value="{{ $settings['email_from_name'] ?? 'Luxe Essence' }}" placeholder="Your store name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">From Email</label>
                            <input type="email" name="email_from_address" class="form-control" value="{{ $settings['email_from_address'] ?? '' }}" placeholder="no-reply@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reply-To Email</label>
                            <input type="email" name="email_reply_to" class="form-control" value="{{ $settings['email_reply_to'] ?? '' }}" placeholder="support@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Logo</label>
                            <input type="text" name="email_logo" class="form-control" value="{{ $settings['email_logo'] ?? '' }}" placeholder="https://... or /storage/...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Signature</label>
                            <textarea name="email_signature" class="form-control" rows="4" placeholder="Thanks,\nYour Team">{{ $settings['email_signature'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="panel-block">
                    <div class="panel-title d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <h5>SMTP Connection</h5>
                            <span>Delivery settings and host configuration</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-soft" id="toggleSmtpPassword">
                            <i class="bi bi-eye me-1"></i>Show password
                        </button>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="preset-grid">
                                @foreach($presets as $key => $preset)
                                    <button type="button" class="preset-card" data-preset="{{ $key }}" data-host="{{ $preset['host'] }}" data-port="{{ $preset['port'] }}" data-encryption="{{ $preset['encryption'] }}">
                                        <strong>{{ $preset['label'] }}</strong>
                                        <span>{{ $preset['host'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" name="smtp_host" id="smtpHostInput" class="form-control" value="{{ $settings['smtp_host'] ?? '' }}" placeholder="smtp.example.com">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">SMTP Port</label>
                            <input type="number" name="smtp_port" id="smtpPortInput" class="form-control" value="{{ $settings['smtp_port'] ?? '587' }}" min="1" max="65535">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Encryption</label>
                            <select name="smtp_encryption" id="smtpEncryptionInput" class="form-select">
                                <option value="none" @selected($encryptionValue === 'none')>None</option>
                                <option value="tls" @selected($encryptionValue === 'tls')>TLS</option>
                                <option value="ssl" @selected($encryptionValue === 'ssl')>SSL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" name="smtp_username" class="form-control" value="{{ $settings['smtp_username'] ?? '' }}" placeholder="mail user or API username">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" name="smtp_password" id="smtpPasswordInput" class="form-control" value="{{ $settings['smtp_password'] ?? '' }}" placeholder="password or app password">
                        </div>
                    </div>
                </div>

                <div class="panel-block">
                    <div class="panel-title">
                        <h5>Notification Toggles</h5>
                        <span>Choose which events should send mail</span>
                    </div>
                    <div class="row g-3">
                        @foreach($notificationRows as $row)
                            <div class="col-md-6">
                                <label class="toggle-card">
                                    <input class="form-check-input" type="checkbox" name="{{ $row['key'] }}" value="1" @checked(($settings[$row['key']] ?? '0') === '1')>
                                    <div>
                                        <strong>{{ $row['label'] }}</strong>
                                        <span>{{ $row['desc'] }}</span>
                                    </div>
                                </label>
                            </div>
                        @endforeach

                        <div class="col-md-6">
                            <div class="digest-card">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <strong>Daily Digest</strong>
                                    <input class="form-check-input" type="checkbox" name="email_digest_enabled" value="1" @checked($digestEnabled)>
                                </div>
                                <p class="mb-2">Bundle key updates into one scheduled summary.</p>
                                <input type="time" class="form-control" name="email_digest_time" value="{{ $settings['email_digest_time'] ?? '08:00' }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-actions">
                    <button type="submit" class="btn btn-primary" id="saveEmailBtn">
                        <span class="spinner-border spinner-border-sm d-none me-2"></span>
                        <i class="bi bi-check2-circle me-1"></i>Save Settings
                    </button>
                    <button type="button" class="btn btn-soft" id="fillDefaultsBtn"><i class="bi bi-magic me-1"></i>Reset SMTP Fields</button>
                    <button type="button" class="btn btn-soft" id="testEmailBtn"><i class="bi bi-send me-1"></i>Test Preview</button>
                    <span class="text-muted small" id="emailStatus">Ready</span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('emailSettingsForm');
    const btn = document.getElementById('saveEmailBtn');
    const status = document.getElementById('emailStatus');
    const badge = document.getElementById('emailStatusBadge');
    const testBtn = document.getElementById('testEmailBtn');
    const fillDefaultsBtn = document.getElementById('fillDefaultsBtn');
    const togglePasswordBtn = document.getElementById('toggleSmtpPassword');
    const applyPresetBtn = document.getElementById('applyPresetBtn');
    const passwordInput = document.getElementById('smtpPasswordInput');
    const smtpHostInput = document.getElementById('smtpHostInput');
    const smtpPortInput = document.getElementById('smtpPortInput');
    const smtpEncryptionInput = document.getElementById('smtpEncryptionInput');
    const summarySender = document.getElementById('summarySender');
    const summaryReply = document.getElementById('summaryReply');
    const summarySmtp = document.getElementById('summarySmtp');
    const summaryDigest = document.getElementById('summaryDigest');
    const presetCards = document.querySelectorAll('[data-preset]');
    let passwordVisible = false;

    function updateSummary() {
        summarySender.textContent = form.querySelector('[name="email_from_name"]')?.value || 'Luxe Essence';
        summaryReply.textContent = form.querySelector('[name="email_reply_to"]')?.value || form.querySelector('[name="email_from_address"]')?.value || '';
        summarySmtp.textContent = smtpHostInput.value || 'Not set';
        summaryDigest.textContent = form.querySelector('[name="email_digest_enabled"]')?.checked ? 'Enabled' : 'Disabled';
    }

    function setStatus(text, tone) {
        if (status) status.textContent = text;
        if (badge) {
            badge.textContent = text;
            badge.className = 'badge badge-soft badge-' + (tone || 'neutral');
        }
    }

    function applyPreset(preset) {
        smtpHostInput.value = preset.dataset.host || '';
        smtpPortInput.value = preset.dataset.port || '587';
        smtpEncryptionInput.value = preset.dataset.encryption || 'tls';
        updateSummary();
        setStatus('Preset applied', 'info');
        showToast('info', preset.querySelector('strong')?.textContent + ' applied');
    }

    presetCards.forEach(function (card) {
        card.addEventListener('click', function () {
            applyPreset(card);
        });
    });

    applyPresetBtn?.addEventListener('click', function () {
        applyPreset(document.querySelector('[data-preset="gmail"]'));
    });

    form?.addEventListener('input', updateSummary);
    form?.addEventListener('change', updateSummary);

    togglePasswordBtn?.addEventListener('click', function () {
        passwordVisible = !passwordVisible;
        passwordInput.type = passwordVisible ? 'text' : 'password';
        this.innerHTML = passwordVisible ? '<i class="bi bi-eye-slash me-1"></i>Hide password' : '<i class="bi bi-eye me-1"></i>Show password';
    });

    fillDefaultsBtn?.addEventListener('click', function () {
        smtpHostInput.value = 'smtp.gmail.com';
        smtpPortInput.value = '587';
        smtpEncryptionInput.value = 'tls';
        updateSummary();
        showToast('success', 'SMTP fields reset to safe defaults');
    });

    form?.addEventListener('submit', async function (e) {
        e.preventDefault();
        btn.disabled = true;
        btn.querySelector('.spinner-border')?.classList.remove('d-none');
        setStatus('Saving...', 'warning');

        try {
            await apiFetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            showToast('success', 'Email settings saved');
            setStatus('Saved', 'success');
            updateSummary();
        } catch (err) {
            showToast('danger', err.message || 'Failed to save');
            setStatus('Failed', 'danger');
        } finally {
            btn.disabled = false;
            btn.querySelector('.spinner-border')?.classList.add('d-none');
        }
    });

    testBtn?.addEventListener('click', function () {
        updateSummary();
        showToast('info', 'Preview ready: ' + (form.querySelector('[name="email_from_address"]')?.value || 'sender not set'));
        setStatus('Preview generated', 'info');
    });

    updateSummary();
});
</script>
@endpush

@push('styles')
<style>
.email-settings-shell {
    display: grid;
    gap: 22px;
}

.email-hero {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: flex-end;
    padding: 24px;
    border-radius: 24px;
    background: linear-gradient(135deg, #111827, #312e81 55%, #7c3aed);
    color: #fff;
    box-shadow: 0 18px 40px rgba(17, 24, 39, .18);
}

.email-hero h3,
.email-hero p { margin: 0; }

.email-hero h3 { font-weight: 800; font-size: 1.8rem; }
.email-hero p { color: rgba(255,255,255,.8); max-width: 60ch; margin-top: 8px; }

.eyebrow {
    display: inline-block;
    font-size: .74rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: rgba(255,255,255,.7);
    margin-bottom: 10px;
}

.email-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.btn-ghost,
.btn-soft {
    background: rgba(255,255,255,.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 14px;
}

.btn-soft {
    color: #334155;
    background: #fff;
    border-color: #dbe4ee;
}

.email-summary-card,
.email-panel {
    border-radius: 24px;
    background: #fff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 14px 30px rgba(15, 23, 42, .06);
}

.email-summary-card {
    padding: 20px;
}

.summary-head,
.panel-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.summary-head { margin-bottom: 16px; }

.summary-head span:first-child,
.panel-title span { color: #64748b; font-size: .88rem; }

.summary-stack {
    display: grid;
    gap: 14px;
    margin-bottom: 16px;
}

.summary-stack small,
.digest-card p,
.toggle-card span,
.preset-card span { color: #64748b; }

.summary-stack strong { display: block; font-size: 1rem; color: #0f172a; }

.email-checklist {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}

.check-item {
    border-radius: 14px;
    padding: 10px 12px;
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
    font-size: .9rem;
}

.check-item.ok {
    background: #ecfdf5;
    color: #166534;
    border-color: #bbf7d0;
}

.panel-block {
    padding: 22px;
    border-radius: 24px;
    background: #fff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 24px rgba(15, 23, 42, .05);
    margin-bottom: 18px;
}

.panel-title { margin-bottom: 18px; }

.preset-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.preset-card {
    text-align: left;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 16px;
    padding: 14px;
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
}

.preset-card:hover {
    transform: translateY(-1px);
    border-color: #c7d2fe;
    box-shadow: 0 12px 20px rgba(79, 70, 229, .08);
}

.preset-card strong,
.toggle-card strong {
    display: block;
    color: #0f172a;
    margin-bottom: 4px;
}

.toggle-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    background: #fff;
    height: 100%;
}

.toggle-card input { margin-top: 4px; }

.digest-card {
    padding: 18px;
    border-radius: 18px;
    border: 1px dashed #cbd5e1;
    background: linear-gradient(180deg, #f8fafc, #fff);
}

.panel-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
}

.form-label { color: #334155; font-weight: 700; }

.form-control,
.form-select {
    border-radius: 14px;
    border-color: #dbe4ee;
}

.form-control:focus,
.form-select:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 0.2rem rgba(139,92,246,.12);
}

.badge-soft {
    border-radius: 999px;
    padding: 8px 12px;
    font-weight: 700;
}

.badge-neutral { background: #e2e8f0; color: #334155; }
.badge-info { background: #dbeafe; color: #1d4ed8; }
.badge-success { background: #dcfce7; color: #166534; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-danger { background: #fee2e2; color: #b91c1c; }

@media (max-width: 992px) {
    .email-hero {
        align-items: flex-start;
        flex-direction: column;
    }

    .preset-grid,
    .email-checklist {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .panel-block,
    .email-summary-card,
    .email-hero { border-radius: 18px; }

    .panel-actions .btn,
    .email-hero-actions .btn {
        width: 100%;
    }
}
</style>
@endpush
