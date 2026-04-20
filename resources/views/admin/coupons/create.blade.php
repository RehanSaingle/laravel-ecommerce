@extends('admin.layout')
@section('title', 'Create Coupon')

@section('content')
<div class="table-card">
    <div class="card-header">
        <h3>Create New Coupon</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.coupons.store') }}" method="POST" data-ajax="true" data-refresh="reload">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Coupon Code</label>
                    <input type="text" name="code" class="form-control text-uppercase" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Value</label>
                    <input type="number" name="value" class="form-control" step="0.01" min="0" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Min Order Amount</label>
                    <input type="number" name="min_order_amount" class="form-control" step="0.01" min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Max Discount</label>
                    <input type="number" name="max_discount" class="form-control" step="0.01" min="0">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" name="usage_limit" class="form-control" min="1">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Starts At</label>
                    <input type="date" name="starts_at" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Expires At</label>
                    <input type="date" name="expires_at" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-admin btn-admin-primary">Create Coupon</button>
            <a href="{{ route('admin.coupons') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
