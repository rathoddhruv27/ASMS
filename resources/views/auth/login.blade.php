@extends('layouts.app')

@section('title', 'Login - ASMS')



@section('content')
<div class="auth-container">
    <h1 class="auth-title">Welcome Back</h1>
    
    <div id="errorBox" class="error-message"></div>

    <form id="loginForm">
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn-primary" id="submitBtn">Sign In</button>
    </form>
    
    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}" class="auth-link">Sign up</a>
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
        
        btn.disabled = true;
        btn.textContent = 'Signing in...';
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
                errorBox.textContent = data.message || 'Login failed. Please check your credentials.';
                errorBox.style.display = 'block';
            }
        } catch (error) {
            errorBox.textContent = 'An error occurred. Please try again later.';
            errorBox.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Sign In';
        }
    });
</script>
@endpush
