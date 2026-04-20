@extends('admin.layout')
@section('title', 'Cache Control')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Clear Cache</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.cache-clear') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Select cache to clear:</label>
                <div class="d-flex flex-wrap gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="all" checked>
                        <label class="form-check-label">All Caches</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="config">
                        <label class="form-check-label">Config Cache</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="route">
                        <label class="form-check-label">Route Cache</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="view">
                        <label class="form-check-label">View Cache</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="cache">
                        <label class="form-check-label">Application Cache</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-admin btn-admin-danger">
                <i class="bi bi-trash me-2"></i>Clear Cache
            </button>
        </form>
    </div>
</div>
@endsection
