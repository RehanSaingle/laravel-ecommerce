@extends('admin.layout')
@section('title', 'Blog Posts')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>All Blog Posts</h3>
        <a href="{{ route('admin.cms.blog-create') }}" class="btn btn-admin btn-admin-primary">
            <i class="bi bi-plus-circle me-2"></i>Add Post
        </a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->category?->name ?? '-' }}</td>
                <td>{{ $post->author?->name ?? '-' }}</td>
                <td>
                    <span class="status-badge {{ $post->status ? 'status-active' : 'status-inactive' }}">
                        {{ $post->status ? 'Published' : 'Draft' }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="view" title="Preview on frontend">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('admin.cms.blog-edit', $post->id) }}" class="edit-btn">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.cms.blog-destroy', $post->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Delete?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No posts found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-custom">
        {{ $posts->links() }}
    </div>
</div>
@endsection
