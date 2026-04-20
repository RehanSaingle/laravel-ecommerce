@extends('admin.layout')
@section('title', 'Theme Settings')

@section('content')
@php
    $themeDefaults = [
        'primary_color' => '#FF9900',
        'secondary_color' => '#8B0000',
        'accent_color' => '#E8A4B8',
        'background_color' => '#FFFFFF',
        'surface_color' => '#FDF5E6',
        'text_color' => '#000000',
        'muted_text_color' => '#555555',
        'header_style' => 'default',
        'footer_style' => 'default',
        'button_style' => 'rounded',
        'layout_mode' => 'wide',
        'content_width' => '1320',
        'section_spacing' => '80',
        'font_family' => 'montserrat',
        'heading_font' => 'cinzel',
        'font_scale' => '100',
        'border_radius' => '12px',
        'card_radius' => '12px',
        'shadow_level' => '2',
        'animation_level' => 'normal',
    ];

    $themeSettings = array_merge($themeDefaults, $settings ?? []);
@endphp

<div class="theme-settings-page">
    <div class="theme-settings-header table-card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="mb-1">Theme Studio</h3>
                <p class="text-muted mb-0">Control colors, typography, spacing, layout, and component style with live preview.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline" id="resetThemeDefaults">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Defaults
                </button>
                <button type="button" class="btn btn-outline" id="copyThemeJson">
                    <i class="bi bi-clipboard me-1"></i> Copy JSON
                </button>
                <button type="button" class="btn btn-outline" id="togglePreviewMode">
                    <i class="bi bi-columns-gap me-1"></i> Split Preview
                </button>
            </div>
        </div>
    </div>

    <form id="themeSettingsForm" action="{{ route('admin.settings.theme-update') }}" method="POST" class="theme-settings-grid">
        @csrf

        <div class="table-card theme-control-panel">
            <div class="card-body p-0">
                <div class="theme-panel-header">
                    <div class="theme-tabs" role="tablist" aria-label="Theme setting categories">
                        <button type="button" class="theme-tab active" data-theme-tab="colors">Colors</button>
                        <button type="button" class="theme-tab" data-theme-tab="typography">Typography</button>
                        <button type="button" class="theme-tab" data-theme-tab="layout">Layout</button>
                        <button type="button" class="theme-tab" data-theme-tab="components">Components</button>
                    </div>
                </div>

                <div class="theme-tab-panels">
                    <section class="theme-tab-panel active" data-theme-panel="colors">
                        <h5 class="panel-title">Color System</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Primary</label>
                                <div class="color-field">
                                    <input type="color" name="primary_color" class="form-control form-control-color theme-input" data-sync-target="primary_color_hex" value="{{ $themeSettings['primary_color'] }}">
                                    <input type="text" id="primary_color_hex" class="form-control theme-input" value="{{ $themeSettings['primary_color'] }}" data-color-text="primary_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Secondary</label>
                                <div class="color-field">
                                    <input type="color" name="secondary_color" class="form-control form-control-color theme-input" data-sync-target="secondary_color_hex" value="{{ $themeSettings['secondary_color'] }}">
                                    <input type="text" id="secondary_color_hex" class="form-control theme-input" value="{{ $themeSettings['secondary_color'] }}" data-color-text="secondary_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Accent</label>
                                <div class="color-field">
                                    <input type="color" name="accent_color" class="form-control form-control-color theme-input" data-sync-target="accent_color_hex" value="{{ $themeSettings['accent_color'] }}">
                                    <input type="text" id="accent_color_hex" class="form-control theme-input" value="{{ $themeSettings['accent_color'] }}" data-color-text="accent_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Background</label>
                                <div class="color-field">
                                    <input type="color" name="background_color" class="form-control form-control-color theme-input" data-sync-target="background_color_hex" value="{{ $themeSettings['background_color'] }}">
                                    <input type="text" id="background_color_hex" class="form-control theme-input" value="{{ $themeSettings['background_color'] }}" data-color-text="background_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Surface</label>
                                <div class="color-field">
                                    <input type="color" name="surface_color" class="form-control form-control-color theme-input" data-sync-target="surface_color_hex" value="{{ $themeSettings['surface_color'] }}">
                                    <input type="text" id="surface_color_hex" class="form-control theme-input" value="{{ $themeSettings['surface_color'] }}" data-color-text="surface_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Text</label>
                                <div class="color-field">
                                    <input type="color" name="text_color" class="form-control form-control-color theme-input" data-sync-target="text_color_hex" value="{{ $themeSettings['text_color'] }}">
                                    <input type="text" id="text_color_hex" class="form-control theme-input" value="{{ $themeSettings['text_color'] }}" data-color-text="text_color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Muted Text</label>
                                <div class="color-field">
                                    <input type="color" name="muted_text_color" class="form-control form-control-color theme-input" data-sync-target="muted_text_color_hex" value="{{ $themeSettings['muted_text_color'] }}">
                                    <input type="text" id="muted_text_color_hex" class="form-control theme-input" value="{{ $themeSettings['muted_text_color'] }}" data-color-text="muted_text_color">
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="theme-tab-panel" data-theme-panel="typography">
                        <h5 class="panel-title">Typography</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Body Font</label>
                                <select name="font_family" class="form-select theme-input">
                                    <option value="montserrat" @selected($themeSettings['font_family'] === 'montserrat')>Montserrat</option>
                                    <option value="poppins" @selected($themeSettings['font_family'] === 'poppins')>Poppins</option>
                                    <option value="playfair" @selected($themeSettings['font_family'] === 'playfair')>Playfair Display</option>
                                    <option value="lora" @selected($themeSettings['font_family'] === 'lora')>Lora</option>
                                    <option value="system" @selected($themeSettings['font_family'] === 'system')>System Sans</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Heading Font</label>
                                <select name="heading_font" class="form-select theme-input">
                                    <option value="cinzel" @selected($themeSettings['heading_font'] === 'cinzel')>Cinzel</option>
                                    <option value="playfair" @selected($themeSettings['heading_font'] === 'playfair')>Playfair Display</option>
                                    <option value="montserrat" @selected($themeSettings['heading_font'] === 'montserrat')>Montserrat</option>
                                    <option value="poppins" @selected($themeSettings['heading_font'] === 'poppins')>Poppins</option>
                                    <option value="system" @selected($themeSettings['heading_font'] === 'system')>System Sans</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Global Font Scale</span>
                                    <span class="slider-value" data-slider-value="font_scale">{{ (int) $themeSettings['font_scale'] }}%</span>
                                </label>
                                <input type="range" name="font_scale" class="form-range theme-input" min="85" max="120" step="1" value="{{ (int) $themeSettings['font_scale'] }}" data-slider="font_scale">
                            </div>
                        </div>
                    </section>

                    <section class="theme-tab-panel" data-theme-panel="layout">
                        <h5 class="panel-title">Layout & Spacing</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Layout Mode</label>
                                <select name="layout_mode" class="form-select theme-input">
                                    <option value="wide" @selected($themeSettings['layout_mode'] === 'wide')>Wide</option>
                                    <option value="boxed" @selected($themeSettings['layout_mode'] === 'boxed')>Boxed</option>
                                    <option value="compact" @selected($themeSettings['layout_mode'] === 'compact')>Compact</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Content Width</span>
                                    <span class="slider-value" data-slider-value="content_width">{{ (int) $themeSettings['content_width'] }}px</span>
                                </label>
                                <input type="range" name="content_width" class="form-range theme-input" min="960" max="1600" step="20" value="{{ (int) $themeSettings['content_width'] }}" data-slider="content_width">
                            </div>
                            <div class="col-12">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Section Spacing</span>
                                    <span class="slider-value" data-slider-value="section_spacing">{{ (int) $themeSettings['section_spacing'] }}px</span>
                                </label>
                                <input type="range" name="section_spacing" class="form-range theme-input" min="40" max="160" step="4" value="{{ (int) $themeSettings['section_spacing'] }}" data-slider="section_spacing">
                            </div>
                        </div>
                    </section>

                    <section class="theme-tab-panel" data-theme-panel="components">
                        <h5 class="panel-title">Component Styling</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Header Style</label>
                                <select name="header_style" class="form-select theme-input">
                                    <option value="default" @selected($themeSettings['header_style'] === 'default')>Default</option>
                                    <option value="transparent" @selected($themeSettings['header_style'] === 'transparent')>Transparent</option>
                                    <option value="minimal" @selected($themeSettings['header_style'] === 'minimal')>Minimal</option>
                                    <option value="compact" @selected($themeSettings['header_style'] === 'compact')>Compact</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Footer Style</label>
                                <select name="footer_style" class="form-select theme-input">
                                    <option value="default" @selected($themeSettings['footer_style'] === 'default')>Default</option>
                                    <option value="compact" @selected($themeSettings['footer_style'] === 'compact')>Compact</option>
                                    <option value="centered" @selected($themeSettings['footer_style'] === 'centered')>Centered</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Button Shape</label>
                                <select name="button_style" class="form-select theme-input">
                                    <option value="rounded" @selected($themeSettings['button_style'] === 'rounded')>Rounded</option>
                                    <option value="square" @selected($themeSettings['button_style'] === 'square')>Square</option>
                                    <option value="pill" @selected($themeSettings['button_style'] === 'pill')>Pill</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Border Radius</label>
                                <input type="text" name="border_radius" class="form-control theme-input" value="{{ $themeSettings['border_radius'] }}" placeholder="12px">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Card Radius</label>
                                <input type="text" name="card_radius" class="form-control theme-input" value="{{ $themeSettings['card_radius'] }}" placeholder="12px">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shadow Depth</label>
                                <select name="shadow_level" class="form-select theme-input">
                                    <option value="0" @selected($themeSettings['shadow_level'] === '0')>None</option>
                                    <option value="1" @selected($themeSettings['shadow_level'] === '1')>Subtle</option>
                                    <option value="2" @selected($themeSettings['shadow_level'] === '2')>Balanced</option>
                                    <option value="3" @selected($themeSettings['shadow_level'] === '3')>Strong</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Motion Intensity</label>
                                <select name="animation_level" class="form-select theme-input">
                                    <option value="reduced" @selected($themeSettings['animation_level'] === 'reduced')>Reduced</option>
                                    <option value="normal" @selected($themeSettings['animation_level'] === 'normal')>Normal</option>
                                    <option value="vivid" @selected($themeSettings['animation_level'] === 'vivid')>Vivid</option>
                                </select>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="theme-panel-footer">
                    <div class="small text-muted" id="themeLiveStatus">Ready. Preview updates instantly as you edit.</div>
                    <button type="submit" class="btn btn-primary" id="saveThemeBtn">
                        <i class="bi bi-check2-circle me-1"></i> Save Theme Settings
                    </button>
                </div>
            </div>
        </div>

        <div class="table-card theme-preview-panel">
            <div class="card-body">
                <div class="preview-toolbar">
                    <h5 class="mb-0">Live Preview</h5>
                    <div class="preview-breakpoints" role="group" aria-label="Preview devices">
                        <button type="button" class="preview-breakpoint active" data-preview-width="desktop"><i class="bi bi-display"></i></button>
                        <button type="button" class="preview-breakpoint" data-preview-width="tablet"><i class="bi bi-tablet"></i></button>
                        <button type="button" class="preview-breakpoint" data-preview-width="mobile"><i class="bi bi-phone"></i></button>
                    </div>
                </div>

                <div class="theme-preview-wrap" id="themePreviewWrap">
                    <div class="theme-preview-frame" id="themePreviewFrame">
                        <div class="preview-header" id="previewHeader">
                            <div class="brand">Luxe Essence</div>
                            <div class="preview-nav">
                                <span>Shop</span>
                                <span>Collections</span>
                                <span>About</span>
                                <span>Contact</span>
                            </div>
                            <button class="preview-cta">Shop Now</button>
                        </div>

                        <section class="preview-hero" id="previewHero">
                            <div class="preview-hero-copy">
                                <p class="eyebrow">Premium Fragrance House</p>
                                <h2>Build a Distinctive Brand Experience</h2>
                                <p class="desc">Fine tune your storefront visuals, typography, and spacing with real-time feedback.</p>
                                <div class="hero-actions">
                                    <button class="preview-cta">Explore Collection</button>
                                    <button class="preview-link">View Catalog</button>
                                </div>
                            </div>
                            <div class="preview-hero-card">
                                <div class="pulse"></div>
                                <h6>Featured Product</h6>
                                <p>Amber Oud Reserve</p>
                                <span class="price">$89.00</span>
                            </div>
                        </section>

                        <section class="preview-grid" id="previewGrid">
                            <article class="preview-card">
                                <h6>Modern Card</h6>
                                <p>Card radius, shadow, and spacing react instantly.</p>
                                <button class="preview-pill">Details</button>
                            </article>
                            <article class="preview-card">
                                <h6>Typography</h6>
                                <p>Body and heading fonts update live.</p>
                                <button class="preview-pill">Preview</button>
                            </article>
                            <article class="preview-card">
                                <h6>Color Harmony</h6>
                                <p>Brand colors propagate across core components.</p>
                                <button class="preview-pill">Apply</button>
                            </article>
                        </section>

                        <footer class="preview-footer" id="previewFooter">
                            <div>Theme Studio Preview</div>
                            <div class="muted">Design + Performance + UX</div>
                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.theme-settings-grid {
    display: grid;
    grid-template-columns: minmax(420px, 1fr) minmax(360px, 1fr);
    gap: 18px;
}

