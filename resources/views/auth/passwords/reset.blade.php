@extends('layouts.app')

@section('title', 'Nueva Contraseña - SENA')

@section('styles')
<style>
    .reset-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 25%, #4CAF50 75%, #81C784 100%);
        position: relative;
        overflow: hidden;
    }

    .reset-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .reset-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        border-radius: 30px;
        padding: 3.5rem 3rem;
        box-shadow: 
            0 30px 60px rgba(0, 0, 0, 0.3),
            0 0 0 1px rgba(255, 255, 255, 0.2);
        position: relative;
        z-index: 2;
        max-width: 500px;
        margin: 0 auto;
    }

    .reset-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .reset-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #4CAF50, #66BB6A, #81C784);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: white;
        box-shadow: 0 15px 35px rgba(76, 175, 80, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 15px 35px rgba(76, 175, 80, 0.4); }
        50% { box-shadow: 0 20px 45px rgba(76, 175, 80, 0.6); }
        100% { box-shadow: 0 15px 35px rgba(76, 175, 80, 0.4); }
    }

    .reset-title {
        color: #1B5E20;
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .reset-subtitle {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .form-floating {
        margin-bottom: 1.8rem;
        position: relative;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 20px;
        padding: 1.2rem 1.5rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .form-control:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.15);
        background: rgba(255, 255, 255, 1);
        transform: translateY(-2px);
    }

    .form-floating > label {
        color: #666;
        font-weight: 500;
    }

    .form-floating > .form-control:focus ~ label {
        color: #4CAF50;
        font-weight: 600;
    }

    .btn-reset {
        background: linear-gradient(135deg, #4CAF50, #66BB6A, #81C784);
        border: none;
        border-radius: 20px;
        padding: 1.2rem 2.5rem;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        color: white;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(76, 175, 80, 0.3);
        margin-bottom: 1.5rem;
    }

    .btn-reset:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(76, 175, 80, 0.4);
        background: linear-gradient(135deg, #388E3C, #4CAF50, #66BB6A);
    }

    .password-requirements {
        background: rgba(76, 175, 80, 0.05);
        border-radius: 15px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #4CAF50;
    }

    .password-requirements h6 {
        color: #1B5E20;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .password-requirements ul {
        margin: 0;
        padding-left: 1.2rem;
        color: #666;
        font-size: 0.9rem;
    }

    .password-requirements li {
        margin-bottom: 0.2rem;
    }

    .alert {
        border-radius: 15px;
        border: none;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .alert-danger {
        background: rgba(244, 67, 54, 0.1);
        color: #c62828;
    }

    @media (max-width: 768px) {
        .reset-card {
            margin: 1rem;
            padding: 2.5rem 2rem;
        }
    }
</style>
@endsection

@section('content')
<div class="reset-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="reset-card">
                    <div class="reset-header">
                        <div class="reset-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h2 class="reset-title">Nueva Contraseña</h2>
                        <p class="reset-subtitle">
                            ¡Perfecto! Ahora puedes establecer una nueva contraseña para tu cuenta.
                        </p>
                    </div>

                    <div class="password-requirements">
                        <h6><i class="fas fa-info-circle me-2"></i>Requisitos de la contraseña:</h6>
                        <ul>
                            <li>Mínimo 8 caracteres</li>
                            <li>Al menos una letra mayúscula</li>
                            <li>Al menos una letra minúscula</li>
                            <li>Al menos un número</li>
                        </ul>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.recovery.reset') }}">
                        @csrf
                        
                        <div class="form-floating">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" placeholder="Nueva contraseña" required>
                            <label for="password"><i class="fas fa-lock me-2"></i>Nueva Contraseña</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation" 
                                   placeholder="Confirmar contraseña" required>
                            <label for="password_confirmation"><i class="fas fa-lock me-2"></i>Confirmar Contraseña</label>
                        </div>

                        <button type="submit" class="btn btn-reset">
                            <i class="fas fa-save me-2"></i>Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection