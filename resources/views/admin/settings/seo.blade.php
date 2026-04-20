@extends('admin.layout')

@section('title', 'SEO Settings')

@section('content')
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3><i class="bi bi-search me-2"></i>SEO Settings</h3>
        <a href="{{ route('admin.settings') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Settings Hub
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST" id="seoSettingsForm">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ $settings['meta_title'] }}" maxlength="120">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Canonical URL</label>
                    <input type="url" name="seo_canonical_url" class="form-control" value="{{ $settings['seo_canonical_url'] ?? '' }}" placeholder="https://example.com">
                </div>
                <div class="col-12">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="3" maxlength="300">{{ $settings['meta_description'] }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control" value="{{ $settings['meta_keywords'] }}" placeholder="perfume, luxury fragrance, oud">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Google Analytics / GA4 ID</label>
                    <input type="text" name="google_analytics" class="form-control" value="{{ $settings['google_analytics'] }}" placeholder="G-XXXXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Robots Directive</label>
                    <select name="seo_robots" class="form-select">
                        @foreach(['index,follow','noindex,follow','index,nofollow','noindex,nofollow'] as $robots)
                            <option value="{{ $robots }}" @selected(($settings['seo_robots'] ?? 'index,follow') === $robots)>{{ $robots }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Google Verification</label>
                    <input type="text" name="seo_google_verification" class="form-control" value="{{ $settings['seo_google_verification'] ?? '' }}" placeholder="verification token">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bing Verification</label>
                    <input type="text" name="seo_bing_verification" class="form-control" value="{{ $settings['seo_bing_verification'] ?? '' }}" placeholder="verification token">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Open Graph Image URL</label>
                    <input type="url" name="seo_home_og_image" class="form-control" value="{{ $settings['seo_home_og_image'] ?? '' }}" placeholder="https://example.com/og.jpg">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Enable Open Graph</label>
                    <select name="seo_og_enabled" class="form-select">
                        <option value="1" @selected(($settings['seo_og_enabled'] ?? '1') === '1')>Enabled</option>
                        <option value="0" @selected(($settings['seo_og_enabled'] ?? '1') === '0')>Disabled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Enable Twitter Card</label>
                    <select name="seo_twitter_card_enabled" class="form-select">
                        <option value="1" @selected(($settings['seo_twitter_card_enabled'] ?? '1') === '1')>Enabled</option>
                        <option value="0" @selected(($settings['seo_twitter_card_enabled'] ?? '1') === '0')>Disabled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sitemap</label>
                    <select name="seo_sitemap_enabled" class="form-select">
                        <option value="1" @selected(($settings['seo_sitemap_enabled'] ?? '1') === '1')>Enabled</option>
                        <option value="0" @selected(($settings['seo_sitemap_enabled'] ?? '1') === '0')>Disabled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sitemap Frequency</label>
                    <select name="seo_sitemap_frequency" class="form-select">
                        @foreach(['always','hourly','daily','weekly','monthly'] as $freq)
                            <option value="{{ $freq }}" @selected(($settings['seo_sitemap_frequency'] ?? 'daily') === $freq)>{{ ucfirst($freq) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Breadcrumb Structured Data</label>
                    <select name="seo_breadcrumb_enabled" class="form-select">
                        <option value="1" @selected(($settings['seo_breadcrumb_enabled'] ?? '1') === '1')>Enabled</option>
                        <option value="0" @selected(($settings['seo_breadcrumb_enabled'] ?? '1') === '0')>Disabled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Index Pagination Pages</label>
                    <select name="seo_index_pagination" class="form-select">
                        <option value="1" @selected(($settings['seo_index_pagination'] ?? '0') === '1')>Yes</option>
                        <option value="0" @selected(($settings['seo_index_pagination'] ?? '0') === '0')>No</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Schema JSON (optional)</label>
                    <textarea name="seo_schema_markup" class="form-control" rows="6" placeholder='{"@@context":"https://schema.org"}'>{{ $settings['seo_schema_markup'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary" id="saveSeoBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2"></span>
                    <i class="bi bi-check2-circle me-1"></i>Save SEO Settings
                </button>
                <button type="button" class="btn btn-outline" id="previewSeoBtn"><i class="bi bi-eye me-1"></i>Preview Snippet</button>
                <span class="text-muted small" id="seoStatus">Ready</span>
            </div>
        </form>
        <div class="border rounded p-3 mt-3 bg-light" id="seoPreviewBox" style="display:none;">
            <div class="small text-success" id="seoPreviewUrl">https://example.com</div>
            <div class="fw-semibold" id="seoPreviewTitle"></div>
            <div class="small text-muted" id="seoPreviewDesc"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('seoSettingsForm');
    const btn = document.getElementById('saveSeoBtn');
    const status = document.getElementById('seoStatus');
    const previewBtn = document.getElementById('previewSeoBtn');
    const previewBox = document.getElementById('seoPreviewBox');
    const previewUrl = document.getElementById('seoPreviewUrl');
    const previewTitle = document.getElementById('seoPreviewTitle');
    const previewDesc = document.getElementById('seoPreviewDesc');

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
            showToast('success', 'SEO settings saved');
            if (status) status.textContent = 'Saved';
        } catch (err) {
            showToast('danger', err.message || 'Failed to save');
            if (status) status.textContent = 'Failed';
        } finally {
            btn.disabled = false;
            btn.querySelector('.spinner-border')?.classList.add('d-none');
        }
    });

    previewBtn?.addEventListener('click', function () {
        const fd = new FormData(form);
        previewUrl.textContent = fd.get('seo_canonical_url') || 'https://example.com';
        previewTitle.textContent = (fd.get('meta_title') || 'Homepage').toString().slice(0, 60);
        previewDesc.textContent = (fd.get('meta_description') || '').toString().slice(0, 160);
        previewBox.style.display = 'block';
    });
});
</script>
@endpush
