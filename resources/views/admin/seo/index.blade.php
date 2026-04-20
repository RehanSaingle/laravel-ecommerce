@extends('admin.layout')

@section('title', 'SEO Management')

@section('content')
<!-- SEO Overview Cards with Colorful Gradient -->
<div class="stat-grid mb-4">
    <div class="stat-card" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
        <div class="stat-icon primary">
            <svg class="circular-chart" viewBox="0 0 36 36">
                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                <path class="circle-white" stroke-dasharray="{{ $stats['avg_seo_score'] ?? 0 }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                <text x="18" y="20.35" class="percentage">{{ $stats['avg_seo_score'] ?? 0 }}%</text>
            </svg>
        </div>
        <div class="stat-content">
            <h3 class="text-white">{{ $stats['avg_seo_score'] ?? 0 }}%</h3>
            <p class="text-white opacity-75">Average SEO Score</p>
            <small class="badge bg-white text-primary">
                {{ ($stats['avg_seo_score'] ?? 0) >= 80 ? '★ Excellent' : (($stats['avg_seo_score'] ?? 0) >= 60 ? '◆ Good' : '⚠ Need Work') }}
            </small>
        </div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #34d399);">
        <div class="stat-icon success">
            <i class="bi bi-check-circle-fill text-white"></i>
        </div>
        <div class="stat-content">
            <h3 class="text-white">{{ $stats['products_seo_complete'] ?? 0 }}</h3>
            <p class="text-white opacity-75">Products Optimized</p>
            <small class="bg-white text-success px-2 py-1 rounded-pill">
                {{ round(($stats['products_seo_complete'] ?? 0) / max($stats['products_total'] ?? 1, 1) * 100) }}% complete
            </small>
        </div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
        <div class="stat-icon warning">
            <i class="bi bi-exclamation-triangle-fill text-white"></i>
        </div>
        <div class="stat-content">
            <h3 class="text-white">{{ $stats['products_seo_incomplete'] ?? 0 }}</h3>
            <p class="text-white opacity-75">Need SEO Work</p>
            <small class="bg-white text-warning px-2 py-1 rounded-pill">
                ⚡ Action Required
            </small>
        </div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #06b6d4, #22d3ee);">
        <div class="stat-icon info">
            <i class="bi bi-folder-check-fill text-white"></i>
        </div>
        <div class="stat-content">
            <h3 class="text-white">{{ $stats['categories_seo_complete'] ?? 0 }}</h3>
            <p class="text-white opacity-75">Categories Optimized</p>
            <small class="bg-white text-info px-2 py-1 rounded-pill">
                {{ round(($stats['categories_seo_complete'] ?? 0) / max($stats['categories_total'] ?? 1, 1) * 100) }}% complete
            </small>
        </div>
    </div>
</div>

