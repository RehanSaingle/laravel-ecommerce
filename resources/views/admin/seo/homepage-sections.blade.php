@extends('admin.layout')

@section('title', 'Homepage Sections')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
<li class="breadcrumb-item active">Homepage Sections</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="alert alert-info mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                <div>
                    <strong>Dynamic Homepage Control</strong><br>
                    <span class="small">Manage all homepage sections from here. Toggle visibility, customize titles, and control content.</span>
                </div>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-image text-primary"></i>
                    Hero Slider
                </div>
                <form action="{{ route('admin.sections.update', 'hero') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['hero']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Main banner slider with auto-play functionality</p>
            <form action="{{ route('admin.sections.update', 'hero') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['hero']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Auto Play</label>
                        <select name="autoplay" class="form-select form-select-sm">
                            <option value="1" {{ $sections['hero']['settings']['auto_play'] ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ !$sections['hero']['settings']['auto_play'] ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Interval (ms)</label>
                        <input type="number" name="interval" class="form-control form-control-sm" value="{{ $sections['hero']['settings']['interval'] }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Categories Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-grid-3x3-gap text-success"></i>
                    Category Section
                </div>
                <form action="{{ route('admin.sections.update', 'categories') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['categories']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Display product categories in a grid layout</p>
            <form action="{{ route('admin.sections.update', 'categories') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['categories']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Section Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['categories']['settings']['title'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Columns</label>
                        <select name="columns" class="form-select form-select-sm">
                            <option value="4" {{ $sections['categories']['settings']['columns'] == 4 ? 'selected' : '' }}>4 Columns</option>
                            <option value="6" {{ $sections['categories']['settings']['columns'] == 6 ? 'selected' : '' }}>6 Columns</option>
                            <option value="8" {{ $sections['categories']['settings']['columns'] == 8 ? 'selected' : '' }}>8 Columns</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
            <div class="mt-3">
                <span class="badge bg-secondary">{{ $categories->count() }} categories available</span>
            </div>
        </div>

        <!-- Featured Products Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-star-fill text-warning"></i>
                    Featured Products
                </div>
                <form action="{{ route('admin.sections.update', 'featured') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['featured']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Highlight featured products on homepage</p>
            <form action="{{ route('admin.sections.update', 'featured') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['featured']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Section Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['featured']['settings']['title'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Products Limit</label>
                        <input type="number" name="limit" class="form-control form-control-sm" value="{{ $sections['featured']['settings']['limit'] }}" min="4" max="24">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Filter</label>
                        <select name="show_only_featured" class="form-select form-select-sm">
                            <option value="0" {{ !$sections['featured']['settings']['show_only_featured'] ? 'selected' : '' }}>All Products</option>
                            <option value="1" {{ $sections['featured']['settings']['show_only_featured'] ? 'selected' : '' }}>Featured Only</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
            <div class="mt-3">
                <span class="badge bg-success">{{ $products->where('is_featured', true)->count() }} featured products</span>
                <span class="badge bg-secondary ms-1">{{ $products->count() }} total products</span>
            </div>
        </div>

        <!-- Best Sellers Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-trophy-fill text-danger"></i>
                    Best Sellers
                </div>
                <form action="{{ route('admin.sections.update', 'bestsellers') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['bestsellers']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Show best selling products</p>
            <form action="{{ route('admin.sections.update', 'bestsellers') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['bestsellers']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Section Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['bestsellers']['settings']['title'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Products Limit</label>
                        <input type="number" name="limit" class="form-control form-control-sm" value="{{ $sections['bestsellers']['settings']['limit'] }}" min="4" max="16">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
            <div class="mt-3">
                <span class="badge bg-danger">{{ $products->where('is_bestseller', true)->count() }} best sellers</span>
            </div>
        </div>

        <!-- New Arrivals Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-lightning-fill text-info"></i>
                    New Arrivals
                </div>
                <form action="{{ route('admin.sections.update', 'new_arrivals') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['new_arrivals']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Recently added products</p>
            <form action="{{ route('admin.sections.update', 'new_arrivals') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['new_arrivals']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Section Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['new_arrivals']['settings']['title'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Products Limit</label>
                        <input type="number" name="limit" class="form-control form-control-sm" value="{{ $sections['new_arrivals']['settings']['limit'] }}" min="4" max="16">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Promo Banner Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-megaphone-fill text-warning"></i>
                    Promo Banner
                </div>
                <form action="{{ route('admin.sections.update', 'promo_banner') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['promo_banner']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <p class="text-muted small mb-3">Promotional banner with special offers</p>
            <form action="{{ route('admin.sections.update', 'promo_banner') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['promo_banner']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['promo_banner']['settings']['title'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control form-control-sm" value="{{ $sections['promo_banner']['settings']['subtitle'] }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Link URL</label>
                        <input type="text" name="link" class="form-control form-control-sm" placeholder="/shop">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-primary">Save Promo Banner</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Newsletter Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-title">
                    <i class="bi bi-envelope-fill text-primary"></i>
                    Newsletter
                </div>
                <form action="{{ route('admin.sections.update', 'newsletter') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="form-check form-switch">
                        <input type="checkbox" name="enabled" class="form-check-input" {{ $sections['newsletter']['enabled'] ? 'checked' : '' }} onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            <form action="{{ route('admin.sections.update', 'newsletter') }}" method="POST">
                @csrf
                <input type="hidden" name="enabled" value="{{ $sections['newsletter']['enabled'] ? '1' : '0' }}">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small">Section Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="{{ $sections['newsletter']['settings']['title'] }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Preview -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-eye me-2"></i>Quick Preview</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('index') }}" target="_blank" class="btn btn-outline-primary w-100">
                    <i class="bi bi-box-arrow-up-right me-2"></i>Open Homepage
                </a>
            </div>
        </div>

        <!-- Section Status -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>Section Status</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($sections as $key => $section)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-capitalize">{{ str_replace('_', ' ', $key) }}</span>
                        @if($section['enabled'])
                        <span class="badge bg-success">Enabled</span>
                        @else
                        <span class="badge bg-secondary">Disabled</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Help -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-question-circle me-2"></i>Help</h6>
            </div>
            <div class="card-body">
                <ul class="small text-muted mb-0 ps-3">
                    <li class="mb-2">Toggle switches enable/disable sections instantly</li>
                    <li class="mb-2">Products appear on homepage when status is "Active"</li>
                    <li class="mb-2">Set products as "Featured" to show in featured section</li>
                    <li class="mb-2">Category images should be at least 400x500px</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
