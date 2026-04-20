@extends('admin.layout')

@section('title', 'Orders')

@section('content')
<div class="row">
    <form id="adminOrdersFilters" class="col-12 mb-3 d-flex gap-2 flex-wrap align-items-center">
        <input type="search" name="search" class="search-box" style="max-width: 280px;" placeholder="Search orders..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width: 180px;">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="processing" @selected(request('status') === 'processing')>Processing</option>
            <option value="shipped" @selected(request('status') === 'shipped')>Shipped</option>
            <option value="delivered" @selected(request('status') === 'delivered')>Delivered</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
        </select>
        <button class="btn btn-admin btn-admin-primary" type="submit">Filter</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.orders') }}">Reset</a>
    </form>
    <div class="col-12">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-cart me-2"></i>All Orders</h3>
            </div>
            <div class="table-responsive" id="adminOrdersTableWrap">
                @include('admin.partials.orders-table', ['orders' => $orders])
            </div>
            @if($orders->hasPages())
            <div class="pagination-custom" id="adminOrdersPagination">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    const form = document.getElementById('adminOrdersFilters');
    const tableWrap = document.getElementById('adminOrdersTableWrap');
    const pagination = document.getElementById('adminOrdersPagination');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || window.csrfToken || '';

    async function load(url) {
        const target = url || window.location.href;
        tableWrap.style.opacity = '0.5';
        
        const response = await fetch(target, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        });
        const data = await response.json();
        if (tableWrap) tableWrap.innerHTML = data.html || '';
        tableWrap.style.opacity = '1';
        if (pagination) pagination.innerHTML = data.pagination || '';
        history.pushState({}, '', target);
    }

    if (form) {
        let timer;
        form.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(() => load(`{{ route('admin.orders') }}?${new URLSearchParams(new FormData(form)).toString()}`), 250);
        });
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            load(`{{ route('admin.orders') }}?${new URLSearchParams(new FormData(form)).toString()}`);
        });
    }

    // Quick status update
    document.addEventListener('change', function(e) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || window.csfToken || '';
        
        // Order Status Update
        if (e.target.classList.contains('quick-status')) {
            const orderId = e.target.dataset.id;
            const status = e.target.value;
            
            fetch(`/admin/orders/${orderId}`, {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ status: status })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('success', 'Order status updated to ' + status);
                    // Update badge class
                    e.target.className = 'order-select ' + status + ' quick-status';
                }
            })
            .catch(() => {
                e.target.value = e.target.dataset.previous;
                showToast('danger', 'Failed to update status');
            });
            
            e.target.dataset.previous = status;
        }
        
        // Payment Status Update
        if (e.target.classList.contains('quick-payment')) {
            const orderId = e.target.dataset.id;
            const paymentStatus = e.target.value;
            
            fetch(`/admin/orders/${orderId}`, {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ payment_status: paymentStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('success', 'Payment status updated to ' + paymentStatus);
                }
            })
            .catch(() => {
                e.target.value = e.target.dataset.previous;
                showToast('danger', 'Failed to update payment');
            });
            
            e.target.dataset.previous = paymentStatus;
        }
    });

    document.addEventListener('click', function(e) {
        const link = e.target.closest('#adminOrdersPagination a');
        if (!link) return;
        e.preventDefault();
        load(link.href);
    });

    window.addEventListener('popstate', function() {
        load(window.location.href);
    });
    
    // Auto-refresh for new orders
    setInterval(() => {
        if (document.visibilityState === 'visible' && !form?.querySelector('[name="status"]')?.value) {
            load(window.location.href + '&ajax=1');
        }
    }, 45000);
})();
</script>
@endpush
