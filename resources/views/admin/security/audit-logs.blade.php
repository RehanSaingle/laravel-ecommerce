@extends('admin.layout')
@section('title', 'Audit Logs')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Admin Activity Logs</h3>
    </div>
    <div class="card-body border-bottom">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <a href="{{ route('admin.security.audit-logs.export', request()->query()) }}" class="btn btn-admin btn-admin-primary">
                <i class="bi bi-download me-1"></i> Export CSV
            </a>
            <form method="POST" action="{{ route('admin.security.audit-logs.prune') }}" class="d-flex gap-2 align-items-center" data-ajax-form data-success-refresh>
                @csrf
                <input type="number" min="1" max="3650" name="days" class="form-control" placeholder="Delete logs older than days" required style="max-width: 240px;">
                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete old audit logs?')">
                    <i class="bi bi-trash3 me-1"></i> Prune
                </button>
            </form>
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="q" class="form-control" placeholder="Search event/model/IP" value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="event" class="form-control" placeholder="Event (created/updated...)" value="{{ request('event') }}">
            </div>
            <div class="col-md-3">
                <input type="number" min="1" name="user_id" class="form-control" placeholder="User ID" value="{{ request('user_id') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-admin btn-admin-primary w-100" type="submit">Filter</button>
                <a href="{{ route('admin.security.audit-logs') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Event</th>
                <th>Model</th>
                <th>Changes</th>
                <th>IP Address</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->user?->name ?? 'System' }}</td>
                <td>
                    <span class="badge bg-{{ $log->event === 'created' ? 'success' : ($log->event === 'deleted' ? 'danger' : 'info') }}">
                        {{ ucfirst($log->event) }}
                    </span>
                </td>
                <td>{{ $log->model_type ? class_basename($log->model_type) : '-' }}</td>
                <td>
                    <small class="text-muted d-block">Old: {{ is_array($log->old_values) ? count($log->old_values) : 0 }} fields</small>
                    <small class="text-muted d-block">New: {{ is_array($log->new_values) ? count($log->new_values) : 0 }} fields</small>
                </td>
                <td>{{ $log->ip_address ?? '-' }}</td>
                <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No logs found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-custom">
        {{ $logs->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: form.method || 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error(data.message || 'Request failed');
                if (typeof showToast === 'function') showToast('success', data.message || 'Completed');
                if (form.hasAttribute('data-success-refresh')) setTimeout(() => window.location.reload(), 600);
            } catch (err) {
                if (typeof showToast === 'function') showToast('danger', err.message || 'Failed');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
});
</script>
@endsection