<!-- Tab Navigation for Products and Categories -->
<div class="card mb-4">
    <div class="card-header bg-white py-2">
        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link {{ $type == 'products' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#products-seo" onclick="switchTab('products')">
                    <i class="bi bi-box me-1"></i> Products
                    <span class="badge bg-primary ms-1">{{ $stats['products_total'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ $type == 'categories' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#categories-seo" onclick="switchTab('categories')">
                    <i class="bi bi-folder me-1"></i> Categories
                    <span class="badge bg-primary ms-1">{{ $stats['categories_total'] ?? 0 }}</span>
                </button>
            </li>
        </ul>
        <div class="d-flex gap-2 flex-wrap">
            @if($type == 'products')
                <button type="button" class="btn btn-success btn-sm" onclick="generateAllProductsSEO()">
                    <i class="bi bi-stars me-1"></i> AI Generate All
                </button>
            @elseif($type == 'categories')
                <button type="button" class="btn btn-success btn-sm" onclick="generateAllCategoriesSEO()">
                    <i class="bi bi-stars me-1"></i> AI Generate All
                </button>
            @endif
        </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="tab-content">
            <div class="tab-pane fade show {{ $type == 'products' ? 'active show' : '' }}" id="products-seo">
                <div class="seo-table-header-bar">
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-hash"></i></span>
                        <span>#</span>
                    </div>
                    <div class="bar-item flex-grow">
                        <span class="bar-icon"><i class="bi bi-box"></i></span>
                        <span>Product</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-card-heading"></i></span>
                        <span>Meta Title</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-text-paragraph"></i></span>
                        <span>Meta Description</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-tags"></i></span>
                        <span>Keywords</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-graph-up"></i></span>
                        <span>Score</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-toggle-on"></i></span>
                        <span>Status</span>
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon"><i class="bi bi-gear"></i></span>
                        <span>Actions</span>
                    </div>
                </div>
                <div class="table-responsive seo-table-wrapper">
                    <table class="table table-hover mb-0 seo-table" id="seoProductsTable">
                        <thead>
                            <tr class="modern-header-row">
                                <th style="width: 50px;">#</th>
                                <th style="min-width: 200px;">Product</th>
                                <th style="min-width: 160px;">Meta Title</th>
                                <th style="min-width: 160px;">Meta Description</th>
                                <th style="width: 90px;">Keywords</th>
                                <th style="width: 80px;">Score</th>
                                <th style="width: 70px;">Status</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="seoProductsTbody">
                            @forelse($items as $item)
                            @php
                                $score = 0;
                                $missingFields = [];
                                if (!empty($item->meta_title)) {
                                    $titleLen = strlen($item->meta_title);
                                    $score += ($titleLen >= 30 && $titleLen <= 60) ? 30 : ($titleLen > 0 ? 15 : 0);
                                } else { $missingFields[] = 'title'; }
                                if (!empty($item->meta_description)) {
                                    $descLen = strlen($item->meta_description);
                                    $score += ($descLen >= 120 && $descLen <= 160) ? 30 : ($descLen > 0 ? 15 : 0);
                                } else { $missingFields[] = 'description'; }
                                if (!empty($item->meta_keywords)) {
                                    $kws = array_filter(explode(',', $item->meta_keywords));
                                    $score += (count($kws) >= 3) ? 20 : (count($kws) > 0 ? 10 : 0);
                                } else { $missingFields[] = 'keywords'; }
                                if (!empty($item->long_description) && strlen(strip_tags($item->long_description ?? '')) > 100) {
                                    $score += 10;
                                }
                                if (!empty($item->image)) {
                                    $score += 10;
                                }
                                $score = min($score, 100);
                                $scoreClass = $score >= 80 ? 'excellent' : ($score >= 60 ? 'good' : ($score >= 40 ? 'warning' : 'danger'));
                            @endphp
                            <tr data-id="{{ $item->id }}" data-name="{{ strtolower($item->name) }}" data-score="{{ $score }}">
                                <td>
                                    <span class="fw-bold text-muted">#{{ $item->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @php
                                            $productSeoImage = $item->image;
                                            if ($productSeoImage && !preg_match('/^https?:\/\//', $productSeoImage)) {
                                                $productSeoImage = asset(ltrim($productSeoImage, '/'));
                                            }
                                        @endphp
                                        @if($productSeoImage)
                                        <img src="{{ $productSeoImage }}" alt="{{ $item->name }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;" title="{{ $item->name }}">
                                        @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="bi bi-box text-muted" style="font-size: 12px;"></i>
                                        </div>
                                        @endif
                                        <div>
                                            <strong style="font-size: 13px;">{{ Str::limit($item->name, 25) }}</strong>
                                            <br><small class="text-muted">{{ $item->category->name ?? 'No Category' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($item->meta_title)
                                        <div class="seo-field-card">
                                            <div class="seo-field-text">{{ Str::limit($item->meta_title, 35) }}</div>
                                            <div class="seo-field-meta">
                                                <span class="seo-char-badge {{ strlen($item->meta_title) >= 50 && strlen($item->meta_title) <= 60 ? 'perfect' : (strlen($item->meta_title) > 60 ? 'over' : 'short') }}">
                                                    <i class="bi bi-{{ strlen($item->meta_title) >= 50 && strlen($item->meta_title) <= 60 ? 'check-circle' : (strlen($item->meta_title) > 60 ? 'exclamation-triangle' : 'info-circle') }}"></i>
                                                    {{ strlen($item->meta_title) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="seo-missing-card">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <span>No Title</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->meta_description)
                                        <div class="seo-field-card">
                                            <div class="seo-field-text">{{ Str::limit($item->meta_description, 40) }}</div>
                                            <div class="seo-field-meta">
                                                <span class="seo-char-badge {{ strlen($item->meta_description) >= 150 && strlen($item->meta_description) <= 160 ? 'perfect' : (strlen($item->meta_description) > 160 ? 'over' : 'short') }}">
                                                    <i class="bi bi-{{ strlen($item->meta_description) >= 150 && strlen($item->meta_description) <= 160 ? 'check-circle' : (strlen($item->meta_description) > 160 ? 'exclamation-triangle' : 'info-circle') }}"></i>
                                                    {{ strlen($item->meta_description) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="seo-missing-card">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <span>No Description</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->meta_keywords)
                                        @php $kwCount = count(array_filter(explode(',', $item->meta_keywords))); @endphp
                                        <div class="seo-keywords-badge">
                                            <span class="kw-count {{ $kwCount >= 3 ? 'high' : ($kwCount > 0 ? 'mid' : 'low') }}">
                                                <i class="bi bi-tags"></i> {{ $kwCount }}
                                            </span>
                                            <span class="kw-preview">{{ Str::limit($item->meta_keywords, 15) }}</span>
                                        </div>
                                    @else
                                        <span class="kw-missing"><i class="bi bi-tags"></i> 0</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="seo-score-circle seo-badge-{{ $scoreClass }}">
                                        {{ $score }}%
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                    @if(count($missingFields) > 0)
                                    <small class="text-danger d-block mt-1" title="Missing: {{ implode(', ', $missingFields) }}">
                                        <i class="bi bi-exclamation-circle"></i> {{ count($missingFields) }} missing
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn edit" onclick="openSEOModal('product', {{ $item->id }}, '{{ addslashes($item->name) }}')" title="Edit SEO">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn view" onclick="generateProductSEO({{ $item->id }}, '{{ addslashes($item->name) }}')" title="AI Generate">
                                            <i class="bi bi-stars"></i>
                                        </button>
                                        <a href="{{ route('product.detail', $item->slug) }}" target="_blank" class="action-btn" style="background: rgba(6, 182, 212, 0.1); color: var(--info);" title="Preview">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox display-4 text-muted"></i>
                                    <p class="text-muted mt-2">No products found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($items->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} results
                    </div>
                    <div>
                        {{ $items->appends(['type' => $type, 'search' => $search ?? '', 'filter' => $filter ?? ''])->links() }}
                    </div>
                </div>
                @endif
            </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('seoSearch');
    const tableBody = document.getElementById('seoProductsTbody');
    const filterForm = document.getElementById('seoFilterForm');
    const categorySearch = document.getElementById('categorySearch');
    const categoryBody = document.getElementById('categoryTbody');
    let searchTimer, currentSort = { column: null, asc: true };
    
    // Debounce helper
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
    
    // Live search for products
    if (searchInput && tableBody) {
        searchInput.addEventListener('input', debounce(function() {
            const query = this.value.toLowerCase();
            const rows = tableBody.querySelectorAll('tr[data-id]');
            rows.forEach(row => {
                const name = row.dataset.name || '';
                row.style.display = query === '' || name.includes(query) ? '' : 'none';
            });
        }, 400));
    }
    
    // Live search for categories
    if (categorySearch && categoryBody) {
        categorySearch.addEventListener('input', debounce(function() {
            const query = this.value.toLowerCase();
            const rows = categoryBody.querySelectorAll('tr[data-id]');
            rows.forEach(row => {
                const name = row.dataset.name || '';
                row.style.display = query === '' || name.includes(query) ? '' : 'none';
            });
        }, 400));
    }
    
    // Sort function
    window.sortTable = function(column) {
        if (!tableBody) return;
        const rows = Array.from(tableBody.querySelectorAll('tr[data-id]'));
        
        if (currentSort.column === column) {
            currentSort.asc = !currentSort.asc;
        } else {
            currentSort.column = column;
            currentSort.asc = true;
        }
        
        const sorted = rows.sort((a, b) => {
            switch(column) {
                case 'id': 
                    return currentSort.asc ? a.dataset.id - b.dataset.id : b.dataset.id - a.dataset.id;
                case 'score': 
                    return currentSort.asc ? a.dataset.score - b.dataset.score : b.dataset.score - a.dataset.score;
                case 'name': 
                    return currentSort.asc ? (a.dataset.name || '').localeCompare(b.dataset.name || '') : (b.dataset.name || '').localeCompare(a.dataset.name || '');
                default: return 0;
            }
        });
        sorted.forEach(row => tableBody.appendChild(row));
    };
    
    // AJAX filter form with loading
    if (filterForm) {
        filterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = filterForm.querySelector('button[type="submit"]');
            const originalText = submitBtn?.innerHTML;
            
            // Show loading
            if (tableBody) {
                tableBody.style.opacity = '0.5';
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Loading...</p></td></tr>';
            }
            
            try {
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData).toString();
                
                const res = await fetch('{{ route("admin.seo") }}?' + params + '&ajax=1', {
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                const data = await res.json();
                
                if (data.html && tableBody) {
                    tableBody.innerHTML = data.html;
                    tableBody.style.opacity = '1';
                }
            } catch (err) {
                console.error('Filter failed:', err);
                if (tableBody) {
                    tableBody.style.opacity = '1';
                    tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-danger">Error loading data</td></tr>';
                }
            }
        });
    }
    
    // Auto-refresh every 60 seconds
    let refreshTimer = setInterval(async function() {
        if (document.visibilityState !== 'visible') return;
        
        try {
            const formData = filterForm ? new FormData(filterForm) : new FormData();
            formData.append('type', 'products');
            const params = new URLSearchParams(formData).toString();
            
            const res = await fetch('{{ route("admin.seo") }}?' + params + '&ajax=1', {
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await res.json();
            
            if (data.stats) {
                console.log('SEO stats updated');
            }
        } catch (err) {}
    }, 60000);
    
    // Pause refresh when tab hidden
    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'hidden') {
            clearInterval(refreshTimer);
        } else {
            refreshTimer = setInterval(arguments.callee, 60000);
        }
    });
    
    // Quick SEO edit inline
    window.quickEditSeo = function(id) {
        const row = document.querySelector('tr[data-id="' + id + '"]');
        if (!row) return;
        
        const metaTitle = row.querySelector('.meta-title-input');
        const metaDesc = row.querySelector('.meta-desc-input');
        
        if (metaTitle) metaTitle.style.display = metaTitle.style.display === 'none' ? 'block' : 'none';
        if (metaDesc) metaDesc.style.display = metaDesc.style.display === 'none' ? 'block' : 'none';
    };
    
    // Tab switching
    window.switchTab = function(type) {
        // Update URL without reload
        const url = new URL(window.location);
        url.searchParams.set('type', type);
        window.history.pushState({}, '', url);
        
        // Show/hide content
        document.getElementById('products-seo').style.display = type === 'products' ? 'block' : 'none';
        document.getElementById('categories-seo').style.display = type === 'categories' ? 'block' : 'none';
        
        // Update active tab
        document.querySelectorAll('.nav-tabs .nav-link').forEach(tab => {
            tab.classList.remove('active');
        });
        if (window.event && window.event.target) {
            window.event.target.classList.add('active');
        }
    };
});
</script>

<!-- Categories SEO Tab -->
            <div class="tab-pane fade show {{ $type == 'categories' ? 'active show' : '' }}" id="categories-seo">
                <div class="p-3 border-bottom bg-light">
                    <form method="GET" class="row g-2 align-items-center" id="categoryFilterForm">
                        <input type="hidden" name="type" value="categories">
                        <div class="col-12 col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ $search ?? '' }}" id="categorySearch">
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-6 col-md-3">
                            <button type="button" class="btn btn-success w-100" onclick="generateAllCategoriesSEO()">
                                <i class="bi bi-stars me-1"></i> AI Generate All
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="categoryTable">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="min-width: 220px;">Category</th>
                                <th style="min-width: 180px;">Meta Title</th>
                                <th style="min-width: 180px;">Meta Description</th>
                                <th style="min-width: 100px;">Products</th>
                                <th style="width: 80px;">Score</th>
                                <th style="width: 70px;">Status</th>
                                <th style="width: 130px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTbody">
                            @forelse($items as $item)
                            @php
                                $score = 0;
                                $missingFields = [];
                                if (!empty($item->meta_title)) {
                                    $titleLen = strlen($item->meta_title);
                                    $score += ($titleLen >= 30 && $titleLen <= 60) ? 30 : ($titleLen > 0 ? 15 : 0);
                                } else { $missingFields[] = 'title'; }
                                if (!empty($item->meta_description)) {
                                    $descLen = strlen($item->meta_description);
                                    $score += ($descLen >= 120 && $descLen <= 160) ? 30 : ($descLen > 0 ? 15 : 0);
                                } else { $missingFields[] = 'description'; }
                                if (!empty($item->meta_keywords)) {
                                    $score += 20;
                                } else { $missingFields[] = 'keywords'; }
                                if (!empty($item->image)) {
                                    $score += 20;
                                }
                                $score = min($score, 100);
                                $scoreClass = $score >= 80 ? 'excellent' : ($score >= 60 ? 'good' : ($score >= 40 ? 'warning' : 'danger'));
                            @endphp
                            <tr>
                                <td><strong>#{{ $item->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($item->image)
                                        <img src="{{ asset($item->image) }}" alt="" class="product-img" style="width: 40px; height: 40px;">
                                        @else
                                        <div class="product-img" style="background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-folder text-muted"></i>
                                        </div>
                                        @endif
                                        <strong style="font-size: 13px;">{{ $item->name }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($item->meta_title)
                                        <div class="seo-field-card">
                                            <div class="seo-field-text">{{ Str::limit($item->meta_title, 30) }}</div>
                                            <div class="seo-field-meta">
                                                <span class="seo-char-badge {{ strlen($item->meta_title) >= 50 && strlen($item->meta_title) <= 60 ? 'perfect' : (strlen($item->meta_title) > 60 ? 'over' : 'short') }}">
                                                    <i class="bi bi-{{ strlen($item->meta_title) >= 50 && strlen($item->meta_title) <= 60 ? 'check-circle' : (strlen($item->meta_title) > 60 ? 'exclamation-triangle' : 'info-circle') }}"></i>
                                                    {{ strlen($item->meta_title) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="seo-missing-card">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <span>No Title</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->meta_description)
                                        <div class="seo-field-card">
                                            <div class="seo-field-text">{{ Str::limit($item->meta_description, 35) }}</div>
                                            <div class="seo-field-meta">
                                                <span class="seo-char-badge {{ strlen($item->meta_description) >= 150 && strlen($item->meta_description) <= 160 ? 'perfect' : (strlen($item->meta_description) > 160 ? 'over' : 'short') }}">
                                                    <i class="bi bi-{{ strlen($item->meta_description) >= 150 && strlen($item->meta_description) <= 160 ? 'check-circle' : (strlen($item->meta_description) > 160 ? 'exclamation-triangle' : 'info-circle') }}"></i>
                                                    {{ strlen($item->meta_description) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="seo-missing-card">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <span>No Desc</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="products-count-badge">
                                        <i class="bi bi-box"></i> {{ $item->products_count ?? 0 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="seo-score-modern">
                                        <div class="score-circle score-{{ $scoreClass }}">
                                            <span class="score-value">{{ $score }}</span>
                                            <span class="score-percent">%</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge badge-{{ $item->status == 'active' ? 'success' : 'secondary' }}">
                                        <i class="bi bi-{{ $item->status == 'active' ? 'check-circle' : 'circle' }}"></i>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn edit" onclick="openSEOModal('category', {{ $item->id }}, '{{ $item->name }}')" title="Edit SEO">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn view" onclick="generateCategorySEO({{ $item->id }}, '{{ $item->name }}')" title="AI Generate">
                                            <i class="bi bi-stars"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-folder" style="font-size: 48px; color: var(--text-muted);"></i>
                                    <p class="text-muted mt-2">No categories found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($items->hasPages())
                <div class="p-3 border-top">
                    {{ $items->appends(['type' => $type, 'search' => $search ?? '', 'filter' => $filter ?? ''])->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.seo-table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.seo-table {
    min-width: 1040px;
}

.seo-table-header-bar {
    display: flex;
    gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border-color);
    background: linear-gradient(180deg, #ffffff, #f8fafc);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.seo-table-header-bar .bar-item {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 10px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
}

.seo-table-header-bar .bar-item.flex-grow {
    flex: 1 0 180px;
}

.seo-table-header-bar .bar-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eef2ff;
    color: #4f46e5;
    font-size: .85rem;
}

.seo-field-card,
.seo-missing-card,
.seo-keywords-badge,
.seo-score-modern,
.status-badge,
.products-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.seo-score-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-weight: 700;
    font-size: 0.95rem;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
}

.seo-badge-excellent { background: radial-gradient(circle, rgba(34,197,94,.18), rgba(34,197,94,.08)); color: #16a34a; }
.seo-badge-good { background: radial-gradient(circle, rgba(59,130,246,.18), rgba(59,130,246,.08)); color: #2563eb; }
.seo-badge-warning { background: radial-gradient(circle, rgba(245,158,11,.18), rgba(245,158,11,.08)); color: #d97706; }
.seo-badge-danger { background: radial-gradient(circle, rgba(239,68,68,.18), rgba(239,68,68,.08)); color: #dc2626; }

.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.stat-card {
    border-radius: 18px;
    overflow: hidden;
    min-height: 120px;
    box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
}

.stat-card .stat-content h3 {
    font-size: 1.35rem;
}

.modern-header-row th {
    white-space: nowrap;
}

@media (max-width: 1200px) {
    .stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .seo-table {
        min-width: 980px;
    }
}

@media (max-width: 768px) {
    .stat-grid {
        grid-template-columns: 1fr;
    }

    .card-header .nav-tabs {
        width: 100%;
        overflow-x: auto;
        flex-wrap: nowrap;
        -webkit-overflow-scrolling: touch;
    }

    .card-header .nav-tabs .nav-item {
        flex: 0 0 auto;
    }

    .seo-table-header-bar {
        padding: 10px 12px;
    }

    .seo-table-header-bar .bar-item {
        padding: 6px 9px;
        font-size: .78rem;
    }

    .seo-score-circle {
        width: 48px;
        height: 48px;
        font-size: .8rem;
    }

    .seo-table {
        min-width: 920px;
    }

    .stat-card {
        min-height: 110px;
    }
}

@media (max-width: 576px) {
    .card-header.bg-white.py-2 {
        padding-left: 0;
        padding-right: 0;
    }

    .seo-table-wrapper {
        border-radius: 0;
    }

    .seo-table {
        min-width: 860px;
    }
}
</style>
@endpush

<!-- SEO Edit Modal -->
<div class="modal fade" id="seoEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-search me-2"></i>
                    <span id="seoModalTitle">Edit SEO</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="seoForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Google Preview -->
                    <div class="seo-preview-card mb-4">
                        <h6 class="mb-3"><i class="bi bi-google me-1"></i> Google Search Preview</h6>
                        <div class="google-preview-box">
                            <div class="preview-title" id="previewTitle">Your Page Title</div>
                            <div class="preview-url">yourstore.com/page-url</div>
                            <div class="preview-desc" id="previewDesc">Your meta description will appear here in search results...</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Meta Title <span class="text-danger">*</span></label>
                            <input type="text" name="meta_title" id="modalMetaTitle" class="form-control" maxlength="255" placeholder="Enter SEO title (50-60 characters recommended)">
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">50-60 characters for best results</small>
                                <small class="char-counter" id="titleCounter">0/255</small>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Meta Description <span class="text-danger">*</span></label>
                            <textarea name="meta_description" id="modalMetaDesc" class="form-control" rows="3" maxlength="500" placeholder="Enter meta description (150-160 characters recommended)"></textarea>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">150-160 characters for best results</small>
                                <small class="char-counter" id="descCounter">0/500</small>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" id="modalMetaKeywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
                            <small class="text-muted">Comma-separated keywords</small>
                        </div>
                        @if($type == 'products')
                        <div class="col-md-12">
                            <label class="form-label">Long Description (Rich Content)</label>
                            <textarea name="long_description" id="modalLongDesc" class="form-control" rows="6" placeholder="Detailed product description for better SEO..."></textarea>
                            <small class="text-muted">Rich content helps improve search rankings</small>
                        </div>
                        @else
                        <div class="col-md-12">
                            <label class="form-label">Category Description</label>
                            <textarea name="description" id="modalCategoryDesc" class="form-control" rows="4"></textarea>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save SEO
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AI Generate Confirmation Modal -->
<div class="modal fade" id="aiGenerateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-stars me-2 text-warning"></i>
                    AI SEO Generator
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="ai-animation mb-3">
                    <i class="bi bi-robot" style="font-size: 64px; color: var(--primary);"></i>
                </div>
                <h4 id="aiModalTitle">Generating SEO...</h4>
                <p class="text-muted" id="aiModalDesc">Please wait while AI creates optimized SEO content</p>
                <div class="progress mt-3" style="height: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// AI Content Generation Templates
const seoTemplates = {
    generateMetaTitle: function(name, category) {
        const brand = 'Luxe Essence';
        const templates = [
            `${name} | Premium Fragrance | ${brand}`,
            `${name} - Luxury Perfume Collection | ${brand}`,
            `Buy ${name} Online | Best Price | ${brand}`,
            `${name} | Authentic Perfume | Free Shipping`
        ];
        return templates[Math.floor(Math.random() * templates.length)];
    },
    
    generateMetaDescription: function(name, category) {
        const descriptions = [
            `Shop ${name} at ${brand}. Premium quality fragrance with long-lasting scent. Perfect for men & women. Free shipping on orders over $50. Order now!`,
            `Discover ${name} - A captivating luxury fragrance. Expertly crafted with premium ingredients. Great gift choice. Shop with confidence. Fast delivery.`,
            `${name} by Luxe Essence. Elegant, long-lasting perfume. Perfect gift for her or him. Best price guaranteed. Free returns. Shop now!`
        ];
        const brand = 'Luxe Essence';
        return descriptions[Math.floor(Math.random() * descriptions.length)];
    },
    
    generateKeywords: function(name, category, type) {
        const base = ['perfume', 'fragrance', 'luxury', 'premium', 'authentic'];
        const nameWords = name.split(' ').filter(w => w.length > 3);
        const catKeywords = {
            'women': ['women perfume', 'ladies fragrance', 'her perfume', 'gift for her'],
            'men': ['men cologne', 'mens fragrance', 'his perfume', 'gift for him'],
            'unisex': ['unisex fragrance', 'unisex perfume', 'neutral scent'],
            'gift': ['gift sets', 'gift ideas', 'present']
        };
        
        let keywords = [...base];
        if (category) {
            const catLower = category.toLowerCase();
            Object.keys(catKeywords).forEach(key => {
                if (catLower.includes(key)) {
                    keywords.push(...catKeywords[key]);
                }
            });
        }
        keywords.push(...nameWords.map(w => w.toLowerCase()));
        keywords.push(type === 'product' ? 'buy perfume online' : 'shop category');
        
        return [...new Set(keywords)].slice(0, 12).join(', ');
    },
    
    generateLongDescription: function(name, category) {
        const brand = 'Luxe Essence';
        return `<h3>About ${name}</h3>
<p>Discover the essence of luxury with ${name} from ${brand}. This exquisite fragrance is crafted for the modern individual who appreciates quality and sophistication.</p>

<h4>Fragrance Notes</h4>
<p>Top notes: Fresh citrus and aromatic herbs create an invigorating opening. Heart notes feature delicate florals and spices, while the base notes of warm woods and musks provide a memorable dry-down.</p>

<h4>Why Choose ${name}?</h4>
<ul>
<li>Long-lasting fragrance (6-8 hours)</li>
<li>Premium quality ingredients</li>
<li>Perfect for all occasions</li>
<li>Great gift choice</li>
<li>Authentic product guarantee</li>
</ul>

<h4>Shipping & Returns</h4>
<p>Free shipping on orders over $50. 30-day easy returns. Your satisfaction is guaranteed.</p>`;
    }
};

// Open SEO Modal - loads fresh data from server
function openSEOModal(type, id, name) {
    const modal = new bootstrap.Modal(document.getElementById('seoEditModal'));
    document.getElementById('seoModalTitle').textContent = `Edit SEO - ${name}`;
    
    const form = document.getElementById('seoForm');
    if (type === 'product') {
        form.action = `/admin/seo/products/${id}`;
    } else {
        form.action = `/admin/seo/categories/${id}`;
    }
    
    const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    
    // Fetch current SEO data with proper token
    fetch(`/admin/seo/${type}/${id}/data`, {
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('modalMetaTitle').value = data.meta_title || '';
        document.getElementById('modalMetaDesc').value = data.meta_description || '';
        document.getElementById('modalMetaKeywords').value = data.meta_keywords || '';
        if (type === 'product') {
            document.getElementById('modalLongDesc').value = data.long_description || '';
        } else {
            document.getElementById('modalCategoryDesc').value = data.description || '';
        }
        updatePreview();
        updateCounters();
    })
    .catch(err => {
        console.error('Error fetching SEO data:', err);
        // Use templates as fallback
        document.getElementById('modalMetaTitle').value = seoTemplates.generateMetaTitle(name, '');
        document.getElementById('modalMetaDesc').value = seoTemplates.generateMetaDescription(name, '');
        document.getElementById('modalMetaKeywords').value = seoTemplates.generateKeywords(name, '', type);
        if (type === 'product') {
            document.getElementById('modalLongDesc').value = seoTemplates.generateLongDescription(name, '');
        }
        updatePreview();
        updateCounters();
    });
    
    modal.show();
}

// Generate SEO for single product using AJAX
function generateProductSEO(id, name) {
    const aiModal = new bootstrap.Modal(document.getElementById('aiGenerateModal'));
    const titleEl = document.getElementById('aiModalTitle');
    const descEl = document.getElementById('aiModalDesc');
    
    titleEl.textContent = `Generating SEO for ${name}...`;
    descEl.textContent = 'Connecting to AI service...';
    aiModal.show();
    
    const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    
    fetch(`/admin/seo/products/${id}/ai-generate`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            descEl.textContent = 'SEO generated! Reloading page...';
            setTimeout(() => {
                aiModal.hide();
                location.reload();
            }, 1500);
        } else {
            descEl.textContent = 'Error: ' + (data.message || 'Generation failed');
            setTimeout(() => aiModal.hide(), 2000);
        }
    })
    .catch(err => {
        console.error(err);
        descEl.textContent = 'Error: ' + err.message;
        setTimeout(() => aiModal.hide(), 2000);
    });
}

// Open SEO Modal with data (fetches fresh from server)
async function openSEOModalWithData(type, id, name) {
    const modal = new bootstrap.Modal(document.getElementById('seoEditModal'));
    document.getElementById('seoModalTitle').textContent = `Edit SEO - ${name}`;
    
    const form = document.getElementById('seoForm');
    if (type === 'product') {
        form.action = `/admin/seo/products/${id}`;
    } else {
        form.action = `/admin/seo/categories/${id}`;
    }
    
    const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    
    try {
        const res = await fetch(`/admin/seo/${type}/${id}/data`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        
        document.getElementById('modalMetaTitle').value = data.meta_title || '';
        document.getElementById('modalMetaDesc').value = data.meta_description || '';
        document.getElementById('modalMetaKeywords').value = data.meta_keywords || '';
        if (type === 'product') {
            document.getElementById('modalLongDesc').value = data.long_description || '';
        } else {
            document.getElementById('modalCategoryDesc').value = data.description || '';
        }
        updatePreview();
        updateCounters();
    } catch (err) {
        console.error('Error fetching SEO data:', err);
        // Use fallback templates
        document.getElementById('modalMetaTitle').value = seoTemplates.generateMetaTitle(name, '');
        document.getElementById('modalMetaDesc').value = seoTemplates.generateMetaDescription(name, '');
        document.getElementById('modalMetaKeywords').value = seoTemplates.generateKeywords(name, '', type);
        if (type === 'product') {
            document.getElementById('modalLongDesc').value = seoTemplates.generateLongDescription(name, '');
        }
        updatePreview();
        updateCounters();
    }
    
    modal.show();
}

async function saveSeoData(type, id, data) {
    const endpoint = type === 'product' 
        ? `/admin/seo/products/${id}` 
        : `/admin/seo/categories/${id}`;
    
    const formData = new FormData();
    // Use PUT method
    formData.append('_method', 'PUT');
    Object.keys(data).forEach(key => {
        if (data[key]) formData.append(key, data[key]);
    });
    
    const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    
    console.log('Saving SEO data:', data, 'to', endpoint);
    
    const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    });
    
    const responseText = await response.text();
    console.log('Save response:', response.status, responseText);
    
    if (!response.ok) {
        console.error('Save error:', responseText);
        throw new Error('Failed to save SEO data: ' + responseText);
    }
    
    try {
        return JSON.parse(responseText);
    } catch (e) {
        return { success: true };
    }
}

function calculateSeoScoreFromData(data) {
    let score = 0;
    if (data.meta_title && data.meta_title.length >= 30 && data.meta_title.length <= 60) score += 30;
    else if (data.meta_title) score += 15;
    
    if (data.meta_description && data.meta_description.length >= 120 && data.meta_description.length <= 160) score += 30;
    else if (data.meta_description) score += 15;
    
    if (data.meta_keywords) {
        const keywords = data.meta_keywords.split(',').filter(k => k.trim());
        if (keywords.length >= 3) score += 20;
        else score += 10;
    }
    
    if (data.long_description && data.long_description.length > 200) score += 10;
    if (data.image) score += 10;
    
    return Math.min(score, 100);
}

async function aiGenerateSeo(type, id, name) {
    const aiModal = new bootstrap.Modal(document.getElementById('aiGenerateModal'));
    const titleEl = document.getElementById('aiModalTitle');
    const descEl = document.getElementById('aiModalDesc');
    const progressBar = document.querySelector('#aiGenerateModal .progress-bar');
    const endpoint = type === 'product'
        ? `/admin/seo/products/${id}/ai-generate`
        : `/admin/seo/categories/${id}/ai-generate`;

    titleEl.textContent = `Generating SEO for ${name}...`;
    descEl.textContent = 'AI is generating all content fields...';
    progressBar.parentElement.classList.add('progress-animated');
    aiModal.show();

    try {
        const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();

        if (!data.success || !data.data) {
            throw new Error(data.message || 'AI generation failed');
        }

        await saveSeoData(type, id, data.data);
        aiModal.hide();
        await openSEOModalWithData(type, id, name);
        showToast((data.fallback_used ? 'Fallback' : 'AI') + ' SEO generated for ' + name, 'success');
    } catch (err) {
        console.error('SEO generation failed:', err);
        const fallback = type === 'product'
            ? {
                meta_title: seoTemplates.generateMetaTitle(name, ''),
                meta_description: seoTemplates.generateMetaDescription(name, ''),
                meta_keywords: seoTemplates.generateKeywords(name, '', 'product'),
                long_description: seoTemplates.generateLongDescription(name, ''),
                focus_keywords: seoTemplates.generateKeywords(name, '', 'product'),
                search_phrases: `buy ${name}, premium perfume, luxury fragrance`,
                marketing_copy: `Discover ${name} with premium fragrance appeal.`,
                cta: 'Shop Now'
            }
            : {
                meta_title: seoTemplates.generateMetaTitle(name, 'Category'),
                meta_description: seoTemplates.generateMetaDescription(name, 'Category'),
                meta_keywords: seoTemplates.generateKeywords(name, '', 'category'),
                description: `Explore ${name} collection with premium fragrance appeal.`,
                search_phrases: `buy ${name}, perfume collection, luxury fragrance`,
                marketing_copy: `Explore ${name} collection with premium positioning.`,
                cta: 'Explore Collection'
            };

        try {
            await saveSeoData(type, id, fallback);
            aiModal.hide();
            await openSEOModalWithData(type, id, name);
            showToast('Template SEO generated for ' + name, 'success');
        } catch (saveErr) {
            aiModal.hide();
            showToast('Failed to generate SEO: ' + err.message, 'danger');
        }
    }
}

async function generateProductSEO(id, name) {
    return aiGenerateSeo('product', id, name);
}

async function generateCategorySEO(id, name) {
    return aiGenerateSeo('category', id, name);
}

async function generateAllProductsSEO() {
    if (!confirm('Generate SEO for ALL products? This may take a while.')) return;
    const rows = Array.from(document.querySelectorAll('tr[data-id]'));
    for (const row of rows) {
        const id = row.dataset.id;
        const name = row.dataset.name || 'Product';
        await generateProductSEO(id, name);
    }
}

async function generateAllCategoriesSEO() {
    if (!confirm('Generate SEO for ALL categories? This may take a while.')) return;
    const rows = Array.from(document.querySelectorAll('tr[data-id]'));
    for (const row of rows) {
        const id = row.dataset.id;
        const name = row.dataset.name || 'Category';
        await generateCategorySEO(id, name);
    }
}

// Bulk Generate
function bulkGenerateSEO(type, field) {
    const action = confirm('Auto-generate SEO for all ' + type + '?') ? 'auto_generate' : 'clear';
    
    const modal = new bootstrap.Modal(document.getElementById('aiGenerateModal'));
    document.getElementById('aiModalTitle').textContent = `Bulk ${action === 'auto_generate' ? 'Generating' : 'Clearing'} SEO...`;
    modal.show();
    
    fetch('{{ route("admin.seo.bulk") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ type: type, action: action, field: field })
    })
    .then(res => res.json())
    .then(data => {
        modal.hide();
        location.reload();
    })
    .catch(() => {
        modal.hide();
        location.reload();
    });
}

// Update Preview
function updatePreview() {
    const title = document.getElementById('modalMetaTitle')?.value || 'Your Page Title';
    const desc = document.getElementById('modalMetaDesc')?.value || 'Your meta description will appear here...';
    
    document.getElementById('previewTitle').textContent = title.length > 60 ? title.substring(0, 57) + '...' : title;
    document.getElementById('previewDesc').textContent = desc.length > 160 ? desc.substring(0, 157) + '...' : desc;
}

// Update Counters
function updateCounters() {
    const titleLen = document.getElementById('modalMetaTitle')?.value?.length || 0;
    const descLen = document.getElementById('modalMetaDesc')?.value?.length || 0;
    
    document.getElementById('titleCounter').textContent = `${titleLen}/255`;
    document.getElementById('descCounter').textContent = `${descLen}/500`;
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    const modalTitle = document.getElementById('modalMetaTitle');
    const modalDesc = document.getElementById('modalMetaDesc');
    
    if (modalTitle) {
        modalTitle.addEventListener('input', updatePreview);
        modalTitle.addEventListener('input', updateCounters);
    }
    if (modalDesc) {
        modalDesc.addEventListener('input', updatePreview);
        modalDesc.addEventListener('input', updateCounters);
    }
});
</script>

<style>
.seo-preview-card {
    background: var(--bg-tertiary);
    border-radius: 8px;
    padding: 16px;
}

.seo-preview-card h6 {
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.google-preview-box {
    background: white;
    border-radius: 8px;
    padding: 16px;
    border: 1px solid var(--border-color);
}

.google-preview-box .preview-title {
    color: #1a0dab;
    font-size: 18px;
    line-height: 1.3;
    margin-bottom: 2px;
    cursor: pointer;
}

.google-preview-box .preview-title:hover {
    text-decoration: underline;
}

.google-preview-box .preview-url {
    color: #006621;
    font-size: 14px;
    margin-bottom: 2px;
}

.google-preview-box .preview-desc {
    color: #545454;
    font-size: 14px;
    line-height: 1.5;
}

.char-counter {
    font-size: 11px;
    color: var(--text-muted);
}

.nav-tabs.card-header-tabs {
    border: none;
    gap: 4px;
}

.nav-tabs .nav-link {
    border: none;
    border-radius: 6px;
    padding: 10px 16px;
    color: var(--text-secondary);
    font-weight: 500;
    font-size: 13px;
}

.nav-tabs .nav-link:hover {
    color: var(--text-primary);
    background: var(--bg-hover);
}

.nav-tabs .nav-link.active {
    background: var(--primary);
    color: white;
}

.ai-animation i {
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.progress-bar-striped {
    background-image: linear-gradient(45deg, rgba(255,255,255,.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.15) 50%, rgba(255,255,255,.15) 75%, transparent 75%, transparent);
}

.seo-table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}

.seo-table-wrapper::-webkit-scrollbar {
    height: 6px;
}

.seo-table-wrapper::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.seo-table-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.seo-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.seo-table {
    min-width: 900px;
}

.seo-table thead th {
    position: sticky;
    top: 0;
    background: #f8fafc;
    z-index: 10;
    white-space: nowrap;
    padding: 12px 8px;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

.seo-table tbody tr {
    transition: all 0.15s ease;
    border-bottom: 1px solid #f1f5f9;
}

.seo-table tbody tr:hover {
    background: #f8fafc;
}

.seo-table tbody td {
    padding: 12px 8px;
    vertical-align: middle;
}

.seo-score-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    color: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.seo-badge-excellent {
    background: linear-gradient(135deg, #22c55e, #16a34a);
}

.seo-badge-good {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.seo-badge-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.seo-badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.seo-field-preview {
    max-width: 160px;
}

.seo-field-preview .badge {
    font-size: 10px;
    padding: 2px 6px;
}

.action-btns {
    display: flex;
    gap: 4px;
}

.seo-field-card {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border: 1px solid #86efac;
    border-radius: 8px;
    padding: 8px 10px;
    min-width: 120px;
}

.seo-field-card .seo-field-text {
    font-size: 11px;
    color: #166534;
    font-weight: 500;
    line-height: 1.3;
    margin-bottom: 4px;
}

.seo-field-card .seo-field-meta {
    display: flex;
    align-items: center;
}

.seo-char-badge {
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 3px;
}

.seo-char-badge.perfect {
    background: #dcfce7;
    color: #166534;
}

.seo-char-badge.short {
    background: #fef3c7;
    color: #92400e;
}

.seo-char-badge.over {
    background: #fee2e2;
    color: #dc2626;
}

.seo-missing-card {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border: 1px solid #fca5a5;
    border-radius: 8px;
    padding: 8px 10px;
    text-align: center;
    color: #dc2626;
    font-size: 10px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.seo-missing-card i {
    font-size: 12px;
}

.seo-keywords-badge {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.kw-count {
    font-size: 13px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.kw-count.high {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
}

.kw-count.mid {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
}

.kw-count.low {
    background: linear-gradient(135deg, #fce7f3, #fbcfe8);
    color: #9d174d;
}

.kw-preview {
    font-size: 9px;
    color: #6b7280;
}

.kw-missing {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border: 1px solid #fca5a5;
    color: #dc2626;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.products-count-badge {
    background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
    color: #4338ca;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.seo-score-modern {
    display: flex;
    align-items: center;
}

.score-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: white;
    position: relative;
}

.score-circle.score-excellent {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);
}

.score-circle.score-good {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
}

.score-circle.score-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.score-circle.score-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

.score-value {
    font-size: 14px;
}

.score-percent {
    font-size: 8px;
    position: absolute;
    bottom: 6px;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.status-badge.badge-success {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
}

.status-badge.badge-secondary {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #64748b;
}

.seo-table-header-bar {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    border-bottom: 1px solid #334155;
}

.seo-table-header-bar .bar-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #94a3b8;
    padding: 0 8px;
}

.seo-table-header-bar .bar-item.flex-grow {
    flex-grow: 1;
}

.seo-table-header-bar .bar-icon {
    font-size: 12px;
    color: #cbd5e1;
}

.modern-header-row {
    background: linear-gradient(90deg, #f8fafc, #f1f5f9) !important;
}

.modern-header-row th {
    color: #475569 !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.5px !important;
    border-bottom: 2px solid #e2e8f0 !important;
}

/* Categories table styling */
#categoryTable thead th {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    padding: 12px 10px;
    font-weight: 600;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

#categoryTable tbody tr {
    transition: all 0.2s ease;
}

#categoryTable tbody tr:hover {
    background: linear-gradient(90deg, #f0f9ff, #e0f2fe);
}

#categoryTable .product-img {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #e2e8f0;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    background: #f1f5f9;
    color: #475569;
}

.action-btn:hover {
    transform: scale(1.05);
}

.action-btn.edit {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.action-btn.view {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

@media (max-width: 992px) {
    .seo-table-wrapper {
        border-radius: 8px;
        box-shadow: inset 0 0 0 1px #e2e8f0;
    }
}

@media (max-width: 768px) {
    .stat-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
    .seo-table {
        font-size: 11px;
    }
    
    .seo-table thead th,
    .seo-table tbody td {
        padding: 8px 4px;
    }
    
    .action-btns {
        flex-direction: row;
        gap: 2px;
    }
    
.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}

.action-btn.edit {
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    color: white;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
}

.action-btn.edit:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.5);
}

.action-btn.view {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
}

.action-btn.view:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.5);
}

.product-image-wrapper {
    width: 56px;
    height: 56px;
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    border: 2px solid #e2e8f0;
}

.product-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-image-wrapper .image-status {
    position: absolute;
    bottom: -4px;
    right: -4px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    border: 2px solid white;
}

.product-image-wrapper .image-status.has-image {
    background: #10b981;
    color: white;
}

.product-image-wrapper.no-image {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.product-image-wrapper.no-image .image-status {
    background: #ef4444;
    color: white;
    position: absolute;
    bottom: -4px;
    right: -4px;
}
    
    .nav-tabs .nav-link {
        padding: 8px 12px;
        font-size: 12px;
    }
    
    .seo-score-circle {
        width: 40px;
        height: 40px;
        font-size: 10px;
    }
}

@media (max-width: 576px) {
    .stat-grid {
        grid-template-columns: 1fr !important;
    }
    
    .seo-table {
        font-size: 10px;
        min-width: 700px;
    }
    
    .seo-field-preview {
        max-width: 120px;
    }
    
    .google-preview-box {
        padding: 12px;
    }
    
    .google-preview-box .preview-title {
        font-size: 16px;
    }
    
    .google-preview-box .preview-url,
    .google-preview-box .preview-desc {
        font-size: 12px;
    }
}

/* Modern Tab Navigation */
.card-header {
    background: linear-gradient(135deg, #1e293b, #0f172a) !important;
    border-bottom: none !important;
}

.card-header .nav-tabs .nav-link {
    background: rgba(255,255,255,0.08);
    color: #94a3b8;
    border: none;
    margin: 0 4px;
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 600;
}

.card-header .nav-tabs .nav-link:hover {
    background: rgba(255,255,255,0.12);
    color: #fff;
}

.card-header .nav-tabs .nav-link.active {
    background: linear-gradient(135deg, #8b5cf6, #6366f1) !important;
    color: #fff !important;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
}

.card-header .nav-tabs .nav-link .badge {
    background: rgba(255,255,255,0.2) !important;
    font-size: 10px;
    padding: 2px 8px;
}

/* Filter Bar Styling */
#categoryFilterForm .input-group-text {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    border: 1px solid #e2e8f0;
    color: #64748b;
}

#categoryFilterForm .form-control {
    border: 1px solid #e2e8f0;
    padding: 10px 14px;
}

#categoryFilterForm .form-control:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
}

#categoryFilterForm .btn-primary {
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    border: none;
    padding: 10px 20px;
    font-weight: 600;
}

#categoryFilterForm .btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    padding: 10px 20px;
    font-weight: 600;
}
</style>
@endpush