.theme-control-panel .theme-panel-header {
    padding: 14px 16px 0;
    border-bottom: 1px solid var(--border-color);
}

.theme-tabs {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 12px;
}

.theme-tab {
    border: 1px solid var(--border-color);
    background: #fff;
    color: var(--text-secondary);
    border-radius: 999px;
    padding: 8px 14px;
    font-size: 0.83rem;
    font-weight: 600;
    white-space: nowrap;
}

.theme-tab.active {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.theme-tab-panels {
    padding: 16px;
}

.theme-tab-panel {
    display: none;
}

.theme-tab-panel.active {
    display: block;
}

.panel-title {
    margin-bottom: 14px;
    font-size: 0.95rem;
    font-weight: 700;
}

.color-field {
    display: flex;
    gap: 8px;
}

.color-field input[type="color"] {
    width: 52px;
    min-width: 52px;
    height: 44px;
    padding: 4px;
}

.theme-panel-footer {
    border-top: 1px solid var(--border-color);
    padding: 12px 16px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.preview-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.preview-breakpoints {
    display: flex;
    gap: 6px;
}

.preview-breakpoint {
    width: 34px;
    height: 34px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: #fff;
    color: var(--text-secondary);
}

.preview-breakpoint.active {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.theme-preview-wrap {
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 14px;
    background: linear-gradient(160deg, #f8fafc, #eef2ff);
    min-height: 520px;
}

.theme-preview-frame {
    margin: 0 auto;
    width: 100%;
    max-width: 980px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(15, 23, 42, 0.08);
    background: #fff;
    transition: width 0.24s ease;
}

.theme-preview-frame.preview-tablet {
    max-width: 760px;
}

.theme-preview-frame.preview-mobile {
    max-width: 375px;
}

.preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #111827;
    color: #fff;
}

.preview-header .brand {
    font-weight: 800;
    letter-spacing: 0.04em;
}

.preview-nav {
    display: flex;
    gap: 10px;
    font-size: 0.82rem;
    opacity: 0.9;
}

.preview-cta,
.preview-link,
.preview-pill {
    border: none;
    background: #f59e0b;
    color: #111827;
    padding: 8px 12px;
    font-size: 0.78rem;
    font-weight: 700;
    border-radius: 10px;
}

.preview-link {
    background: transparent;
    border: 1px solid rgba(255,255,255,0.55);
    color: #fff;
}

.preview-hero {
    padding: 26px 20px;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 16px;
    align-items: stretch;
}

.preview-hero-copy .eyebrow {
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 0.72rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.preview-hero-copy h2 {
    font-size: 1.6rem;
    margin-bottom: 8px;
}

.preview-hero-copy .desc {
    font-size: 0.9rem;
    margin-bottom: 14px;
    color: #374151;
}

.hero-actions {
    display: flex;
    gap: 8px;
}

.preview-hero-card {
    border: 1px solid rgba(15, 23, 42, 0.08);
    background: rgba(255,255,255,0.75);
    border-radius: 14px;
    padding: 14px;
    position: relative;
}

.preview-hero-card .pulse {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 10px;
    height: 10px;
    border-radius: 999px;
    background: #22c55e;
    box-shadow: 0 0 0 0 rgba(34,197,94,0.5);
    animation: previewPulse 2s infinite;
}

@keyframes previewPulse {
    0% { box-shadow: 0 0 0 0 rgba(34,197,94,0.5); }
    70% { box-shadow: 0 0 0 10px rgba(34,197,94,0); }
    100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
}

.preview-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    padding: 0 20px 20px;
}

.preview-card {
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 12px;
    padding: 12px;
    background: #fff;
}

.preview-card h6 {
    margin-bottom: 6px;
    font-size: 0.88rem;
}

.preview-card p {
    font-size: 0.8rem;
    color: #6b7280;
    min-height: 42px;
}

.preview-footer {
    border-top: 1px solid rgba(15, 23, 42, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 16px;
    font-size: 0.78rem;
    background: #f8fafc;
}

.preview-footer .muted {
    color: #6b7280;
}

.theme-settings-grid.split-preview {
    grid-template-columns: minmax(420px, 1fr) minmax(420px, 1fr);
}

@media (max-width: 1200px) {
    .theme-settings-grid,
    .theme-settings-grid.split-preview {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .preview-hero {
        grid-template-columns: 1fr;
    }

    .preview-grid {
        grid-template-columns: 1fr;
    }

    .theme-preview-wrap {
        min-height: 420px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('themeSettingsForm');
    const liveStatus = document.getElementById('themeLiveStatus');
    const previewFrame = document.getElementById('themePreviewFrame');
    const previewWrap = document.getElementById('themePreviewWrap');
    const saveBtn = document.getElementById('saveThemeBtn');
    const togglePreviewModeBtn = document.getElementById('togglePreviewMode');
    const pageGrid = document.querySelector('.theme-settings-grid');

    const defaults = @json($themeDefaults);
    const colorKeys = [
        'primary_color',
        'secondary_color',
        'accent_color',
        'background_color',
        'surface_color',
        'text_color',
        'muted_text_color'
    ];
    const fields = {
        primary_color: form.querySelector('[name="primary_color"]'),
        secondary_color: form.querySelector('[name="secondary_color"]'),
        accent_color: form.querySelector('[name="accent_color"]'),
        background_color: form.querySelector('[name="background_color"]'),
        surface_color: form.querySelector('[name="surface_color"]'),
        text_color: form.querySelector('[name="text_color"]'),
        muted_text_color: form.querySelector('[name="muted_text_color"]'),
        header_style: form.querySelector('[name="header_style"]'),
        footer_style: form.querySelector('[name="footer_style"]'),
        button_style: form.querySelector('[name="button_style"]'),
        layout_mode: form.querySelector('[name="layout_mode"]'),
        content_width: form.querySelector('[name="content_width"]'),
        section_spacing: form.querySelector('[name="section_spacing"]'),
        font_family: form.querySelector('[name="font_family"]'),
        heading_font: form.querySelector('[name="heading_font"]'),
        font_scale: form.querySelector('[name="font_scale"]'),
        border_radius: form.querySelector('[name="border_radius"]'),
        card_radius: form.querySelector('[name="card_radius"]'),
        shadow_level: form.querySelector('[name="shadow_level"]'),
        animation_level: form.querySelector('[name="animation_level"]')
    };

    const fontMap = {
        montserrat: '"Montserrat", sans-serif',
        poppins: '"Poppins", sans-serif',
        playfair: '"Playfair Display", serif',
        lora: '"Lora", serif',
        cinzel: '"Cinzel", serif',
        system: 'system-ui, -apple-system, "Segoe UI", sans-serif'
    };

    function normalizeHex(value, fallback) {
        const hex = (value || '').trim();
        if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
            return hex.toUpperCase();
        }
        return fallback;
    }

    function getState() {
        return {
            primary_color: normalizeHex(fields.primary_color?.value, defaults.primary_color),
            secondary_color: normalizeHex(fields.secondary_color?.value, defaults.secondary_color),
            accent_color: normalizeHex(fields.accent_color?.value, defaults.accent_color),
            background_color: normalizeHex(fields.background_color?.value, defaults.background_color),
            surface_color: normalizeHex(fields.surface_color?.value, defaults.surface_color),
            text_color: normalizeHex(fields.text_color?.value, defaults.text_color),
            muted_text_color: normalizeHex(fields.muted_text_color?.value, defaults.muted_text_color),
            header_style: fields.header_style?.value || defaults.header_style,
            footer_style: fields.footer_style?.value || defaults.footer_style,
            button_style: fields.button_style?.value || defaults.button_style,
            layout_mode: fields.layout_mode?.value || defaults.layout_mode,
            content_width: parseInt(fields.content_width?.value || defaults.content_width, 10),
            section_spacing: parseInt(fields.section_spacing?.value || defaults.section_spacing, 10),
            font_family: fields.font_family?.value || defaults.font_family,
            heading_font: fields.heading_font?.value || defaults.heading_font,
            font_scale: parseInt(fields.font_scale?.value || defaults.font_scale, 10),
            border_radius: (fields.border_radius?.value || defaults.border_radius).trim(),
            card_radius: (fields.card_radius?.value || defaults.card_radius).trim(),
            shadow_level: fields.shadow_level?.value || defaults.shadow_level,
            animation_level: fields.animation_level?.value || defaults.animation_level
        };
    }

    function boxShadowByLevel(level) {
        if (level === '0') return 'none';
        if (level === '1') return '0 2px 6px rgba(15,23,42,0.08)';
        if (level === '3') return '0 14px 30px rgba(15,23,42,0.18)';
        return '0 8px 20px rgba(15,23,42,0.12)';
    }

    function applyPreview(state) {
        const bodyFont = fontMap[state.font_family] || fontMap.montserrat;
        const headingFont = fontMap[state.heading_font] || fontMap.cinzel;
        const radius = /^\d+(\.\d+)?(px|rem|em|%)$/.test(state.border_radius) ? state.border_radius : defaults.border_radius;
        const cardRadius = /^\d+(\.\d+)?(px|rem|em|%)$/.test(state.card_radius) ? state.card_radius : defaults.card_radius;
        const scale = Math.min(120, Math.max(85, state.font_scale));
        const spacing = Math.min(160, Math.max(40, state.section_spacing));
        const width = Math.min(1600, Math.max(960, state.content_width));

        previewFrame.style.background = state.background_color;
        previewFrame.style.color = state.text_color;
        previewFrame.style.fontFamily = bodyFont;
        previewFrame.style.fontSize = (scale / 100) + 'rem';
        previewFrame.style.boxShadow = boxShadowByLevel(state.shadow_level);
        previewFrame.style.maxWidth = state.layout_mode === 'compact' ? Math.min(width, 1180) + 'px' : width + 'px';

        const header = previewFrame.querySelector('.preview-header');
        const footer = previewFrame.querySelector('.preview-footer');
        const hero = previewFrame.querySelector('.preview-hero');
        const heroCard = previewFrame.querySelector('.preview-hero-card');
        const cards = previewFrame.querySelectorAll('.preview-card');
        const headingNodes = previewFrame.querySelectorAll('h2, h6, .brand');
        const ctas = previewFrame.querySelectorAll('.preview-cta, .preview-pill');
        const links = previewFrame.querySelectorAll('.preview-link');

        if (header) {
            header.style.background = state.header_style === 'transparent'
                ? 'linear-gradient(90deg, transparent, rgba(15,23,42,0.45))'
                : (state.header_style === 'minimal' ? state.surface_color : state.secondary_color);
            header.style.color = state.header_style === 'minimal' ? state.text_color : '#FFFFFF';
            header.style.paddingTop = state.header_style === 'compact' ? '8px' : '12px';
            header.style.paddingBottom = state.header_style === 'compact' ? '8px' : '12px';
            header.style.borderBottom = '1px solid rgba(15,23,42,0.08)';
        }

        if (footer) {
            footer.style.background = state.footer_style === 'compact' ? state.surface_color : state.secondary_color;
            footer.style.color = state.footer_style === 'compact' ? state.text_color : '#FFFFFF';
            footer.style.justifyContent = state.footer_style === 'centered' ? 'center' : 'space-between';
            footer.style.gap = state.footer_style === 'centered' ? '18px' : '0';
            footer.style.paddingTop = state.footer_style === 'compact' ? '8px' : '10px';
            footer.style.paddingBottom = state.footer_style === 'compact' ? '8px' : '10px';
        }

        if (hero) {
            hero.style.paddingTop = Math.max(20, Math.round(spacing * 0.32)) + 'px';
            hero.style.paddingBottom = Math.max(20, Math.round(spacing * 0.32)) + 'px';
            hero.style.background = 'linear-gradient(135deg, ' + state.surface_color + ', ' + state.background_color + ')';
        }

        if (heroCard) {
            heroCard.style.background = state.surface_color;
            heroCard.style.borderRadius = cardRadius;
            heroCard.style.boxShadow = boxShadowByLevel(state.shadow_level);
        }

        cards.forEach((card) => {
            card.style.background = state.surface_color;
            card.style.borderRadius = cardRadius;
            card.style.boxShadow = boxShadowByLevel(state.shadow_level);
        });

        headingNodes.forEach((node) => {
            node.style.fontFamily = headingFont;
            node.style.color = state.text_color;
        });

        previewFrame.querySelectorAll('p, span, .muted').forEach((node) => {
            if (node.classList.contains('price')) {
                node.style.color = state.accent_color;
                return;
            }

            if (node.classList.contains('muted') || node.classList.contains('desc')) {
                node.style.color = state.muted_text_color;
            } else {
                node.style.color = state.text_color;
            }
        });

        ctas.forEach((btn) => {
            btn.style.background = state.primary_color;
            btn.style.color = state.text_color;
            btn.style.borderRadius = state.button_style === 'square' ? '2px' : (state.button_style === 'pill' ? '999px' : radius);
            btn.style.transition = state.animation_level === 'reduced' ? 'none' : (state.animation_level === 'vivid' ? 'all 0.3s ease' : 'all 0.2s ease');
        });

        links.forEach((btn) => {
            btn.style.borderRadius = state.button_style === 'square' ? '2px' : (state.button_style === 'pill' ? '999px' : radius);
            btn.style.borderColor = state.accent_color;
            btn.style.color = state.accent_color;
            btn.style.background = 'transparent';
        });

        const pulse = previewFrame.querySelector('.pulse');
        if (pulse) {
            pulse.style.animationDuration = state.animation_level === 'vivid' ? '1.2s' : (state.animation_level === 'reduced' ? '0s' : '2s');
            pulse.style.background = state.accent_color;
        }

        if (liveStatus) {
            liveStatus.textContent = 'Live preview synced at ' + new Date().toLocaleTimeString();
        }
    }

    function syncColorTextInputs() {
        form.querySelectorAll('[data-sync-target]').forEach((picker) => {
            picker.addEventListener('input', function () {
                const target = document.getElementById(this.dataset.syncTarget);
                if (target) {
                    target.value = this.value.toUpperCase();
                }
                applyPreview(getState());
            });
        });

        form.querySelectorAll('[data-color-text]').forEach((textInput) => {
            textInput.addEventListener('change', function () {
                const fieldName = this.dataset.colorText;
                const picker = form.querySelector('input[type="color"][name="' + fieldName + '"]');
                const normalized = normalizeHex(this.value, defaults[fieldName]);
                this.value = normalized;
                if (picker) {
                    picker.value = normalized;
                }
                applyPreview(getState());
            });
        });
    }

    function validateForm() {
        const errors = [];

        colorKeys.forEach((key) => {
            const input = fields[key];
            if (!input) return;
            const value = (input.value || '').trim();
            if (!/^#[0-9A-Fa-f]{6}$/.test(value)) {
                errors.push(key.replaceAll('_', ' ') + ' must be a valid hex color.');
            }
        });

        ['border_radius', 'card_radius'].forEach((key) => {
            const input = fields[key];
            if (!input) return;
            const value = (input.value || '').trim();
            if (!/^\d+(\.\d+)?(px|rem|em|%)$/.test(value)) {
                errors.push(key.replaceAll('_', ' ') + ' must be like 12px or 0.75rem.');
            }
        });

        const width = parseInt(fields.content_width?.value || defaults.content_width, 10);
        const spacing = parseInt(fields.section_spacing?.value || defaults.section_spacing, 10);
        const scale = parseInt(fields.font_scale?.value || defaults.font_scale, 10);

        if (Number.isNaN(width) || width < 960 || width > 1600) {
            errors.push('Content width must be between 960 and 1600.');
        }
        if (Number.isNaN(spacing) || spacing < 40 || spacing > 160) {
            errors.push('Section spacing must be between 40 and 160.');
        }
        if (Number.isNaN(scale) || scale < 85 || scale > 120) {
            errors.push('Font scale must be between 85 and 120.');
        }

        return errors;
    }

    function bindTabs() {
        const tabs = document.querySelectorAll('.theme-tab');
        const panels = document.querySelectorAll('.theme-tab-panel');

        tabs.forEach((tab) => {
            tab.addEventListener('click', function () {
                const name = this.dataset.themeTab;
                tabs.forEach((t) => t.classList.remove('active'));
                panels.forEach((p) => p.classList.remove('active'));
                this.classList.add('active');
                document.querySelector('.theme-tab-panel[data-theme-panel="' + name + '"]')?.classList.add('active');
            });
        });
    }

    function bindBreakpointControls() {
        const buttons = document.querySelectorAll('.preview-breakpoint');
        buttons.forEach((btn) => {
            btn.addEventListener('click', function () {
                buttons.forEach((b) => b.classList.remove('active'));
                this.classList.add('active');
                previewFrame.classList.remove('preview-tablet', 'preview-mobile');

                const mode = this.dataset.previewWidth;
                if (mode === 'tablet') {
                    previewFrame.classList.add('preview-tablet');
                } else if (mode === 'mobile') {
                    previewFrame.classList.add('preview-mobile');
                }
            });
        });
    }

    function bindRangeOutputs() {
        form.querySelectorAll('[data-slider]').forEach((slider) => {
            slider.addEventListener('input', function () {
                const key = this.dataset.slider;
                const output = document.querySelector('[data-slider-value="' + key + '"]');
                if (!output) {
                    return;
                }

                if (key === 'font_scale') output.textContent = this.value + '%';
                if (key === 'content_width') output.textContent = this.value + 'px';
                if (key === 'section_spacing') output.textContent = this.value + 'px';
            });
        });
    }

    function bindReset() {
        const resetBtn = document.getElementById('resetThemeDefaults');
        resetBtn?.addEventListener('click', function () {
            Object.entries(defaults).forEach(([key, value]) => {
                const input = form.querySelector('[name="' + key + '"]');
                if (!input) return;
                input.value = value;

                if (input.type === 'range') {
                    input.dispatchEvent(new Event('input'));
                }
            });

            form.querySelectorAll('[data-color-text]').forEach((textInput) => {
                const fieldName = textInput.dataset.colorText;
                if (defaults[fieldName]) {
                    textInput.value = defaults[fieldName];
                }
            });

            applyPreview(getState());
            showToast('success', 'Defaults restored in preview. Save to apply permanently.');
        });
    }

    function bindCopyJson() {
        const copyBtn = document.getElementById('copyThemeJson');
        copyBtn?.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(JSON.stringify(getState(), null, 2));
                showToast('success', 'Theme JSON copied to clipboard.');
            } catch (error) {
                showToast('warning', 'Could not copy automatically.');
            }
        });
    }

    function bindSplitPreview() {
        togglePreviewModeBtn?.addEventListener('click', function () {
            pageGrid.classList.toggle('split-preview');
            this.classList.toggle('active');
        });
    }

    function bindLiveInput() {
        form.querySelectorAll('.theme-input').forEach((input) => {
            input.addEventListener('input', function () {
                applyPreview(getState());
            });
            input.addEventListener('change', function () {
                applyPreview(getState());
            });
        });
    }

    function cleanPayload(formData) {
        [
            'primary_color_hex',
            'secondary_color_hex',
            'accent_color_hex',
            'background_color_hex',
            'surface_color_hex',
            'text_color_hex',
            'muted_text_color_hex'
        ].forEach((field) => formData.delete(field));

        return formData;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const validationErrors = validateForm();
        if (validationErrors.length) {
            showToast('danger', validationErrors[0]);
            if (liveStatus) {
                liveStatus.textContent = 'Validation failed. Please correct the highlighted fields.';
            }
            return;
        }

        const original = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        try {
            const formData = cleanPayload(new FormData(form));
            const payload = await apiFetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            showToast('success', payload?.message || 'Theme settings saved.');
            if (liveStatus) {
                liveStatus.textContent = 'Saved successfully at ' + new Date().toLocaleTimeString();
            }
        } catch (error) {
            showToast('danger', error.message || 'Failed to save theme settings.');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerHTML = original;
        }
    });

    bindTabs();
    bindBreakpointControls();
    bindRangeOutputs();
    bindReset();
    bindCopyJson();
    bindSplitPreview();
    bindLiveInput();
    syncColorTextInputs();
    applyPreview(getState());
});
</script>
@endpush
