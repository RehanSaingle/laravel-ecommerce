<table class="table table-hover mb-0">
    <thead>
        <tr>
            <th style="width: 50px;"><input type="checkbox" class="form-check-input" id="selectAll"></th>
            <th>ID</th>
            <th style="min-width: 250px;">Product</th>
            <th>Category</th>
            <th>Price</th>
            <th style="width: 90px;">Stock</th>
            <th style="width: 80px;">Status</th>
            <th style="width: 70px;">Featured</th>
            <th style="width: 60px;">SEO</th>
            <th style="width: 100px;">Created</th>
            <th style="width: 120px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td><input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}"></td>
            <td><strong style="font-size: 12px; color: var(--text-muted);">#{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    @php
                        $productImage = $product->image;
                        if ($productImage && !preg_match('/^https?:\/\//', $productImage)) {
                            $productImage = asset(ltrim($productImage, '/'));
                        }
                    @endphp
                    @if($productImage)
                    <img src="{{ $productImage }}" alt="{{ $product->name }}" class="product-img" style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="product-img" style="width: 45px; height: 45px; background: var(--bg-tertiary); border-radius: 8px; display: none; align-items: center; justify-content: center;">
                        <i class="bi bi-image text-muted"></i>
                    </div>
                    @else
                    <div class="product-img" style="width: 45px; height: 45px; background: var(--bg-tertiary); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-image text-muted"></i>
                    </div>
                    @endif
                    <div>
                        <strong style="font-size: 13px;">{{ Str::limit($product->name, 35) }}</strong><br>
                        <small class="text-muted">{{ Str::limit(strip_tags($product->description ?? ''), 35) }}</small>
                    </div>
                </div>
            </td>
            <td><span class="badge bg-secondary" style="font-size: 11px;">{{ $product->category->name ?? 'N/A' }}</span></td>
            <td>
                @if($product->discount_percentage > 0)
                    <span class="text-decoration-line-through text-muted small">${{ number_format($product->price, 2) }}</span><br>
                    <strong class="text-success">${{ number_format($product->price - ($product->price * $product->discount_percentage / 100), 2) }}</strong>
                @else
                    <strong>${{ number_format($product->price, 2) }}</strong>
                @endif
            </td>
            <td>
                @if($product->stock > 10)
                <span class="badge bg-success" style="font-size: 11px;">{{ $product->stock }}</span>
                @elseif($product->stock > 0)
                <span class="badge bg-warning" style="font-size: 11px;">{{ $product->stock }}</span>
                @elseif($product->allow_backorder)
                <span class="badge bg-info" style="font-size: 11px;">Backorder</span>
                @else
                <span class="badge bg-danger" style="font-size: 11px;">Out</span>
                @endif
            </td>
            <td>
                <span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}" style="font-size: 11px;">
                    {{ ucfirst($product->status) }}
                </span>
            </td>
            <td>
                @if($product->is_featured)<span class="badge bg-warning" style="font-size: 10px;"><i class="bi bi-star-fill"></i></span>@endif
                @if($product->is_bestseller)<span class="badge bg-danger" style="font-size: 10px;"><i class="bi bi-trophy-fill"></i></span>@endif
            </td>
            <td>
                @php $seoComplete = !empty($product->meta_title) && !empty($product->meta_description); @endphp
                @if($seoComplete)
                <span class="badge bg-success" style="font-size: 10px;"><i class="bi bi-check"></i></span>
                @else
                <span class="badge bg-warning" style="font-size: 10px;" title="SEO incomplete"><i class="bi bi-exclamation"></i></span>
                @endif
            </td>
            <td><small class="text-muted">{{ $product->created_at->format('M d, Y') }}</small></td>
            <td>
                <div class="action-btns">
                    <button class="action-btn edit" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="action-btn view" data-bs-toggle="modal" data-bs-target="#seoProductModal{{ $product->id }}" title="SEO">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('product.detail', $product->slug) }}" target="_blank" class="action-btn" style="background: rgba(6, 182, 212, 0.1); color: var(--info);" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                    <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn delete" onclick="return confirm('Are you sure?')" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="11" class="text-center py-5">
                <i class="bi bi-box-seam" style="font-size: 48px; color: var(--text-muted);"></i>
                <p class="text-muted mt-2">No products found</p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
