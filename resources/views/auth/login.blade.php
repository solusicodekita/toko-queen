@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%);
        min-height: 100vh;
        font-family: 'Nunito', sans-serif;
        position: relative;
        overflow-x: hidden;
    }
    
    /* Royal Pattern Background */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 80%, rgba(245, 158, 11, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(245, 158, 11, 0.08) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        position: relative;
        z-index: 1;
    }
    
    .login-card {
        border: none;
        border-radius: 35px;
        box-shadow: 
            0 30px 100px rgba(0,0,0,0.25),
            0 0 0 1px rgba(255,255,255,0.15),
            inset 0 1px 0 rgba(255,255,255,0.25);
        padding: 4rem 3.5rem;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(40px);
        max-width: 550px;
        width: 100%;
        position: relative;
        overflow: hidden;
        transform: perspective(1000px) rotateX(3deg);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .login-card:hover {
        transform: perspective(1000px) rotateX(0deg) translateY(-15px);
        box-shadow: 
            0 40px 120px rgba(0,0,0,0.3),
            0 0 0 1px rgba(255,255,255,0.2),
            inset 0 1px 0 rgba(255,255,255,0.4);
    }
    
    /* Royal Crown Border */
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 8px;
        background: linear-gradient(90deg, 
            #f59e0b 0%, 
            #f97316 15%, 
            #f59e0b 30%, 
            #f97316 45%, 
            #f59e0b 60%, 
            #f97316 75%, 
            #f59e0b 90%, 
            #f97316 100%);
        background-size: 200% 100%;
        animation: royalShimmer 5s ease-in-out infinite;
        border-radius: 35px 35px 0 0;
    }
    
    @keyframes royalShimmer {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    /* Crown Decoration */
    .login-card::after {
        content: '👑';
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 2.5rem;
        filter: drop-shadow(0 6px 12px rgba(0,0,0,0.4));
        z-index: 2;
    }
    
    .login-logo {
        display: flex;
        justify-content: center;
        margin-bottom: 3rem;
        position: relative;
    }
    
    .login-logo img {
        height: 120px;
        width: auto;
        filter: drop-shadow(0 10px 25px rgba(255, 193, 7, 0.5));
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 25px;
        padding: 15px;
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 152, 0, 0.15));
    }
    
    .login-logo img:hover {
        transform: scale(1.15) rotate(-8deg);
        filter: drop-shadow(0 15px 35px rgba(255, 193, 7, 0.7));
    }
    
    .login-title {
        text-align: center;
        font-weight: 900;
        background: linear-gradient(135deg, #0d47a1 0%, #1565c0 30%, #1976d2 60%, #42a5f5 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.75rem;
        font-size: 3rem;
        letter-spacing: 4px;
        text-shadow: 0 6px 12px rgba(13, 71, 161, 0.3);
        position: relative;
    }
    
    .login-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #ffc107, #ff9800, #ffc107);
        border-radius: 2px;
    }
    
    .login-subtitle {
        text-align: center;
        color: #546e7a;
        margin-bottom: 3.5rem;
        font-size: 1.3rem;
        font-weight: 500;
        font-style: italic;
    }
    
    .form-label {
        font-weight: 800;
        color: #0d47a1;
        margin-bottom: 1rem;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }
    
    .form-control {
        border: 3px solid #e3f2fd;
        border-radius: 20px;
        padding: 1.25rem 1.5rem;
        font-size: 1.2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
    }
    
    .form-control:focus {
        border-color: #ffc107;
        box-shadow: 
            0 0 0 0.3rem rgba(255, 193, 7, 0.3),
            0 10px 30px rgba(255, 193, 7, 0.25);
        background: #fff;
        transform: translateY(-3px);
    }
    
    .form-control::placeholder {
        color: #90a4ae;
        font-style: italic;
        font-size: 1.1rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d47a1 0%, #1565c0 30%, #1976d2 60%, #42a5f5 100%);
        border: none;
        border-radius: 25px;
        font-weight: 900;
        letter-spacing: 3px;
        padding: 1.5rem 3rem;
        font-size: 1.3rem;
        text-transform: uppercase;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 
            0 12px 35px rgba(13, 71, 161, 0.4),
            0 0 0 1px rgba(255, 193, 7, 0.15);
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.7s;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 30%, #ffc107 60%, #ff9800 100%);
        transform: translateY(-6px) scale(1.03);
        box-shadow: 
            0 20px 50px rgba(255, 193, 7, 0.5),
            0 0 0 1px rgba(255, 193, 7, 0.25);
        color: #0d47a1;
    }
    
    .form-check-input:checked {
        background-color: #ffc107;
        border-color: #ffc107;
        box-shadow: 0 0 0 0.3rem rgba(255, 193, 7, 0.3);
    }
    
    .form-check-label {
        color: #0d47a1;
        font-weight: 700;
        font-size: 1.1rem;
    }
    
    .btn-link {
        color: #0d47a1;
        text-decoration: none;
        font-weight: 800;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 1rem;
    }
    
    .btn-link:hover {
        color: #ffc107;
        text-decoration: underline;
        transform: translateY(-3px);
    }
    
    .invalid-feedback {
        font-size: 1rem;
        color: #d32f2f;
        font-weight: 700;
        font-style: italic;
    }
    
    .form-control.is-invalid {
        border-color: #d32f2f;
        box-shadow: 0 0 0 0.3rem rgba(211, 47, 47, 0.3);
    }
    
    /* Royal Decorative Elements */
    .royal-decoration {
        position: absolute;
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 152, 0, 0.15));
        border-radius: 50%;
        filter: blur(25px);
        z-index: -1;
    }
    
    .royal-decoration.top-left {
        top: -60px;
        left: -60px;
        animation: float 8s ease-in-out infinite;
    }
    
    .royal-decoration.bottom-right {
        bottom: -60px;
        right: -60px;
        animation: float 8s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-25px) rotate(180deg); }
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .login-card {
            padding: 3rem 2.5rem;
            margin: 1rem;
            transform: none;
            max-width: 500px;
        }
        
        .login-card:hover {
            transform: translateY(-8px);
        }
        
        .login-title {
            font-size: 2.5rem;
        }
        
        .login-logo img {
            height: 100px;
        }
        
        .btn-primary {
            padding: 1.25rem 2.5rem;
            font-size: 1.2rem;
        }
        
        .form-control {
            padding: 1rem 1.25rem;
            font-size: 1.1rem;
        }
    }
    
    @media (max-width: 576px) {
        .login-card {
            padding: 2.5rem 2rem;
            max-width: 450px;
        }
        
        .login-title {
            font-size: 2rem;
        }
        
        .login-logo img {
            height: 90px;
        }
        
        .btn-primary {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }
        
        .form-control {
            padding: 0.875rem 1rem;
            font-size: 1rem;
        }
    }
    
    /* Loading Animation for Button */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 25px;
        height: 25px;
        border: 3px solid transparent;
        border-top: 3px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <!-- Royal Decorative Elements -->
        <div class="royal-decoration top-left"></div>
        <div class="royal-decoration bottom-right"></div>
        
        <div class="login-logo">
                                    <img src="{{ asset('images/tokoqueen2.png') }}" alt="Toko Queen Logo">
        </div>
        <div class="login-title">Toko Queen</div>
        <div class="login-subtitle">Silakan login untuk melanjutkan</div>
        
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="mb-4">
                <label for="username" class="form-label">{{ __('Username atau Email') }}</label>
                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror"
                    name="username" value="{{ old('username') }}" required autocomplete="username" autofocus
                    placeholder="Masukkan username atau email">
                @error('username')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" required autocomplete="current-password"
                    placeholder="Masukkan password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">
                    {{ __('Ingat Saya') }}
                </label>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-primary" id="loginBtn">
                    <i class="fas fa-crown me-2"></i>{{ __('Login') }}
                </button>
            </div>

            @if (Route::has('password.request'))
                <div class="text-center">
                    <a class="btn btn-link" href="{{ route('password.request') }}">
                        {{ __('Lupa Password?') }}
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('loginBtn');
    btn.classList.add('btn-loading');
    btn.disabled = true;
    
    // Re-enable after 3 seconds if form submission fails
    setTimeout(() => {
        btn.classList.remove('btn-loading');
        btn.disabled = false;
    }, 3000);
});
</script>
@endsection
