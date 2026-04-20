@extends('admin.layout')
@section('title', 'Security Settings')

@section('content')
<div class="security-studio">
    <div class="security-hero table-card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="mb-1"><i class="bi bi-shield-lock me-2"></i>Security Control Center</h3>
                <p class="text-muted mb-0">Harden access, protect sessions, and tune threat controls with responsive live configuration.</p>
            </div>
            <div class="hero-stats d-flex flex-wrap gap-2">
                <span class="security-chip"><i class="bi bi-person-lock me-1"></i> Access</span>
                <span class="security-chip"><i class="bi bi-fingerprint me-1"></i> Session</span>
                <span class="security-chip"><i class="bi bi-broadcast-pin me-1"></i> Monitoring</span>
                <span class="security-chip"><i class="bi bi-shield-exclamation me-1"></i> Threat Defense</span>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.security.settings-update') }}" method="POST" id="securitySettingsForm" class="security-grid" data-ajax-form>
        @csrf

        <div class="table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-key me-2"></i>Authentication Rules</h5>
                <span class="small text-muted">Login limits and lockout</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Max Login Attempts</label>
                        <input type="number" min="1" max="20" name="max_login_attempts" class="form-control" value="{{ old('max_login_attempts', $settings['max_login_attempts']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lockout Duration (minutes)</label>
                        <input type="number" min="1" max="1440" name="lockout_duration" class="form-control" value="{{ old('lockout_duration', $settings['lockout_duration']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password Expiry (days)</label>
                        <input type="number" min="1" max="365" name="password_expiry_days" class="form-control" value="{{ old('password_expiry_days', $settings['password_expiry_days']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Require 2FA</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="require_2fa" value="1" {{ old('require_2fa', $settings['require_2fa']) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label">Enforce two-factor authentication globally</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Session Hardening</h5>
                <span class="small text-muted">Timeout and session safety</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Session Timeout (minutes)</label>
                        <input type="number" min="5" max="1440" name="session_timeout" class="form-control" value="{{ old('session_timeout', $settings['session_timeout']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Idle Session Warning (minutes)</label>
                        <input type="number" min="1" max="240" name="session_warning_minutes" class="form-control" value="{{ old('session_warning_minutes', \App\Models\WebsiteSetting::get('session_warning_minutes', 10)) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Concurrent Session Limit</label>
                        <input type="number" min="1" max="10" name="concurrent_session_limit" class="form-control" value="{{ old('concurrent_session_limit', \App\Models\WebsiteSetting::get('concurrent_session_limit', 3)) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Device Verification</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="enforce_device_verification" value="1" {{ old('enforce_device_verification', \App\Models\WebsiteSetting::get('enforce_device_verification', '0')) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label">Require verification on new devices</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-bell me-2"></i>Monitoring & Alerts</h5>
                <span class="small text-muted">Realtime security signals</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="security-toggle-box">
                            <div>
                                <strong>Failed Login Alerts</strong>
                                <p class="mb-0 text-muted small">Notify admin on repeated failed attempts</p>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="alert_on_failed_logins" value="1" {{ old('alert_on_failed_logins', \App\Models\WebsiteSetting::get('alert_on_failed_logins', '1')) == '1' ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="security-toggle-box">
                            <div>
                                <strong>Password Change Alerts</strong>
                                <p class="mb-0 text-muted small">Notify when account password is updated</p>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="alert_on_password_change" value="1" {{ old('alert_on_password_change', \App\Models\WebsiteSetting::get('alert_on_password_change', '1')) == '1' ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="security-toggle-box">
                            <div>
                                <strong>Strong Password Policy</strong>
                                <p class="mb-0 text-muted small">Enforce complex passwords across accounts</p>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="enforce_strong_passwords" value="1" {{ old('enforce_strong_passwords', \App\Models\WebsiteSetting::get('enforce_strong_passwords', '1')) == '1' ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-shield-exclamation me-2"></i>Threat Controls & Retention</h5>
                <span class="small text-muted">Blocking and data lifecycle</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">IP Block Threshold (failed attempts)</label>
                        <input type="number" min="3" max="50" name="ip_block_threshold" class="form-control" value="{{ old('ip_block_threshold', \App\Models\WebsiteSetting::get('ip_block_threshold', 10)) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Block Duration (minutes)</label>
                        <input type="number" min="5" max="4320" name="ip_block_duration" class="form-control" value="{{ old('ip_block_duration', \App\Models\WebsiteSetting::get('ip_block_duration', 60)) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Backup Retention (days)</label>
                        <input type="number" min="1" max="3650" name="backup_retention_days" class="form-control" value="{{ old('backup_retention_days', $settings['backup_retention_days']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Audit Log Retention (days)</label>
                        <input type="number" min="1" max="3650" name="audit_log_retention_days" class="form-control" value="{{ old('audit_log_retention_days', $settings['audit_log_retention_days']) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="security-save-bar table-card">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="small text-muted" id="securityFormStatus">Ready to save security configuration.</div>
                <button type="submit" class="btn btn-primary" id="securitySubmitBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2"></span>
                    <i class="bi bi-check2-circle me-1"></i>Save Security Settings
                </button>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
.security-hero .card-body {
    background: radial-gradient(circle at top right, rgba(79,70,229,0.12), transparent 40%), linear-gradient(180deg, #fff, #f8fafc);
}

.security-chip {
    padding: 7px 12px;
    border: 1px solid #dbeafe;
    border-radius: 999px;
    font-size: .78rem;
    background: #ffffff;
    color: #334155;
}

.security-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(320px, 1fr));
    gap: 14px;
}

.security-grid .table-card {
    height: 100%;
}

.security-toggle-box {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 88px;
    background: #fff;
}

.security-save-bar {
    grid-column: 1 / -1;
    position: sticky;
    bottom: 12px;
    z-index: 4;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
}

@media (max-width: 1200px) {
    .security-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .security-studio .card-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 6px;
    }

    .security-toggle-box {
        align-items: flex-start;
        flex-direction: column;
    }

    .security-save-bar .card-body {
        flex-direction: column;
        align-items: stretch !important;
    }

    #securitySubmitBtn {
        width: 100%;
    }
}
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('securitySettingsForm');
    const submitBtn = document.getElementById('securitySubmitBtn');
    const statusEl = document.getElementById('securityFormStatus');
    if (!form) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    function setStatus(msg) {
        if (statusEl) statusEl.textContent = msg;
    }

    form.addEventListener('input', function () {
        setStatus('Unsaved changes detected. Save to apply globally.');
    });

    form.addEventListener('change', function () {
        setStatus('Unsaved changes detected. Save to apply globally.');
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.querySelector('.spinner-border')?.classList.remove('d-none');
        setStatus('Saving security settings...');

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Update failed');
            }

            if (typeof showToast === 'function') {
                showToast('success', data.message || 'Security settings updated');
            }
            setStatus('Saved successfully. Security policy is now active.');
        } catch (err) {
            if (typeof showToast === 'function') {
                showToast('danger', err.message || 'Update failed');
            }
            setStatus('Save failed. Please review values and retry.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.querySelector('.spinner-border')?.classList.add('d-none');
        }
    });
});
</script>
@endsection
