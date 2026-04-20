@extends('admin.layout')
@section('title', 'Languages')

@section('content')
<div class="table-card mb-4">
    <div class="card-header">
        <h3>Add Language</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.language-store') }}" method="POST" class="row">
            @csrf
            <div class="col-md-3 mb-3">
                <input type="text" name="name" class="form-control" placeholder="Name (e.g., English)" required>
            </div>
            <div class="col-md-3 mb-3">
                <input type="text" name="code" class="form-control" placeholder="Code (e.g., en)" required>
            </div>
            <div class="col-md-3 mb-3">
                <input type="text" name="native_name" class="form-control" placeholder="Native Name">
            </div>
            <div class="col-md-2 mb-3">
                <input type="text" name="flag" class="form-control" placeholder="Flag (e.g., 🇺🇸)">
            </div>
            <div class="col-md-1 mb-3">
                <button type="submit" class="btn btn-admin btn-admin-primary w-100">Add</button>
            </div>
        </form>
    </div>
</div>

<div class="table-card">
    <div class="card-header">
        <h3>All Languages</h3>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Flag</th>
                <th>Name</th>
                <th>Code</th>
                <th>Native</th>
                <th>Default</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($languages as $lang)
            <tr>
                <td>{{ $lang->flag }}</td>
                <td>{{ $lang->name }}</td>
                <td><code>{{ $lang->code }}</code></td>
                <td>{{ $lang->native_name }}</td>
                <td>
                    <span class="badge bg-{{ $lang->is_default ? 'warning' : 'secondary' }}">
                        {{ $lang->is_default ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-{{ $lang->is_active ? 'success' : 'danger' }}">
                        {{ $lang->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <form action="{{ route('admin.settings.language-destroy', $lang->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No languages added yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
