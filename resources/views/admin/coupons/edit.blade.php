@extends('admin.layout')
@section('title', 'Edit Coupon')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Edit Coupon</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Coupon Code</label>
                    <input type="text" name="code" class="form-control text-uppercase" value="{{ $coupon->code }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="percentage" {{ $coupon->type === 'percentage' ? 'selected' : '' }}>Percentage</option>
                        <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Value</label>
                    <input type="number" name="value" class="form-control" step="0.01" min="0" value="{{ $coupon->value }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Min Order Amount</label>
                    <input type="number" name="min_order_amount" class="form-control" step="0.01" min="0" value="{{ $coupon->min_order_amount }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Max Discount</label>
                    <input type="number" name="max_discount" class="form-control" step="0.01" min="0" value="{{ $coupon->max_discount }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" name="usage_limit" class="form-control" min="1" value="{{ $coupon->usage_limit }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Starts At</label>
                    <input type="date" name="starts_at" class="form-control" value="{{ $coupon->starts_at?->format('Y-m-d') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Expires At</label>
                    <input type="date" name="expires_at" class="form-control" value="{{ $coupon->expires_at?->format('Y-m-d') }}">
                </div>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="status" value="1" {{ $coupon->status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-admin btn-admin-primary">Update Coupon</button>
            <a href="{{ route('admin.coupons') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
