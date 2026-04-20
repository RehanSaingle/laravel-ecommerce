@extends('admin.layout')
@section('title', 'Create Page')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Create Page</h3>
        <a href="{{ route('admin.cms.pages') }}" class="btn btn-admin btn-admin-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
    
    <form action="{{ route('admin.cms.page-store') }}" method="POST" enctype="multipart/form-data" data-ajax="true" data-refresh="reload">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Page Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" placeholder="page-slug">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control editor" rows="20"></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Featured</label>
                    <select name="is_featured" class="form-select">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Template</label>
                    <select name="template" class="form-select">
                        <option value="default">Default</option>
                        <option value="full-width">Full Width</option>
                        <option value="contact">Contact</option>
                        <option value="about">About</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description" class="form-control" rows="2"></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">SEO Keywords</label>
                    <input type="text" name="seo_keywords" class="form-control" placeholder="keyword1, keyword2">
                </div>
                
                <button type="submit" class="btn btn-admin btn-admin-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Create Page
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
