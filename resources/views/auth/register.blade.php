@extends('layouts.app')

@section('title', 'Register - ASMS')

@section('content')
<div class="auth-container">
    <h1 class="auth-title">Create an Account</h1>
    
    <div id="errorBox" class="error-message"></div>

    <form id="registerForm">
        <div class="form-group">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" required placeholder="John Doe">
        </div>
        
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••" minlength="6">
        </div>
        
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="••••••••" minlength="6">
        </div>

        <button type="submit" class="btn-primary" id="submitBtn">Sign Up</button>
    </form>
    
    <div class="auth-footer">
        Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a>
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
        
        if (password !== password_confirmation) {
            errorBox.textContent = 'Passwords do not match.';
            errorBox.style.display = 'block';
            return;
        }
        
        btn.disabled = true;
        btn.textContent = 'Creating account...';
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
                errorBox.textContent = errorMsg;
                errorBox.style.display = 'block';
            }
        } catch (error) {
            errorBox.textContent = 'An error occurred. Please try again later.';
            errorBox.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Sign Up';
        }
    });
</script>
@endpush
