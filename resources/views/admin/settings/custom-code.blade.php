@extends('admin.layout')
@section('title', 'Custom Code')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Custom CSS & JavaScript</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.custom-code-update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Custom CSS</label>
                <textarea name="css" class="form-control font-monospace" rows="10" placeholder=".my-class { color: red; }">{{ $css }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Custom JavaScript</label>
                <textarea name="js" class="form-control font-monospace" rows="10" placeholder="console.log('Hello');">{{ $js }}</textarea>
            </div>
            <button type="submit" class="btn btn-admin btn-admin-primary">Save Code</button>
        </form>
    </div>
</div>
@endsection
