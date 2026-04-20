@extends('admin.layout')

@section('title', 'Settings')

@section('content')
<div class="table-card settings-hub mb-4">
    <div class="card-header">
        <h3><i class="bi bi-sliders2 me-2"></i>Settings Hub</h3>
    </div>
    <div class="card-body p-4">
        <div class="settings-hub-intro mb-4">
            <h5 class="mb-2">All configuration modules in one place</h5>
            <p class="text-muted mb-0">Open any section below to manage existing settings without changing feature behavior.</p>
        </div>

        <div class="settings-grid row g-3">
            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings') }}">
                    <div class="tile-icon overview"><i class="bi bi-grid-1x2"></i></div>
                    <div class="tile-content">
                        <h6>Overview</h6>
                        <p>Settings dashboard and quick status</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.general') }}">
                    <div class="tile-icon general"><i class="bi bi-gear"></i></div>
                    <div class="tile-content">
                        <h6>General</h6>
                        <p>Brand, logo, identity, and basics</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.seo') }}">
                    <div class="tile-icon seo"><i class="bi bi-search"></i></div>
                    <div class="tile-content">
                        <h6>SEO</h6>
                        <p>Meta settings, visibility, and indexing</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.email') }}">
                    <div class="tile-icon email"><i class="bi bi-envelope"></i></div>
                    <div class="tile-content">
                        <h6>Email</h6>
                        <p>Templates, sender info, and delivery</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.payment') }}">
                    <div class="tile-icon payment"><i class="bi bi-credit-card"></i></div>
                    <div class="tile-content">
                        <h6>Payment</h6>
                        <p>Payment methods and transaction settings</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.shipping') }}">
                    <div class="tile-icon shipping"><i class="bi bi-truck"></i></div>
                    <div class="tile-content">
                        <h6>Shipping</h6>
                        <p>Rates, zones, delivery, and logistics</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.social') }}">
                    <div class="tile-icon social"><i class="bi bi-share"></i></div>
                    <div class="tile-content">
                        <h6>Social</h6>
                        <p>Social links and external channels</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.theme') }}">
                    <div class="tile-icon theme"><i class="bi bi-palette"></i></div>
                    <div class="tile-content">
                        <h6>Theme</h6>
                        <p>Colors, typography, layout, and style</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.settings.contact-messages') }}">
                    <div class="tile-icon contact"><i class="bi bi-envelope-paper"></i></div>
                    <div class="tile-content">
                        <h6>Contact Messages</h6>
                        <p>Review and manage frontend contact submissions</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.security.settings') }}">
                    <div class="tile-icon security"><i class="bi bi-shield-lock"></i></div>
                    <div class="tile-content">
                        <h6>Security</h6>
                        <p>Audit, backups, policy, and health</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.cms.pages') }}">
                    <div class="tile-icon cms"><i class="bi bi-file-earmark-text"></i></div>
                    <div class="tile-content">
                        <h6>Pages</h6>
                        <p>Manage static/dynamic content pages</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.cms.blog') }}">
                    <div class="tile-icon blog"><i class="bi bi-journal-text"></i></div>
                    <div class="tile-content">
                        <h6>Blog Posts</h6>
                        <p>Publish articles and editorial stories</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.cms.media') }}">
                    <div class="tile-icon media"><i class="bi bi-images"></i></div>
                    <div class="tile-content">
                        <h6>Media Library</h6>
                        <p>Upload and manage website assets</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.sections.index') }}">
                    <div class="tile-icon builder"><i class="bi bi-layout-wtf"></i></div>
                    <div class="tile-content">
                        <h6>Homepage Builder</h6>
                        <p>Reorder and configure dynamic sections</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a class="settings-tile" href="{{ route('admin.hero-slider') }}">
                    <div class="tile-icon hero"><i class="bi bi-stars"></i></div>
                    <div class="tile-content">
                        <h6>Hero Slider (NEW)</h6>
                        <p>Control hero slides and live homepage visuals</p>
                    </div>
                    <i class="bi bi-chevron-right tile-arrow"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.settings-hub .card-body {
    background: linear-gradient(160deg, #f8fafc 0%, #eef2ff 58%, #f1f5f9 100%);
}

.settings-hub-intro h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
}

.settings-grid {
    margin: 0;
}

.settings-tile {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #ffffff;
    border: 1px solid #dbeafe;
    border-radius: 14px;
    padding: 14px;
    min-height: 96px;
    text-decoration: none;
    transition: all 0.22s ease;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
}

.settings-tile:hover {
    transform: translateY(-3px);
    border-color: #818cf8;
    box-shadow: 0 14px 28px rgba(79, 70, 229, 0.16);
}

.tile-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    flex-shrink: 0;
    font-size: 1.05rem;
}

.tile-icon.overview { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.tile-icon.general { background: linear-gradient(135deg, #2563eb, #38bdf8); }
.tile-icon.seo { background: linear-gradient(135deg, #059669, #34d399); }
.tile-icon.email { background: linear-gradient(135deg, #0ea5e9, #22d3ee); }
.tile-icon.payment { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
.tile-icon.shipping { background: linear-gradient(135deg, #ec4899, #f472b6); }
.tile-icon.social { background: linear-gradient(135deg, #6366f1, #22d3ee); }
.tile-icon.theme { background: linear-gradient(135deg, #a855f7, #ec4899); }
.tile-icon.security { background: linear-gradient(135deg, #0f172a, #334155); }
.tile-icon.contact { background: linear-gradient(135deg, #0ea5e9, #22c55e); }
.tile-icon.cms { background: linear-gradient(135deg, #0ea5e9, #3b82f6); }
.tile-icon.blog { background: linear-gradient(135deg, #14b8a6, #22c55e); }
.tile-icon.media { background: linear-gradient(135deg, #8b5cf6, #a855f7); }
.tile-icon.builder { background: linear-gradient(135deg, #f59e0b, #fb7185); }
.tile-icon.hero { background: linear-gradient(135deg, #ec4899, #f97316); }

.tile-content {
    flex: 1;
    min-width: 0;
}

.tile-content h6 {
    margin: 0;
    color: #0f172a;
    font-weight: 700;
    font-size: 0.95rem;
}

.tile-content p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 0.78rem;
    line-height: 1.32;
}

.tile-arrow {
    color: #64748b;
    font-size: 0.95rem;
}

@media (max-width: 768px) {
    .settings-tile {
        min-height: 88px;
        padding: 12px;
    }

    .tile-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
    }
}
</style>
@endpush
