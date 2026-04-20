@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<div class="row">
    <!-- Import/Export Section -->
    <div class="col-12 mb-4">
        <div class="card bg-light border-0">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-2 mb-md-0"><i class="bi bi-upload me-2"></i>Import Categories</h5>
                        <form action="{{ route('admin.category.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2" data-ajax="true" data-refresh="reload">
                            @csrf
                            <input type="file" name="file" class="form-control" accept=".csv,.json" required>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Import</button>
                        </form>
                        <small class="text-muted">Supported: .csv, .json</small>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <h5 class="mb-2 mb-md-0"><i class="bi bi-download me-2"></i>Export Categories</h5>
                        <a href="{{ route('admin.category.export') }}" class="btn btn-success">
                            <i class="bi bi-download me-1"></i> Download CSV
                        </a>
                        <small class="text-muted d-block">Download all categories</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-folder me-2"></i>All Categories</h3>
                <button class="btn btn-admin btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg me-2"></i>Add Category
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td data-label="Image">
                                @if($category->image)
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="category-thumb">
                                @else
                                <div class="category-thumb-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                                @endif
                            </td>
                            <td data-label="Name">
                                <strong>{{ $category->name }}</strong>
                            </td>
                            <td data-label="Slug"><code>{{ $category->slug }}</code></td>
                            <td data-label="Products"><span class="badge bg-secondary">{{ $category->products_count ?? 0 }}</span></td>
                            <td data-label="Status">
                                <span class="status-badge status-{{ $category->status }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                            </td>
                            <td data-label="Created">{{ $category->created_at->format('M d, Y') }}</td>
                            <td data-label="Actions">
                                <div class="action-btns">
                                    <button class="edit-btn" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST" style="display: inline;" data-ajax="true" data-refresh="reload">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($categories->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-folder-x" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">No categories yet</p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
            <div class="pagination-custom">
                {{ $categories->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Recommended size: 400x400px</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-admin btn-admin-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modals -->
@foreach($categories as $category)
<div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        @if($category->image)
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="img-thumbnail mb-3" style="max-width: 200px; border-radius: 10px;">
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ $category->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $category->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-admin btn-admin-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('styles')
<style>
.table-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
}

.table-card .card-header {
    background: linear-gradient(180deg, #ffffff, #f8fafc);
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
}

.table-card .card-header h3 {
    color: #0f172a;
    font-weight: 800;
}

.table-card table thead th {
    background: #f8fafc;
    color: #334155;
    font-weight: 700;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}

.table-card table tbody td {
    color: #0f172a;
    vertical-align: middle;
}

.table-card table tbody tr:hover {
    background: #f8fbff;
}

.table-card code {
    background: #eff6ff;
    color: #1d4ed8;
    padding: 3px 8px;
    border-radius: 999px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 700;
}

.status-badge.status-active {
    background: #dcfce7;
    color: #166534;
}

.status-badge.status-inactive {
    background: #f1f5f9;
    color: #64748b;
}

.action-btns {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.edit-btn,
.delete-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    border: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    transition: all .2s ease;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12);
}

.edit-btn {
    background: linear-gradient(135deg, #2563eb, #06b6d4);
}

.edit-btn:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
}

.edit-btn i,
.delete-btn i {
    color: #fff;
}

.delete-btn {
    background: linear-gradient(135deg, #ef4444, #f97316);
}

.delete-btn:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
}

.category-thumb,
.category-thumb-placeholder {
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
}

.pagination-custom {
    background: #fff;
    border-top: 1px solid #e2e8f0;
    padding: 14px 16px;
}

@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }

    .card-header .btn-admin-primary,
    .card-header .btn-admin {
        width: 100%;
    }

    .table-card table thead {
        display: none;
    }

    .table-card table tbody tr {
        display: block;
        margin: 12px 12px 0;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.04);
    }

    .table-card table tbody td {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        border: none;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-card table tbody td:last-child {
        border-bottom: none;
    }

    .table-card table tbody td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #64748b;
    }

    .action-btns {
        justify-content: flex-end;
    }

    .edit-btn,
    .delete-btn {
        width: 34px;
        height: 34px;
    }
}

.category-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #eee;
}
.category-thumb-placeholder {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #F7E7CE, #E8D5D5);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.category-thumb-placeholder i {
    font-size: 1.5rem;
    color: #D4AF37;
}
</style>
@endpush
