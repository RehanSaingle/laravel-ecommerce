@extends('frontend.layout')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header text-center">
                <div class="auth-icon">
                    <i class="bi bi-lock"></i>
                </div>
                <h2>Set New Password</h2>
                <p>Create a strong password for your account</p>
            </div>

            @if(session('error'))
            <div class="alert alert-danger-custom">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="auth-form">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-envelope"></i> Email Address
                    </label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ $email ?? old('email') }}" 
                           readonly
                           style="background-color: #f8f9fa;">
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock"></i> New Password
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Enter new password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                            <i class="bi bi-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    <small class="text-muted">Minimum 8 characters</small>
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock-fill"></i> Confirm Password
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                               placeholder="Confirm new password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                            <i class="bi bi-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                </div>

                <div class="password-strength" id="passwordStrength">
                    <div class="strength-bar">
                        <div class="strength-progress" id="strengthProgress"></div>
                    </div>
                    <span class="strength-text" id="strengthText">Password strength</span>
                </div>

                <button type="submit" class="btn-auth">
                    <span>Reset Password</span>
                    <i class="bi bi-check-circle"></i>
                </button>
            </form>

            <div class="auth-divider">
                <span>or</span>
            </div>

            <div class="auth-footer text-center">
                <p class="mb-2">Remember your password?</p>
                <a href="{{ route('login') }}" class="text-gold fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>

        <div class="auth-info">
            <h3>Secure Password Tips</h3>
            <p>Follow these guidelines for a strong password</p>
            <ul class="auth-features">
                <li><i class="bi bi-check-circle"></i> At least 8 characters long</li>
                <li><i class="bi bi-check-circle"></i> Include uppercase letters (A-Z)</li>
                <li><i class="bi bi-check-circle"></i> Include lowercase letters (a-z)</li>
                <li><i class="bi bi-check-circle"></i> Include numbers (0-9)</li>
                <li><i class="bi bi-check-circle"></i> Include special characters (!@#$)</li>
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

.text-muted {
    color: #6c757d;
    font-size: 0.8rem;
    margin-top: 5px;
    display: block;
}

.text-danger {
    color: #dc3545;
    font-size: 0.85rem;
    margin-top: 5px;
    display: block;
}

.password-strength {
    margin-bottom: 20px;
}

.strength-bar {
    height: 4px;
    background: #e9ecef;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 8px;
}

.strength-progress {
    height: 100%;
    width: 0;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-text {
    font-size: 0.8rem;
    color: #999;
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
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Password strength checker
const passwordInput = document.getElementById('password');
const strengthProgress = document.getElementById('strengthProgress');
const strengthText = document.getElementById('strengthText');

if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        let text = 'Password strength';
        let color = '#e9ecef';
        
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]/)) strength += 25;
        if (password.match(/[A-Z]/)) strength += 25;
        if (password.match(/[0-9]/)) strength += 12;
        if (password.match(/[^a-zA-Z0-9]/)) strength += 13;
        
        if (strength < 25) {
            text = 'Weak';
            color = '#dc3545';
        } else if (strength < 50) {
            text = 'Fair';
            color = '#ffc107';
        } else if (strength < 75) {
            text = 'Good';
            color = '#17a2b8';
        } else {
            text = 'Strong';
            color = '#28a745';
        }
        
        strengthProgress.style.width = strength + '%';
        strengthProgress.style.background = color;
        strengthText.textContent = text;
        strengthText.style.color = color;
    });
}
</script>
@endsection
