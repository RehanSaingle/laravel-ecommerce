@extends('admin.layout')

@section('title', 'General Settings')

@section('content')
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3><i class="bi bi-gear me-2"></i>General Settings</h3>
        <a href="{{ route('admin.settings') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Settings Hub
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" id="generalSettingsForm">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] }}" required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Site Tagline</label>
                    <input type="text" name="site_tagline" class="form-control" value="{{ $settings['site_tagline'] }}" maxlength="160">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company Legal Name</label>
                    <input type="text" name="company_legal_name" class="form-control" value="{{ $settings['company_legal_name'] ?? '' }}" maxlength="150">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company Registration #</label>
                    <input type="text" name="company_registration_no" class="form-control" value="{{ $settings['company_registration_no'] ?? '' }}" maxlength="80">
                </div>
                <div class="col-12">
                    <label class="form-label">Site Description</label>
                    <textarea name="site_description" class="form-control" rows="3" maxlength="500">{{ $settings['site_description'] }}</textarea>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label class="form-label">Country</label>
                    <select name="site_country" class="form-select">
                        @foreach(['US' => 'United States', 'PK' => 'Pakistan', 'AE' => 'United Arab Emirates', 'GB' => 'United Kingdom', 'SA' => 'Saudi Arabia', 'IN' => 'India'] as $code => $label)
                            <option value="{{ $code }}" @selected(($settings['site_country'] ?? 'US') === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Language</label>
                    <select name="site_language" class="form-select">
                        <option value="en" @selected(($settings['site_language'] ?? 'en') === 'en')>English</option>
                        <option value="ur" @selected(($settings['site_language'] ?? 'en') === 'ur')>Urdu</option>
                        <option value="ar" @selected(($settings['site_language'] ?? 'en') === 'ar')>Arabic</option>
                        <option value="tr" @selected(($settings['site_language'] ?? 'en') === 'tr')>Turkish</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Timezone</label>
                    <select name="site_timezone" class="form-select">
                        @foreach(['UTC','Asia/Karachi','Asia/Dubai','Asia/Riyadh','Europe/London','America/New_York'] as $tz)
                            <option value="{{ $tz }}" @selected(($settings['site_timezone'] ?? 'UTC') === $tz)>{{ $tz }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date Format</label>
                    <select name="date_format" class="form-select">
                        @foreach(['Y-m-d','d-m-Y','m/d/Y','d M Y'] as $df)
                            <option value="{{ $df }}" @selected(($settings['date_format'] ?? 'Y-m-d') === $df)>{{ $df }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Currency</label>
                    <div class="input-group">
                        <select name="general_currency" class="form-select" id="generalCurrencySelect">
                            @foreach(['USD','PKR','AED','GBP','SAR','INR'] as $currency)
                                <option value="{{ $currency }}" @selected(($settings['general_currency'] ?? 'USD') === $currency)>{{ $currency }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="general_currency_symbol" class="form-control" id="generalCurrencySymbol" value="{{ $settings['general_currency_symbol'] ?? '$' }}" maxlength="10" placeholder="$">
                    </div>
                    <small class="text-muted">Symbol updates automatically for common currencies.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Support Email</label>
                    <input type="email" name="support_email" class="form-control" value="{{ $settings['support_email'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Support Phone</label>
                    <input type="text" name="support_phone" class="form-control" value="{{ $settings['support_phone'] ?? '' }}" maxlength="40">
                </div>
                <div class="col-12">
                    <label class="form-label">Support Hours</label>
                    <input type="text" name="support_hours" class="form-control" value="{{ $settings['support_hours'] ?? '' }}" maxlength="120" placeholder="Mon-Sat, 9AM - 7PM">
                </div>
            </div>

            <hr class="my-4">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Website Logo (Upload)</label>
                    <input type="file" name="logo_file" class="form-control" accept="image/*">
                    <small class="text-muted">Recommended: 320x96</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Or Logo URL</label>
                    <input type="text" name="logo" class="form-control" value="{{ $settings['logo'] }}" placeholder="https://example.com/logo.png or settings/logo.png">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Favicon Upload</label>
                    <input type="file" name="favicon_file" class="form-control" accept="image/*">
                    <small class="text-muted">Recommended: 32x32 or 64x64</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Or Favicon URL</label>
                    <input type="text" name="favicon" class="form-control" value="{{ $settings['favicon'] }}" placeholder="https://example.com/favicon.ico or settings/favicon.ico">
                </div>
                @if(!empty($settings['logo']))
                <div class="col-12">
                    <div class="preview-box p-4 d-inline-block me-3 mb-2">
                        <small class="d-block text-muted mb-2">Logo Preview</small>
                        @if(str_starts_with($settings['logo'], 'http'))
                            <img src="{{ $settings['logo'] }}" alt="Current Logo" style="max-height:120px; width:auto; max-width:320px; object-fit:contain;">
                        @else
                            <img src="{{ asset($settings['logo']) }}" alt="Current Logo" style="max-height:120px; width:auto; max-width:320px; object-fit:contain;">
                        @endif
                    </div>
                    @if(!empty($settings['favicon']))
                        <div class="p-3 border rounded d-inline-block bg-light mb-2">
                            <small class="d-block text-muted mb-2">Favicon Preview</small>
                            @if(str_starts_with($settings['favicon'], 'http'))
                                <img src="{{ $settings['favicon'] }}" alt="Current Favicon" style="max-height:32px;">
                            @else
                                <img src="{{ asset($settings['favicon']) }}" alt="Current Favicon" style="max-height:32px;">
                            @endif
                        </div>
                    @endif
                </div>
                @endif
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary" id="saveGeneralBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2"></span>
                    <i class="bi bi-check2-circle me-1"></i>Save General Settings
                </button>
                <button type="button" class="btn btn-outline" id="exportGeneralJson"><i class="bi bi-download me-1"></i>Export JSON</button>
                <label class="btn btn-outline mb-0" for="importGeneralJson"><i class="bi bi-upload me-1"></i>Import JSON</label>
                <input id="importGeneralJson" type="file" accept="application/json" class="d-none">
                <button type="button" class="btn btn-outline" id="resetGeneralBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                <span class="text-muted small" id="generalStatus">Ready</span>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('generalSettingsForm');
    const btn = document.getElementById('saveGeneralBtn');
    const status = document.getElementById('generalStatus');
    const exportBtn = document.getElementById('exportGeneralJson');
    const importInput = document.getElementById('importGeneralJson');
    const resetBtn = document.getElementById('resetGeneralBtn');
    const currencySelect = document.getElementById('generalCurrencySelect');
    const currencySymbol = document.getElementById('generalCurrencySymbol');
    const initialState = new FormData(form);
    const currencyMap = {
        USD: '$',
        PKR: 'Rs',
        EUR: '€',
        GBP: '£',
        AED: 'د.إ',
        SAR: 'ر.س',
        INR: '₹',
    };

    function formToObject(fd) {
        const obj = {};
        for (const [k, v] of fd.entries()) {
            if (k === '_token' || k === 'logo_file') continue;
            obj[k] = v;
        }
        return obj;
    }

    function applyDirtyStatus() {
        const changed = JSON.stringify(formToObject(new FormData(form))) !== JSON.stringify(formToObject(initialState));
        if (status) status.textContent = changed ? 'Unsaved changes' : 'Ready';
    }

    form?.addEventListener('input', applyDirtyStatus);
    form?.addEventListener('change', applyDirtyStatus);

    currencySelect?.addEventListener('change', function () {
        const nextSymbol = currencyMap[this.value];
        if (nextSymbol) {
            currencySymbol.value = nextSymbol;
            applyDirtyStatus();
        }
    });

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
            showToast('success', 'General settings saved');
            if (status) status.textContent = 'Saved';
            for (const key of initialState.keys()) initialState.delete(key);
            for (const [k, v] of new FormData(form).entries()) initialState.append(k, v);
        } catch (err) {
            showToast('danger', err.message || 'Failed to save');
            if (status) status.textContent = 'Failed';
        } finally {
            btn.disabled = false;
            btn.querySelector('.spinner-border')?.classList.add('d-none');
        }
    });

    exportBtn?.addEventListener('click', function () {
        const blob = new Blob([JSON.stringify(formToObject(new FormData(form)), null, 2)], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'general-settings.json';
        a.click();
        URL.revokeObjectURL(a.href);
    });

    importInput?.addEventListener('change', async function () {
        const file = this.files?.[0];
        if (!file) return;
        try {
            const text = await file.text();
            const data = JSON.parse(text);
            Object.entries(data).forEach(([key, value]) => {
                const input = form.querySelector(`[name="${key}"]`);
                if (!input) return;
                input.value = value;
            });
            applyDirtyStatus();
            showToast('success', 'Settings imported into form');
        } catch {
            showToast('danger', 'Invalid JSON file');
        }
    });

    resetBtn?.addEventListener('click', function () {
        form.reset();
        applyDirtyStatus();
    });
});
</script>
@endpush

