@extends('admin.layout')

@section('title', 'Hero Slider Management')

@php
use Illuminate\Support\Str;
$availablePages = [
    'home' => 'Homepage',
    'shop' => 'Shop',
    'about' => 'About',
    'contact' => 'Contact',
    'all' => 'All Pages',
];
@endphp

@section('content')
<div class="hero-studio-page">
    <div class="hero-studio-top mb-4">
        <div>
            <h2 class="mb-1">Hero Slider Studio</h2>
            <p class="text-muted mb-0">Design premium slides, reorder visually, and preview instantly before publishing.</p>
        </div>
        <div class="hero-toolbar-actions">
            <button class="btn btn-outline" type="button" onclick="resetAllChanges()"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            <button class="btn btn-outline" type="button" onclick="duplicateCurrentSlide()"><i class="bi bi-files me-1"></i>Duplicate Active</button>
            <button class="btn btn-primary" type="button" onclick="saveAllSlides()" id="saveTopBtn"><i class="bi bi-check-lg me-1"></i>Save All Changes</button>
            <a href="{{ route('index') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-eye me-1"></i>Preview Live Site</a>
        </div>
    </div>

    <div class="hero-studio-grid">
        <div class="hero-left-col">
            <div class="studio-card mb-3">
                <div class="studio-card-head d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-images me-2"></i>Slides</h5>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="text" class="form-control form-control-sm" id="slideSearch" placeholder="Search slide title..." style="width: 220px;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="addNewSlide()"><i class="bi bi-plus-lg me-1"></i>Add Slide</button>
                    </div>
                </div>

                <div class="slides-list" id="slidesList">
                    @foreach($slides as $index => $slide)
                    <div class="slide-item" data-id="{{ $index }}" draggable="true">
                        <div class="slide-header">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <div class="drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></div>
                                <div class="slide-number">{{ $index + 1 }}</div>
                                @if(!empty($slide['image']))
                                    <img src="{{ $slide['image'] }}" alt="" class="slide-thumb rounded" loading="lazy">
                                @else
                                    <div class="slide-thumb-placeholder rounded"><i class="bi bi-image"></i></div>
                                @endif
                                <div class="slide-info-preview">
                                    <strong class="d-block text-truncate" style="max-width:260px;">{{ $slide['title'] ?? 'Untitled Slide' }}</strong>
                                    <small class="text-muted text-truncate d-block" style="max-width:260px;">{{ $slide['subtitle'] ?? 'No subtitle' }}</small>
                                </div>
                                <div class="slide-status ms-auto">
                                    @if(!empty($slide['is_active']))
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input toggle-status" type="checkbox" {{ !empty($slide['is_active']) ? 'checked' : '' }} onchange="toggleSlideStatus({{ $index }})">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleSlideDetails({{ $index }})" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSlide({{ $index }})" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="slide-details" id="slideDetails{{ $index }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Target Page</label>
                                    <select class="form-select" name="slides[{{ $index }}][target_page]">
                                        @foreach($availablePages as $page => $label)
                                            <option value="{{ $page }}" {{ ($slide['target_page'] ?? 'home') == $page ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="slides[{{ $index }}][is_active]" onchange="updateSlideStatus({{ $index }}, this.value)">
                                        <option value="1" {{ !empty($slide['is_active']) ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ empty($slide['is_active']) ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Animation Style</label>
                                    <select class="form-select" name="slides[{{ $index }}][animation]">
                                        <option value="fade" {{ ($slide['animation'] ?? 'fade') === 'fade' ? 'selected' : '' }}>Fade</option>
                                        <option value="zoom" {{ ($slide['animation'] ?? 'fade') === 'zoom' ? 'selected' : '' }}>Zoom</option>
                                        <option value="slide-up" {{ ($slide['animation'] ?? 'fade') === 'slide-up' ? 'selected' : '' }}>Slide Up</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Background Image URL</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control slide-image" name="slides[{{ $index }}][image]" value="{{ $slide['image'] ?? '' }}" placeholder="https://..." id="slideImage{{ $index }}">
                                        <button type="button" class="btn btn-outline-secondary" onclick="uploadSlideImage({{ $index }})"><i class="bi bi-upload"></i></button>
                                    </div>
                                    <small class="text-muted">Recommended: 1920x1080 or larger</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Label / Subtitle</label>
                                    <input type="text" class="form-control" name="slides[{{ $index }}][subtitle]" value="{{ $slide['subtitle'] ?? '' }}" placeholder="New Collection">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" class="form-control" name="slides[{{ $index }}][button_text]" value="{{ $slide['button_text'] ?? '' }}" placeholder="Shop Now">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="slides[{{ $index }}][title]" value="{{ $slide['title'] ?? '' }}" placeholder="Your hero headline">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="slides[{{ $index }}][description]" rows="2" placeholder="Brief description...">{{ $slide['description'] ?? '' }}</textarea>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Button Link</label>
                                    <input type="text" class="form-control" name="slides[{{ $index }}][button_link]" value="{{ $slide['button_link'] ?? '' }}" placeholder="#shop or /products">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Overlay Strength</label>
                                    <select class="form-select" name="slides[{{ $index }}][overlay]">
                                        <option value="light" {{ ($slide['overlay'] ?? 'medium') === 'light' ? 'selected' : '' }}>Light</option>
                                        <option value="medium" {{ ($slide['overlay'] ?? 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="strong" {{ ($slide['overlay'] ?? 'medium') === 'strong' ? 'selected' : '' }}>Strong</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if(count($slides) === 0)
                <div class="text-center py-5" id="emptySlidesState">
                    <i class="bi bi-images display-4 text-muted"></i>
                    <p class="text-muted mt-3 mb-3">No slides yet. Add your first premium slide.</p>
                    <button type="button" class="btn btn-primary" onclick="addNewSlide()"><i class="bi bi-plus-lg me-1"></i>Add Slide</button>
                </div>
                @endif
            </div>

            <div class="studio-card">
                <div class="studio-card-head"><h5 class="mb-0"><i class="bi bi-gear me-2"></i>Global Slider Settings</h5></div>
                <div class="studio-card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Autoplay</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="autoplay" name="autoplay" {{ ($settings['autoplay'] ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="autoplay">Enabled</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Delay (ms)</label>
                            <input type="number" class="form-control" name="delay" value="{{ $settings['delay'] ?? 6000 }}" min="1000" max="20000" step="500">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Height</label>
                            <select class="form-select" name="height">
                                <option value="60vh" {{ ($settings['height'] ?? '90vh') == '60vh' ? 'selected' : '' }}>60vh</option>
                                <option value="70vh" {{ ($settings['height'] ?? '90vh') == '70vh' ? 'selected' : '' }}>70vh</option>
                                <option value="80vh" {{ ($settings['height'] ?? '90vh') == '80vh' ? 'selected' : '' }}>80vh</option>
                                <option value="90vh" {{ ($settings['height'] ?? '90vh') == '90vh' ? 'selected' : '' }}>90vh</option>
                                <option value="100vh" {{ ($settings['height'] ?? '90vh') == '100vh' ? 'selected' : '' }}>100vh</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Transition Speed (ms)</label>
                            <input type="number" class="form-control" name="transition_speed" value="{{ $settings['transition_speed'] ?? 800 }}" min="200" max="3000" step="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-right-col">
            <div class="studio-card sticky-preview" style="top: 20px;">
                <div class="studio-card-head d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-eye me-2"></i>Live Preview</h5>
                    <span class="badge bg-primary" id="activeSlidesBadge">{{ count(array_filter($slides, fn($s) => !empty($s['is_active']))) }} active</span>
                </div>
                <div class="studio-card-body p-2">
                    <div class="preview-device-switch mb-2">
                        <button type="button" class="preview-device-btn active" data-device="desktop"><i class="bi bi-display"></i></button>
                        <button type="button" class="preview-device-btn" data-device="tablet"><i class="bi bi-tablet"></i></button>
                        <button type="button" class="preview-device-btn" data-device="mobile"><i class="bi bi-phone"></i></button>
                    </div>

                    <div class="preview-shell" id="previewShell">
                        <div class="preview-container" id="previewContainer">
                            @forelse($slides as $index => $slide)
                                @if(!empty($slide['is_active']))
                                    <div class="preview-slide {{ $index === 0 ? 'active' : '' }}" data-preview-index="{{ $index }}">
                                        <div class="preview-image" style="background-image: url('{{ $slide['image'] ?? 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&q=80' }}')">
                                            <div class="preview-overlay"></div>
                                            <div class="preview-content">
                                                <span class="preview-label">{{ $slide['subtitle'] ?? 'New Collection' }}</span>
                                                <h4 class="preview-title">{{ $slide['title'] ?? 'Your Title' }}</h4>
                                                <p class="preview-desc">{{ Str::limit($slide['description'] ?? 'Description text', 80) }}</p>
                                                <span class="preview-btn">{{ $slide['button_text'] ?? 'Explore' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <div class="preview-empty">
                                    <i class="bi bi-image"></i>
                                    <p>Add slides to see preview</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="preview-nav" id="previewNav">
                        <button class="preview-nav-btn" onclick="previewPrev()"><i class="bi bi-chevron-left"></i></button>
                        <span id="previewCounter">1 / {{ max(count(array_filter($slides, fn($s) => !empty($s['is_active']))), 1) }}</span>
                        <button class="preview-nav-btn" onclick="previewNext()"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <small class="text-muted d-block text-center" id="autoSaveHint">Auto-preview updates as you type</small>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="saveAllSlides()"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="previewLive()"><i class="bi bi-box-arrow-up-right me-1"></i>Open Live Site</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.hero-studio-page { --studio-bg: #f8fafc; --studio-border: #e2e8f0; --studio-accent: #4f46e5; }
.hero-studio-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
.hero-studio-top h2 { font-size: 1.35rem; font-weight: 800; color: #0f172a; }
.hero-toolbar-actions { display: flex; gap: 8px; flex-wrap: wrap; }

.hero-studio-grid { display: grid; grid-template-columns: minmax(640px, 1fr) minmax(360px, 440px); gap: 16px; }
.studio-card { background: #fff; border: 1px solid var(--studio-border); border-radius: 12px; overflow: hidden; box-shadow: 0 10px 24px rgba(2, 6, 23, 0.06); }
.studio-card-head { padding: 12px 14px; background: linear-gradient(180deg, #ffffff, #f8fafc); border-bottom: 1px solid var(--studio-border); }
.studio-card-body { padding: 14px; }

.slides-list { max-height: 680px; overflow-y: auto; }
.slide-item { border-bottom: 1px solid #eef2f7; }
.slide-item:last-child { border-bottom: none; }
.slide-item.dragging { opacity: 0.55; background: #eef2ff; }

.slide-header { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 12px 14px; background: #fff; }
.slide-header:hover { background: #f8fafc; }
.drag-handle { color: #94a3b8; cursor: grab; }
.slide-number { width: 28px; height: 28px; border-radius: 999px; background: #eef2ff; color: #3730a3; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: .78rem; }
.slide-thumb { width: 58px; height: 42px; object-fit: cover; border: 1px solid #e2e8f0; }
.slide-thumb-placeholder { width: 58px; height: 42px; background: #f1f5f9; color: #94a3b8; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; }

.slide-details { display: none; padding: 14px; background: #f8fafc; border-top: 1px solid var(--studio-border); }
.slide-details.show { display: block; }

.preview-device-switch { display: flex; justify-content: center; gap: 8px; }
.preview-device-btn { width: 34px; height: 34px; border: 1px solid #e2e8f0; background: #fff; border-radius: 8px; color: #64748b; }
.preview-device-btn.active { background: var(--studio-accent); border-color: var(--studio-accent); color: #fff; }

.preview-shell { display: flex; justify-content: center; }
.preview-container { border-radius: 12px; overflow: hidden; position: relative; width: 100%; max-width: 100%; aspect-ratio: 16/9; background: #0f172a; border: 1px solid #e2e8f0; transition: max-width .2s ease; }
.preview-container.preview-tablet { max-width: 86%; }
.preview-container.preview-mobile { max-width: 56%; }

.preview-slide { display: none; position: absolute; inset: 0; }
.preview-slide.active { display: block; }
.preview-image { width: 100%; height: 100%; background-size: cover; background-position: center; position: relative; }
.preview-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,.72), rgba(0,0,0,.2)); }
.preview-content { position: absolute; bottom: 12px; left: 12px; right: 12px; color: #fff; }
.preview-label { font-size: .58rem; letter-spacing: .1em; text-transform: uppercase; opacity: .9; }
.preview-title { font-size: .95rem; font-weight: 700; margin: 4px 0; }
.preview-desc { font-size: .68rem; opacity: .9; margin-bottom: 6px; }
.preview-btn { display: inline-block; background: #fff; color: #111827; padding: 3px 10px; border-radius: 999px; font-size: .62rem; font-weight: 600; }

.preview-empty { height: 220px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; }
.preview-nav { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 10px; }
.preview-nav-btn { width: 30px; height: 30px; border-radius: 50%; border: 1px solid #e2e8f0; background: #fff; }

@media (max-width: 1200px) {
    .hero-studio-grid { grid-template-columns: 1fr; }
    .sticky-preview { position: static !important; }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    'use strict';

    let currentPreviewSlide = 0;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    function showToast(message, type = 'success') {
        if (typeof window.showToast === 'function') {
            window.showToast(type, message);
            return;
        }
        const el = document.createElement('div');
        el.className = 'position-fixed bottom-0 end-0 m-3 p-2 bg-' + (type === 'success' ? 'success' : 'danger') + ' text-white rounded';
        el.style.zIndex = '9999';
        el.textContent = message;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 2500);
    }

    function renumberSlides() {
        document.querySelectorAll('.slide-item').forEach((item, i) => {
            item.dataset.id = i;
            const num = item.querySelector('.slide-number');
            if (num) num.textContent = i + 1;
            item.querySelectorAll('input, textarea, select').forEach((input) => {
                const name = input.getAttribute('name');
                if (name) input.name = name.replace(/slides\[\d+\]/g, `slides[${i}]`);
            });
            const details = item.querySelector('.slide-details');
            if (details) details.id = 'slideDetails' + i;
            const img = item.querySelector('.slide-image');
            if (img) img.id = 'slideImage' + i;
        });
    }

    function collectSlides() {
        const slides = [];
        document.querySelectorAll('.slide-item').forEach((item) => {
            const getVal = (selector, fallback = '') => item.querySelector(selector)?.value || fallback;
            slides.push({
                target_page: getVal('select[name*="[target_page]"]', 'home'),
                is_active: item.querySelector('.toggle-status')?.checked ? 1 : 0,
                image: getVal('.slide-image'),
                subtitle: getVal('input[name*="[subtitle]"]'),
                title: getVal('input[name*="[title]"]'),
                description: getVal('textarea[name*="[description]"]'),
                button_text: getVal('input[name*="[button_text]"]'),
                button_link: getVal('input[name*="[button_link]"]'),
                animation: getVal('select[name*="[animation]"]', 'fade'),
                overlay: getVal('select[name*="[overlay]"]', 'medium'),
            });
        });
        return slides;
    }

    function updatePreview() {
        const container = document.getElementById('previewContainer');
        const counter = document.getElementById('previewCounter');
        const badge = document.getElementById('activeSlidesBadge');
        if (!container) return;

        const activeSlides = collectSlides().filter((s) => s.is_active === 1);
        if (badge) badge.textContent = `${activeSlides.length} active`;

        if (activeSlides.length === 0) {
            container.innerHTML = '<div class="preview-empty"><i class="bi bi-image"></i><p>No active slides</p></div>';
            if (counter) counter.textContent = '0 / 0';
            return;
        }

        container.innerHTML = activeSlides.map((slide, i) => {
            const overlay = slide.overlay === 'strong' ? 'rgba(0,0,0,.8)' : (slide.overlay === 'light' ? 'rgba(0,0,0,.4)' : 'rgba(0,0,0,.65)');
            const title = slide.title || 'Untitled Slide';
            const subtitle = slide.subtitle || 'Collection';
            const desc = (slide.description || '').slice(0, 95);
            const btn = slide.button_text || 'Explore';
            const img = slide.image || 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&q=80';
            return `<div class="preview-slide ${i === 0 ? 'active' : ''}" data-preview="${i}">
                        <div class="preview-image" style="background-image:url('${img}')">
                            <div class="preview-overlay" style="background:linear-gradient(to top, ${overlay}, rgba(0,0,0,.18));"></div>
                            <div class="preview-content">
                                <span class="preview-label">${subtitle}</span>
                                <h4 class="preview-title">${title}</h4>
                                <p class="preview-desc">${desc}${(slide.description || '').length > 95 ? '...' : ''}</p>
                                <span class="preview-btn">${btn}</span>
                            </div>
                        </div>
                    </div>`;
        }).join('');

        currentPreviewSlide = 0;
        if (counter) counter.textContent = `1 / ${activeSlides.length}`;
    }

    window.previewNext = function () {
        const slides = document.querySelectorAll('.preview-slide');
        if (slides.length <= 1) return;
        slides[currentPreviewSlide].classList.remove('active');
        currentPreviewSlide = (currentPreviewSlide + 1) % slides.length;
        slides[currentPreviewSlide].classList.add('active');
        const counter = document.getElementById('previewCounter');
        if (counter) counter.textContent = `${currentPreviewSlide + 1} / ${slides.length}`;
    };

    window.previewPrev = function () {
        const slides = document.querySelectorAll('.preview-slide');
        if (slides.length <= 1) return;
        slides[currentPreviewSlide].classList.remove('active');
        currentPreviewSlide = (currentPreviewSlide - 1 + slides.length) % slides.length;
        slides[currentPreviewSlide].classList.add('active');
        const counter = document.getElementById('previewCounter');
        if (counter) counter.textContent = `${currentPreviewSlide + 1} / ${slides.length}`;
    };

    window.toggleSlideDetails = function (index) {
        const details = document.getElementById('slideDetails' + index);
        if (details) details.classList.toggle('show');
    };

    window.toggleSlideStatus = function (index) {
        const slide = document.querySelector(`.slide-item[data-id="${index}"]`);
        if (!slide) return;
        const checkbox = slide.querySelector('.toggle-status');
        const select = slide.querySelector('select[name*="[is_active]"]');
        const badge = slide.querySelector('.slide-status .badge');
        const isActive = !!checkbox?.checked;
        if (select) select.value = isActive ? '1' : '0';
        if (badge) {
            badge.className = isActive ? 'badge bg-success' : 'badge bg-secondary';
            badge.textContent = isActive ? 'Active' : 'Inactive';
        }
        updatePreview();
    };

    window.updateSlideStatus = function (index, value) {
        const slide = document.querySelector(`.slide-item[data-id="${index}"]`);
        if (!slide) return;
        const active = value === '1';
        const checkbox = slide.querySelector('.toggle-status');
        if (checkbox) checkbox.checked = active;
        const badge = slide.querySelector('.slide-status .badge');
        if (badge) {
            badge.className = active ? 'badge bg-success' : 'badge bg-secondary';
            badge.textContent = active ? 'Active' : 'Inactive';
        }
        updatePreview();
    };

    window.deleteSlide = function (index) {
        const total = document.querySelectorAll('.slide-item').length;
        if (total <= 1) {
            showToast('At least one slide is required', 'danger');
            return;
        }
        if (!confirm('Delete this slide?')) return;
        const slide = document.querySelector(`.slide-item[data-id="${index}"]`);
        if (slide) {
            slide.remove();
            renumberSlides();
            updatePreview();
        }
    };

    window.addNewSlide = function () {
        const list = document.getElementById('slidesList');
        if (!list) return;
        const i = list.querySelectorAll('.slide-item').length;
        const html = `
            <div class="slide-item" data-id="${i}" draggable="true">
                <div class="slide-header">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="drag-handle"><i class="bi bi-grip-vertical"></i></div>
                        <div class="slide-number">${i + 1}</div>
                        <div class="slide-thumb-placeholder rounded"><i class="bi bi-image"></i></div>
                        <div class="slide-info-preview"><strong class="d-block">Untitled Slide</strong><small class="text-muted">No subtitle</small></div>
                        <div class="slide-status ms-auto"><span class="badge bg-success">Active</span></div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check form-switch m-0"><input class="form-check-input toggle-status" type="checkbox" checked onchange="toggleSlideStatus(${i})"></div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleSlideDetails(${i})"><i class="bi bi-pencil"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSlide(${i})"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="slide-details show" id="slideDetails${i}">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Target Page</label><select class="form-select" name="slides[${i}][target_page]"><option value="home">Homepage</option><option value="shop">Shop</option><option value="about">About</option><option value="contact">Contact</option><option value="all">All Pages</option></select></div>
                        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="slides[${i}][is_active]" onchange="updateSlideStatus(${i}, this.value)"><option value="1" selected>Active</option><option value="0">Inactive</option></select></div>
                        <div class="col-md-4"><label class="form-label">Animation Style</label><select class="form-select" name="slides[${i}][animation]"><option value="fade">Fade</option><option value="zoom">Zoom</option><option value="slide-up">Slide Up</option></select></div>
                        <div class="col-12"><label class="form-label">Background Image URL</label><div class="input-group"><input type="text" class="form-control slide-image" id="slideImage${i}" name="slides[${i}][image]" placeholder="https://..."><button type="button" class="btn btn-outline-secondary" onclick="uploadSlideImage(${i})"><i class="bi bi-upload"></i></button></div></div>
                        <div class="col-md-6"><label class="form-label">Label / Subtitle</label><input type="text" class="form-control" name="slides[${i}][subtitle]" value="New Collection"></div>
                        <div class="col-md-6"><label class="form-label">Button Text</label><input type="text" class="form-control" name="slides[${i}][button_text]" value="Shop Now"></div>
                        <div class="col-12"><label class="form-label">Title</label><input type="text" class="form-control" name="slides[${i}][title]" value="Your hero headline"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="slides[${i}][description]" rows="2">Your description here</textarea></div>
                        <div class="col-md-8"><label class="form-label">Button Link</label><input type="text" class="form-control" name="slides[${i}][button_link]" value="#shop"></div>
                        <div class="col-md-4"><label class="form-label">Overlay Strength</label><select class="form-select" name="slides[${i}][overlay]"><option value="light">Light</option><option value="medium" selected>Medium</option><option value="strong">Strong</option></select></div>
                    </div>
                </div>
            </div>`;
        list.insertAdjacentHTML('beforeend', html);
        renumberSlides();
        bindLivePreviewInputs();
        updatePreview();
    };

    window.duplicateCurrentSlide = function () {
        const slides = collectSlides();
        const current = slides[currentPreviewSlide] || slides[0];
        if (!current) return;
        window.addNewSlide();
        const items = document.querySelectorAll('.slide-item');
        const last = items[items.length - 1];
        if (!last) return;
        Object.entries(current).forEach(([key, value]) => {
            const input = last.querySelector(`[name*="[${key}]"]`);
            if (input) {
                if (input.type === 'checkbox') input.checked = !!value;
                else input.value = value;
            }
        });
        updatePreview();
    };

    window.resetAllChanges = function () {
        if (confirm('Reset unsaved changes on this page?')) {
            location.reload();
        }
    };

    window.saveAllSlides = async function () {
        const btn = document.getElementById('saveTopBtn') || document.querySelector('button[onclick="saveAllSlides()"]');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'; }

        const payload = {
            slides: collectSlides(),
            autoplay: document.getElementById('autoplay')?.checked ?? true,
            delay: parseInt(document.querySelector('input[name="delay"]')?.value || '6000', 10),
            height: document.querySelector('select[name="height"]')?.value || '90vh',
            transition_speed: parseInt(document.querySelector('input[name="transition_speed"]')?.value || '800', 10),
        };

        try {
            const res = await fetch('{{ url('/admin/hero-slider') }}', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (json.success) {
                showToast('Hero slider saved successfully', 'success');
            } else {
                showToast(json.message || 'Save failed', 'danger');
            }
        } catch (e) {
            showToast('Failed to save slider', 'danger');
        } finally {
            if (btn) { btn.disabled = false; btn.innerHTML = original; }
        }
    };

    window.previewLive = function () {
        window.open('{{ route('index') }}', '_blank');
    };

    window.uploadSlideImage = function (index) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = async function () {
            const file = this.files?.[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('image', file);
            try {
                const res = await fetch('{{ route('admin.hero-slider.upload') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: fd,
                });
                const json = await res.json();
                if (json.success) {
                    const target = document.getElementById('slideImage' + index);
                    if (target) {
                        target.value = json.url;
                        updatePreview();
                    }
                    showToast('Image uploaded', 'success');
                } else {
                    showToast('Upload failed', 'danger');
                }
            } catch (e) {
                showToast('Upload failed', 'danger');
            }
        };
        input.click();
    };

    function bindLivePreviewInputs() {
        document.querySelectorAll('#slidesList input, #slidesList textarea, #slidesList select').forEach((el) => {
            el.removeEventListener('input', el.__heroPreviewListener || (() => {}));
            const listener = debounce(() => {
                const item = el.closest('.slide-item');
                if (item) {
                    const title = item.querySelector('input[name*="[title]"]')?.value || 'Untitled Slide';
                    const subtitle = item.querySelector('input[name*="[subtitle]"]')?.value || 'No subtitle';
                    const titleEl = item.querySelector('.slide-info-preview strong');
                    const subtitleEl = item.querySelector('.slide-info-preview small');
                    if (titleEl) titleEl.textContent = title;
                    if (subtitleEl) subtitleEl.textContent = subtitle;
                }
                updatePreview();
            }, 180);
            el.__heroPreviewListener = listener;
            el.addEventListener('input', listener);
            el.addEventListener('change', listener);
        });
    }

    function initDragDrop() {
        const list = document.getElementById('slidesList');
        if (!list) return;
        let dragged = null;

        list.addEventListener('dragstart', (e) => {
            dragged = e.target.closest('.slide-item');
            if (dragged) dragged.classList.add('dragging');
        });

        list.addEventListener('dragend', () => {
            if (dragged) dragged.classList.remove('dragging');
            dragged = null;
            renumberSlides();
            bindLivePreviewInputs();
            updatePreview();
        });

        list.addEventListener('dragover', (e) => {
            e.preventDefault();
            const after = [...list.querySelectorAll('.slide-item:not(.dragging)')].reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = e.clientY - box.top - box.height / 2;
                if (offset < 0 && offset > closest.offset) return { offset, element: child };
                return closest;
            }, { offset: Number.NEGATIVE_INFINITY }).element;
            if (!dragged) return;
            if (!after) list.appendChild(dragged); else list.insertBefore(dragged, after);
        });
    }

    function initSearch() {
        const search = document.getElementById('slideSearch');
        if (!search) return;
        search.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.slide-item').forEach((item) => {
                const title = (item.querySelector('input[name*="[title]"]')?.value || '').toLowerCase();
                const subtitle = (item.querySelector('input[name*="[subtitle]"]')?.value || '').toLowerCase();
                item.style.display = (!q || title.includes(q) || subtitle.includes(q)) ? '' : 'none';
            });
        });
    }

    function initDevicePreviewSwitch() {
        const shell = document.getElementById('previewContainer');
        document.querySelectorAll('.preview-device-btn').forEach((btn) => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.preview-device-btn').forEach((b) => b.classList.remove('active'));
                this.classList.add('active');
                shell.classList.remove('preview-tablet', 'preview-mobile');
                const device = this.dataset.device;
                if (device === 'tablet') shell.classList.add('preview-tablet');
                if (device === 'mobile') shell.classList.add('preview-mobile');
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDragDrop();
        initSearch();
        initDevicePreviewSwitch();
        bindLivePreviewInputs();
        updatePreview();
    });
})();
</script>
@endpush
