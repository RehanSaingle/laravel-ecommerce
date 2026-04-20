@extends('frontend.layout')

@section('title', 'My Profile - Luxe Essence')

@section('content')
@php
    $avatarUrl = $user->avatar ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/'.$user->avatar)) : null;
@endphp

<div class="profile-hero">
    <div class="profile-hero-inner container">
        <div class="profile-hero-copy">
            <span class="hero-eyebrow">Account Center</span>
            <h1>My Profile</h1>
            <p>Manage your personal information, security, and account preferences in one place.</p>
        </div>
        <div class="profile-hero-stats">
            <div class="mini-stat"><strong>{{ $recentOrders->count() ?? 0 }}</strong><span>Recent Orders</span></div>
            <div class="mini-stat"><strong>{{ $user->created_at->diffInDays(now()) }}</strong><span>Days Member</span></div>
            <div class="mini-stat"><strong>{{ $user->status ? 'Active' : 'Inactive' }}</strong><span>Account</span></div>
        </div>
    </div>
</div>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">My Account</a></li>
            <li class="breadcrumb-item active">Profile</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="profile-side table-card h-100">
                <div class="card-body text-center">
                    <div class="avatar-wrap">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="avatar-img">
                        @else
                            <div class="avatar-fallback">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        @endif
                    </div>
                    <h3 class="mt-3 mb-1">{{ $user->name }}</h3>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <div class="d-flex gap-2 justify-content-center flex-wrap mb-3">
                        <span class="badge bg-primary-subtle text-primary">{{ $user->city ?: 'No city' }}</span>
                        <span class="badge bg-success-subtle text-success">{{ $user->country ?: 'No country' }}</span>
                    </div>

                    <form action="{{ route('user.profile.avatar') }}" method="POST" enctype="multipart/form-data" class="upload-avatar-form" id="avatarUploadForm">
                        @csrf
                        <label class="btn btn-outline w-100 mb-2" for="avatarFileInput" id="avatarUploadBtn">
                            <i class="bi bi-upload me-1"></i> Upload Avatar
                        </label>
                        <input type="file" id="avatarFileInput" name="avatar_file" accept="image/*" class="d-none">
                        <small class="text-muted d-block">PNG, JPG up to 2MB</small>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="profile-main table-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="mb-0"><i class="bi bi-person-gear me-2"></i>Profile Details</h3>
                        <p class="text-muted mb-0 small">Edit your personal information and security settings.</p>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.profile.update') }}" method="POST" class="profile-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" placeholder="Add phone number">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Select</option>
                                    <option value="male" @selected(old('gender', $user->gender) === 'male')>Male</option>
                                    <option value="female" @selected(old('gender', $user->gender) === 'female')>Female</option>
                                    <option value="other" @selected(old('gender', $user->gender) === 'other')>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Birth Date</label>
                                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $user->city ?? '') }}" placeholder="City">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="{{ old('country', $user->country ?? '') }}" placeholder="Country">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address ?? '') }}" placeholder="Street address">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="4" maxlength="1000" placeholder="Tell us about yourself...">{{ old('bio', $user->bio ?? '') }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <h5 class="mb-1">Change Password</h5>
                                <small class="text-muted">Leave blank to keep current password.</small>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                            </div>
                        </div>

                        <div class="profile-actions mt-4">
                            <button type="submit" class="btn btn-gold px-4">
                                <i class="bi bi-check-circle me-2"></i>Update Profile
                            </button>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-outline px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="mb-0"><i class="bi bi-box-seam me-2"></i>Recent Orders</h3>
                        <p class="text-muted mb-0 small">Quick view of recent purchase activity.</p>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline btn-sm">View All Orders</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($recentOrders ?? []) as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                                    <td>{{ formatCurrency($order->total_amount) }}</td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No recent orders</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.profile-hero {
    background: linear-gradient(135deg, #0f172a, #1e1b4b 45%, #2563eb 100%);
    color: #fff;
    padding: 30px 0;
}
.profile-hero-inner { display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; }
.hero-eyebrow { display:inline-flex; padding:6px 10px; border-radius:999px; background: rgba(255,255,255,.12); font-size:.75rem; letter-spacing:.08em; text-transform:uppercase; }
.profile-hero-copy h1 { margin: 10px 0 8px; font-size: 2rem; }
.profile-hero-copy p { margin: 0; color: rgba(255,255,255,.82); }
.profile-hero-stats { display:flex; gap:10px; flex-wrap:wrap; }
.mini-stat { background: rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.16); border-radius: 14px; padding: 12px 16px; min-width: 120px; }
.mini-stat strong { display:block; font-size:1.25rem; }
.mini-stat span { font-size:.75rem; opacity:.8; }

.profile-side, .profile-main { border-radius: 18px; overflow:hidden; }
.avatar-wrap { display:flex; justify-content:center; }
.avatar-img, .avatar-fallback { width:130px; height:130px; border-radius:50%; object-fit:cover; }
.avatar-fallback { display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg,#d4af37,#b76e79); color:#fff; font-size:3rem; font-weight:700; }
.profile-form .form-control, .profile-form .form-select { min-height: 46px; }
.profile-actions { display:flex; gap:10px; flex-wrap:wrap; }

@media (max-width: 768px) {
    .profile-hero { padding: 22px 0; }
    .profile-hero-copy h1 { font-size: 1.6rem; }
    .profile-hero-inner { align-items:flex-start; }
    .profile-hero-stats { width:100%; }
    .mini-stat { flex:1 1 0; min-width: 0; }
    .profile-actions .btn { width: 100%; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('avatarUploadForm');
    const input = document.getElementById('avatarFileInput');
    const btn = document.getElementById('avatarUploadBtn');
    const avatarWrap = document.querySelector('.avatar-wrap');

    input?.addEventListener('change', async function () {
        if (!this.files || !this.files[0]) return;

        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Uploading...';

        try {
            const fd = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: fd
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Upload failed');
            }

            if (avatarWrap) {
                avatarWrap.innerHTML = `<img src="${data.avatar}" alt="Avatar" class="avatar-img">`;
            }
            if (typeof showToast === 'function') showToast('success', data.message || 'Avatar updated successfully');
        } catch (error) {
            if (typeof showToast === 'function') showToast('danger', error.message || 'Upload failed');
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
            input.value = '';
        }
    });
});
</script>
@endpush
