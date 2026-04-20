@extends('admin.layout')

@section('title', 'Create Role')

@section('content')
<style>
:root {
    --primary-grad: linear-gradient(135deg, #667eea, #764ba2);
}

.create-page {
    min-height: 80vh;
}

.form-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.form-label {
    font-weight: 600;
    font-size: 13px;
    color: #374151;
    margin-bottom: 6px;
}

.form-role-input {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.2s;
}
.form-role-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    outline: none;
}

.permission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 8px;
    max-height: 300px;
    overflow-y: auto;
    padding: 12px;
    background: #f8fafc;
    border-radius: 10px;
}

.perm-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    cursor: pointer;
    transition: all 0.2s;
}
.perm-checkbox:hover {
    border-color: #667eea;
    background: #f0f5ff;
}
.perm-checkbox input:checked + span {
    color: #667eea;
    font-weight: 600;
}

.btn-save {
    background: var(--primary-grad);
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: all 0.2s;
}
.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

@media (max-width: 768px) {
    .form-card {
        padding: 16px;
    }
    .permission-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="create-page">
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0"><i class="bi bi-shield-plus me-2" style="color: #667eea;"></i>Create New Role</h4>
                    <p class="text-muted mb-0 small">Add a new user role with permissions</p>
                </div>
                <a href="{{ route('admin.users.roles') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>
            
            <div class="card-body">
                <form action="{{ route('admin.users.role-store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role Name *</label>
                            <input type="text" name="name" class="form-role-input w-100" placeholder="e.g., Manager" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug *</label>
                            <input type="text" name="slug" class="form-role-input w-100" placeholder="e.g., manager" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-role-input w-100" rows="2" placeholder="Brief description of this role..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Permissions</label>
                        <div class="permission-grid">
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="dashboard">
                                <span>Dashboard</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="products.view">
                                <span>View Products</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="products.create">
                                <span>Create Products</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="products.edit">
                                <span>Edit Products</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="products.delete">
                                <span>Delete Products</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="orders.view">
                                <span>View Orders</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="orders.edit">
                                <span>Edit Orders</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="users.view">
                                <span>View Users</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="users.create">
                                <span>Create Users</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="users.edit">
                                <span>Edit Users</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="users.delete">
                                <span>Delete Users</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="settings.general">
                                <span>General Settings</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="settings.payment">
                                <span>Payment Settings</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="settings.shipping">
                                <span>Shipping Settings</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="cms.pages">
                                <span>Pages</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="cms.blog">
                                <span>Blog</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="cms.media">
                                <span>Media</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="analytics">
                                <span>Analytics</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="coupons">
                                <span>Coupons</span>
                            </label>
                            <label class="perm-checkbox">
                                <input type="checkbox" name="permissions[]" value="categories">
                                <span>Categories</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check-lg me-1"></i>Create Role
                        </button>
                        <a href="{{ route('admin.users.roles') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection