@extends('admin.layout')
@section('title', 'Integrations')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Third-Party Integrations</h3>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($integrations as $integration)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>{{ $integration->name }}</h5>
                            <span class="badge bg-{{ $integration->is_active ? 'success' : 'secondary' }}">
                                {{ $integration->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <p class="text-muted">{{ $integration->description }}</p>
                        <form action="{{ route('admin.settings.integration-update', $integration->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $integration->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="form-check-label">Enable</label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No integrations configured yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
