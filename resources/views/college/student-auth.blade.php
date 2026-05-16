@extends('college.layouts.app')

@section('content')
<style>
    .auth-section {
        padding: 80px 0;
        background: #f1f5f9;
        min-height: calc(100vh - 400px);
        display: flex;
        align-items: center;
    }
    .auth-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
        width: 100%;
    }
    .auth-card {
        background: #fff;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        display: flex;
        border: 1px solid rgba(37, 99, 235, 0.1);
    }
    @media (max-width: 850px) {
        .auth-card { flex-direction: column; }
    }
    
    .auth-info {
        flex: 1;
        background: #ffffff;
        padding: 60px;
        color: #1e3a8a;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        border-right: 1px solid #e2e8f0;
    }
    .auth-info h2 { font-size: 2.5rem; font-weight: 900; margin-bottom: 20px; color: #dc2626; }
    .auth-info p { font-size: 1.1rem; color: #64748b; line-height: 1.6; margin-bottom: 30px; }
    .auth-info-icon { font-size: 5rem; margin-bottom: 30px; color: #dc2626; opacity: 0.9; }
    
    .auth-form-wrapper {
        flex: 1.2;
        padding: 60px;
        background: #fff;
    }
    
    .tab-nav {
        display: flex;
        gap: 30px;
        margin-bottom: 40px;
        border-bottom: 2px solid #f1f5f9;
    }
    .tab-btn {
        padding: 12px 10px;
        font-size: 1.1rem;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        position: relative;
        transition: all 0.3s;
    }
    .tab-btn.active { color: #2563eb; }
    .tab-btn.active::after {
        content: '';
        position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background: #2563eb;
    }
    
    .form-pane { display: none; transition: opacity 0.4s; }
    .form-pane.active { display: block; }
    
    .input-group { margin-bottom: 20px; }
    .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a5f; font-size: 0.95rem; }
    .input-field {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: all 0.3s;
        box-sizing: border-box;
    }
    .input-field:focus { border-color: #2563eb; outline: none; background: #f8fafc; }
    
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        margin-top: 10px;
    }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.45); }
    
    .error-msg { color: #dc2626; font-size: 0.85rem; margin-top: 5px; font-weight: 600; }
</style>

<div class="auth-section">
    <div class="auth-container">
        @if(session('success'))
            <div style="background: #ecfdf5; color: #065f46; padding: 15px 25px; border-radius: 12px; margin-bottom: 30px; font-weight: 600; border: 1px solid #10b981;">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i>{{ session('success') }}
            </div>
        @endif
        
        <div class="auth-card">
            <div class="auth-info">
                <div class="auth-info-icon"><i class="fas fa-graduation-cap"></i></div>
                <h2>Join ST. DANIEL VTC</h2>
                <p>Start your journey toward excellence. Create an account to manage your application and access student services.</p>
                <div style="margin-top: auto;">
                    <img src="{{ asset(!empty($settings['site_logo']) ? 'storage/' . $settings['site_logo'] : 'images/logo.png') }}" alt="Logo" style="height: 100px; width: auto; opacity: 0.9;">
                </div>
            </div>
            
            <div class="auth-form-wrapper">
                <div class="tab-nav">
                    <div class="tab-btn active" onclick="switchTab('login')">Login</div>
                    @if(($windowStatus ?? 'closed') == 'open')
                        <div class="tab-btn" onclick="switchTab('register')">Create Account</div>
                    @endif
                </div>
                
                <!-- Login Pane -->
                <div id="login-pane" class="form-pane active">
                    <form action="{{ route('student.login.submit') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <label for="login-email">Email Address</label>
                            <input type="email" id="login-email" name="email" class="input-field" placeholder="your@email.com" required value="{{ old('email') }}">
                            @error('email') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-group">
                            <label for="login-password">Password</label>
                            <input type="password" id="login-password" name="password" class="input-field" placeholder="••••••••" required>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #64748b; cursor: pointer;">
                                <input type="checkbox" name="remember"> Remember me
                            </label>
                            <a href="#" style="font-size: 0.9rem; color: #2563eb; text-decoration: none; font-weight: 600;">Forgot Password?</a>
                        </div>
                        <button type="submit" class="submit-btn">Login to Dashboard</button>
                    </form>
                </div>
                
                <!-- Register Pane -->
                @if(($windowStatus ?? 'closed') == 'open')
                <div id="register-pane" class="form-pane">
                    <form action="{{ route('student.registration.submit') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <label for="reg-name">Full Name</label>
                            <input type="text" id="reg-name" name="name" class="input-field" placeholder="John Doe" required value="{{ old('name') }}">
                            @error('name') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-group">
                            <label for="reg-email">Email Address</label>
                            <input type="email" id="reg-email" name="email" class="input-field" placeholder="your@email.com" required value="{{ old('email') }}">
                            @error('email') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-group">
                            <label for="reg-password">Password</label>
                            <input type="password" id="reg-password" name="password" class="input-field" placeholder="••••••••" required>
                            @error('password') <div class="error-msg">{{ $message }}</div> @enderror
                        </div>
                        <div class="input-group">
                            <label for="reg-password-confirm">Confirm Password</label>
                            <input type="password" id="reg-password-confirm" name="password_confirmation" class="input-field" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="submit-btn">Create Account</button>
                    </form>
                </div>
                @else
                <div id="register-pane" class="form-pane">
                    <div style="text-align: center; padding: 40px 20px;">
                        <i class="fas fa-lock" style="font-size: 3rem; color: #f59e0b; margin-bottom: 20px; display: block;"></i>
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Registration is Closed</h3>
                        <p style="color: #64748b; font-size: 0.9rem;">New accounts cannot be created at this time. Please check back during the next intake period.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(type) {
        const loginPane = document.getElementById('login-pane');
        const registerPane = document.getElementById('register-pane');
        const tabs = document.querySelectorAll('.tab-btn');
        
        if (type === 'login') {
            loginPane.classList.add('active');
            registerPane.classList.remove('active');
            tabs[0].classList.add('active');
            tabs[1].classList.remove('active');
        } else {
            loginPane.classList.remove('active');
            registerPane.classList.add('active');
            tabs[0].classList.remove('active');
            tabs[1].classList.add('active');
        }
    }
    
    @if($errors->has('name') || $errors->has('password') || old('name'))
        switchTab('register');
    @endif
</script>
@endsection
