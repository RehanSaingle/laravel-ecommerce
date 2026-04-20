@extends('admin.layout')

@section('title', 'Products')

@section('content')
<!-- Stats Grid -->
<div class="stat-grid mb-4">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="bi bi-box"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $products->total() }}</h3>
            <p>Total Products</p>
            <small>{{ $products->where('status', 'active')->count() }} active</small>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="bi bi-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $products->where('status', 'active')->count() }}</h3>
            <p>Active</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="bi bi-star"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $products->where('is_featured', true)->count() }}</h3>
            <p>Featured</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $products->where('stock', '<', 10)->count() }}</h3>
            <p>Low Stock</p>
        </div>
    </div>
</div>

<!-- Filters with Live Search -->
<form id="filterForm" class="row g-2 mb-3">
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}" id="liveSearch">
            <button type="button" class="btn btn-outline-secondary" id="clearSearch" title="Clear"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select" id="statusFilter">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select" id="categoryFilter">
            <option value="">All Categories</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
        <a href="{{ route('admin.products') }}" class="btn btn-outline w-100" id="resetFilters">Reset</a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const liveSearch = document.getElementById('liveSearch');
    const clearSearch = document.getElementById('clearSearch');
    const filterForm = document.getElementById('filterForm');
    const tableWrap = document.getElementById('productsTableWrap');
    const paginationWrap = document.getElementById('productsPagination');
    let searchTimer;

    function buildFilterUrl() {
        return '{{ route("admin.products") }}?' + new URLSearchParams(new FormData(filterForm)).toString();
    }

    function loadProducts(url, shouldPushState = true) {
        if (!tableWrap) {
            return;
        }

        tableWrap.style.opacity = '0.5';

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.html) {
                    tableWrap.innerHTML = data.html;
                } else {
                    tableWrap.innerHTML = '<div class="text-center py-5 text-muted">No products found</div>';
                }
                if (paginationWrap) {
                    paginationWrap.innerHTML = data.pagination || '';
                }
                tableWrap.style.opacity = '1';
                if (shouldPushState) {
                    history.pushState({}, '', url);
                }
            })
            .catch(() => {
                tableWrap.style.opacity = '1';
            });
    }
    
    // Live search with debounce
    if (liveSearch) {
        liveSearch.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                loadProducts(buildFilterUrl());
            }, 400);
        });
        
        clearSearch?.addEventListener('click', function() {
            liveSearch.value = '';
            liveSearch.dispatchEvent(new Event('input'));
        });
    }
    
    // Auto-filter on select change
    document.querySelectorAll('#statusFilter, #categoryFilter').forEach(select => {
        select.addEventListener('change', function() {
            loadProducts(buildFilterUrl());
        });
    });

    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadProducts(buildFilterUrl());
        });
    }

    document.addEventListener('click', function(e) {
        const link = e.target.closest('#productsPagination a');
        if (!link) {
            return;
        }

        e.preventDefault();
        loadProducts(link.href);
    });

    document.addEventListener('change', function(e) {
        const selectAll = e.target.closest('#productsTableWrap #selectAll');
        if (!selectAll) {
            return;
        }

        document.querySelectorAll('#productsTableWrap .product-checkbox').forEach(function(cb) {
            cb.checked = selectAll.checked;
        });
    });

    window.addEventListener('popstate', function() {
        loadProducts(window.location.href, false);
    });
});
</script>

