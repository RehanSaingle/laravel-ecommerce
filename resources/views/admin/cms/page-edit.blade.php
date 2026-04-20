@extends('admin.layout')
@section('title', 'Edit Page')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Edit Page</h3>
        <a href="{{ route('admin.cms.pages') }}" class="btn btn-admin btn-admin-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
    
    <form action="{{ route('admin.cms.page-update', $page->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Page Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $page->title }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ $page->slug }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control editor" rows="20">{{ $page->content }}</textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $page->status ? 'selected' : '' }}>Published</option>
                        <option value="0" {{ !$page->status ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Featured</label>
                    <select name="is_featured" class="form-select">
                        <option value="0" {{ !$page->is_featured ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $page->is_featured ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Featured Image</label>
                    @if($page->image)
                    <div class="mb-2">
                        <img src="{{ asset($page->image) }}" alt="" style="max-height: 100px;">
                    </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Template</label>
                    <select name="template" class="form-select">
                        <option value="default" {{ $page->template == 'default' ? 'selected' : '' }}>Default</option>
                        <option value="full-width" {{ $page->template == 'full-width' ? 'selected' : '' }}>Full Width</option>
                        <option value="contact" {{ $page->template == 'contact' ? 'selected' : '' }}>Contact</option>
                        <option value="about" {{ $page->template == 'about' ? 'selected' : '' }}>About</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="{{ $page->seo_title }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" class="form-control" rows="2">{{ $page->seo_description }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Keywords</label>
                    <input type="text" name="seo_keywords" class="form-control" value="{{ $page->seo_keywords }}">
                </div>
                
                <button type="submit" class="btn btn-admin btn-admin-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Update Page
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
