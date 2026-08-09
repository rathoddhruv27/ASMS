@extends('layouts.app')

@section('title', 'Register - ASMS')

@section('content')
<div class="auth-page">
    <div class="auth-hero">
        <div class="auth-hero-content">
            <h2>Join Your Community</h2>
            <p>Experience the new standard of society living. Set up your account to easily pay maintenance, book amenities, and connect with neighbors.</p>
            
            <ul class="auth-hero-features">
                <li><i class="fas fa-shield-alt"></i> Secure & Verified Access</li>
                <li><i class="fas fa-bolt"></i> Instant Issue Resolution</li>
                <li><i class="fas fa-handshake"></i> Thriving Community Hub</li>
            </ul>
        </div>
    </div>
    
    <div class="auth-form-wrapper">
        <div class="auth-container">
            <h1 class="auth-title">Create an Account</h1>
            <p class="auth-subtitle">Get started with your ASMS profile</p>
            
            <div id="errorBox" class="error-message">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                <span id="errorText"></span>
            </div>

            <form id="registerForm">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                </div>
                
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
                        <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••" minlength="6">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="••••••••" minlength="6">
                    </div>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn">
                    Sign Up <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const password_confirmation = document.getElementById('password_confirmation').value;
        const btn = document.getElementById('submitBtn');
        const errorBox = document.getElementById('errorBox');
        const errorText = document.getElementById('errorText');
        
        if (password !== password_confirmation) {
            errorText.textContent = 'Passwords do not match.';
            errorBox.style.display = 'block';
            return;
        }
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Creating account...';
        errorBox.style.display = 'none';
        
        try {
            const response = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name, email, password, password_confirmation })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Store JWT token
                localStorage.setItem('token', data.data.authorization.access_token);
                localStorage.setItem('user', JSON.stringify(data.data.user));
                
                // Redirect to dashboard or home
                window.location.href = '/';
            } else {
                let errorMsg = data.message || 'Registration failed.';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('\n');
                }
                errorText.textContent = errorMsg;
                errorBox.style.display = 'block';
            }
        } catch (error) {
            errorText.textContent = 'An error occurred. Please try again later.';
            errorBox.style.display = 'block';
        } finally {
            if (!response?.ok) {
                btn.disabled = false;
                btn.innerHTML = 'Sign Up <i class="fas fa-arrow-right"></i>';
            }
        }
    });
</script>
@endpush
