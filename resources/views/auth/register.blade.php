@extends('frontend.layout')

@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Create Account</h1>
        <nav class="breadcrumb-custom">
            <a href="{{ route('index') }}">Home</a>
            <span class="separator">/</span>
            <span class="active">Register</span>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="register-card">
                    <div class="register-header text-center">
                        <div class="register-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h2>Join Luxe Essence</h2>
                        <p>Create your account to get started</p>
                    </div>

                    @if(session('error'))
                    <div class="alert alert-danger alert-custom">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person me-2"></i>Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}" required>
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-envelope me-2"></i>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                            @error('email')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-lock me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                            @error('password')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-lock-fill me-2"></i>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>
                    </form>

                    <div class="register-footer text-center mt-4">
                        <p class="text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="text-gold">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.register-card {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}
.register-header {
    margin-bottom: 30px;
}
.register-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-gold), var(--rose-gold));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.register-icon i {
    font-size: 2.5rem;
    color: white;
}
.register-header h2 {
    color: var(--deep-black);
    margin-bottom: 5px;
}
.register-header p {
    color: #666;
}
.register-card .form-label {
    color: var(--deep-black);
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
}
.register-card .form-label i {
    color: var(--primary-gold);
}
.register-card .form-control {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 12px 15px;
    transition: all 0.3s ease;
    width: 100%;
}
.register-card .form-control:focus {
    border-color: var(--primary-gold);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
}
.register-card .form-control::placeholder {
    color: #999;
}
.alert-custom {
    border-radius: 10px;
    padding: 12px 15px;
    border: none;
}
.register-footer a {
    font-weight: 600;
    text-decoration: none;
}
.register-footer a:hover {
    text-decoration: underline;
}
.btn-gold {
    padding: 14px 25px;
    font-size: 1rem;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .register-card {
        padding: 25px;
    }
    
    .register-icon {
        width: 60px;
        height: 60px;
    }
    
    .register-icon i {
        font-size: 1.8rem;
    }
    
    .register-header h2 {
        font-size: 1.5rem;
    }
    
    .register-card .form-label {
        font-size: 0.95rem;
    }
    
    .register-card .form-control {
        padding: 10px 12px;
        font-size: 0.95rem;
    }
    
    .btn-gold {
        padding: 12px 20px;
        font-size: 0.95rem;
    }
}

@media (max-width: 576px) {
    .page-banner h1 {
        font-size: 1.6rem;
    }
    
    .register-card {
        padding: 20px;
        border-radius: 15px;
    }
    
    .register-header h2 {
        font-size: 1.3rem;
    }
    
    .register-header p {
        font-size: 0.9rem;
    }
    
    .register-card .form-label {
        font-size: 0.9rem;
    }
    
    .register-card .form-control {
        padding: 10px;
        font-size: 0.9rem;
    }
    
    .btn-gold {
        width: 100%;
        padding: 12px;
    }
    
    .register-footer {
        font-size: 0.9rem;
    }
}

@media (max-width: 400px) {
    .register-card {
        padding: 15px;
    }
    
    .register-icon {
        width: 50px;
        height: 50px;
    }
    
    .register-icon i {
        font-size: 1.5rem;
    }
    
    .register-header h2 {
        font-size: 1.2rem;
    }
}
</style>
@endsection