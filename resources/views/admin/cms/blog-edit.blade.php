@extends('admin.layout')
@section('title', 'Edit Blog Post')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Edit Blog Post</h3>
        <a href="{{ route('admin.cms.blog') }}" class="btn btn-admin btn-admin-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
    
    <form action="{{ route('admin.cms.blog-update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ $post->slug }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="excerpt" class="form-control" rows="3">{{ $post->excerpt }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control editor" rows="15">{{ $post->content }}</textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ $post->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Featured Image</label>
                    @if($post->image)
                    <div class="mb-2">
                        <img src="{{ asset($post->image) }}" alt="" style="max-height: 100px;">
                    </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-select">
                        <option value="">Select Author</option>
                        @foreach($authors ?? [] as $author)
                        <option value="{{ $author->id }}" {{ $post->author_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $post->status ? 'selected' : '' }}>Published</option>
                        <option value="0" {{ !$post->status ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ $post->seo_title }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" class="form-control" rows="2">{{ $post->seo_description }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-admin btn-admin-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Update Post
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
