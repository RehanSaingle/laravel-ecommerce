@extends('admin.layout')

@section('title', 'Social Settings')

@section('content')
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h3><i class="bi bi-share me-2"></i>Social Settings</h3>
        <a href="{{ route('admin.settings') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Settings Hub
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST" id="socialSettingsForm">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-facebook me-2 text-primary"></i>Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-instagram me-2 text-danger"></i>Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-twitter-x me-2"></i>X / Twitter URL</label>
                    <input type="url" name="x_url" class="form-control" value="{{ $settings['x_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-pinterest me-2 text-danger"></i>Pinterest URL</label>
                    <input type="url" name="pinterest_url" class="form-control" value="{{ $settings['pinterest_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-youtube me-2 text-danger"></i>YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" value="{{ $settings['youtube_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-linkedin me-2 text-primary"></i>LinkedIn URL</label>
                    <input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-music-note-beamed me-2"></i>TikTok URL</label>
                    <input type="url" name="tiktok_url" class="form-control" value="{{ $settings['tiktok_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-telegram me-2 text-info"></i>Telegram URL</label>
                    <input type="url" name="telegram_url" class="form-control" value="{{ $settings['telegram_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-snapchat me-2 text-warning"></i>Snapchat URL</label>
                    <input type="url" name="snapchat_url" class="form-control" value="{{ $settings['snapchat_url'] }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-whatsapp me-2 text-success"></i>WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number'] }}" maxlength="20">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Facebook Page ID</label>
                    <input type="text" name="social_facebook_page_id" class="form-control" value="{{ $settings['social_facebook_page_id'] ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Instagram Handle</label>
                    <input type="text" name="social_instagram_handle" class="form-control" value="{{ $settings['social_instagram_handle'] ?? '' }}" placeholder="@brand">
                </div>
                <div class="col-md-4">
                    <label class="form-label">YouTube Channel ID</label>
                    <input type="text" name="social_youtube_channel" class="form-control" value="{{ $settings['social_youtube_channel'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Facebook App ID</label>
                    <input type="text" name="social_facebook_app_id" class="form-control" value="{{ $settings['social_facebook_app_id'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Meta Pixel ID</label>
                    <input type="text" name="social_meta_pixel_id" class="form-control" value="{{ $settings['social_meta_pixel_id'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">TikTok Pixel ID</label>
                    <input type="text" name="social_tiktok_pixel_id" class="form-control" value="{{ $settings['social_tiktok_pixel_id'] ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Google Business Profile URL</label>
                    <input type="url" name="social_google_business_url" class="form-control" value="{{ $settings['social_google_business_url'] ?? '' }}">
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary" id="saveSocialBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2"></span>
                    <i class="bi bi-check2-circle me-1"></i>Save Social Settings
                </button>
                <button type="button" class="btn btn-outline" id="validateSocialBtn"><i class="bi bi-link-45deg me-1"></i>Validate URLs</button>
                <span class="text-muted small" id="socialStatus">Ready</span>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('socialSettingsForm');
    const btn = document.getElementById('saveSocialBtn');
    const status = document.getElementById('socialStatus');
    const validateBtn = document.getElementById('validateSocialBtn');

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
            showToast('success', 'Social settings saved');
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
        const urlInputs = form.querySelectorAll('input[type="url"]');
        for (const input of urlInputs) {
            if (input.value && !/^https?:\/\//i.test(input.value)) {
                showToast('danger', 'URL must start with http:// or https:// : ' + input.name);
                input.focus();
                return;
            }
        }
        showToast('success', 'All social URLs look valid');
    });
});
</script>
@endpush
