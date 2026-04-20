@extends('frontend.layout')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header text-center">
                <div class="auth-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h2>Admin Login</h2>
                <p>Access your Luxe Essence dashboard</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success-custom">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger-custom">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger-custom">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-envelope"></i> Email Address
                    </label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="Enter your email" 
                           value="{{ old('email') }}" 
                           required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock"></i> Password
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> 
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                </div>
                <button type="submit" class="btn-auth">
                    <span>Sign In</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="auth-divider">
                <span>or</span>
            </div>

            <div class="auth-footer text-center">
                <p class="mb-0">Return to 
                    <a href="{{ route('index') }}">Website</a>
                </p>
            </div>
        </div>

        <div class="auth-info">
            <h3>Luxe Essence Admin</h3>
            <p>Secure administrative access for managing your store</p>
            <ul class="auth-features">
                <li><i class="bi bi-check-circle"></i> Complete store management</li>
                <li><i class="bi bi-check-circle"></i> Order tracking & processing</li>
                <li><i class="bi bi-check-circle"></i> Product inventory control</li>
                <li><i class="bi bi-check-circle"></i> Customer management</li>
                <li><i class="bi bi-check-circle"></i> Analytics & reporting</li>
            </ul>
        </div>
    </div>
</div>

<style>
.auth-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.auth-container {
    display: flex;
    max-width: 1000px;
    width: 100%;
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

.auth-card {
    flex: 1;
    padding: 50px 40px;
}

.auth-header {
    margin-bottom: 35px;
}

.auth-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #D4AF37, #B8860B);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 25px rgba(212,175,55,0.3);
}

.auth-icon i {
    font-size: 2rem;
    color: white;
}

.auth-header h2 {
    font-size: 1.8rem;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.auth-header p {
    color: #666;
    font-size: 0.95rem;
}

.alert-success-custom {
    background: #d4edda;
    color: #155724;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.alert-danger-custom {
    background: #f8d7da;
    color: #721c24;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.auth-form .form-group {
    margin-bottom: 20px;
}

.auth-form .form-label {
    display: block;
    color: #333;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.auth-form .form-label i {
    color: #D4AF37;
    margin-right: 8px;
}

.auth-form .form-control {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.auth-form .form-control:focus {
    border-color: #D4AF37;
    box-shadow: 0 0 0 4px rgba(212,175,55,0.1);
    outline: none;
}

.password-input-wrapper {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 0;
}

.password-toggle:hover {
    color: #D4AF37;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    color: #666;
    font-size: 0.9rem;
}

.remember-me input {
    width: 18px;
    height: 18px;
    accent-color: #D4AF37;
}

.forgot-link {
    color: #D4AF37;
    font-weight: 500;
    text-decoration: none;
    font-size: 0.9rem;
}

.forgot-link:hover {
    text-decoration: underline;
}

.btn-auth {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #D4AF37, #B8860B);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212,175,55,0.4);
}

.btn-auth i {
    transition: transform 0.3s ease;
}

.btn-auth:hover i {
    transform: translateX(5px);
}

.auth-divider {
    text-align: center;
    margin: 25px 0;
    position: relative;
}

.auth-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e9ecef;
}

.auth-divider span {
    background: white;
    padding: 0 15px;
    color: #999;
    font-size: 0.85rem;
    position: relative;
}

.auth-footer {
    color: #666;
    font-size: 0.9rem;
}

.auth-footer a {
    color: #D4AF37;
    font-weight: 600;
    text-decoration: none;
}

.auth-footer a:hover {
    text-decoration: underline;
}

.auth-info {
    flex: 1;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 50px 40px;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.auth-info h3 {
    font-size: 1.8rem;
    margin-bottom: 15px;
}

.auth-info p {
    color: rgba(255,255,255,0.7);
    margin-bottom: 30px;
    font-size: 0.95rem;
}

.auth-features {
    list-style: none;
    padding: 0;
    margin: 0;
}

.auth-features li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    color: rgba(255,255,255,0.9);
    font-size: 0.95rem;
}

.auth-features li i {
    color: #D4AF37;
    font-size: 1.2rem;
}

@media (max-width: 768px) {
    .auth-info {
        display: none;
    }
    
    .auth-card {
        padding: 35px 25px;
    }
}
</style>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endsection
