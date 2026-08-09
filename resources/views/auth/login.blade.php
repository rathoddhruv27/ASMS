@extends('layouts.app')

@section('title', 'Login - ASMS')

@section('content')
<div class="auth-page">
    <div class="auth-hero">
        <div class="auth-hero-content">
            <h2>Manage Your Society With Ease</h2>
            <p>Welcome to the ultimate platform for modern apartment and society management. Connect with residents, manage facilities, and streamline operations in one place.</p>
            
            <ul class="auth-hero-features">
                <li><i class="fas fa-check-circle"></i> Seamless Resident Communication</li>
                <li><i class="fas fa-check-circle"></i> Smart Facility Booking</li>
                <li><i class="fas fa-check-circle"></i> Automated Billing & Payments</li>
            </ul>
        </div>
    </div>
    
    <div class="auth-form-wrapper">
        <div class="auth-container">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to your ASMS account</p>
            
            <div id="errorBox" class="error-message">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                <span id="errorText"></span>
            </div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn">
                    Sign In <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <div class="auth-footer">
                Don't have an account? <a href="{{ route('register') }}" class="auth-link">Sign up</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const btn = document.getElementById('submitBtn');
        const errorBox = document.getElementById('errorBox');
        const errorText = document.getElementById('errorText');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Signing in...';
        errorBox.style.display = 'none';
        
        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Store JWT token
                localStorage.setItem('token', data.data.authorization.access_token);
                localStorage.setItem('user', JSON.stringify(data.data.user));
                
                // Redirect to dashboard or home
                window.location.href = '/';
            } else {
                errorText.textContent = data.message || 'Login failed. Please check your credentials.';
                errorBox.style.display = 'block';
            }
        } catch (error) {
            errorText.textContent = 'An error occurred. Please try again later.';
            errorBox.style.display = 'block';
        } finally {
            if (!response?.ok) {
                btn.disabled = false;
                btn.innerHTML = 'Sign In <i class="fas fa-arrow-right"></i>';
            }
        }
    });
</script>
@endpush
