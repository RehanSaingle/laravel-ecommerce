@extends('admin.layout')
@section('title', 'Database Backups')

@section('content')
<div class="row">
    <!-- Create Backup -->
    <div class="col-md-4 mb-4">
        <div class="table-card h-100">
            <div class="card-header">
                <h4><i class="bi bi-database me-2"></i>Create Backup</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.security.backup-create') }}" method="POST" data-ajax-form data-success-refresh>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Backup Type</label>
                        <select name="type" class="form-select">
                            <option value="full">Full Database</option>
                            <option value="database">Database Only</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Format</label>
                        <select name="format" class="form-select">
                            <option value="sql">SQL</option>
                            <option value="json">JSON</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-admin btn-admin-primary w-100">
                        <i class="bi bi-download me-2"></i>Create Backup
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Upload Backup -->
    <div class="col-md-4 mb-4">
        <div class="table-card h-100">
            <div class="card-header">
                <h4><i class="bi bi-upload me-2"></i>Upload Backup</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.security.backup-upload') }}" method="POST" enctype="multipart/form-data" data-ajax-form data-success-refresh>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select File</label>
                        <input type="file" name="backup_file" class="form-control" accept=".sql,.json,.zip" required>
                    </div>
                    <small class="text-muted d-block mb-3">.sql, .json, .zip files</small>
                    <button type="submit" class="btn btn-admin btn-admin-primary w-100">
                        <i class="bi bi-upload me-2"></i>Upload
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-md-4 mb-4">
        <div class="table-card h-100">
            <div class="card-header">
                <h4><i class="bi bi-info-circle me-2"></i>Info</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h2 class="text-primary">{{ $stats['total'] ?? $backups->count() }}</h2>
                    <p class="text-muted mb-0">Total Backups</p>
                </div>
                <hr>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Completed: {{ $stats['completed'] ?? 0 }}</li>
                    <li class="mb-2"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Failed/Missing: {{ $stats['failed'] ?? 0 }}</li>
                    <li class="mb-2"><i class="bi bi-hdd-stack text-primary me-2"></i>Total Size: {{ $stats['total_size'] ?? '0 B' }}</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>SQL Format for MySQL</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>JSON for Universal</li>
                    <li><i class="bi bi-check-circle text-success me-2"></i>Download anytime</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Backup List -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="bi bi-folder2-open me-2"></i>All Backups ({{ $backups->count() }})</h4>
    </div>
    <div class="card-body">
        @if($backups->count() == 0)
        <div class="text-center py-5">
            <i class="bi bi-folder-x text-secondary" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">No Backups Yet</h5>
            <p class="text-muted">Create your first backup using the form above</p>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Filename</th>
                        <th>Size</th>
                        <th>Created Date</th>
                        <th>Format</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($backups as $backup)
                    <tr>
                        <td>
                            <i class="bi bi-file-earmark-{{ pathinfo($backup->name, PATHINFO_EXTENSION) === 'sql' ? 'sql' : 'text' }} text-primary me-2"></i>
                            <strong>{{ $backup->name }}</strong>
                            <div class="small text-muted">{{ $backup->notes }}</div>
                        </td>
                        <td>{{ $backup->file_size }}</td>
                        <td>{{ $backup->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <span class="badge bg-{{ pathinfo($backup->name, PATHINFO_EXTENSION) === 'sql' ? 'primary' : 'success' }}">
                                {{ strtoupper(pathinfo($backup->name, PATHINFO_EXTENSION)) }}
                            </span>
                            <span class="badge bg-{{ $backup->status === 'completed' ? 'success' : ($backup->status === 'missing' ? 'secondary' : 'warning') }} ms-1">
                                {{ ucfirst($backup->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.security.backup-download', $backup->id) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-download me-1"></i> Download
                            </a>
                            <form action="{{ route('admin.security.backup-verify', $backup->id) }}" method="POST" class="d-inline" data-ajax-form data-success-refresh>
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info" title="Verify backup file integrity">
                                    <i class="bi bi-patch-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.security.backup-delete', $backup->id) }}" method="POST" class="d-inline" data-ajax-form data-success-refresh>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this backup?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<!-- Restore Section -->
@if(count($backups) > 0)
<div class="table-card mt-4 border-warning">
    <div class="card-header bg-warning bg-opacity-10 border-warning">
        <h4 class="text-warning"><i class="bi bi-exclamation-triangle me-2"></i>Restore Database</h4>
    </div>
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-circle me-2"></i>
            <strong>Warning:</strong> Restoring a backup will REPLACE all current data! This cannot be undone.
        </div>
        <form action="{{ route('admin.security.backup-restore') }}" method="POST" data-ajax-form data-success-refresh>
            @csrf
            <div class="row align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Select Backup to Restore</label>
                    <select name="backup_id" class="form-select" required>
                        <option value="">-- Choose Backup --</option>
                        @foreach($backups as $backup)
                        <option value="{{ $backup->id }}">{{ $backup->name }} ({{ $backup->file_size }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mt-3 mt-md-0">
                    <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Are you sure? All data will be replaced!')">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Restore Now
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-card mt-4">
    <div class="card-header">
        <h4><i class="bi bi-broom me-2"></i>Cleanup Old Backups</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.security.backup-cleanup') }}" method="POST" class="row g-3 align-items-end" data-ajax-form data-success-refresh>
            @csrf
            <div class="col-md-8">
                <label class="form-label">Delete backups older than (days)</label>
                <input type="number" min="1" max="3650" name="days" class="form-control" value="30" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Delete old backups from storage and database?')">
                    <i class="bi bi-trash3 me-2"></i>Cleanup
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (form.dataset.confirm && !confirm(form.dataset.confirm)) return;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const methodField = form.querySelector('input[name="_method"]');
                const method = methodField ? methodField.value : (form.method || 'POST');
                const response = await fetch(form.action, {
                    method: method.toUpperCase() === 'DELETE' ? 'POST' : (form.method || 'POST'),
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error(data.message || 'Request failed');
                if (typeof showToast === 'function') showToast('success', data.message || 'Completed');
                if (form.hasAttribute('data-success-refresh')) setTimeout(() => window.location.reload(), 700);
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