<!-- Products Table -->
<div class="table-card">
    <div class="card-header">
        <h3><i class="bi bi-box-seam me-2"></i>All Products ({{ $products->total() }})</h3>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-1"></i> Add Product
        </button>
    </div>
    <div class="table-responsive" id="productsTableWrap">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                    <th>ID</th>
                    <th style="min-width: 250px;">Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th style="width: 80px;">Stock</th>
                    <th style="width: 70px;">Status</th>
                    <th style="width: 100px;">Created</th>
                    <th style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                @php
                    $productImage = $product->image;
                    if ($productImage) {
                        if (!preg_match('/^https?:\/\//', $productImage)) {
                            $productImage = asset(ltrim($productImage, '/'));
                        }
                    }
                @endphp
                <tr>
                    <td><input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}"></td>
                    <td><strong style="color: var(--text-muted);">#{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($productImage)
                            <img src="{{ $productImage }}" alt="{{ $product->name }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @else
                            <div style="width: 40px; height: 40px; background: var(--hover-bg); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                            @endif
                            <div>
                                <strong style="font-size: 0.88rem;">{{ Str::limit($product->name, 30) }}</strong>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $product->category->name ?? 'N/A' }}</span></td>
                    <td>
                        @if($product->discount_percentage > 0)
                        <span class="text-decoration-line-through text-muted" style="font-size: 0.75rem;">${{ number_format($product->price, 2) }}</span><br>
                        <strong class="text-success">${{ number_format($product->price - ($product->price * $product->discount_percentage / 100), 2) }}</strong>
                        @else
                        <strong>${{ number_format($product->price, 2) }}</strong>
                        @endif
                    </td>
                    <td>
                        @if($product->stock > 10)
                        <span class="badge bg-success">{{ $product->stock }}</span>
                        @elseif($product->stock > 0)
                        <span class="badge bg-warning">{{ $product->stock }}</span>
                        @else
                        <span class="badge bg-danger">Out</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td><small class="text-muted">{{ $product->created_at->format('M d, Y') }}</small></td>
                    <td>
                        <div class="action-btns">
                            <button class="edit" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" style="display: inline;" data-ajax="true" data-refresh="reload">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete" onclick="return confirm('Delete this product?')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <i class="bi bi-box-seam" style="font-size: 3rem; color: var(--text-muted);"></i>
                        <p class="text-muted mt-2">No products found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-custom" id="productsPagination">
        @if($products->hasPages())
            {{ $products->withQueryString()->links() }}
        @endif
    </div>
</div>
@endsection

@section('modals')
<!-- Add Product Modal -->
<div class="modal fade product-form-modal" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" data-ajax="true" data-refresh="reload">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-light border mb-3 d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <strong><i class="bi bi-stars me-1"></i> AI Product Assistant</strong>
                            <div class="small text-muted">Auto-generate title, SEO, description, pricing and marketing copy from the product name.</div>
                        </div>
                        <div class="d-flex gap-2 align-items-center flex-wrap justify-content-end">
                            <select class="form-select form-select-sm" style="width: 160px;" name="ai_tone">
                                <option value="premium">Premium</option>
                                <option value="sales">Sales</option>
                                <option value="seo">SEO</option>
                                <option value="minimal">Minimal</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-dark" onclick="autoFillProductAI(this, this.closest('.modal'))">
                                <i class="bi bi-lightning-charge me-1"></i> AI Autofill
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="bulkGenerateAI(this, this.closest('.modal'))">
                                <i class="bi bi-layers me-1"></i> Bulk Generate
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong><i class="bi bi-eye me-1"></i> AI Preview</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="autoFillProductAI(this, this.closest('.modal'))">Regenerate</button>
                                </div>
                                <div class="small text-muted" id="aiPreviewTitle">Title will appear here</div>
                                <div class="fw-semibold mt-2" id="aiPreviewMeta">Meta title and SEO details will appear here</div>
                                <div class="small mt-2" id="aiPreviewDesc">Preview of the AI-generated copy will appear here.</div>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g., Chanel No. 5">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Short Description *</label>
                            <textarea name="description" class="form-control" rows="2" required placeholder="Brief description..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Long Description</label>
                            <div class="quill-editor" data-name="long_description" data-initial=""></div>
                            <input type="hidden" name="long_description" value="{{ old('long_description') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tags</label>
                            <div class="tags-input" data-name="meta_keywords"></div>
                            <input type="hidden" name="meta_keywords" value="{{ old('meta_keywords') }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Gallery Images</label>
                            <input type="file" name="images[]" class="form-control images-input" accept="image/*" multiple>
                            <div class="d-flex gap-2 mt-2 images-preview" style="flex-wrap:wrap;"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="SEO title for search engines">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Focus Keywords</label>
                            <input type="text" name="focus_keywords" class="form-control" placeholder="primary SEO keywords">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3" placeholder="SEO description for Google search"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Search-Friendly Phrases</label>
                            <textarea name="search_phrases" class="form-control" rows="2" placeholder="buy product name, best perfume, luxury fragrance"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Marketing Copy</label>
                            <textarea name="marketing_copy" class="form-control" rows="3" placeholder="Short promotional copy for banners/email/social"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">CTA Text</label>
                            <input type="text" name="cta" class="form-control" placeholder="Shop Now, Buy Today, Limited Offer">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" class="form-control" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Compare Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="compare_price" class="form-control" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="Auto generated if empty">
                            <small class="text-muted">Leave blank to auto-generate SKU</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" placeholder="e.g., Chanel">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Colors</label>
                            <input type="text" name="colors_text" class="form-control" placeholder="Red, White, Black">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sizes</label>
                            <input type="text" name="sizes_text" class="form-control" placeholder="30ml, 50ml, 100ml">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Weight</label>
                            <input type="number" name="weight" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Length</label>
                            <input type="number" name="length" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Width</label>
                            <input type="number" name="width" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Height</label>
                            <input type="number" name="height" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="form-check me-3">
                                <input type="checkbox" name="is_featured" class="form-check-input" value="1" id="addFeatured">
                                <label class="form-check-label" for="addFeatured">Featured</label>
                            </div>
                            <div class="form-check me-3">
                                <input type="checkbox" name="is_bestseller" class="form-check-input" value="1" id="addBestseller">
                                <label class="form-check-label" for="addBestseller">Bestseller</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="allow_backorder" class="form-check-input" value="1" id="addBackorder">
                                <label class="form-check-label" for="addBackorder">Backorder</label>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modals -->
@foreach($products as $product)
<div class="modal fade product-form-modal" id="editProductModal{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-light border mb-3 d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <strong><i class="bi bi-stars me-1"></i> AI Product Assistant</strong>
                            <div class="small text-muted">Regenerate optimized content from the current product name and category.</div>
                        </div>
                        <div class="d-flex gap-2 align-items-center flex-wrap justify-content-end">
                            <select class="form-select form-select-sm" style="width: 160px;" name="ai_tone">
                                <option value="premium">Premium</option>
                                <option value="sales">Sales</option>
                                <option value="seo">SEO</option>
                                <option value="minimal">Minimal</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-dark" onclick="autoFillProductAI(this, this.closest('.modal'))">
                                <i class="bi bi-arrow-repeat me-1"></i> Regenerate AI
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="bulkGenerateAI(this, this.closest('.modal'))">
                                <i class="bi bi-layers me-1"></i> Bulk Generate
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong><i class="bi bi-eye me-1"></i> AI Preview</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="autoFillProductAI(this, this.closest('.modal'))">Regenerate</button>
                                </div>
                                <div class="small text-muted" id="aiPreviewTitle">Title will appear here</div>
                                <div class="fw-semibold mt-2" id="aiPreviewMeta">Meta title and SEO details will appear here</div>
                                <div class="small mt-2" id="aiPreviewDesc">Preview of the AI-generated copy will appear here.</div>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Short Description *</label>
                            <textarea name="description" class="form-control" rows="2" required>{{ $product->description }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Long Description</label>
                            <div class="quill-editor" data-name="long_description"></div>
                            <input type="hidden" name="long_description" value="{{ $product->long_description }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ $product->meta_title }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Focus Keywords</label>
                            <input type="text" name="focus_keywords" class="form-control" value="{{ $product->focus_keywords ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <div class="tags-input" data-name="meta_keywords"></div>
                            <input type="hidden" name="meta_keywords" value="{{ $product->meta_keywords }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3">{{ $product->meta_description }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Search-Friendly Phrases</label>
                            <textarea name="search_phrases" class="form-control" rows="2">{{ $product->search_phrases ?? '' }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Marketing Copy</label>
                            <textarea name="marketing_copy" class="form-control" rows="3">{{ $product->marketing_copy }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">CTA Text</label>
                            <input type="text" name="cta" class="form-control" value="{{ $product->cta }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" class="form-control" step="0.01" value="{{ $product->price }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Compare Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="compare_price" class="form-control" step="0.01" value="{{ $product->compare_price }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" placeholder="Auto generated if empty">
                            <small class="text-muted">If cleared, a new SKU will be auto-generated</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" value="{{ $product->brand }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Colors</label>
                            <input type="text" name="colors_text" class="form-control" value="{{ is_array($product->colors) ? implode(', ', $product->colors) : $product->colors }}" placeholder="Red, White, Black">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sizes</label>
                            <input type="text" name="sizes_text" class="form-control" value="{{ is_array($product->sizes) ? implode(', ', $product->sizes) : $product->sizes }}" placeholder="30ml, 50ml, 100ml">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Weight</label>
                            <input type="number" name="weight" class="form-control" step="0.01" value="{{ $product->weight }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Length</label>
                            <input type="number" name="length" class="form-control" step="0.01" value="{{ $product->length }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Width</label>
                            <input type="number" name="width" class="form-control" step="0.01" value="{{ $product->width }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Height</label>
                            <input type="number" name="height" class="form-control" step="0.01" value="{{ $product->height }}">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="form-check me-3">
                                <input type="checkbox" name="is_featured" class="form-check-input" value="1" id="feat{{ $product->id }}" {{ $product->is_featured ? 'checked' : '' }}>
                                <label class="form-check-label" for="feat{{ $product->id }}">Featured</label>
                            </div>
                            <div class="form-check me-3">
                                <input type="checkbox" name="is_bestseller" class="form-check-input" value="1" id="best{{ $product->id }}" {{ $product->is_bestseller ? 'checked' : '' }}>
                                <label class="form-check-label" for="best{{ $product->id }}">Bestseller</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="allow_backorder" class="form-check-input" value="1" id="back{{ $product->id }}" {{ $product->allow_backorder ? 'checked' : '' }}>
                                <label class="form-check-label" for="back{{ $product->id }}">Backorder</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @php
                                $editProductImage = $product->image;
                                if ($editProductImage) {
                                    if (!preg_match('/^https?:\/\//', $editProductImage)) {
                                        $editProductImage = asset(ltrim($editProductImage, '/'));
                                    }
                                }
                            @endphp
                            @if($editProductImage)
                            <img src="{{ $editProductImage }}" alt="{{ $product->name }}" style="width: 80px; height: 80px; object-fit: cover; margin-top: 8px; border-radius: 6px; border: 1px solid #e6e9ef;" onerror="this.style.display='none';">
                            @endif
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Add Gallery Images</label>
                            <input type="file" name="images[]" class="form-control images-input" accept="image/*" multiple>
                            <div class="d-flex gap-2 mt-2 images-preview" style="flex-wrap:wrap;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const params = new URLSearchParams(new FormData(filterForm)).toString();
            window.location.href = '{{ route("admin.products") }}?' + params;
        });
    }

    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.product-checkbox').forEach(function(cb) {
            cb.checked = this.checked;
        }.bind(this));
    });
    
    // Initialize Quill and tags when modal is shown
    document.addEventListener('shown.bs.modal', function(e) {
        const modal = e.target;
        if (!modal) return;
        // Init quill
        modal.querySelectorAll('.quill-editor').forEach(function(editor) {
            if (editor.__quill) return;
            const quill = new Quill(editor, {
                theme: 'snow',
                modules: { toolbar: [['bold','italic','underline'], [{ header: [1,2,3,false] }], ['link','image'], [{ list: 'ordered' }, { list: 'bullet' }]] }
            });
            editor.__quill = quill;
            // set initial content from hidden input
            const name = editor.dataset.name;
            if (name) {
                const hidden = modal.querySelector('input[name="'+name+'"]');
                if (hidden && hidden.value) quill.root.innerHTML = hidden.value;
            }
        });

        // Init tags UI
        modal.querySelectorAll('.tags-input').forEach(function(container) {
            if (container.__tagsInit) return;
            container.__tagsInit = true;
            const name = container.dataset.name;
            const hidden = modal.querySelector('input[name="'+name+'"]');
            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'form-control border-0 p-0';
            input.placeholder = 'Add tag and press Enter';
            container.appendChild(input);

            const renderTags = function() {
                // remove existing chips (except input)
                Array.from(container.querySelectorAll('.tag-chip')).forEach(function(chip) { chip.remove(); });
                const values = (hidden?.value || '').split(',').map(t => t.trim()).filter(Boolean);
                values.forEach(function(t) {
                    const chip = document.createElement('span');
                    chip.className = 'tag-chip badge bg-primary text-white me-1';
                    chip.style.cursor = 'default';
                    chip.textContent = t;
                    const rm = document.createElement('button');
                    rm.type = 'button';
                    rm.className = 'btn-close btn-close-white btn-sm ms-2';
                    rm.style.opacity = '0.9';
                    rm.onclick = function() {
                        const newVals = (hidden.value || '').split(',').map(x => x.trim()).filter(x => x && x !== t);
                        hidden.value = newVals.join(',');
                        renderTags();
                    };
                    chip.appendChild(rm);
                    container.insertBefore(chip, input);
                });
            };

            input.addEventListener('keydown', function(ev) {
                if (ev.key === 'Enter') {
                    ev.preventDefault();
                    const v = input.value.trim();
                    if (!v) return;
                    const existing = (hidden.value || '').split(',').map(x => x.trim()).filter(Boolean);
                    if (!existing.includes(v)) {
                        existing.push(v);
                        hidden.value = existing.join(',');
                        renderTags();
                    }
                    input.value = '';
                }
            });

            // populate if initial value
            renderTags();
        });

        // Init image previews
        modal.querySelectorAll('.images-input').forEach(function(inp) {
            if (inp.__previewAttached) return;
            inp.__previewAttached = true;
            const preview = inp.closest('.modal-body')?.querySelector('.images-preview');
            inp.addEventListener('change', function() {
                if (!preview) return;
                preview.innerHTML = '';
                Array.from(inp.files || []).forEach(function(file) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        const img = document.createElement('img');
                        img.src = ev.target.result;
                        img.style.width = '80px';
                        img.style.height = '80px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '6px';
                        img.style.border = '1px solid #e6e9ef';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        });
    });

    // Intercept modal forms and submit via AJAX using apiFetch (copy quill/tags before submit)
    document.querySelectorAll('.modal form').forEach(function(frm) {
        frm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = this;

            // copy quill contents into hidden inputs
            form.querySelectorAll('.quill-editor').forEach(function(editor) {
                const quill = editor.__quill;
                const name = editor.dataset.name;
                if (quill && name) {
                    const hidden = form.querySelector('input[name="'+name+'"]');
                    if (hidden) hidden.value = quill.root.innerHTML;
                }
            });

            // ensure tags inputs are reflected in hidden inputs
            form.querySelectorAll('.tags-input').forEach(function(container) {
                const name = container.dataset.name;
                const hidden = form.querySelector('input[name="'+name+'"]');
                if (hidden) {
                    // rebuild from chips
                    const chips = Array.from(container.querySelectorAll('.tag-chip')).map(function(c) { return c.firstChild ? c.firstChild.textContent : c.textContent; });
                    // fallback to existing value if no chips
                    if (chips.length) hidden.value = chips.join(',');
                }
            });

            const action = form.action;
            // Determine method override
            let method = (form.getAttribute('method') || 'POST').toUpperCase();
            const fd = new FormData(form);
            if (fd.get('_method')) {
                method = fd.get('_method').toUpperCase();
                fd.delete('_method');
            }

            try {
                const payload = await apiFetch(action, { method: method, body: fd });
                if (payload && payload.success) {
                    showToast('success', payload.message || 'Saved');
                    // Close parent modal
                    const modalEl = form.closest('.modal');
                    if (modalEl) {
                        const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        bsModal.hide();
                    }
                    // Refresh page / table
                    setTimeout(function() { location.reload(); }, 600);
                }
            } catch (err) {
                // Errors are shown by apiFetch via toast
                console.error('Submit error', err);
            }
        });
    });
});

