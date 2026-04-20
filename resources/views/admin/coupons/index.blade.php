@extends('admin.layout')
@section('title', 'Coupons')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>All Coupons</h3>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-admin btn-admin-primary">
            <i class="bi bi-plus-circle me-2"></i>Add Coupon
        </a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Usage</th>
                <th>Valid From</th>
                <th>Expires</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
            <tr>
                <td><code class="text-primary">{{ $coupon->code }}</code></td>
                <td>{{ ucfirst($coupon->type) }}</td>
                <td>{{ $coupon->type === 'percentage' ? $coupon->value . '%' : '$' . $coupon->value }}</td>
                <td>{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '∞' }}</td>
                <td>{{ $coupon->starts_at ? $coupon->starts_at->format('M d, Y') : 'Now' }}</td>
                <td>{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}</td>
                <td>
                    <span class="status-badge {{ $coupon->status ? 'status-active' : 'status-inactive' }}">
                        {{ $coupon->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="edit-btn">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pagination-custom">
        {{ $coupons->links() }}
    </div>
</div>
@endsection