@push('styles')
<style>
.table-card {
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
}

.table-card .card-header {
    background: linear-gradient(180deg, #ffffff, #f8fafc);
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
}

.table-card .card-header h3 {
    color: #0f172a;
    font-weight: 800;
}

.form-label {
    color: #334155;
    font-weight: 700;
}

.form-control,
.form-select {
    border-radius: 12px;
    border-color: #dbe4ee;
}

.form-control:focus,
.form-select:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 0.2rem rgba(139,92,246,.12);
}

.btn-outline {
    border-color: #c7d2fe;
    color: #4338ca;
    background: #fff;
}

.btn-outline:hover {
    background: #eef2ff;
    color: #3730a3;
}

.btn-primary {
    background: linear-gradient(135deg, #4f46e5, #8b5cf6);
    border: none;
    box-shadow: 0 10px 20px rgba(79,70,229,.2);
}

.preview-box {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
}

@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }

    .card-header .btn-outline {
        width: 100%;
    }

    .table-card .card-body {
        padding: 16px !important;
    }

    .table-card .row.g-3 > [class*='col-'] {
        width: 100%;
    }

    .table-card .btn,
    .table-card .btn-outline,
    .table-card .btn-primary,
    .table-card label.btn {
        width: 100%;
    }

    .table-card .d-flex.flex-wrap.gap-2.align-items-center {
        flex-direction: column;
        align-items: stretch !important;
    }
}
</style>
@endpush
