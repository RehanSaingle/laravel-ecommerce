@extends('admin.layout')
@section('title', 'System Health')

@section('content')
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="table-card p-3 text-center">
            <h4 class="mb-1">{{ $summary['total'] ?? 0 }}</h4>
            <small class="text-muted">Total Checks</small>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="table-card p-3 text-center">
            <h4 class="mb-1 text-success">{{ $summary['healthy'] ?? 0 }}</h4>
            <small class="text-muted">Healthy</small>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="table-card p-3 text-center">
            <h4 class="mb-1 text-warning">{{ $summary['warning'] ?? 0 }}</h4>
            <small class="text-muted">Warnings</small>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="table-card p-3 text-center">
            <h4 class="mb-1 text-danger">{{ $summary['critical'] ?? 0 }}</h4>
            <small class="text-muted">Critical</small>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0">System Health Status</h3>
            <form method="POST" action="{{ route('admin.security.health.refresh') }}" id="refreshHealthForm" data-ajax-form data-success-refresh>
                @csrf
                <button type="submit" class="btn btn-admin btn-admin-primary btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh Checks
                </button>
            </form>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Component</th>
                <th>Status</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse($health as $item)
            <tr>
                <td>{{ $item['check_name'] }}</td>
                <td>
                    <span class="badge bg-{{ $item['status'] === 'healthy' ? 'success' : ($item['status'] === 'warning' ? 'warning text-dark' : 'danger') }}">
                        {{ ucfirst($item['status']) }}
                    </span>
                </td>
                <td>{{ $item['message'] ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No health checks found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('refreshHealthForm');
    if (!form) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Refresh failed');
            if (typeof showToast === 'function') showToast('success', data.message || 'Refreshed');
            setTimeout(() => window.location.reload(), 600);
        } catch (err) {
            if (typeof showToast === 'function') showToast('danger', err.message || 'Refresh failed');
        } finally {
            if (btn) btn.disabled = false;
        }
    });
});
</script>
@endsection
