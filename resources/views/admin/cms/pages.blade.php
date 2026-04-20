@extends('admin.layout')
@section('title', 'Pages')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>All Pages</h3>
        <a href="{{ route('admin.cms.page-create') }}" class="btn btn-admin btn-admin-primary">
            <i class="bi bi-plus-circle me-2"></i>Add Page
        </a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
            <tr>
                <td>{{ $page->title }}</td>
                <td><code>{{ $page->slug }}</code></td>
                <td>
                    <span class="status-badge {{ $page->status ? 'status-active' : 'status-inactive' }}">
                        {{ $page->status ? 'Published' : 'Draft' }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-{{ $page->is_featured ? 'warning' : 'secondary' }}">
                        {{ $page->is_featured ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="view" title="Preview on frontend">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('admin.cms.page-edit', $page->id) }}" class="edit-btn">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.cms.page-destroy', $page->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Delete this page?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No pages found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-custom">
        {{ $pages->links() }}
    </div>
</div>
@endsection