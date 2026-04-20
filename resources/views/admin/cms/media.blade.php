@extends('admin.layout')

@section('title', 'Media Library')

@section('content')

<style>
:root {
    --media-primary: linear-gradient(135deg, #0d9488, #14b8a6);
    --media-success: linear-gradient(135deg, #059669, #10b981);
    --media-danger: linear-gradient(135deg, #dc2626, #ef4444);
    --media-info: linear-gradient(135deg, #0891b2, #06b6d4);
}

.media-page {
    max-width: 100%;
    margin: 0;
    padding: 0;
}

.table-card {
    max-width: 100%;
    overflow: hidden;
}

/* Hero Stats */
.media-hero {
    background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
    border-radius: 16px;
    padding: 20px;
    color: white;
    margin-bottom: 20px;
}

.media-hero h2 { font-size: 2rem; font-weight: 700; margin-bottom: 4px; }

/* Upload Zone */
.upload-zone {
    border: 2px dashed #0d9488;
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    background: #f0fdfa;
    cursor: pointer;
    transition: all 0.3s;
}
.upload-zone:hover {
    background: #ccfbf1;
    transform: scale(1.01);
}
.upload-zone.dragover {
    background: #ccfbf1;
    border-color: #14b8a6;
}

/* Media Grid */
.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 10px;
}

.media-card {
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
    transition: all 0.2s;
}
.media-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transform: translateY(-4px);
}

.media-preview {
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    overflow: hidden;
}
.media-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.media-preview .file-icon {
    font-size: 3rem;
    color: #64748b;
}

.media-info {
    padding: 12px;
}

.media-name {
    font-size: 12px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 4px;
}

.media-size {
    font-size: 11px;
    color: #64748b;
}

.media-actions {
    display: flex;
    gap: 6px;
    padding: 8px 12px;
    border-top: 1px solid #f1f5f9;
}

.media-btn {
    flex: 1;
    padding: 6px;
    border-radius: 6px;
    border: none;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.media-btn.copy { background: #f0fdfa; color: #0d9488; }
.media-btn.copy:hover { background: #0d9488; color: white; }
.media-btn.delete { background: #fef2f2; color: #dc2626; }
.media-btn.delete:hover { background: #dc2626; color: white; }

/* Filter Tabs */
.media-filters {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.filter-tab {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    background: #f1f5f9;
    color: #64748b;
    border: none;
}
.filter-tab:hover { background: #e2e8f0; }
.filter-tab.active {
    background: var(--media-primary);
    color: white;
}

/* Search */
.media-search {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 10px 16px;
    font-size: 14px;
    width: 100%;
    max-width: 300px;
    transition: all 0.2s;
}
.media-search:focus {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    outline: none;
}

/* Type Badge */
.type-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}
.type-badge.image { background: #d1fae5; color: #065f46; }
.type-badge.video { background: #ede9fe; color: #5b21b6; }
.type-badge.pdf { background: #fee2e2; color: #991b1b; }
.type-badge.doc { background: #dbeafe; color: #1e40af; }

/* Modal */
.media-modal .modal-content {
    border-radius: 16px;
    overflow: hidden;
}
.media-modal .modal-body {
    padding: 0;
}
.media-full-preview {
    max-height: 70vh;
    object-fit: contain;
}

/* Responsive */
@media (max-width: 768px) {
    .media-grid {
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 8px;
    }
    .media-hero { padding: 12px; }
    .media-hero h2 { font-size: 1.3rem; }
    .upload-zone { padding: 15px; }
    .media-filters { overflow-x: auto; flex-wrap: nowrap; padding-bottom: 8px; }
    .filter-tab { white-space: nowrap; font-size: 11px; padding: 6px 10px; }
    .media-search { max-width: 100%; }
    .media-name { font-size: 10px; }
    .media-size { font-size: 9px; }
    .media-info { padding: 8px; }
    .media-actions { padding: 6px; gap: 4px; }
    .media-btn { padding: 4px 6px; font-size: 10px; }
}

@media (max-width: 576px) {
    .media-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
    }
    .media-card { border-radius: 8px; }
    .media-preview { height: 70px; }
    .type-badge { font-size: 8px; padding: 2px 5px; }
}
</style>

<div class="media-page">
<!-- Stats -->
@php
    $imageCount = $media->where('mime_type', 'like', 'image%')->count();
    $videoCount = $media->where('mime_type', 'like', 'video%')->count();
    $docCount = $media->where('mime_type', 'like', '%pdf%')->count() + $media->where('mime_type', 'like', '%doc%')->count();
    $totalSize = $media->sum('file_size') / 1024 / 1024;
@endphp

<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="media-hero" style="padding: 12px;">
            <h2 style="font-size: 1.2rem;">{{ $media->total() }}</h2>
            <small>Total</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="media-hero" style="background: var(--media-success); padding: 12px;">
            <h2 style="font-size: 1.2rem;">{{ $imageCount }}</h2>
            <small>Images</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="media-hero" style="background: var(--media-info); padding: 12px;">
            <h2 style="font-size: 1.2rem;">{{ $docCount }}</h2>
            <small>Docs</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="media-hero" style="background: var(--media-danger); padding: 12px;">
            <h2 style="font-size: 1rem;">{{ number_format($totalSize, 1) }}MB</h2>
            <small>Storage</small>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="card-body">
        <!-- Upload Zone -->
        <div class="upload-zone mb-4" id="dropZone">
            <form action="{{ route('admin.cms.media-upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="file" name="file" id="fileInput" accept="image/*,video/*,application/pdf,.doc,.docx,.txt" multiple hidden>
                <i class="bi bi-cloud-upload display-1" style="color: #0d9488;"></i>
                <h5 class="mt-2 mb-1">Drop files here or click to upload</h5>
                <p class="text-muted small">Supports: Images, Videos, PDF, Documents</p>
                <button type="button" class="btn btn-admin btn-admin-primary mt-2" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-plus-lg me-1"></i>Select Files
                </button>
            </form>
        </div>

        <!-- Filters -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div class="media-filters">
                <button class="filter-tab active" data-filter="all">
                    <i class="bi bi-grid me-1"></i>All
                </button>
                <button class="filter-tab" data-filter="image">
                    <i class="bi bi-image me-1"></i>Images
                </button>
                <button class="filter-tab" data-filter="video">
                    <i class="bi bi-camera-video me-1"></i>Videos
                </button>
                <button class="filter-tab" data-filter="pdf">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Documents
                </button>
            </div>
            <input type="search" class="media-search" placeholder="Search files..." id="searchInput">
        </div>

        <!-- Media Grid -->
        <div class="media-grid" id="mediaGrid">
            @forelse($media as $file)
            @php
                $mime = $file->mime_type;
                $type = 'file';
                if (str_starts_with($mime, 'image/')) $type = 'image';
                elseif (str_starts_with($mime, 'video/')) $type = 'video';
                elseif (str_contains($mime, 'pdf')) $type = 'pdf';
                elseif (str_contains($mime, 'doc')) $type = 'doc';
            @endphp
            <div class="media-card position-relative" data-type="{{ $type }}">
                <div class="media-preview">
                    @if($type === 'image')
                        <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->original_name }}">
                    @else
                        <i class="bi bi-{{ $type === 'pdf' ? 'file-earmark-pdf' : ($type === 'video' ? 'camera-video' : 'file-earmark') }} file-icon"></i>
                    @endif
                    <span class="type-badge {{ $type }}">{{ $type }}</span>
                </div>
                <div class="media-info">
                    <div class="media-name" title="{{ $file->original_name }}">{{ $file->original_name }}</div>
                    <div class="media-size">{{ number_format($file->file_size / 1024, 1) }} KB</div>
                </div>
                <div class="media-actions">
                    <button class="media-btn copy" onclick="copyUrl('{{ $file->url }}')">
                        <i class="bi bi-clipboard"></i>
                    </button>
                    <button class="media-btn" style="background: #e0e7ff; color: #4338ca;" onclick="previewMedia('{{ $file->url }}', '{{ $type }}')">
                        <i class="bi bi-eye"></i>
                    </button>
                    <form action="{{ route('admin.cms.media-destroy', $file->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="media-btn delete" onclick="return confirm('Delete this file?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-folder2-open display-1 text-muted"></i>
                <h5 class="mt-3 text-muted">No media files yet</h5>
                <p class="text-muted">Upload your first file above</p>
            </div>
            @endforelse
        </div>

        @if($media->hasPages())
        <div class="pagination-custom mt-4">
            {{ $media->links() }}
        </div>
        @endif
    </div>
</div>
</div>

<!-- Preview Modal -->
<div class="modal fade media-modal" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" class="media-full-preview" id="previewImage" style="display:none;">
                <video src="" class="media-full-preview" id="previewVideo" controls style="display:none;"></video>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// File Upload with Drag & Drop
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');

dropZone?.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('dragover');
});

dropZone?.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
});

dropZone?.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    fileInput.files = e.dataTransfer.files;
    if (fileInput.files.length > 0) {
        document.getElementById('uploadForm').submit();
    }
});

fileInput?.addEventListener('change', () => {
    if (fileInput.files.length > 0) {
        document.getElementById('uploadForm').submit();
    }
});

// Copy URL
function copyUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        alert('URL copied to clipboard!');
    });
}

// Preview Media
function previewMedia(url, type) {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    const img = document.getElementById('previewImage');
    const video = document.getElementById('previewVideo');
    
    if (type === 'image') {
        img.src = url;
        img.style.display = 'block';
        video.style.display = 'none';
    } else if (type === 'video') {
        video.src = url;
        video.style.display = 'block';
        img.style.display = 'none';
    }
    
    modal.show();
}

// Filter
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const filter = this.dataset.filter;
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        document.querySelectorAll('.media-card').forEach(card => {
            if (filter === 'all' || card.dataset.type === filter) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Search
document.getElementById('searchInput')?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    document.querySelectorAll('.media-card').forEach(card => {
        const name = card.querySelector('.media-name').textContent.toLowerCase();
        card.style.display = name.includes(query) ? 'block' : 'none';
    });
});
</script>
</div>
@endsection