@extends('admin.layout')
@section('title', 'Users')

@section('content')
<div class="users-studio">
    <div class="users-hero table-card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="mb-1"><i class="bi bi-people-fill me-2"></i>User Management Hub</h3>
                <p class="text-muted mb-0">Advanced filtering, role visibility, and responsive administration controls.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Add User
            </a>
        </div>
    </div>

    <div class="users-stats-grid mb-4">
        <div class="users-stat-card"><span>Total</span><strong id="usersStatTotal">{{ number_format($stats['total']) }}</strong></div>
        <div class="users-stat-card"><span>Active</span><strong id="usersStatActive">{{ number_format($stats['active']) }}</strong></div>
        <div class="users-stat-card"><span>Inactive</span><strong id="usersStatInactive">{{ number_format($stats['inactive']) }}</strong></div>
        <div class="users-stat-card"><span>Admins</span><strong id="usersStatAdmins">{{ number_format($stats['admins']) }}</strong></div>
        <div class="users-stat-card"><span>New 7 Days</span><strong id="usersStatNew">{{ number_format($stats['new_this_week']) }}</strong></div>
    </div>

    <div class="table-card">
        <div class="card-header">
            <form id="userFilterForm" class="row g-2 w-100">
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" id="userSearch" class="form-control" value="{{ request('search') }}" placeholder="Search name, email, phone...">
                    </div>
                </div>
                <div class="col-lg-3 col-md-3">
                    <select name="status" id="statusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" @selected(request('status') === '1')>Active</option>
                        <option value="0" @selected(request('status') === '0')>Inactive</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3">
                    <select name="role_id" id="roleFilter" class="form-select">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected((string)request('role_id') === (string)$role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-12 d-flex gap-2">
                    <button class="btn btn-primary w-100" type="submit">Apply</button>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline w-100">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive" id="usersTableWrap">
            @include('admin.users.partials.table', ['users' => $users])
        </div>

        <div class="pagination-custom" id="usersPagination">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.users-hero .card-body { background: radial-gradient(circle at right top, rgba(59,130,246,.16), transparent 38%), linear-gradient(180deg,#fff,#f8fafc); }
.users-stats-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; }
.users-stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; box-shadow:0 8px 20px rgba(2,6,23,.05); }
.users-stat-card span { display:block; font-size:.76rem; color:#64748b; }
.users-stat-card strong { font-size:1.25rem; color:#0f172a; }

@media (max-width:1200px){ .users-stats-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
@media (max-width:768px){ .users-stats-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media (max-width:480px){ .users-stats-grid { grid-template-columns:1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('userFilterForm');
    const tableWrap = document.getElementById('usersTableWrap');
    const paginationWrap = document.getElementById('usersPagination');
    let timer;

    function updateStats(stats) {
        if (!stats) return;
        const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = Number(val || 0).toLocaleString(); };
        set('usersStatTotal', stats.total);
        set('usersStatActive', stats.active);
        set('usersStatInactive', stats.inactive);
        set('usersStatAdmins', stats.admins);
        set('usersStatNew', stats.new_this_week);
    }

    function buildUrl() {
        return '{{ route('admin.users') }}?' + new URLSearchParams(new FormData(form)).toString();
    }

    async function loadUsers(url, push = true) {
        tableWrap.style.opacity = '0.55';
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
            const data = await res.json();
            if (data.html) tableWrap.innerHTML = data.html;
            if (paginationWrap) paginationWrap.innerHTML = data.pagination || '';
            updateStats(data.stats);
            if (push) history.pushState({}, '', url);
        } finally {
            tableWrap.style.opacity = '1';
        }
    }

    form?.addEventListener('submit', function(e) { e.preventDefault(); loadUsers(buildUrl()); });
    document.getElementById('statusFilter')?.addEventListener('change', () => loadUsers(buildUrl()));
    document.getElementById('roleFilter')?.addEventListener('change', () => loadUsers(buildUrl()));
    document.getElementById('userSearch')?.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(() => loadUsers(buildUrl()), 350);
    });

    document.addEventListener('click', function (e) {
        const link = e.target.closest('#usersPagination a');
        if (!link) return;
        e.preventDefault();
        loadUsers(link.href);
    });

    window.addEventListener('popstate', function () {
        loadUsers(window.location.href, false);
    });
});
</script>
@endpush
