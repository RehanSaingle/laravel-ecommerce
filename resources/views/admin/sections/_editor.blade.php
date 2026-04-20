<form id="editSectionForm">
    @csrf
    <input type="hidden" name="_method" value="PUT">

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" id="sectionTitle" name="title" class="form-control" value="{{ $section->title }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Content (JSON)</label>
        <textarea id="sectionContent" name="content" class="form-control" rows="6">{{ old('content', $section->content) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Settings (JSON)</label>
        <textarea id="sectionSettings" name="settings" class="form-control" rows="4">{{ json_encode($section->settings) }}</textarea>
    </div>

    <div class="mb-3 form-check form-switch">
        <input class="form-check-input" type="checkbox" id="sectionActive" name="is_active" {{ $section->is_active ? 'checked' : '' }}>
        <label class="form-check-label" for="sectionActive">Active</label>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary">Save Section</button>
    </div>
</form>

<script>
document.getElementById('editSectionForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const title = document.getElementById('sectionTitle').value;
    let content = document.getElementById('sectionContent').value || '';
    let settingsText = document.getElementById('sectionSettings').value || '{}';
    let settings = {};

    try {
        settings = JSON.parse(settingsText);
    } catch (err) {
        alert('Settings must be valid JSON');
        return;
    }

    const payload = {
        title: title,
        content: content,
        settings: settings,
        is_active: document.getElementById('sectionActive').checked
    };

    try {
        const res = await fetch(`/admin/sections/{{ $section->id }}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
            showToast('success', data.message || 'Section updated');
            setTimeout(() => location.reload(), 600);
        } else {
            showToast('danger', data.message || 'Update failed');
        }
    } catch (err) {
        console.error(err);
        showToast('danger', 'Request failed');
    }
});
</script>