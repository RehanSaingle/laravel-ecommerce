@extends('admin.layout')
@section('title', 'Roles & Permissions')

@section('content')
@php
    $adminRole = App\Models\Role::where('slug', 'admin')->first() ?? $roles->first();
    $editorRole = App\Models\Role::where('slug', 'editor')->first();
    $customerRole = App\Models\Role::where('slug', 'customer')->first();
    $userRole = App\Models\Role::where('slug', 'user')->first();

    $adminCount = $adminRole ? $adminRole->users()->count() : 0;
    $editorCount = $editorRole ? $editorRole->users()->count() : 0;
    $customerCount = $customerRole ? $customerRole->users()->count() : 0;
    $userCount = $userRole ? $userRole->users()->count() : 0;

    $roleStats = [
        ['label' => 'Total Roles', 'value' => $roles->total(), 'class' => 'primary'],
        ['label' => 'Assigned Users', 'value' => \App\Models\User::whereNotNull('role_id')->count(), 'class' => 'success'],
        ['label' => 'Admins', 'value' => $adminCount, 'class' => 'warning'],
        ['label' => 'Editors', 'value' => $editorCount, 'class' => 'info'],
        ['label' => 'Customers', 'value' => $customerCount, 'class' => 'purple'],
        ['label' => 'Users', 'value' => $userCount, 'class' => 'pink'],
    ];
@endphp