async function autoFillProductAI(button, modal) {
    const productNameInput = modal?.querySelector('input[name="name"]');
    const categorySelect = modal?.querySelector('select[name="category_id"]');
    const brandInput = modal?.querySelector('input[name="brand"]');
    const name = productNameInput?.value?.trim();

    if (!name) {
        showToast('error', 'Enter product name first');
        return;
    }

    const original = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating...';

    try {
        const response = await fetch('{{ route("admin.product.generate_ai") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                name,
                category_id: categorySelect?.value || null,
                brand: brandInput?.value || '',
                mode: 'all',
                audience: 'premium perfume buyers',
                tone: modal?.querySelector('select[name="ai_tone"]')?.value || 'premium'
            })
        });

        const json = await response.json();
        const data = json?.data || json;
        if (!response.ok || data?.success === false) {
            throw new Error(json?.message || 'AI generation failed');
        }

        const ai = data?.data || data;

        const setVal = (selector, value) => {
            const el = modal?.querySelector(selector);
            if (el && value !== undefined && value !== null) el.value = value;
        };

        setVal('input[name="name"]', ai.title || name);
        setVal('textarea[name="description"]', ai.description || `Premium ${name} crafted for modern fragrance lovers.`);
        setVal('textarea[name="long_description"]', ai.long_description || `Discover ${name} with a luxurious scent profile, premium presentation, and lasting appeal.`);
        setVal('input[name="meta_title"]', ai.meta_title || `${name} | Premium Fragrance`);
        setVal('input[name="focus_keywords"]', ai.focus_keywords || ai.tags || `${name}, premium fragrance`);
        setVal('textarea[name="meta_description"]', ai.meta_description || `Explore ${name}, a premium perfume designed to elevate your daily style.`);
        setVal('input[name="meta_keywords"]', ai.meta_keywords || ai.tags || `${name}, perfume, fragrance, luxury`);
        setVal('textarea[name="search_phrases"]', ai.search_phrases || `buy ${name}, best fragrance, premium perfume`);
        setVal('input[name="price"]', ai.price_suggestion ? String(ai.price_suggestion).replace(/[^0-9.]/g, '') : '');
        setVal('input[name="colors_text"]', ai.colors || ai.color_suggestions || '');
        setVal('input[name="sizes_text"]', ai.sizes || ai.size_suggestions || '');
        setVal('input[name="sku"]', ai.sku || '');
        setVal('input[name="brand"]', ai.brand || brandInput?.value || '');

        const marketingField = modal?.querySelector('textarea[name="marketing_copy"]');
        if (marketingField) marketingField.value = ai.marketing_copy || `Promote ${name} with a polished, high-conversion message.`;

        const ctaField = modal?.querySelector('input[name="cta"]');
        if (ctaField) ctaField.value = ai.cta || 'Shop Now';

        const previewTitle = modal?.querySelector('#aiPreviewTitle');
        const previewMeta = modal?.querySelector('#aiPreviewMeta');
        const previewDesc = modal?.querySelector('#aiPreviewDesc');
        if (previewTitle) previewTitle.textContent = ai.title || name;
        if (previewMeta) previewMeta.textContent = ai.meta_title || `${name} | Premium Fragrance`;
        if (previewDesc) previewDesc.textContent = (ai.long_description || ai.description || '').slice(0, 240);

        showToast('success', 'AI content generated');
    } catch (error) {
        console.error(error);
        showToast('error', error.message || 'AI generation failed');
    } finally {
        button.disabled = false;
        button.innerHTML = original;
    }
}

