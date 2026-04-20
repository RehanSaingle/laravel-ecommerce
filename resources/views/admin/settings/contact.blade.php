@extends('admin.layout')

@section('title', 'Contact Settings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-card">
            <div class="card-header">
                <h3><i class="bi bi-telephone me-2"></i>Contact Information</h3>
                <a href="{{ route('admin.settings') }}" class="btn btn-admin btn-admin-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Business Address</label>
                            <input type="text" name="address" class="form-control" value="{{ $settings['address'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Facebook URL</label>
                            <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Instagram URL</label>
                            <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Twitter URL</label>
                            <input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-admin btn-admin-primary">Save Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
