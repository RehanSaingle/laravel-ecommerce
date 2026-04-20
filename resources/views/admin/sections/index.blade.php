@extends('admin.layout')

@section('title', 'Homepage Builder')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Homepage Builder</h1>
                <p class="text-muted mb-0">Drag and drop sections to build your homepage</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" onclick="previewHomepage()">
                    <i class="bi bi-eye me-1"></i>Preview
                </button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                    <i class="bi bi-plus-lg me-1"></i>Add Section
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div id="sectionsContainer" class="sections-builder">
            @foreach($sections as $section)
            <div class="section-card mb-3" data-section-id="{{ $section->id }}" data-sort-order="{{ $section->sort_order }}">
                <div class="section-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="drag-handle">
                            <i class="bi bi-grip-vertical"></i>
                        </div>
                        <div class="section-info">
                            <h5 class="mb-0">{{ $section->title }}</h5>
                            <small class="text-muted">{{ $availableSectionTypes[$section->section_type]['title'] ?? ucfirst(str_replace('_', ' ', $section->section_type)) }}</small>
                        </div>
                        <div class="ms-auto d-flex align-items-center gap-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input section-status" type="checkbox"
                                       data-section-id="{{ $section->id }}"
                                       {{ $section->is_active ? 'checked' : '' }}>
                                <label class="form-check-label">Active</label>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary" onclick="editSection({{ $section->id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteSection({{ $section->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="section-content">
                    <div class="row">
                        <div class="col-md-8">
                            @if($section->section_type === 'hero_slider')
                                <div class="hero-preview">
                                    <div class="hero-slide-preview">
                                        <h6>Hero Slider</h6>
                                        <p class="small text-muted">Multiple slides with autoplay</p>
                                    </div>
                                </div>
                            @elseif($section->section_type === 'products')
                                <div class="products-preview">
                                    <span class="badge bg-primary">Product Grid</span>
                                    <small class="text-muted ms-2">8 products</small>
                                </div>
                            @elseif($section->section_type === 'categories')
                                <div class="categories-preview">
                                    <span class="badge bg-success">Category Grid</span>
                                </div>
                            @else
                                <div class="generic-preview">
                                    <small class="text-muted">{{ $availableSectionTypes[$section->section_type]['description'] ?? 'Section content' }}</small>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-sm btn-outline-info" onclick="generateAIContent({{ $section->id }})">
                                <i class="bi bi-robot me-1"></i>AI Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            @if($sections->isEmpty())
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-layout-wtf" style="font-size: 4rem; color: #dee2e6;"></i>
                    <h4 class="mt-3 text-muted">No sections yet</h4>
                    <p class="text-muted">Add your first homepage section to get started</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                        <i class="bi bi-plus-lg me-2"></i>Add Section
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addSectionForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Section Type</label>
                            <select name="section_type" class="form-select" required>
                                <option value="">Choose section type</option>
                                @foreach($availableSectionTypes as $type => $info)
                                <option value="{{ $type }}">{{ $info['title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Section Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                    </div>
                    <div class="section-templates" style="display: none;">
                        <h6>Templates</h6>
                        <div class="row g-2" id="templateOptions">
                            <!-- Templates will be loaded based on section type -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Add Section
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="sectionEditor">
                    <!-- Section editor will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.sections-builder {
    min-height: 400px;
}

.section-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.section-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-color: #cbd5e1;
}

.section-header {
    padding: 16px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.drag-handle {
    color: #94a3b8;
    cursor: grab;
    font-size: 1.2rem;
}

.drag-handle:hover {
    color: #64748b;
}

.section-info h5 {
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
}

.section-info small {
    color: #64748b;
    font-size: 0.85rem;
}

.section-content {
    padding: 16px 20px;
}

.hero-preview {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 6px;
    padding: 20px;
    color: white;
}

.hero-slide-preview h6 {
    font-size: 1.2rem;
    margin-bottom: 8px;
}

.products-preview, .categories-preview, .generic-preview {
    padding: 12px 0;
}

.sortable-ghost {
    opacity: 0.4;
}

.sortable-chosen {
    opacity: 0.8;
    transform: rotate(5deg);
}

.empty-state {
    padding: 60px 20px;
}

.empty-state i {
    opacity: 0.5;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize drag and drop
    const sectionsContainer = document.getElementById('sectionsContainer');
    if (sectionsContainer) {
        new Sortable(sectionsContainer, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: function(evt) {
                updateSectionOrder();
            }
        });
    }

    // Add section form
    document.getElementById('addSectionForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('{{ route("admin.sections.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Section created successfully', 'success');
                window.location.reload();
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
    });

    // Section status toggle
    document.querySelectorAll('.section-status').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const sectionId = this.getAttribute('data-section-id');
            const isActive = this.checked;

            fetch(`{{ url('/admin/sections') }}/${sectionId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    is_active: isActive
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Section status updated', 'success');
                }
            });
        });
    });

    // Section type change handler
    document.querySelector('select[name="section_type"]')?.addEventListener('change', function() {
        loadSectionTemplates(this.value);
    });
});

function updateSectionOrder() {
    const sections = [];
    document.querySelectorAll('.section-card').forEach((card, index) => {
        sections.push({
            id: card.getAttribute('data-section-id'),
            sort_order: index + 1
        });
    });

    fetch('{{ route("admin.sections.reorder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ sections: sections })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Sections reordered successfully', 'success');
        }
    });
}

function editSection(sectionId) {
    // Load section editor
    fetch(`{{ url('/admin/sections') }}/${sectionId}/edit`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('sectionEditor').innerHTML = html;
        new bootstrap.Modal(document.getElementById('editSectionModal')).show();
    });
}

function deleteSection(sectionId) {
    if (confirm('Are you sure you want to delete this section?')) {
        fetch(`{{ url('/admin/sections') }}/${sectionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Section deleted successfully', 'success');
                window.location.reload();
            }
        });
    }
}

function generateAIContent(sectionId) {
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass me-1"></i>Generating...';
    btn.disabled = true;

    fetch(`{{ url('/admin/sections') }}/${sectionId}/ai-generate`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('AI content generated successfully!', 'success');
            window.location.reload();
        } else {
            showToast('AI generation failed', 'error');
        }
    })
    .catch(error => {
        console.error('AI generation error:', error);
        showToast('Error generating AI content', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function previewHomepage() {
    window.open('{{ route("index") }}', '_blank');
}

function loadSectionTemplates(sectionType) {
    const templateContainer = document.getElementById('templateOptions');
    const templatesDiv = document.querySelector('.section-templates');

    if (!sectionType) {
        templatesDiv.style.display = 'none';
        return;
    }

    // Define templates based on section type
    const templates = {
        'hero_slider': [
            { name: 'Classic Hero', preview: 'Hero with title and CTA' },
            { name: 'Minimal Hero', preview: 'Clean minimal design' }
        ],
        'products': [
            { name: 'Grid Layout', preview: 'Product grid with hover effects' },
            { name: 'Carousel', preview: 'Sliding product showcase' },
            { name: 'Masonry', preview: 'Pinterest-style layout' }
        ],
        'categories': [
            { name: 'Grid Cards', preview: 'Category cards with images' },
            { name: 'List View', preview: 'Simple category list' }
        ]
    };

    if (templates[sectionType]) {
        templateContainer.innerHTML = templates[sectionType].map(template =>
            `<div class="col-md-6">
                <div class="template-card p-3 border rounded">
                    <h6>${template.name}</h6>
                    <p class="small text-muted">${template.preview}</p>
                </div>
            </div>`
        ).join('');
        templatesDiv.style.display = 'block';
    } else {
        templatesDiv.style.display = 'none';
    }
}

function showToast(message, type = 'info') {
    // Use existing toast system or fallback
    if (typeof Toastify !== 'undefined') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6',
        }).showToast();
    } else {
        console.log(message);
    }
}
</script>
@endpush
