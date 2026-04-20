<table class="table table-hover align-middle mb-0">
    <thead>
        <tr>
            <th style="width:80px;">ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Status</th>
            <th style="width:160px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td data-label="ID"><strong class="text-primary">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
            <td data-label="Name">
                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    <div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <small class="text-muted">{{ $user->is_admin ? 'Admin access' : 'Customer account' }}</small>
                    </div>
                </div>
            </td>
            <td data-label="Email"><a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a></td>
            <td data-label="Phone">{{ $user->phone ?? '-' }}</td>
            <td data-label="Role">
                @if($user->role)
                    <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $user->role->name }}</span>
                @elseif($user->is_admin)
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Admin</span>
                @else
                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">User</span>
                @endif
            </td>
            <td data-label="Status">
                <span class="status-pill {{ $user->status ? 'active' : 'inactive' }}">
                    <span class="dot"></span>{{ $user->status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td data-label="Actions">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="user-action edit" title="Edit"><i class="bi bi-pencil"></i></a>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="user-action delete" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h5 class="mt-3">No users found</h5>
                    <p class="text-muted mb-3">Try changing filters or add a new account.</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Add User</a>
                </div>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<style>
.user-avatar { width:38px; height:38px; border-radius:12px; background: linear-gradient(135deg,#2563eb,#8b5cf6); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; }
.status-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px; font-size:.76rem; font-weight:600; }
.status-pill .dot { width:8px; height:8px; border-radius:50%; background:currentColor; opacity:.85; }
.status-pill.active { background:#dcfce7; color:#166534; }
.status-pill.inactive { background:#f1f5f9; color:#64748b; }
.user-action { width:34px; height:34px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #e2e8f0; background:#fff; color:#334155; text-decoration:none; }
.user-action.edit:hover { background:#eff6ff; color:#1d4ed8; }
.user-action.delete:hover { background:#fef2f2; color:#b91c1c; }
.empty-state i { font-size: 3rem; color: #cbd5e1; }
@media (max-width:768px){
    table.table thead { display:none; }
    table.table tbody tr { display:block; border:1px solid #e2e8f0; border-radius:14px; margin-bottom:12px; overflow:hidden; }
    table.table tbody td { display:flex; justify-content:space-between; align-items:center; gap:12px; border:none; padding:10px 14px; }
    table.table tbody td::before { content: attr(data-label); font-weight:600; color:#64748b; }
    table.table tbody td:first-child, table.table tbody td:nth-child(2) { justify-content:flex-start; }
}
</style>
