@extends('layouts.auth')

@section('title', 'Iniciar Sesión - SENA')

@push('styles')
<style>
    /* Importar fuentes elegantes */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    /* Variables CSS para consistencia */
    :root {
        --sena-primary: #39A900;
        --sena-dark: #0D4F1C;
        --sena-medium: #1B5E20;
        --sena-light: #4CAF50;
        --sena-accent: #66BB6A;
        --shadow-color: rgba(57, 169, 0, 0.15);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --text-dark: #2c3e50;
        --text-medium: #555;
        --border-radius: 20px;
    }

    /* Reset y configuración base */
    * {
        box-sizing: border-box;
    }
    
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        overflow: hidden !important;
        height: 100vh !important;
        background: #f8f9fa;
    }
    
    #app {
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Contenedor principal con fondo animado */
    .login-container {
        min-height: 100vh !important;
        height: 100vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2rem !important;
        margin: 0 !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        z-index: 9999 !important;
        background: linear-gradient(135deg, 
            var(--sena-dark) 0%, 
            var(--sena-medium) 20%, 
            var(--sena-primary) 40%, 
            var(--sena-light) 70%, 
            var(--sena-accent) 100%) !important;
        background-size: 400% 400% !important;
        animation: gradientShift 15s ease infinite !important;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Efectos de partículas flotantes */
    .login-container::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        background-image: 
            radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 2px, transparent 2px),
            radial-gradient(circle at 75% 75%, rgba(255,255,255,0.08) 1px, transparent 1px),
            radial-gradient(circle at 50% 10%, rgba(255,255,255,0.06) 1.5px, transparent 1.5px),
            radial-gradient(circle at 10% 90%, rgba(255,255,255,0.04) 1px, transparent 1px) !important;
        background-size: 100px 100px, 150px 150px, 200px 200px, 120px 120px !important;
        animation: particleFloat 20s linear infinite !important;
        opacity: 0.7 !important;
    }

    @keyframes particleFloat {
        0% { transform: translateY(0px) rotate(0deg); }
        100% { transform: translateY(-100px) rotate(360deg); }
    }

    /* Tarjeta de login con glassmorphism avanzado */
    .login-card {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(25px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(25px) saturate(180%) !important;
        border-radius: 30px !important;
        padding: 3.5rem 3rem !important;
        box-shadow: 
            0 32px 64px rgba(0, 0, 0, 0.12),
            0 16px 32px var(--shadow-color),
            0 0 0 1px rgba(255, 255, 255, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
        width: 100% !important;
        max-width: 480px !important;
        margin: 0 auto !important;
        position: relative !important;
        z-index: 10000 !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        transform: translateY(0) !important;
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1) !important;
        animation: cardEntrance 1s ease-out !important;
    }

    @keyframes cardEntrance {
        0% {
            opacity: 0;
            transform: translateY(50px) scale(0.9);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .login-card:hover {
        transform: translateY(-5px) !important;
        box-shadow: 
            0 40px 80px rgba(0, 0, 0, 0.15),
            0 20px 40px var(--shadow-color),
            0 0 0 1px rgba(255, 255, 255, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
    }

    /* Header del login */
    .login-header {
        text-align: center !important;
        margin-bottom: 2.5rem !important;
    }

    /* Logo con animación */
    .login-logo {
        width: 80px !important;
        height: 80px !important;
        margin: 0 auto 1.5rem auto !important;
        background: linear-gradient(135deg, var(--sena-primary), var(--sena-light)) !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 
            0 20px 40px rgba(57, 169, 0, 0.3),
            0 0 0 4px rgba(255, 255, 255, 0.2) !important;
        animation: logoFloat 3s ease-in-out infinite !important;
    }

    .login-logo i {
        font-size: 2.5rem !important;
        color: white !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2) !important;
    }

    @keyframes logoFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
    }

    /* Títulos con gradientes elegantes */
    .login-title {
        font-size: 2.5rem !important;
        font-weight: 800 !important;
        margin-bottom: 0.5rem !important;
        background: linear-gradient(135deg, var(--sena-dark), var(--sena-primary), var(--sena-light)) !important;
        -webkit-background-clip: text !important;
        -webkit-text-fill-color: transparent !important;
        background-clip: text !important;
        letter-spacing: -0.02em !important;
        line-height: 1.2 !important;
    }

    .login-subtitle {
        color: var(--text-medium) !important;
        font-weight: 500 !important;
        font-size: 1.2rem !important;
        opacity: 0.8 !important;
        margin-bottom: 0 !important;
        letter-spacing: 0.01em !important;
    }

    /* Formulario */
    form {
        margin-top: 2rem !important;
    }

    /* Inputs con efectos avanzados */
    .form-floating {
        margin-bottom: 1.5rem !important;
    }

    .form-control {
        border: 2px solid rgba(57, 169, 0, 0.2) !important;
        padding: 1.75rem 1.5rem 0.75rem 1.5rem !important;
        font-size: 1.1rem !important;
        font-weight: 500 !important;
        border-radius: var(--border-radius) !important;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px) !important;
        box-shadow: 
            0 8px 32px rgba(0, 0, 0, 0.04),
            inset 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        height: 4rem !important;
        line-height: 1.5 !important;
        color: var(--text-dark) !important;
    }

    .form-control:focus {
        border-color: var(--sena-primary) !important;
        box-shadow: 
            0 0 0 4px rgba(57, 169, 0, 0.1),
            0 12px 40px rgba(57, 169, 0, 0.15),
            inset 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        background: rgba(255, 255, 255, 1) !important;
        transform: translateY(-2px) !important;
        outline: none !important;
    }

    /* Labels flotantes mejorados */
    .form-floating > label {
        color: var(--text-medium) !important;
        font-weight: 500 !important;
        font-size: 1.1rem !important;
        padding-left: 1.5rem !important;
    }

    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: var(--sena-primary) !important;
        font-weight: 600 !important;
    }

    /* Checkbox personalizado */
    .form-check {
        margin: 1.5rem 0 !important;
        display: flex !important;
        align-items: center !important;
    }

    .form-check-input {
        width: 1.2rem !important;
        height: 1.2rem !important;
        border: 2px solid rgba(57, 169, 0, 0.3) !important;
        border-radius: 6px !important;
        background: rgba(255, 255, 255, 0.9) !important;
        transition: all 0.3s ease !important;
    }

    .form-check-input:checked {
        background-color: var(--sena-primary) !important;
        border-color: var(--sena-primary) !important;
    }

    .form-check-label {
        color: var(--text-medium) !important;
        font-weight: 500 !important;
        font-size: 1rem !important;
        margin-left: 0.5rem !important;
        cursor: pointer !important;
    }

    /* Botón de login espectacular */
    .btn-login {
        background: linear-gradient(135deg, var(--sena-primary), var(--sena-light), var(--sena-accent)) !important;
        border: none !important;
        border-radius: var(--border-radius) !important;
        padding: 1.2rem 2.5rem !important;
        font-weight: 700 !important;
        font-size: 1.2rem !important;
        width: 100% !important;
        color: white !important;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: 
            0 15px 35px rgba(57, 169, 0, 0.3),
            0 5px 15px rgba(0, 0, 0, 0.1) !important;
        margin: 2rem 0 1.5rem 0 !important;
        position: relative !important;
        overflow: hidden !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }

    .btn-login::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: -100% !important;
        width: 100% !important;
        height: 100% !important;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent) !important;
        transition: left 0.5s !important;
    }

    .btn-login:hover {
        transform: translateY(-3px) !important;
        box-shadow: 
            0 20px 45px rgba(57, 169, 0, 0.4),
            0 10px 25px rgba(0, 0, 0, 0.15) !important;
        background: linear-gradient(135deg, var(--sena-dark), var(--sena-primary), var(--sena-light)) !important;
    }

    .btn-login:hover::before {
        left: 100% !important;
    }

    .btn-login:active {
        transform: translateY(-1px) !important;
    }

    /* Enlaces mejorados */
    .forgot-password {
        text-align: center !important;
        margin-top: 1.5rem !important;
    }

    .forgot-password a {
        color: var(--sena-primary) !important;
        text-decoration: none !important;
        font-weight: 600 !important;
        font-size: 1rem !important;
        transition: all 0.3s ease !important;
        position: relative !important;
        padding: 0.5rem 1rem !important;
        border-radius: 12px !important;
        display: inline-block !important;
    }

    .forgot-password a:hover {
        color: var(--sena-dark) !important;
        background: rgba(57, 169, 0, 0.05) !important;
        transform: translateY(-2px) !important;
    }

    /* Alertas mejoradas */
    .alert {
        border-radius: 15px !important;
        border: none !important;
        padding: 1rem 1.5rem !important;
        margin-bottom: 1.5rem !important;
        backdrop-filter: blur(10px) !important;
    }

    .alert-danger {
        background: rgba(244, 67, 54, 0.1) !important;
        color: #c62828 !important;
        border-left: 4px solid #f44336 !important;
    }

    .alert ul {
        margin: 0 !important;
        padding-left: 1.2rem !important;
    }

    .alert li {
        margin-bottom: 0.2rem !important;
    }

    /* Validación de campos */
    .is-invalid {
        border-color: #f44336 !important;
        box-shadow: 0 0 0 4px rgba(244, 67, 54, 0.1) !important;
    }

    .invalid-feedback {
        color: #f44336 !important;
        font-weight: 500 !important;
        font-size: 0.9rem !important;
        margin-top: 0.5rem !important;
    }

    /* Responsividad */
    @media (max-width: 768px) {
        .login-container {
            padding: 1rem !important;
        }
        
        .login-card {
            padding: 2.5rem 2rem !important;
            max-width: 100% !important;
        }
        
        .login-title {
            font-size: 2rem !important;
        }
        
        .login-subtitle {
            font-size: 1rem !important;
        }
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 2rem 1.5rem !important;
        }
        
        .login-title {
            font-size: 1.8rem !important;
        }
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-seedling"></i>
            </div>
            <h1 class="login-title">Bienvenido</h1>
            <p class="login-subtitle">Sistema de Semilleros SENA</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-floating">
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder=" "
                       required 
                       autocomplete="email" 
                       autofocus>
                <label for="email">Correo Electrónico</label>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-floating">
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder=" "
                       required 
                       autocomplete="current-password">
                <label for="password">Contraseña</label>
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-check">
                <input class="form-check-input" 
                       type="checkbox" 
                       name="remember" 
                       id="remember" 
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">
                    Recordarme
                </label>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>
                Iniciar Sesión
            </button>

            <div class="forgot-password">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection