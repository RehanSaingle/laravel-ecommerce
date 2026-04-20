@extends('admin.layout')
@section('title', 'Maintenance Mode')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Maintenance Mode Settings</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.maintenance-update') }}" method="POST">
            @csrf
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="enabled" value="1" {{ $enabled ? 'checked' : '' }}>
                    <label class="form-check-label">Enable Maintenance Mode</label>
                </div>
                <p class="text-muted small">When enabled, visitors will see a maintenance message instead of your website.</p>
            </div>
            <div class="mb-3">
                <label class="form-label">Maintenance Message</label>
                <textarea name="message" class="form-control" rows="4">{{ $message }}</textarea>
            </div>
            <button type="submit" class="btn btn-admin btn-admin-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection
