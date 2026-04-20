@foreach($products as $product)
<tr class="product-row">
    <td>
        <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
    </td>
    <td><strong class="text-primary">#{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
    <td>
        <div class="d-flex align-items-center">
            @if($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-img me-3" loading="lazy">
            @else
            <div class="product-img-placeholder me-3">
                <i class="bi bi-image text-muted"></i>
            </div>
            @endif
            <div>
                <strong>{{ $product->name }}</strong>
                <br>
                <small class="text-muted">{{ Str::limit(strip_tags($product->description), 40) }}</small>
                @if($product->sku)
                <br>
                <small class="text-info">SKU: {{ $product->sku }}</small>
                @endif
            </div>
        </div>
    </td>
    <td>
        <span class="badge bg-secondary">{{ $product->category->name ?? 'N/A' }}</span>
    </td>
    <td>
        @if($product->discount_percentage > 0)
        <span class="text-decoration-line-through text-muted small">${{ number_format($product->price, 2) }}</span>
        <br>
        <strong class="text-success">${{ number_format($product->price - ($product->price * $product->discount_percentage / 100), 2) }}</strong>
        @else
        <strong>${{ number_format($product->price, 2) }}</strong>
        @endif
        @if($product->discount_percentage > 0)
        <br>
        <span class="badge bg-danger">{{ $product->discount_percentage }}% OFF</span>
        @endif
    </td>
    <td>
        @if($product->stock > 0)
        <span class="badge bg-success">{{ $product->stock }}</span>
        @elseif($product->allow_backorder)
        <span class="badge bg-warning">Backorder</span>
        @else
        <span class="badge bg-danger">Out of Stock</span>
        @endif
    </td>
    <td>
        <span class="status-badge status-{{ $product->status }}">
            {{ ucfirst($product->status) }}
        </span>
    </td>
    <td>
        @if($product->is_featured)
        <span class="badge bg-warning"><i class="bi bi-star-fill"></i></span>
        @endif
        @if($product->is_bestseller)
        <span class="badge bg-danger"><i class="bi bi-trophy-fill"></i></span>
        @endif
    </td>
    <td>
        @php
            $seoComplete = !empty($product->meta_title) && !empty($product->meta_description) && !empty($product->meta_keywords);
        @endphp
        @if($seoComplete)
        <span class="badge bg-success"><i class="bi bi-check-lg"></i></span>
        @else
        <span class="badge bg-warning" title="SEO incomplete"><i class="bi bi-exclamation"></i></span>
        @endif
    </td>
    <td>
        <small>{{ $product->created_at->format('M d, Y') }}</small>
    </td>
    <td>
        <div class="action-btns">
            <button class="edit-btn" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" title="Edit">
                <i class="bi bi-pencil"></i>
            </button>
            <button class="seo-btn" data-bs-toggle="modal" data-bs-target="#seoProductModal{{ $product->id }}" title="SEO">
                <i class="bi bi-search"></i>
            </button>
            <a href="{{ route('product.detail', $product->slug) }}" target="_blank" class="view-btn" title="View">
                <i class="bi bi-eye"></i>
            </a>
            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('Are you sure? This action cannot be undone.')" title="Delete">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </td>
</tr>
@endforeach

@if($products->isEmpty())
<tr>
    <td colspan="11" class="text-center py-5">
        <div class="empty-state">
            <i class="bi bi-box-seam" style="font-size: 4rem; color: #dee2e6;"></i>
            <h4 class="mt-3 text-muted">No Products Yet</h4>
            <p class="text-muted">Click the button above to add your first product</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-2"></i>Add Product
            </button>
        </div>
    </td>
</tr>
@endif