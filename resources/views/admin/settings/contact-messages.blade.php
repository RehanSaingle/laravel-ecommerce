@extends('admin.layout')

@section('title', 'Contact Messages')

@section('content')
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3><i class="bi bi-envelope me-2"></i>Contact Messages</h3>
        <a href="{{ route('admin.settings') }}" class="btn btn-outline">Back to Settings</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>#{{ $message->id }}</td>
                            <td>{{ $message->name }}</td>
                            <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                            <td>{{ $message->subject ?: '-' }}</td>
                            <td style="max-width:380px;">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.settings.contact-messages.status', $message) }}" class="d-flex gap-2">
                                    @csrf
                                    <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                                        @foreach(['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'spam' => 'Spam'] as $value => $label)
                                            <option value="{{ $value }}" @selected($message->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No contact messages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $messages->links() }}</div>
</div>
@endsection