async function bulkGenerateAI(button, modal) {
    const selected = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
    if (!selected.length) {
        showToast('error', 'Select products first');
        return;
    }

    const original = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating...';

    try {
        for (const id of selected) {
            const rowButton = document.querySelector(`#editProductModal${id} button[onclick*="autoFillProductAI"]`);
            const rowModal = document.getElementById(`editProductModal${id}`);
            if (rowButton && rowModal) {
                await autoFillProductAI(rowButton, rowModal);
            }
        }
        showToast('success', 'Bulk AI generation completed');
    } catch (error) {
        console.error(error);
        showToast('error', error.message || 'Bulk generation failed');
    } finally {
        button.disabled = false;
        button.innerHTML = original;
    }
}
</script>
@endpush

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    #addProductModal .modal-body,
    #editProductModal .modal-body,
    .product-form-modal .modal-body {
        max-height: 70vh;
        overflow-y: auto;
        padding-right: 12px;
    }

    #addProductModal .modal-content,
    #editProductModal .modal-content,
    .product-form-modal .modal-content {
        max-height: 90vh;
    }
    .tags-input {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem;
        padding: .45rem .6rem;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        min-height: 42px;
    }
    .tags-input .tag-chip {
        display: inline-flex;
        align-items: center;
        padding: .25rem .5rem;
        border-radius: 999px;
    }
    .images-preview img { margin-right: .5rem; margin-bottom: .5rem; }
</style>
@endpush