<div class="roles-pro">
    <div class="roles-hero table-card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="mb-1"><i class="bi bi-shield-check me-2"></i>Roles & Permissions</h3>
                <p class="text-muted mb-0">Manage access control with a clean, responsive admin experience.</p>
            </div>
            <a href="{{ route('admin.users.role-create') }}" class="btn btn-role-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Role
            </a>
        </div>
    </div>

    <div class="roles-stats-grid mb-4">
        @foreach($roleStats as $stat)
        <div class="role-stat-card {{ $stat['class'] }}">
            <span>{{ $stat['label'] }}</span>
            <strong>{{ number_format($stat['value']) }}</strong>
        </div>
        @endforeach
    </div>

    <div class="table-card">
        <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <h4 class="mb-0">Role Directory</h4>
                <p class="text-muted mb-0 small">View, edit, and remove roles with live assignment counts.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="#permissions" class="btn btn-role-outline">Permissions</a>
                <a href="{{ route('admin.users.role-create') }}" class="btn btn-role-primary">Create New</a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="roles-toolbar">
                <button class="role-chip active" type="button" data-filter="all">All</button>
                <button class="role-chip" type="button" data-filter="admin">Admin</button>
                <button class="role-chip" type="button" data-filter="editor">Editor</button>
                <button class="role-chip" type="button" data-filter="customer">Customer</button>
                <button class="role-chip" type="button" data-filter="user">User</button>
            </div>

            <div class="roles-grid p-3">
                @forelse($roles as $role)
                @php
                    $userCountForRole = $role->users()->count();
                    $roleSlug = $role->slug;
                    $roleLabelClass = match($roleSlug) {
                        'admin' => 'admin',
                        'editor' => 'editor',
                        'customer' => 'customer',
                        'user' => 'user',
                        default => 'default'
                    };
                    $roleIcon = match($roleSlug) {
                        'admin' => 'person-workspace',
                        'editor' => 'pencil-square',
                        'customer' => 'cart-check',
                        'user' => 'person',
                        default => 'person'
                    };
                @endphp
                <div class="role-card {{ $roleSlug }}" data-role="{{ $roleSlug }}">
                    <div class="role-card-top">
                        <div>
                            <h5>{{ $role->name }}</h5>
                            <code>{{ $role->slug }}</code>
                        </div>
                        <span class="role-badge role-badge-{{ $roleLabelClass }}">
                            <i class="bi bi-{{ $roleIcon }}"></i>{{ ucfirst($roleSlug) }}
                        </span>
                    </div>

                    <p class="role-desc">{{ $role->description ?? 'No description provided' }}</p>

                    <div class="role-card-footer">
                        <span class="user-count-badge"><i class="bi bi-people me-1"></i>{{ $userCountForRole }} {{ $userCountForRole == 1 ? 'user' : 'users' }}</span>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('admin.users.role-edit', $role->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @if($userCountForRole == 0 && $roleSlug != 'admin')
                            <form method="POST" action="{{ route('admin.users.role-destroy', $role->id) }}" class="d-inline" onsubmit="return confirm('Delete role?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state w-100">
                    <i class="bi bi-inbox"></i>
                    <h5 class="mt-3">No roles found</h5>
                    <p class="text-muted mb-3">Start by creating your first role.</p>
                    <a href="{{ route('admin.users.role-create') }}" class="btn btn-role-primary">Create First Role</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="table-card mt-4" id="permissions">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-0">Permission Manager</h4>
                <p class="text-muted mb-0 small">Responsive permission groups with one-click toggles.</p>
            </div>
            <span class="badge bg-light text-dark">Target Role: {{ $adminRole?->name ?? 'N/A' }}</span>
        </div>
        <div class="card-body">
            <form action="{{ $adminRole ? route('admin.users.role-update', $adminRole->id) : '#' }}" method="POST" id="permForm">
                @csrf @method('PUT')

                <div class="perm-grid">
                    <div class="perm-group">
                        <div class="perm-group-title"><i class="bi bi-box-seam"></i>Products</div>
                        <label class="permission-item"><span><i class="bi bi-eye me-2"></i>View Products</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="products.view"></label>
                        <label class="permission-item"><span><i class="bi bi-plus-circle me-2"></i>Create Products</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="products.create"></label>
                        <label class="permission-item"><span><i class="bi bi-pencil me-2"></i>Edit Products</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="products.edit"></label>
                        <label class="permission-item"><span><i class="bi bi-trash me-2"></i>Delete Products</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="products.delete"></label>
                    </div>

                    <div class="perm-group">
                        <div class="perm-group-title"><i class="bi bi-people"></i>Users</div>
                        <label class="permission-item"><span><i class="bi bi-person-plus me-2"></i>Create Users</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="users.create"></label>
                        <label class="permission-item"><span><i class="bi bi-person-dash me-2"></i>Delete Users</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="users.delete"></label>
                    </div>

                    <div class="perm-group">
                        <div class="perm-group-title"><i class="bi bi-gear"></i>Settings</div>
                        <label class="permission-item"><span><i class="bi bi-sliders me-2"></i>General Settings</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="settings.general"></label>
                        <label class="permission-item"><span><i class="bi bi-credit-card me-2"></i>Payment Settings</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="settings.payment"></label>
                        <label class="permission-item"><span><i class="bi bi-truck me-2"></i>Shipping Settings</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="settings.shipping"></label>
                    </div>

                    <div class="perm-group">
                        <div class="perm-group-title"><i class="bi bi-megaphone"></i>CMS</div>
                        <label class="permission-item"><span><i class="bi bi-file-earmark-text me-2"></i>Pages</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="cms.pages"></label>
                        <label class="permission-item"><span><i class="bi bi-newspaper me-2"></i>Blog Posts</span><input class="form-check-input permission-toggle" type="checkbox" name="permissions[]" value="cms.blog"></label>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-role-primary">
                        <i class="bi bi-check-lg me-1"></i>Save Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.roles-hero .card-body {
    background: radial-gradient(circle at top right, rgba(102,126,234,.14), transparent 35%), linear-gradient(180deg, #fff, #f8fafc);
}

.roles-stats-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
}

.role-stat-card {
    border-radius: 14px;
    padding: 14px;
    color: #fff;
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
}

.role-stat-card span { display:block; font-size:.74rem; opacity:.9; }
.role-stat-card strong { font-size:1.35rem; line-height:1.1; }
.role-stat-card.primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.role-stat-card.success { background: linear-gradient(135deg, #10b981, #34d399); }
.role-stat-card.warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
.role-stat-card.info { background: linear-gradient(135deg, #06b6d4, #22d3ee); }
.role-stat-card.purple { background: linear-gradient(135deg, #8b5cf6, #a855f7); }
.role-stat-card.pink { background: linear-gradient(135deg, #ec4899, #f472b6); }

.roles-toolbar {
    display:flex;
    gap:8px;
    padding: 0 16px 12px;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
}

.role-chip {
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #334155;
    padding: 8px 12px;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 600;
    flex: 0 0 auto;
}

.role-chip.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }

.roles-grid {
    display:grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.role-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    padding: 16px;
    box-shadow: 0 10px 22px rgba(15,23,42,.05);
}

.role-card-top, .role-card-footer { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
.role-card-top h5 { margin:0; font-weight:800; color:#0f172a; }
.role-card-top code { background:#f8fafc; color:#64748b; padding:2px 8px; border-radius:999px; }
.role-desc { margin: 12px 0; color:#64748b; font-size:.9rem; }

.role-badge { padding: 6px 12px; border-radius:999px; font-size:.76rem; font-weight:700; display:inline-flex; align-items:center; gap:5px; }
.role-badge-admin { background: linear-gradient(135deg,#ede9fe,#ddd6fe); color:#7c3aed; }
.role-badge-editor { background: linear-gradient(135deg,#dbeafe,#bfdbfe); color:#2563eb; }
.role-badge-user { background: linear-gradient(135deg,#fce7f3,#fbcfe8); color:#db2777; }
.role-badge-customer { background: linear-gradient(135deg,#d1fae5,#a7f3d0); color:#059669; }
.role-badge-default { background: linear-gradient(135deg,#f1f5f9,#e2e8f0); color:#64748b; }

.user-count-badge { background:#f8fafc; color:#0f172a; padding:6px 10px; border-radius:999px; font-size:.76rem; font-weight:700; }

.btn-role-primary {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 10px 20px rgba(99,102,241,.25);
}

.btn-role-outline {
    background: transparent;
    color:#4f46e5;
    border:1px solid #c7d2fe;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 700;
}

.perm-grid {
    display:grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.perm-group { border:1px solid #e2e8f0; border-radius: 14px; padding: 12px; background:#f8fafc; }
.perm-group-title { font-size: .78rem; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color:#64748b; margin-bottom: 10px; display:flex; align-items:center; gap:6px; }
.permission-item { display:flex; align-items:center; justify-content:space-between; gap:10px; padding: 10px 12px; border-radius: 10px; background:#fff; border:1px solid #e2e8f0; margin-bottom: 8px; }
.permission-item:last-child { margin-bottom: 0; }
.permission-toggle { width: 40px; height: 22px; }

.empty-state { text-align:center; padding: 50px 20px; color:#94a3b8; }
.empty-state i { font-size: 3.5rem; }

@media (max-width: 1200px) {
    .roles-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .roles-grid, .perm-grid { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    .roles-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .roles-hero .card-body, .card-header { flex-direction: column; align-items:flex-start !important; }
    .role-card-top, .role-card-footer { flex-direction: column; }
    .btn-role-primary, .btn-role-outline { width: 100%; justify-content:center; text-align:center; }
}

@media (max-width: 576px) {
    .roles-stats-grid { grid-template-columns: 1fr; }
    .role-stat-card strong { font-size: 1.2rem; }
    .roles-toolbar { padding-left: 0; padding-right: 0; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chips = document.querySelectorAll('.role-chip');
    const cards = document.querySelectorAll('.role-card');

    chips.forEach(chip => {
        chip.addEventListener('click', function () {
            chips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            cards.forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.role === filter) ? '' : 'none';
            });
        });
    });
});
</script>
@endpush
