@extends('admin.layout')
@section('title', 'Testimonials')

@section('content')
<div class="testimonials-pro">
    <div class="table-card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: linear-gradient(180deg, #fff, #f8fafc);">
            <div>
                <h3 class="mb-1"><i class="bi bi-chat-quote me-2"></i>Testimonials Studio</h3>
                <p class="text-muted mb-0">Manage customer reviews and sync them to the frontend instantly.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-primary-subtle text-primary">Total: {{ $stats['total'] ?? 0 }}</span>
                <span class="badge bg-success-subtle text-success">Visible: {{ $stats['visible'] ?? 0 }}</span>
                <span class="badge bg-warning-subtle text-warning">Featured: {{ $stats['featured'] ?? 0 }}</span>
                <span class="badge bg-info-subtle text-info">Avg: {{ $stats['avg_rating'] ?? 0 }}/5</span>
            </div>
        </div>
    </div>

    <div class="table-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-0">Testimonials List</h4>
                <p class="text-muted mb-0 small">Search, filter, toggle visibility and feature status.</p>
            </div>
            <form class="d-flex gap-2 flex-wrap" method="GET">
                <input type="search" name="search" class="form-control" placeholder="Search name or content" value="{{ request('search') }}" style="min-width:220px;">
                <select name="filter" class="form-select" style="min-width:180px;">
                    <option value="">All</option>
                    <option value="visible" @selected(request('filter') === 'visible')>Visible</option>
                    <option value="hidden" @selected(request('filter') === 'hidden')>Hidden</option>
                    <option value="featured" @selected(request('filter') === 'featured')>Featured</option>
                </select>
                <button class="btn btn-primary" type="submit">Apply</button>
                <a href="{{ route('admin.settings.testimonials') }}" class="btn btn-outline">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $testimonial)
                    <tr>
                        <td><strong class="text-primary">#{{ $testimonial->id }}</strong></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="testimonial-avatar">{{ strtoupper(substr($testimonial->name, 0, 1)) }}</div>
                                <div>
                                    <div class="fw-semibold">{{ $testimonial->name }}</div>
                                    <small class="text-muted">{{ $testimonial->location ?: 'No location' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="rating-stars" aria-label="Rating {{ $testimonial->rating }}/5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $testimonial->rating ? '-fill text-warning' : ' text-muted' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td style="max-width: 420px;">
                            <div class="testimonial-content">{{ \Illuminate\Support\Str::limit($testimonial->content, 160) }}</div>
                        </td>
                        <td>
                            <span class="status-pill {{ $testimonial->status ? 'active' : 'inactive' }}">
                                <span class="dot"></span>{{ $testimonial->status ? 'Visible' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill {{ $testimonial->is_featured ? 'active' : 'inactive' }}">
                                <span class="dot"></span>{{ $testimonial->is_featured ? 'Featured' : 'Normal' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="toggleTestimonialStatus({{ $testimonial->id }})">Toggle</button>
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick="toggleTestimonialFeatured({{ $testimonial->id }})">Feature</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteTestimonial({{ $testimonial->id }})">Delete</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-chat-quote"></i>
                                <h5 class="mt-3">No testimonials yet</h5>
                                <p class="text-muted mb-0">Add your first testimonial below.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $testimonials->links() }}
        </div>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h3 class="mb-0">Add New Testimonial</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.testimonials.store') }}" id="testimonialForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="City / Country">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Avatar URL</label>
                        <input type="url" name="avatar" class="form-control" placeholder="https://...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select">
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Publish</label>
                        <select name="status" class="form-select">
                            <option value="1">Visible</option>
                            <option value="0">Hidden</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Testimonial Content</label>
                        <textarea name="content" class="form-control" rows="4" required placeholder="Write the customer review..."></textarea>
                    </div>
                    <div class="col-12 d-flex gap-3 flex-wrap align-items-center">
                        <label class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                            <span class="form-check-label ms-2">Featured</span>
                        </label>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Add Testimonial
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
.testimonials-pro .table-card { border-radius: 16px; overflow: hidden; }
.testimonial-avatar { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #2563eb, #8b5cf6); color: #fff; display:flex; align-items:center; justify-content:center; font-weight:700; }
.testimonial-content { color:#334155; line-height:1.55; }
.rating-stars { display:flex; gap:2px; font-size: .95rem; }
.status-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px; font-size:.76rem; font-weight:700; }
.status-pill .dot { width:8px; height:8px; border-radius:50%; background: currentColor; opacity:.85; }
.status-pill.active { background:#dcfce7; color:#166534; }
.status-pill.inactive { background:#f1f5f9; color:#64748b; }
.empty-state i { font-size: 3.5rem; color: #cbd5e1; }

@media (max-width: 768px) {
    .card-header { flex-direction: column; align-items: flex-start !important; }
    .card-header form { width: 100%; }
    .card-header form .form-control,
    .card-header form .form-select,
    .card-header form .btn { width: 100%; }
    table.table thead { display: none; }
    table.table tbody tr { display: block; border-bottom: 1px solid #e2e8f0; padding: 10px 0; }
    table.table tbody td { display: block; width: 100%; padding: 8px 12px; border: none; }
    table.table tbody td::before { content: attr(data-label); display: block; font-size: .76rem; color: #64748b; font-weight: 700; margin-bottom: 4px; }
}
</style>
@endpush

@push('scripts')
<script>
async function toggleTestimonialStatus(id) {
    await fetch(`/admin/settings/testimonials/${id}/toggle`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    });
    location.reload();
}

async function toggleTestimonialFeatured(id) {
    await fetch(`/admin/settings/testimonials/${id}/feature`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    });
    location.reload();
}

async function deleteTestimonial(id) {
    if (!confirm('Delete this testimonial?')) return;
    await fetch(`/admin/settings/testimonials/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    });
    location.reload();
}
</script>
@endpush

@endsection
