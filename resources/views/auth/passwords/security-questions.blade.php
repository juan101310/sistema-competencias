@extends('layouts.app')

@section('title', 'Preguntas de Seguridad - SENA')

@section('styles')
<style>
    .security-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 25%, #4CAF50 75%, #81C784 100%);
        position: relative;
        overflow: hidden;
        padding: 2rem 0;
    }

    .security-container::before {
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

    .security-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        border-radius: 30px;
        padding: 3rem;
        box-shadow: 
            0 30px 60px rgba(0, 0, 0, 0.3),
            0 0 0 1px rgba(255, 255, 255, 0.2);
        position: relative;
        z-index: 2;
        max-width: 600px;
        margin: 0 auto;
    }

    .security-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .security-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #2196F3, #03A9F4, #00BCD4);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: white;
        box-shadow: 0 15px 35px rgba(33, 150, 243, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 15px 35px rgba(33, 150, 243, 0.4); }
        50% { box-shadow: 0 20px 45px rgba(33, 150, 243, 0.6); }
        100% { box-shadow: 0 15px 35px rgba(33, 150, 243, 0.4); }
    }

    .security-title {
        color: #1B5E20;
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .security-subtitle {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .question-group {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(33, 150, 243, 0.05);
        border-radius: 20px;
        border-left: 4px solid #2196F3;
    }

    .question-label {
        font-weight: 600;
        color: #1B5E20;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 1rem 1.5rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .form-control:focus {
        border-color: #2196F3;
        box-shadow: 0 0 0 0.25rem rgba(33, 150, 243, 0.15);
        background: rgba(255, 255, 255, 1);
    }

    .btn-verify {
        background: linear-gradient(135deg, #2196F3, #03A9F4, #00BCD4);
        border: none;
        border-radius: 20px;
        padding: 1.2rem 2.5rem;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        color: white;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(33, 150, 243, 0.3);
        margin-bottom: 1.5rem;
    }

    .btn-verify:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(33, 150, 243, 0.4);
    }

    .back-link {
        display: block;
        text-align: center;
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        padding: 0.5rem;
        border-radius: 10px;
    }

    .back-link:hover {
        color: #2196F3;
        background: rgba(33, 150, 243, 0.05);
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
        .security-card {
            margin: 1rem;
            padding: 2rem;
        }
        
        .question-group {
            padding: 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="security-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="security-card">
                    <div class="security-header">
                        <div class="security-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h2 class="security-title">Preguntas de Seguridad</h2>
                        <p class="security-subtitle">
                            Por favor, responde las siguientes preguntas de seguridad para verificar tu identidad.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Una o más respuestas son incorrectas. Por favor, inténtalo de nuevo.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.recovery.verify-answers') }}">
                        @csrf
                        
                        <div class="question-group">
                            <label class="question-label">
                                <i class="fas fa-question-circle me-2"></i>
                                {{ $questions[0] }}
                            </label>
                            <input type="text" class="form-control @error('answer1') is-invalid @enderror" 
                                   name="answer1" placeholder="Tu respuesta..." required>
                            @error('answer1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="question-group">
                            <label class="question-label">
                                <i class="fas fa-question-circle me-2"></i>
                                {{ $questions[1] }}
                            </label>
                            <input type="text" class="form-control @error('answer2') is-invalid @enderror" 
                                   name="answer2" placeholder="Tu respuesta..." required>
                            @error('answer2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="question-group">
                            <label class="question-label">
                                <i class="fas fa-question-circle me-2"></i>
                                {{ $questions[2] }}
                            </label>
                            <input type="text" class="form-control @error('answer3') is-invalid @enderror" 
                                   name="answer3" placeholder="Tu respuesta..." required>
                            @error('answer3')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-verify">
                            <i class="fas fa-check-circle me-2"></i>Verificar Respuestas
                        </button>

                        <a href="{{ route('password.recovery') }}" class="back-link">
                            <i class="fas fa-arrow-left me-2"></i>Volver al formulario de correo
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection